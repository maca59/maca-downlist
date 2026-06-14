<?php
/**
 * Gutenberg block for file lists.
 *
 * @package Maca_Downlist
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class Maca_Downlist_Block
 */
class Maca_Downlist_Block {

	/**
	 * Initialize hooks.
	 */
	public function init() {
		add_action( 'init', array( $this, 'register_block' ) );
	}

	/**
	 * Register block and assets.
	 */
	public function register_block() {
		if ( ! function_exists( 'register_block_type' ) ) {
			return;
		}

		wp_register_script(
			'maca-downlist-block-editor',
			MACA_DOWNLIST_PLUGIN_URL . 'blocks/maca-downlist/block.js',
			array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n', 'wp-server-side-render' ),
			MACA_DOWNLIST_VERSION,
			true
		);

		$lists = get_terms(
			array(
				'taxonomy'   => Maca_Downlist_Post_Types::LIST_TAXONOMY,
				'hide_empty' => false,
			)
		);

		$list_options = array();
		if ( ! is_wp_error( $lists ) ) {
			foreach ( $lists as $term ) {
				$list_options[] = array(
					'label' => $term->name,
					'value' => $term->slug,
				);
			}
		}

		wp_localize_script(
			'maca-downlist-block-editor',
			'macaDownlistBlockData',
			array(
				'lists' => $list_options,
			)
		);

		if ( function_exists( 'wp_set_script_translations' ) ) {
			wp_set_script_translations(
				'maca-downlist-block-editor',
				'maca-downlist',
				MACA_DOWNLIST_PLUGIN_DIR . 'languages'
			);
		}

		$block_args = array(
			'editor_script'   => 'maca-downlist-block-editor',
			'render_callback' => array( $this, 'render_block' ),
			'attributes'      => array(
				'list'   => array(
					'type'    => 'string',
					'default' => '',
				),
				'layout' => array(
					'type'    => 'string',
					'default' => get_option( 'maca_downlist_default_layout', 'grid' ),
				),
				'limit'   => array(
					'type'    => 'number',
					'default' => -1,
				),
				'heading' => array(
					'type'    => 'boolean',
					'default' => true,
				),
			),
		);

		register_block_type( 'maca-downlist/file-list', $block_args );
		// Legacy block name (existing post content from older plugin slug).
		register_block_type( 'smartfiles/file-list', $block_args );
	}

	/**
	 * Server-side render for block.
	 *
	 * @param array $attributes Block attributes.
	 * @return string
	 */
	public function render_block( $attributes ) {
		$list   = isset( $attributes['list'] ) ? $attributes['list'] : '';
		$layout = isset( $attributes['layout'] ) ? $attributes['layout'] : 'grid';
		$context = array(
			'heading' => ! isset( $attributes['heading'] ) || (bool) $attributes['heading'],
			'limit'   => isset( $attributes['limit'] ) ? (int) $attributes['limit'] : -1,
		);

		if ( Maca_Downlist_Frontend::is_all_lists_mode( $list ) ) {
			return Maca_Downlist_Frontend::render_all_lists( $layout, $context );
		}

		$files = Maca_Downlist_Frontend::get_files_for_list(
			array(
				'list'  => $list,
				'limit' => $context['limit'],
			)
		);

		return Maca_Downlist_Frontend::render_list(
			$files,
			$layout,
			array_merge(
				$context,
				array( 'list' => $list )
			)
		);
	}
}
