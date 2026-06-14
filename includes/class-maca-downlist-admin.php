<?php
/**
 * Admin area functionality.
 *
 * @package Maca_Downlist
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class Maca_Downlist_Admin
 */
class Maca_Downlist_Admin {

	const MENU_SLUG = Maca_Downlist_Post_Types::MENU_SLUG;

	/**
	 * Initialize hooks.
	 */
	public function init() {
		add_action( 'admin_menu', array( $this, 'register_main_menu' ), 9 );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_action( 'admin_menu', array( $this, 'add_lists_submenu' ), 11 );
		add_action( 'admin_menu', array( $this, 'add_submenu_pages' ), 20 );
		add_action( 'admin_menu', array( $this, 'cleanup_duplicate_submenu' ), 999 );
		add_filter( 'submenu_file', array( $this, 'highlight_lists_submenu' ), 10, 2 );
		add_filter( 'manage_' . Maca_Downlist_Post_Types::FILE_POST_TYPE . '_posts_columns', array( $this, 'file_columns' ) );
		add_action( 'manage_' . Maca_Downlist_Post_Types::FILE_POST_TYPE . '_posts_custom_column', array( $this, 'file_column_content' ), 10, 2 );
		add_filter( 'parent_file', array( $this, 'highlight_taxonomy_menu' ) );
		add_filter( 'manage_edit-' . Maca_Downlist_Post_Types::LIST_TAXONOMY . '_columns', array( $this, 'list_taxonomy_columns' ) );
		add_filter( 'manage_' . Maca_Downlist_Post_Types::LIST_TAXONOMY . '_custom_column', array( $this, 'list_taxonomy_column_content' ), 10, 3 );
		add_action( 'post_submitbox_misc_actions', array( $this, 'render_shortcode_hint' ) );
		add_action( 'in_admin_footer', array( $this, 'render_admin_footer' ) );
		add_action( 'admin_init', array( $this, 'handle_lists_page_actions' ) );
		add_action( 'load-edit-tags.php', array( $this, 'redirect_sf_list_overview_to_lists_page' ) );
	}

	/**
	 * Whether the current screen belongs to maca DownList.
	 *
	 * @return bool
	 */
	private function is_Maca_Downlist_admin_screen() {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen ) {
			return false;
		}

		$file_pt = Maca_Downlist_Post_Types::FILE_POST_TYPE;
		$list_tx = Maca_Downlist_Post_Types::LIST_TAXONOMY;

