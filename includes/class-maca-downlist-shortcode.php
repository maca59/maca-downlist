<?php
/**
 * Shortcode [maca_downlist].
 *
 * @package Maca_Downlist
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class Maca_Downlist_Shortcode
 */
class Maca_Downlist_Shortcode {

	/**
	 * @var bool
	 */
	private static $registered = false;

	/**
	 * Shortcode tags handled by this plugin.
	 *
	 * @return string[]
	 */
	public static function get_tags() {
		return array( 'maca_downlist', 'maca-downlist', 'smartfiles' );
	}

	/**
	 * Register all shortcode tags (safe to call more than once).
	 */
	public static function register_shortcodes() {
		if ( self::$registered ) {
			return;
		}

		foreach ( self::get_tags() as $tag ) {
			add_shortcode( $tag, array( __CLASS__, 'render_shortcode' ) );
		}

		self::$registered = true;
	}

	/**
	 * Initialize hooks.
	 */
	public function init() {
		self::register_shortcodes();
	}

	/**
	 * Build a copy-paste shortcode for one list.
	 *
	 * @param string $slug List slug.
	 * @param array  $args layout, heading, limit.
	 * @return string
	 */
	public static function build_shortcode( $slug, $args = array() ) {
		$slug = sanitize_title( (string) $slug );
		if ( '' === $slug ) {
			return '[maca_downlist]';
		}

		$parts   = array( 'list="' . $slug . '"' );
		$layout  = isset( $args['layout'] ) ? sanitize_key( (string) $args['layout'] ) : '';
		$heading = isset( $args['heading'] ) ? (string) $args['heading'] : '';
		$limit   = isset( $args['limit'] ) ? (int) $args['limit'] : null;

		if ( in_array( $layout, array( 'grid', 'list' ), true ) ) {
			$parts[] = 'layout="' . $layout . '"';
		}
		if ( '' !== $heading && 'yes' !== strtolower( $heading ) ) {
			$parts[] = 'heading="' . esc_attr( $heading ) . '"';
		}
		if ( null !== $limit && $limit > 0 ) {
			$parts[] = 'limit="' . $limit . '"';
		}

		return '[maca_downlist ' . implode( ' ', $parts ) . ']';
	}

	/**
	 * Render [maca_downlist list="slug" layout="grid|list" limit="-1"].
	 *
	 * @param array  $atts    Shortcode attributes.
	 * @param string $content Enclosed content (unused).
	 * @param string $tag     Shortcode tag name.
	 * @return string
	 */
	public static function render_shortcode( $atts, $content = '', $tag = '' ) {
		unset( $content, $tag );

		$atts = shortcode_atts(
			array(
				'list'     => '',
				'layout'   => get_option( 'maca_downlist_default_layout', 'grid' ),
				'limit'    => -1,
				'heading'  => 'yes',
			),
			self::normalize_atts( $atts ),
			'maca_downlist'
		);

		$layout = sanitize_key( (string) $atts['layout'] );
		if ( ! in_array( $layout, array( 'grid', 'list' ), true ) ) {
			$layout = 'grid';
		}

		$context = array(
			'heading' => $atts['heading'],
			'limit'   => (int) $atts['limit'],
		);

		if ( Maca_Downlist_Frontend::is_all_lists_mode( $atts['list'] ) ) {
			return Maca_Downlist_Frontend::render_all_lists( $layout, $context );
		}

		$files = Maca_Downlist_Frontend::get_files_for_list(
			array(
				'list'  => $atts['list'],
				'limit' => (int) $atts['limit'],
			)
		);

		return Maca_Downlist_Frontend::render_list(
			$files,
			$layout,
			array_merge(
				$context,
				array( 'list' => $atts['list'] )
			)
		);
	}

	/**
	 * Fix curly quotes and stray whitespace from copy/paste in the editor.
	 *
	 * @param array|string $atts Raw attributes.
	 * @return array
	 */
	private static function normalize_atts( $atts ) {
		if ( ! is_array( $atts ) ) {
			return array();
		}

		$search  = array( "\xE2\x80\x9C", "\xE2\x80\x9D", "\xE2\x80\x98", "\xE2\x80\x99" );
		$replace = array( '"', '"', "'", "'" );

		$normalized = array();
		foreach ( $atts as $key => $value ) {
			if ( is_string( $key ) ) {
				$key = str_replace( $search, $replace, trim( $key ) );
			}
			if ( is_string( $value ) ) {
				$value = str_replace( $search, $replace, trim( $value ) );
			}
			$normalized[ $key ] = $value;
		}

		return $normalized;
	}
}

add_action( 'init', array( 'Maca_Downlist_Shortcode', 'register_shortcodes' ), 0 );
