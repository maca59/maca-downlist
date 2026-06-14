<?php
/**
 * Frontend assets and helpers.
 *
 * @package Maca_Downlist
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class Maca_Downlist_Frontend
 */
class Maca_Downlist_Frontend {

	/**
	 * Initialize hooks.
	 */
	public function init() {
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
	}

	/**
	 * CSS classes for the outer wrapper (full width in block themes like TT4).
	 *
	 * @return string
	 */
	public static function wrapper_class_attr() {
		$classes = apply_filters(
			'maca_downlist_wrapper_classes',
			array(
				'sf-smartfiles-full',
				'alignfull',
				'sf-width-breakout',
			)
		);

		$classes = array_map( 'sanitize_html_class', $classes );

		return esc_attr( implode( ' ', array_unique( $classes ) ) );
	}

	/**
	 * Open outer wrapper element.
	 *
	 * @param string $extra_class Optional extra class(es).
	 * @return string
	 */
	public static function wrapper_open( $extra_class = '' ) {
		$class = self::wrapper_class_attr();
		if ( $extra_class ) {
			$class .= ' ' . esc_attr( implode( ' ', array_map( 'sanitize_html_class', explode( ' ', $extra_class ) ) ) );
		}
		return '<div class="' . $class . '">';
	}

	/**
	 * Close outer wrapper element.
	 *
	 * @return string
	 */
	public static function wrapper_close() {
		return '</div>';
	}

	/**
	 * Append the powered-by credit once per shortcode/block output.
	 *
	 * @param string $html Markup.
	 * @return string
	 */
	public static function append_frontend_credit( $html ) {
		return $html . Maca_Downlist_Credit::get_html( 'frontend' );
	}

	/**
	 * Enqueue public styles.
	 */
	public function enqueue_assets() {
		wp_register_style(
			'maca-downlist-public',
			MACA_DOWNLIST_PLUGIN_URL . 'public/css/public.css',
			array(),
			MACA_DOWNLIST_VERSION
		);

		wp_register_script(
			'maca-downlist-video-watch',
			MACA_DOWNLIST_PLUGIN_URL . 'public/js/video-watch.js',
			array(),
			MACA_DOWNLIST_VERSION,
			true
		);
	}

	/**
	 * Enqueue video watch toggle script when a list contains streamable videos.
	 *
	 * @param array $files File data rows.
	 */
	public static function maybe_enqueue_video_assets( $files ) {
		if ( ! is_array( $files ) ) {
			return;
		}

		foreach ( $files as $file ) {
			if ( ! empty( $file['stream_url'] ) ) {
				wp_enqueue_style( 'maca-downlist-public' );
				wp_enqueue_script( 'maca-downlist-video-watch' );
				return;
			}
		}
	}

	/**
	 * Query files for a list.
	 *
	 * @param array $args Query arguments (list slug/id, layout, limit, order).
	 * @return array File data arrays.
	 */
	public static function get_files_for_list( $args = array() ) {
		$defaults = array(
			'list'    => '',
			'limit'   => -1,
			'orderby' => 'meta_value_num',
			'order'   => 'ASC',
		);
		$args = wp_parse_args( $args, $defaults );

		$query_args = array(
			'post_type'   => Maca_Downlist_Post_Types::FILE_POST_TYPE,
			'post_status' => 'publish',
			'orderby'     => 'date',
			'order'       => 'DESC',
		);

		$limit = (int) $args['limit'];
		if ( $limit > 0 ) {
			$query_args['posts_per_page'] = $limit;
		} else {
			$query_args['nopaging'] = true;
		}

		if ( ! empty( $args['list'] ) ) {
			$field = is_numeric( $args['list'] ) ? 'term_id' : 'slug';
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Required to render files for one list.
			$query_args['tax_query'] = array(
				array(
					'taxonomy' => Maca_Downlist_Post_Types::LIST_TAXONOMY,
					'field'    => $field,
					'terms'    => $args['list'],
				),
			);
		}

		$query = new WP_Query( $query_args );
		$files   = array();

		foreach ( $query->posts as $post ) {
			$data = Maca_Downlist_Meta::get_file_data( $post );
			if ( ! $data ) {
				continue;
			}
			if ( empty( $data['download_url'] ) && ! apply_filters( 'maca_downlist_show_without_download', false ) ) {
				continue;
			}
			$files[] = $data;
		}

		wp_reset_postdata();

		usort(
			$files,
			function ( $a, $b ) {
				return $a['sort_order'] <=> $b['sort_order'];
			}
		);

		return $files;
	}

	/**
	 * Render all lists: heading per list, then its files.
	 *
	 * Used when shortcode/block has no list slug (or list="all").
	 *
	 * @param string $layout  grid|list.
	 * @param array  $context heading, limit.
	 * @return string
	 */
	public static function render_all_lists( $layout = 'grid', $context = array() ) {
		$terms = get_terms(
			array(
				'taxonomy'   => Maca_Downlist_Post_Types::LIST_TAXONOMY,
				'hide_empty' => false,
				'orderby'    => 'name',
				'order'      => 'ASC',
			)
		);

		if ( is_wp_error( $terms ) || empty( $terms ) ) {
			return self::render_empty_message( '', true );
		}

		$limit    = isset( $context['limit'] ) ? (int) $context['limit'] : -1;
		$sections = '';

		foreach ( $terms as $term ) {
			$files = self::get_files_for_list(
				array(
					'list'  => $term->slug,
					'limit' => $limit,
				)
			);

			if ( empty( $files ) ) {
				continue;
			}

			$section_context = array_merge(
				$context,
				array( 'list' => $term->slug )
			);

			$sections .= '<section class="sf-list-section">' . self::render_list( $files, $layout, $section_context, false ) . '</section>';
		}

		if ( '' === $sections ) {
			return self::render_empty_message( '', true );
		}

		wp_enqueue_style( 'maca-downlist-public' );

		return self::append_frontend_credit( self::wrapper_open( 'sf-lists-grouped' ) . $sections . self::wrapper_close() );
	}