		return in_array(
			$screen->id,
			array(
				'edit-' . $file_pt,
				$file_pt,
				'edit-' . $list_tx,
				'maca-downlist_page_maca-downlist-guide',
				'maca-downlist_page_maca-downlist-settings',
				'maca-downlist_page_maca-downlist-lists',
				'toplevel_page_maca-downlist',
			),
			true
		) || false !== strpos( $screen->id, 'maca-downlist' );
	}

	/**
	 * Powered-by line on maca DownList admin screens.
	 */
	public function render_admin_footer() {
		if ( ! $this->is_Maca_Downlist_admin_screen() ) {
			return;
		}

		// Avoid any output during list form POST (redirect must happen first).
		if ( isset( $_POST['action'] ) && in_array( sanitize_key( wp_unslash( $_POST['action'] ) ), array( 'add-tag', 'editedtag' ), true ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			return;
		}

		echo wp_kses_post( Maca_Downlist_Credit::get_html( 'admin' ) );
	}

	/**
	 * Enqueue admin scripts and styles.
	 *
	 * @param string $hook Current admin page hook.
	 */
	public function enqueue_assets( $hook ) {
		$screen = get_current_screen();
		if ( ! $screen ) {
			return;
		}

		$file_pt      = Maca_Downlist_Post_Types::FILE_POST_TYPE;
		$list_tx      = Maca_Downlist_Post_Types::LIST_TAXONOMY;
		$is_sf_screen = in_array(
			$screen->id,
			array(
				'edit-' . $file_pt,
				$file_pt,
				'edit-' . $list_tx,
				'maca-downlist_page_maca-downlist-guide',
				'maca-downlist_page_maca-downlist-settings',
				'maca-downlist_page_maca-downlist-lists',
			),
			true
		) || 'maca-downlist_page_maca-downlist-lists' === $hook;

		if ( ! $is_sf_screen ) {
			return;
		}

		wp_enqueue_media();
		$admin_style_deps = array();
		$admin_css_path = MACA_DOWNLIST_PLUGIN_DIR . 'admin/css/admin.css';
		$admin_js_path  = MACA_DOWNLIST_PLUGIN_DIR . 'admin/js/admin.js';
		$admin_ver      = MACA_DOWNLIST_VERSION . '.' . ( file_exists( $admin_js_path ) ? (string) filemtime( $admin_js_path ) : '0' );

		wp_enqueue_style(
			'maca-downlist-admin',
			MACA_DOWNLIST_PLUGIN_URL . 'admin/css/admin.css',
			$admin_style_deps,
			$admin_ver
		);
		$admin_deps = array( 'jquery' );

		wp_enqueue_script(
			'maca-downlist-admin',
			MACA_DOWNLIST_PLUGIN_URL . 'admin/js/admin.js',
			$admin_deps,
			$admin_ver,
			true
		);
		$admin_l10n = array(
			'selectThumbnail' => __( 'Select thumbnail image', 'maca-downlist' ),
			'selectFile'      => __( 'Select download file', 'maca-downlist' ),
			'previewFile'     => __( 'Preview current file', 'maca-downlist' ),
			'filenameLabel'   => __( 'Filename', 'maca-downlist' ),
			'useImage'        => __( 'Use this image', 'maca-downlist' ),
			'useFile'         => __( 'Use this file', 'maca-downlist' ),
			'replaceFile'     => __( 'Replace file', 'maca-downlist' ),
			'selectFileBtn'   => __( 'Select file', 'maca-downlist' ),
			'thumbId'         => 0,
			'downloadId'      => 0,
		);

		if ( Maca_Downlist_Post_Types::FILE_POST_TYPE === $screen->id ) {
			global $post;
			if ( $post && Maca_Downlist_Post_Types::FILE_POST_TYPE === $post->post_type ) {
				$thumb_id = (int) get_post_meta( $post->ID, Maca_Downlist_Meta::META_THUMB_ID, true );
				if ( ! $thumb_id && has_post_thumbnail( $post ) ) {
					$thumb_id = (int) get_post_thumbnail_id( $post );
				}
				$admin_l10n['thumbId']     = $thumb_id;
				$admin_l10n['downloadId']  = (int) get_post_meta( $post->ID, Maca_Downlist_Meta::META_DOWNLOAD_ID, true );
			}
		}

		wp_localize_script( 'maca-downlist-admin', 'macaDownlistAdmin', $admin_l10n );
	}

	/**
	 * Register top-level maca DownList menu (manage_options).
	 */
	public function register_main_menu() {
		add_menu_page(
			__( 'maca DownList', 'maca-downlist' ),
			__( 'maca DownList', 'maca-downlist' ),
			'manage_options',
			self::MENU_SLUG,
			array( $this, 'redirect_to_files' ),
			'dashicons-download',
			26
		);
	}

	/**
	 * Redirect menu landing to file list.
	 */
	public function redirect_to_files() {
		wp_safe_redirect( admin_url( 'edit.php?post_type=' . Maca_Downlist_Post_Types::FILE_POST_TYPE ) );
		exit;
	}

	/**
	 * Explicit Lists submenu (taxonomy screen).
	 */
	public function add_lists_submenu() {
		add_submenu_page(
			self::MENU_SLUG,
			__( 'Lists', 'maca-downlist' ),
			__( 'Lists', 'maca-downlist' ),
			'manage_options',
			'maca-downlist-lists',
			array( $this, 'render_lists_page' )
		);

		// Remove duplicate taxonomy submenu if WordPress added one with a different slug.
		remove_submenu_page(
			self::MENU_SLUG,
			'edit-tags.php?taxonomy=' . Maca_Downlist_Post_Types::LIST_TAXONOMY . '&post_type=' . Maca_Downlist_Post_Types::FILE_POST_TYPE
		);
	}

	/**
	 * maca DownList → Lists (custom admin page; avoids edit-tags.php add-list POST on some hosts).
	 */
	public function render_lists_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$lists = get_terms(
			array(
				'taxonomy'   => Maca_Downlist_Post_Types::LIST_TAXONOMY,
				'hide_empty' => false,
			)
		);

		if ( is_wp_error( $lists ) ) {
			$lists = array();
		}

		$page_url      = Maca_Downlist_Lists::get_lists_admin_url();
		$sf_list_error = '';
		$error_query   = filter_input( INPUT_GET, 'maca_downlist_error', FILTER_SANITIZE_FULL_SPECIAL_CHARS );
		if ( is_string( $error_query ) && '' !== $error_query ) {
			$sf_list_error = sanitize_text_field( rawurldecode( $error_query ) );
		}

		include MACA_DOWNLIST_PLUGIN_DIR . 'admin/views/page-lists.php';
	}

	/**
	 * Process add-list form from the maca DownList Lists page.
	 */
	public function handle_lists_page_actions() {
		if ( empty( $_POST['maca_downlist_list_action'] ) || 'add' !== sanitize_key( wp_unslash( $_POST['maca_downlist_list_action'] ) ) ) {
			return;
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		check_admin_referer( 'maca_downlist_add_list', 'maca_downlist_list_nonce' );

		$name = isset( $_POST['maca_downlist_list_name'] ) ? sanitize_text_field( wp_unslash( $_POST['maca_downlist_list_name'] ) ) : '';
		$args = array();

		if ( isset( $_POST['maca_downlist_list_description'] ) ) {
			$args['description'] = sanitize_textarea_field( wp_unslash( $_POST['maca_downlist_list_description'] ) );
		}

		$list_slug = '';
		if ( isset( $_POST['maca_downlist_list_slug'] ) ) {
			$list_slug = sanitize_title( wp_unslash( $_POST['maca_downlist_list_slug'] ) );
		}
		if ( '' !== $list_slug ) {
			$args['slug'] = $list_slug;
		}

		$result   = Maca_Downlist_Lists::create_list( $name, $args );
		$page_url = Maca_Downlist_Lists::get_lists_admin_url();

		Maca_Downlist_Lists::discard_list_add_output_buffer();

		if ( ! is_wp_error( $result ) && ! empty( $result['term_id'] ) ) {
			$term_id = (int) $result['term_id'];
			if ( isset( $_POST['sf_list_heading'] ) ) {
				update_term_meta( $term_id, Maca_Downlist_List_Meta::META_HEADING, sanitize_text_field( wp_unslash( $_POST['sf_list_heading'] ) ) );
			}
			if ( isset( $_POST['sf_list_intro'] ) ) {
				update_term_meta( $term_id, Maca_Downlist_List_Meta::META_INTRO, sanitize_textarea_field( wp_unslash( $_POST['sf_list_intro'] ) ) );
			}
		}

		if ( is_wp_error( $result ) ) {
			wp_safe_redirect(
				add_query_arg(
					'maca_downlist_error',
					rawurlencode( $result->get_error_message() ),
					$page_url
				)
			);
			exit;
		}

		wp_safe_redirect( add_query_arg( 'maca_downlist_list_created', '1', $page_url ) );
		exit;
	}

	/**
	 * Send users away from the core taxonomy list screen (keep single-list edit on edit-tags.php).
	 */
	public function redirect_sf_list_overview_to_lists_page() {
		$taxonomy = isset( $_REQUEST['taxonomy'] ) ? sanitize_key( wp_unslash( $_REQUEST['taxonomy'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only redirect guard.
		if ( Maca_Downlist_Post_Types::LIST_TAXONOMY !== $taxonomy ) {
			return;
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Redirect guard; read-only GET.
		if ( isset( $_GET['tag_ID'] ) && (int) $_GET['tag_ID'] > 0 ) {
			return;
		}

		if ( isset( $_SERVER['REQUEST_METHOD'] ) && 'POST' === $_SERVER['REQUEST_METHOD'] ) {
			return;
		}

		wp_safe_redirect( Maca_Downlist_Lists::get_lists_admin_url() );
		exit;
	}

	/**
	 * URL to edit one list (core term screen).
	 *
	 * @param int $term_id Term ID.
	 * @return string
	 */
	public static function get_list_edit_url( $term_id ) {
		return admin_url(
			'edit-tags.php?taxonomy=' . rawurlencode( Maca_Downlist_Post_Types::LIST_TAXONOMY )
			. '&tag_ID=' . (int) $term_id
			. '&post_type=' . rawurlencode( Maca_Downlist_Post_Types::FILE_POST_TYPE )
		);
	}

	/**
	 * Highlight Lists submenu when editing lists.
	 *
	 * @param string $submenu_file Submenu file.
	 * @param string $parent_file  Parent file.
	 * @return string
	 */
	public function highlight_lists_submenu( $submenu_file, $parent_file ) {
		global $current_screen;
		$list_tx = Maca_Downlist_Post_Types::LIST_TAXONOMY;
		if ( self::MENU_SLUG === $parent_file && $current_screen && in_array( $current_screen->id, array( 'edit-' . $list_tx, $list_tx, 'maca-downlist_page_maca-downlist-lists' ), true ) ) {
			return 'maca-downlist-lists';
		}
		return $submenu_file;
	}

	/**
	 * Remove auto-generated duplicate of the top-level menu item.
	 */
	public function cleanup_duplicate_submenu() {
		remove_submenu_page( self::MENU_SLUG, self::MENU_SLUG );
	}

	/**
	 * Add guide and settings submenus.
	 */
	public function add_submenu_pages() {
		add_submenu_page(
			self::MENU_SLUG,
			__( 'User Guide', 'maca-downlist' ),
			__( 'Guide', 'maca-downlist' ),
			'manage_options',
			'maca-downlist-guide',
			array( $this, 'render_guide_page' )
		);

		add_submenu_page(
			self::MENU_SLUG,
			__( 'Settings', 'maca-downlist' ),
			__( 'Settings', 'maca-downlist' ),
			'manage_options',
			'maca-downlist-settings',
			array( $this, 'render_settings_page' )
		);
	}

	/**
	 * Render guide page.
	 */
	public function render_guide_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		include MACA_DOWNLIST_PLUGIN_DIR . 'admin/views/page-guide.php';
	}

	/**
	 * Render settings page.
	 */
	public function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		if ( isset( $_POST['maca_downlist_settings_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['maca_downlist_settings_nonce'] ) ), 'maca_downlist_save_settings' ) ) {
			$layout = isset( $_POST['maca_downlist_default_layout'] ) ? sanitize_key( wp_unslash( $_POST['maca_downlist_default_layout'] ) ) : 'grid';
			if ( ! in_array( $layout, array( 'grid', 'list' ), true ) ) {
				$layout = 'grid';
			}
			update_option( 'maca_downlist_default_layout', $layout );

			$show_credit = isset( $_POST['maca_downlist_show_frontend_credit'] ) ? '1' : '0';
			update_option( Maca_Downlist_Credit::OPTION_FRONTEND_CREDIT, $show_credit );

			echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Settings saved.', 'maca-downlist' ) . '</p></div>';
		}

		$default_layout       = get_option( 'maca_downlist_default_layout', 'grid' );
		$show_frontend_credit = '1' === get_option( Maca_Downlist_Credit::OPTION_FRONTEND_CREDIT, '0' );
		include MACA_DOWNLIST_PLUGIN_DIR . 'admin/views/page-settings.php';
	}

	/**
	 * Custom columns for file list table.
	 *
	 * @param array $columns Existing columns.
	 * @return array
	 */
	public function file_columns( $columns ) {
		$new = array();
		foreach ( $columns as $key => $label ) {
			$new[ $key ] = $label;
			if ( 'title' === $key ) {
				$new['sf_thumbnail'] = __( 'Thumbnail', 'maca-downlist' );
				$new['sf_download']  = __( 'Filename', 'maca-downlist' );
				$new['sf_lists']     = __( 'Lists', 'maca-downlist' );
				$new['sf_info']      = __( 'Info link', 'maca-downlist' );
			}
		}
		return $new;
	}

	/**
	 * Column content for file list.
	 *
	 * @param string $column  Column key.
	 * @param int    $post_id Post ID.
	 */
	public function file_column_content( $column, $post_id ) {
		switch ( $column ) {
			case 'sf_thumbnail':
				$thumb_id = (int) get_post_meta( $post_id, Maca_Downlist_Meta::META_THUMB_ID, true );
				if ( ! $thumb_id && has_post_thumbnail( $post_id ) ) {
					$thumb_id = (int) get_post_thumbnail_id( $post_id );
				}
				if ( $thumb_id ) {
					echo wp_kses_post( wp_get_attachment_image( $thumb_id, array( 50, 50 ) ) );
				} else {
					echo '—';
				}
				break;
			case 'sf_download':
				$download_id = (int) get_post_meta( $post_id, Maca_Downlist_Meta::META_DOWNLOAD_ID, true );
				if ( $download_id ) {
					$file_path = get_attached_file( $download_id );
					$name      = $file_path ? wp_basename( $file_path ) : get_the_title( $download_id );
					$url       = wp_get_attachment_url( $download_id );
					if ( $name && $url ) {
						echo '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener" title="' . esc_attr__( 'Preview file', 'maca-downlist' ) . '">' . esc_html( $name ) . '</a>';
					} elseif ( $name ) {
						echo esc_html( $name );
					} else {
						echo '—';
					}
				} else {
					echo '—';
				}
				break;
			case 'sf_lists':
				$terms = get_the_terms( $post_id, Maca_Downlist_Post_Types::LIST_TAXONOMY );
				if ( empty( $terms ) || is_wp_error( $terms ) ) {
					echo '<span style="color:#b32d2e;">' . esc_html__( 'None', 'maca-downlist' ) . '</span>';
					break;
				}
				$parts = array();
				foreach ( $terms as $term ) {
					$parts[] = '<code>' . esc_html( $term->slug ) . '</code>';
				}
				echo wp_kses_post( implode( ', ', $parts ) );
				break;
			case 'sf_info':
				$info_url = get_post_meta( $post_id, Maca_Downlist_Meta::META_INFO_URL, true );
				echo $info_url ? '<a href="' . esc_url( $info_url ) . '" target="_blank" rel="noopener">' . esc_html__( 'View', 'maca-downlist' ) . '</a>' : '—';
				break;
		}
	}

	/**
	 * Shortcode column on Lists screen.
	 *
	 * @param array $columns Columns.
	 * @return array
	 */
	public function list_taxonomy_columns( $columns ) {
		$columns['sf_shortcode'] = __( 'Shortcode', 'maca-downlist' );
		return $columns;
	}

	/**
	 * Shortcode snippet per list.
	 *
	 * @param string $content     Column output.
	 * @param string $column_name Column key.
	 * @param int    $term_id     Term ID.
	 * @return string
	 */
	public function list_taxonomy_column_content( $content, $column_name, $term_id ) {
		if ( 'sf_downloads' === $column_name ) {
			return esc_html( number_format_i18n( self::get_list_download_total( $term_id ) ) );
		}

		if ( 'sf_shortcode' !== $column_name ) {
			return $content;
		}
		$term = get_term( $term_id, Maca_Downlist_Post_Types::LIST_TAXONOMY );
		if ( ! $term || is_wp_error( $term ) ) {
			return $content;
		}
		return esc_html( Maca_Downlist_Shortcode::build_shortcode( $term->slug ) );
	}

	/**
	 * Total tracked downloads for all files in a list.
	 *
	 * @param int $term_id List term ID.
	 * @return int
	 */
	public static function get_list_download_total( $term_id ) {
		$posts = get_posts(
			array(
				'post_type'      => Maca_Downlist_Post_Types::FILE_POST_TYPE,
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Small scoped query per list in admin.
				'tax_query'      => array(
					array(
						'taxonomy' => Maca_Downlist_Post_Types::LIST_TAXONOMY,
						'field'    => 'term_id',
						'terms'    => $term_id,
					),
				),
			)
		);

		$total = 0;
		foreach ( $posts as $post_id ) {
			$total += Maca_Downlist_Downloads::get_count( $post_id );
		}
		return $total;
	}

	/**
	 * Show shortcode hints when editing a file.
	 */
	public function render_shortcode_hint() {
		global $post;
		if ( ! $post || Maca_Downlist_Post_Types::FILE_POST_TYPE !== $post->post_type ) {
			return;
		}
		$terms = get_the_terms( $post, Maca_Downlist_Post_Types::LIST_TAXONOMY );
		if ( empty( $terms ) || is_wp_error( $terms ) ) {
			return;
		}
		echo '<div class="misc-pub-section sf-shortcode-hint">';
		echo '<strong>' . esc_html__( 'Show on site:', 'maca-downlist' ) . '</strong><br />';
		foreach ( $terms as $term ) {
			echo '<code style="display:block;margin-top:4px;">[maca_downlist list="' . esc_attr( $term->slug ) . '"]</code>';
		}
		echo '</div>';
	}

	/**
	 * Keep maca DownList menu highlighted when editing lists taxonomy.
	 *
	 * @param string $parent_file Parent menu file.
	 * @return string
	 */
	public function highlight_taxonomy_menu( $parent_file ) {
		global $current_screen;
		if ( $current_screen && 'edit-' . Maca_Downlist_Post_Types::LIST_TAXONOMY === $current_screen->id ) {
			$parent_file = self::MENU_SLUG;
		}
		return $parent_file;
	}
}
