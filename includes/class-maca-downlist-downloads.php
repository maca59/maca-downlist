<?php
/**
 * Track file downloads (WordPress.org build — Media Library files).
 *
 * @package Maca_Downlist
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class Maca_Downlist_Downloads
 */
class Maca_Downlist_Downloads {

	const META_COUNT = '_maca_downlist_download_count';

	/**
	 * Initialize hooks.
	 */
	public function init() {
		add_action( 'template_redirect', array( $this, 'maybe_handle_download' ) );
	}

	/**
	 * @param int $post_id File post ID.
	 * @return int
	 */
	public static function get_count( $post_id ) {
		return max( 0, (int) get_post_meta( $post_id, self::META_COUNT, true ) );
	}

	/**
	 * @param int $post_id File post ID.
	 * @return bool
	 */
	public static function is_pdf_file( $post_id ) {
		$download_id = (int) get_post_meta( $post_id, Maca_Downlist_Meta::META_DOWNLOAD_ID, true );
		if ( ! $download_id ) {
			return false;
		}

		$mime = get_post_mime_type( $download_id );
		if ( 'application/pdf' === $mime ) {
			return true;
		}

		$path = get_attached_file( $download_id );
		return $path && 'pdf' === strtolower( (string) pathinfo( $path, PATHINFO_EXTENSION ) );
	}

	/**
	 * @param int    $post_id File post ID.
	 * @param string $intent  view|download|redirect|auto.
	 * @return string
	 */
	public static function get_tracked_url( $post_id, $intent = 'auto' ) {
		$post_id = absint( $post_id );
		if ( ! $post_id ) {
			return '';
		}

		if ( 'auto' === $intent ) {
			$intent = self::is_pdf_file( $post_id ) ? 'download' : 'redirect';
		}

		$args = array(
			'maca_downlist_download' => $post_id,
			'maca_downlist_nonce'    => wp_create_nonce( 'maca_downlist_download_' . $post_id ),
		);

		if ( 'view' === $intent ) {
			$args['maca_downlist_view'] = '1';
		} elseif ( 'download' === $intent ) {
			$args['maca_downlist_force'] = '1';
		}

		return add_query_arg( $args, home_url( '/' ) );
	}

	/**
	 * @param int $post_id File post ID.
	 * @return string
	 */
	public static function get_view_url( $post_id ) {
		if ( ! self::is_pdf_file( $post_id ) ) {
			return '';
		}
		return self::get_tracked_url( $post_id, 'view' );
	}

	/**
	 * @param int $post_id File post ID.
	 * @return string
	 */
	public static function get_direct_file_url( $post_id ) {
		$download_id = (int) get_post_meta( $post_id, Maca_Downlist_Meta::META_DOWNLOAD_ID, true );
		if ( ! $download_id ) {
			return '';
		}
		$url = wp_get_attachment_url( $download_id );
		return $url ? esc_url_raw( $url ) : '';
	}

	/**
	 * @param int $post_id File post ID.
	 * @return int
	 */
	public static function get_attachment_id( $post_id ) {
		return (int) get_post_meta( $post_id, Maca_Downlist_Meta::META_DOWNLOAD_ID, true );
	}

	/**
	 * Handle tracked download / view requests.
	 */
	public function maybe_handle_download() {
		if ( empty( $_GET['maca_downlist_download'] ) ) {
			return;
		}

		$post_id = absint( wp_unslash( $_GET['maca_downlist_download'] ) );
		$nonce   = isset( $_GET['maca_downlist_nonce'] ) ? sanitize_text_field( wp_unslash( $_GET['maca_downlist_nonce'] ) ) : '';

		if ( ! $post_id || ! wp_verify_nonce( $nonce, 'maca_downlist_download_' . $post_id ) ) {
			wp_die( esc_html__( 'Invalid download link.', 'maca-downlist' ), 403 );
		}

		$post = get_post( $post_id );
		if ( ! $post || Maca_Downlist_Post_Types::FILE_POST_TYPE !== $post->post_type ) {
			wp_die( esc_html__( 'File not found.', 'maca-downlist' ), 404 );
		}

		$can_edit = is_user_logged_in() && current_user_can( 'edit_post', $post_id );
		if ( ! $can_edit && 'publish' !== $post->post_status ) {
			wp_die( esc_html__( 'File not found.', 'maca-downlist' ), 404 );
		}

		if ( ! $can_edit ) {
			$count = self::get_count( $post_id );
			update_post_meta( $post_id, self::META_COUNT, $count + 1 );
		}

		$file_url = self::get_direct_file_url( $post_id );
		if ( ! $file_url ) {
			wp_die( esc_html__( 'File not found.', 'maca-downlist' ), 404 );
		}

		wp_safe_redirect( $file_url );
		exit;
	}
}
