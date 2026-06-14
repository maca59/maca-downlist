<?php
/**
 * List taxonomy helpers (WordPress.org build — no list limits).
 *
 * @package Maca_Downlist
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class Maca_Downlist_Lists
 */
class Maca_Downlist_Lists {

	/**
	 * @var bool
	 */
	private static $handling_list_add = false;

	/**
	 * Initialize hooks.
	 */
	public static function init() {
		add_action( 'plugins_loaded', array( __CLASS__, 'maybe_buffer_list_add_output' ), -1 );
		add_action( 'admin_init', array( __CLASS__, 'handle_list_add_tag_post' ), 0 );
		add_action( 'load-edit-tags.php', array( __CLASS__, 'handle_list_add_tag_post' ), 0 );
		add_filter( 'wp_insert_term_args', array( __CLASS__, 'sanitize_list_insert_args' ), 10, 3 );
		add_filter( 'redirect_term_location', array( __CLASS__, 'flush_output_buffer_before_term_redirect' ), 0, 2 );
		add_action( 'admin_notices', array( __CLASS__, 'admin_notices' ) );
		add_action( 'admin_notices', array( __CLASS__, 'maybe_render_site_health_notice' ), 5 );
	}

	/**
	 * @return string
	 */
	public static function get_pro_info_url() {
		return defined( 'MACA_DOWNLIST_PRO_INFO_URL' ) ? MACA_DOWNLIST_PRO_INFO_URL : 'https://maca.se/maca-downlist/';
	}

	public static function maybe_buffer_list_add_output() {
		if ( ! defined( 'WP_ADMIN' ) || ! WP_ADMIN || ! self::is_list_add_tag_request() || ob_get_level() > 0 ) {
			return;
		}
		ob_start();
		self::log_list_add( 'output buffer started' );
	}

	public static function discard_list_add_output_buffer() {
		while ( ob_get_level() > 0 ) {
			ob_end_clean();
		}
	}