	/**
	 * Whether to render every list (no slug / list="all").
	 *
	 * @param string $list List attribute value.
	 * @return bool
	 */
	public static function is_all_lists_mode( $list ) {
		$list = strtolower( trim( (string) $list ) );
		return '' === $list || 'all' === $list;
	}

	/**
	 * Render file list HTML.
	 *
	 * @param array  $files   File data.
	 * @param string $layout  grid|list.
	 * @param array  $context Optional. list slug for messages.
	 * @param bool   $append_credit Append powered-by line (false when nested in render_all_lists).
	 * @return string
	 */
	public static function render_list( $files, $layout = 'grid', $context = array(), $append_credit = true ) {
		$list_slug     = isset( $context['list'] ) ? $context['list'] : '';
		$show_heading  = ! isset( $context['heading'] ) || filter_var( $context['heading'], FILTER_VALIDATE_BOOLEAN );
		$list_header   = Maca_Downlist_List_Meta::get_list_header( $list_slug, $show_heading );

		if ( empty( $files ) ) {
			$empty = self::render_empty_message( $list_slug );
			if ( $list_header['show_header'] ) {
				$html = self::wrap_with_header( $list_header, $empty );
			} else {
				$html = self::wrapper_open() . $empty . self::wrapper_close();
			}
			return $append_credit ? self::append_frontend_credit( $html ) : $html;
		}

		wp_enqueue_style( 'maca-downlist-public' );
		self::maybe_enqueue_video_assets( $files );

		$layout = in_array( $layout, array( 'grid', 'list' ), true ) ? $layout : 'grid';

		ob_start();
		$template = MACA_DOWNLIST_PLUGIN_DIR . 'templates/file-list.php';
		if ( is_readable( $template ) ) {
			include $template;
		}
		$content = ob_get_clean();

		if ( $list_header['show_header'] ) {
			$html = self::wrap_with_header( $list_header, $content );
		} else {
			$html = self::wrapper_open() . $content . self::wrapper_close();
		}

		return $append_credit ? self::append_frontend_credit( $html ) : $html;
	}

	/**
	 * Wrap list output with optional heading block.
	 *
	 * @param array  $list_header heading, intro, show_header.
	 * @param string $content     Inner HTML.
	 * @return string
	 */
	public static function wrap_with_header( $list_header, $content ) {
		ob_start();
		include MACA_DOWNLIST_PLUGIN_DIR . 'templates/list-header.php';
		$header = ob_get_clean();
		return self::wrapper_open( 'sf-list-wrapper' ) . $header . $content . self::wrapper_close();
	}

	/**
	 * Message when no files match the list.
	 *
	 * @param string $list_slug   List slug from shortcode/block.
	 * @param bool   $all_lists_mode Showing all lists grouped.
	 * @return string
	 */
	public static function render_empty_message( $list_slug = '', $all_lists_mode = false ) {
		$message = $all_lists_mode
			? esc_html__( 'No files available in any list.', 'maca-downlist' )
			: esc_html__( 'No files available in this list.', 'maca-downlist' );

		if ( current_user_can( 'manage_options' ) ) {
			$tips = array(
				esc_html__( 'The file must be Published (not Draft).', 'maca-downlist' ),
				esc_html__( 'Assign the file to a List on the edit screen.', 'maca-downlist' ),
				esc_html__( 'Select a download file under File Details.', 'maca-downlist' ),
			);

			if ( $all_lists_mode ) {
				$tips[] = esc_html__( 'Use [maca_downlist] without a list slug to show every list with its heading, or [maca_downlist list="slug"] for one list.', 'maca-downlist' );
			} elseif ( $list_slug ) {
				$term = get_term_by( 'slug', $list_slug, Maca_Downlist_Post_Types::LIST_TAXONOMY );
				if ( ! $term ) {
					$term = get_term_by( 'id', (int) $list_slug, Maca_Downlist_Post_Types::LIST_TAXONOMY );
				}
				if ( $term && ! is_wp_error( $term ) ) {
					/* translators: %s: list slug */
					$tips[] = sprintf( esc_html__( 'Shortcode list slug is correct: "%s".', 'maca-downlist' ), esc_html( $term->slug ) );
				} else {
					/* translators: %s: list slug from shortcode */
					$tips[] = sprintf( esc_html__( 'No list found with slug "%s" — check maca DownList → Lists.', 'maca-downlist' ), esc_html( $list_slug ) );
				}
				$tips[] = sprintf(
					/* translators: %s: list slug */
					esc_html__( 'Use: [maca_downlist list="%s"]', 'maca-downlist' ),
					esc_attr( $list_slug )
				);
			} else {
				$tips[] = esc_html__( 'Use [maca_downlist] to show all lists, or [maca_downlist list="downloads"] for one list.', 'maca-downlist' );
			}

			$message .= '<ul class="sf-empty-tips"><li>' . implode( '</li><li>', $tips ) . '</li></ul>';
		}

		return '<div class="sf-empty">' . $message . '</div>';
	}
}