	private static function is_list_add_tag_request() {
		$request_method = isset( $_SERVER['REQUEST_METHOD'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) : '';
		if ( ! is_admin() || wp_doing_ajax() || 'POST' !== $request_method ) {
			return false;
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Missing
		if ( empty( $_POST['action'] ) || 'add-tag' !== sanitize_key( wp_unslash( $_POST['action'] ) ) ) {
			return false;
		}
		$taxonomy = isset( $_REQUEST['taxonomy'] ) ? sanitize_key( wp_unslash( $_REQUEST['taxonomy'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.NonceVerification.Missing -- WordPress core add-tag request.
		return Maca_Downlist_Post_Types::LIST_TAXONOMY === $taxonomy;
	}

	public static function handle_list_add_tag_post() {
		static $ran = false;
		if ( $ran || ! self::is_list_add_tag_request() ) {
			return;
		}
		$ran = true;
		self::log_list_add( 'handler start' );
		self::register_list_add_shutdown_logger();

		$taxonomy = Maca_Downlist_Post_Types::LIST_TAXONOMY;
		if ( ! taxonomy_exists( $taxonomy ) ) {
			$missing_tax_message = __( 'maca DownList List taxonomy is not registered. Try deactivating and reactivating maca DownList.', 'maca-downlist' );
			self::finish_list_add_redirect( add_query_arg( 'maca_downlist_error', rawurlencode( $missing_tax_message ), self::get_lists_admin_url() ), $missing_tax_message, true );
		}

		$tax_object = get_taxonomy( $taxonomy );
		if ( ! $tax_object || ! current_user_can( $tax_object->cap->edit_terms ) ) {
			return;
		}

		check_admin_referer( 'add-tag', '_wpnonce_add-tag' );
		self::$handling_list_add = true;
		$name   = isset( $_POST['tag-name'] ) ? sanitize_text_field( wp_unslash( $_POST['tag-name'] ) ) : '';
		$result = self::create_list( $name, self::get_list_insert_args_from_post() );

		if ( is_wp_error( $result ) ) {
			self::finish_list_add_redirect(
				add_query_arg(
					array(
						'error'               => 'true',
						'message'             => '4',
						'maca_downlist_error' => rawurlencode( $result->get_error_message() ),
					),
					self::get_lists_admin_url()
				),
				$result->get_error_message(),
				true
			);
		}

		self::finish_list_add_redirect(
			add_query_arg( 'maca_downlist_list_created', '1', self::get_lists_admin_url() ),
			__( 'List created.', 'maca-downlist' ),
			false
		);
	}

	private static function get_list_insert_args_from_post() {
		$args = array();
		// phpcs:disable WordPress.Security.NonceVerification.Missing
		if ( isset( $_POST['description'] ) ) {
			$args['description'] = sanitize_textarea_field( wp_unslash( $_POST['description'] ) );
		}
		if ( isset( $_POST['parent'] ) ) {
			$args['parent'] = absint( $_POST['parent'] );
		}
		if ( isset( $_POST['slug'] ) ) {
			$slug = sanitize_title( wp_unslash( $_POST['slug'] ) );
			if ( '' !== $slug ) {
				$args['slug'] = $slug;
			}
		}
		// phpcs:enable WordPress.Security.NonceVerification.Missing
		return $args;
	}

	public static function get_lists_admin_url() {
		return admin_url( 'admin.php?page=maca-downlist-lists' );
	}

	public static function create_list( $name, $args = array() ) {
		$taxonomy = Maca_Downlist_Post_Types::LIST_TAXONOMY;
		$name     = sanitize_text_field( (string) $name );
		if ( '' === $name ) {
			return new WP_Error( 'maca_downlist_list_empty', __( 'Please enter a list name.', 'maca-downlist' ) );
		}
		if ( ! taxonomy_exists( $taxonomy ) ) {
			return new WP_Error( 'maca_downlist_list_taxonomy', __( 'maca DownList List taxonomy is not registered. Try deactivating and reactivating maca DownList.', 'maca-downlist' ) );
		}
		self::$handling_list_add = true;
		$result                  = wp_insert_term( $name, $taxonomy, is_array( $args ) ? $args : array() );
		self::$handling_list_add = false;
		return $result;
	}

	private static function finish_list_add_redirect( $url, $message = '', $stash_error = false ) {
		if ( '' === $message ) {
			$message = __( 'Continue to lists', 'maca-downlist' );
		}
		if ( $stash_error ) {
			self::stash_list_add_error( $message );
		}
		self::discard_list_add_output_buffer();
		if ( ! headers_sent() ) {
			nocache_headers();
			wp_safe_redirect( $url );
			exit;
		}
		wp_die(
			wp_kses_post( sprintf( '<p>%s</p><p><a href="%s">%s</a></p>', esc_html( $message ), esc_url( $url ), esc_html__( 'Back to lists', 'maca-downlist' ) ) ),
			esc_html__( 'maca DownList', 'maca-downlist' ),
			array( 'response' => 200, 'back_link' => true )
		);
	}

	public static function flush_output_buffer_before_term_redirect( $location, $tax ) {
		if ( $tax instanceof WP_Taxonomy && Maca_Downlist_Post_Types::LIST_TAXONOMY === $tax->name ) {
			self::discard_list_add_output_buffer();
		}
		return $location;
	}

	public static function sanitize_list_insert_args( $args, $taxonomy, $defaults ) {
		unset( $defaults );
		if ( Maca_Downlist_Post_Types::LIST_TAXONOMY !== $taxonomy || ! is_array( $args ) ) {
			return $args;
		}
		$allowed = array( 'alias_of', 'description', 'parent', 'slug' );
		$clean   = array();
		foreach ( $allowed as $key ) {
			if ( array_key_exists( $key, $args ) ) {
				$clean[ $key ] = $args[ $key ];
			}
		}
		if ( isset( $clean['parent'] ) ) {
			$clean['parent'] = absint( $clean['parent'] );
		}
		if ( isset( $clean['description'] ) ) {
			$clean['description'] = sanitize_textarea_field( (string) $clean['description'] );
		}
		if ( isset( $clean['slug'] ) ) {
			$clean['slug'] = sanitize_title( (string) $clean['slug'] );
		}
		return $clean;
	}

	public static function get_list_count() {
		global $wpdb;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		return max( 0, (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->term_taxonomy} WHERE taxonomy = %s", Maca_Downlist_Post_Types::LIST_TAXONOMY ) ) );
	}

	public static function get_list_add_log_path() {
		$upload = wp_upload_dir();
		if ( ! empty( $upload['error'] ) ) {
			return '';
		}
		$dir = trailingslashit( $upload['basedir'] ) . 'maca-downlist';
		if ( ! wp_mkdir_p( $dir ) ) {
			return '';
		}
		return trailingslashit( $dir ) . 'list-add.log';
	}

	private static function should_log_list_add() {
		return ( defined( 'WP_DEBUG' ) && WP_DEBUG ) || ( defined( 'MACA_DOWNLIST_DEBUG_LIST_ADD' ) && MACA_DOWNLIST_DEBUG_LIST_ADD );
	}

	public static function log_list_add( $message ) {
		if ( ! self::should_log_list_add() ) {
			return;
		}
		$log_file = self::get_list_add_log_path();
		if ( '' !== $log_file && wp_is_writable( dirname( $log_file ) ) ) {
			// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
			file_put_contents( $log_file, gmdate( 'c' ) . ' ' . $message . "\n", FILE_APPEND | LOCK_EX );
		}
	}

	private static function register_list_add_shutdown_logger() {
		if ( ! self::should_log_list_add() ) {
			return;
		}
		register_shutdown_function(
			static function () {
				$error = error_get_last();
				if ( ! $error || ! in_array( $error['type'], array( E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR ), true ) ) {
					return;
				}
				$message = $error['message'] . ' in ' . $error['file'] . ':' . $error['line'];
				Maca_Downlist_Lists::stash_list_add_error( $message );
				Maca_Downlist_Lists::log_list_add( 'FATAL ' . $message );
			}
		);
	}

	private static function list_add_error_transient_key( $user_id ) {
		return 'maca_downlist_list_add_err_' . (int) $user_id;
	}

	private static function stash_list_add_error( $message ) {
		$user_id = get_current_user_id();
		if ( $user_id && '' !== $message ) {
			set_transient( self::list_add_error_transient_key( $user_id ), $message, MINUTE_IN_SECONDS );
		}
	}

	public static function admin_notices() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		if ( isset( $_POST['action'] ) && in_array( sanitize_key( wp_unslash( $_POST['action'] ) ), array( 'add-tag', 'editedtag' ), true ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			return;
		}
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen || 'maca-downlist_page_maca-downlist-lists' !== $screen->id ) {
			return;
		}
		$user_id = get_current_user_id();
		if ( $user_id ) {
			$stored_error = get_transient( self::list_add_error_transient_key( $user_id ) );
			if ( $stored_error ) {
				delete_transient( self::list_add_error_transient_key( $user_id ) );
				echo '<div class="notice notice-error is-dismissible"><p>' . esc_html( $stored_error ) . '</p></div>';
			}
		}
		$error_query = filter_input( INPUT_GET, 'maca_downlist_error', FILTER_SANITIZE_FULL_SPECIAL_CHARS );
		if ( is_string( $error_query ) && '' !== $error_query ) {
			echo '<div class="notice notice-error is-dismissible"><p>' . esc_html( rawurldecode( $error_query ) ) . '</p></div>';
		}
	}

	public static function maybe_render_site_health_notice() {
		if ( ! current_user_can( 'manage_options' ) || empty( $_GET['maca_downlist_health'] ) || '1' !== sanitize_key( wp_unslash( $_GET['maca_downlist_health'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen || 'maca-downlist_page_maca-downlist-lists' !== $screen->id ) {
			return;
		}
		echo '<div class="notice notice-info"><p><strong>' . esc_html__( 'maca DownList site check', 'maca-downlist' ) . '</strong></p><ul>';
		echo '<li><code>' . esc_html( 'version ' . MACA_DOWNLIST_VERSION ) . '</code></li>';
		echo '<li><code>' . esc_html( 'lists: ' . self::get_list_count() ) . '</code></li>';
		echo '</ul></div>';
	}
}
