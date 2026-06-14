<?php
/**
 * File meta fields (WordPress.org build).
 *
 * @package Maca_Downlist
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class Maca_Downlist_Meta
 */
class Maca_Downlist_Meta {

	const META_DOWNLOAD_ID = '_maca_downlist_download_attachment_id';
	const META_INFO_URL    = '_maca_downlist_info_url';
	const META_THUMB_ID    = '_maca_downlist_thumbnail_id';
	const META_SORT_ORDER  = '_maca_downlist_sort_order';

	/**
	 * Initialize hooks.
	 */
	public function init() {
		add_action( 'add_meta_boxes', array( $this, 'add_meta_boxes' ) );
		add_action( 'save_post_' . Maca_Downlist_Post_Types::FILE_POST_TYPE, array( $this, 'save_meta' ), 10, 2 );
	}

	/**
	 * Register meta box.
	 */
	public function add_meta_boxes() {
		add_meta_box(
			'maca_downlist_file_details',
			__( 'File Details', 'maca-downlist' ),
			array( $this, 'render_meta_box' ),
			Maca_Downlist_Post_Types::FILE_POST_TYPE,
			'normal',
			'high'
		);
	}

	/**
	 * @param WP_Post $post Post object.
	 */
	public function render_meta_box( $post ) {
		wp_nonce_field( 'maca_downlist_save_file_meta', 'maca_downlist_file_meta_nonce' );

		$maca_downlist_download_id          = (int) get_post_meta( $post->ID, self::META_DOWNLOAD_ID, true );
		$maca_downlist_thumb_id             = (int) get_post_meta( $post->ID, self::META_THUMB_ID, true );
		$maca_downlist_info_url             = esc_url( get_post_meta( $post->ID, self::META_INFO_URL, true ) );
		$maca_downlist_sort_order           = (int) get_post_meta( $post->ID, self::META_SORT_ORDER, true );

		if ( ! $maca_downlist_thumb_id && has_post_thumbnail( $post ) ) {
			$maca_downlist_thumb_id = (int) get_post_thumbnail_id( $post );
		}

		$maca_downlist_download_filename    = '';
		$maca_downlist_download_preview_url = '';
		if ( $maca_downlist_download_id ) {
			$maca_downlist_file_path = get_attached_file( $maca_downlist_download_id );
			$maca_downlist_download_filename    = $maca_downlist_file_path ? wp_basename( $maca_downlist_file_path ) : get_the_title( $maca_downlist_download_id );
			$maca_downlist_download_preview_url = wp_get_attachment_url( $maca_downlist_download_id );
		}

		include MACA_DOWNLIST_PLUGIN_DIR . 'admin/views/meta-box-file.php';
	}

	/**
	 * @param int     $post_id Post ID.
	 * @param WP_Post $post    Post object.
	 */
	public function save_meta( $post_id, $post ) {
		if ( ! isset( $_POST['maca_downlist_file_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['maca_downlist_file_meta_nonce'] ) ), 'maca_downlist_save_file_meta' ) ) {
			return;
		}

		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		if ( ! current_user_can( 'manage_options', $post_id ) ) {
			return;
		}

		$download_id = isset( $_POST['maca_downlist_download_attachment_id'] ) ? absint( $_POST['maca_downlist_download_attachment_id'] ) : 0;
		$thumb_id    = isset( $_POST['maca_downlist_thumbnail_id'] ) ? absint( $_POST['maca_downlist_thumbnail_id'] ) : 0;
		$info_url    = isset( $_POST['maca_downlist_info_url'] ) ? esc_url_raw( wp_unslash( $_POST['maca_downlist_info_url'] ) ) : '';
		$sort_order  = isset( $_POST['maca_downlist_sort_order'] ) ? absint( $_POST['maca_downlist_sort_order'] ) : 0;

		update_post_meta( $post_id, self::META_DOWNLOAD_ID, $download_id );
		update_post_meta( $post_id, self::META_THUMB_ID, $thumb_id );
		update_post_meta( $post_id, self::META_INFO_URL, $info_url );
		update_post_meta( $post_id, self::META_SORT_ORDER, $sort_order );

		if ( $thumb_id ) {
			set_post_thumbnail( $post_id, $thumb_id );
		} else {
			delete_post_thumbnail( $post_id );
		}
	}

	/**
	 * @param int|WP_Post $post Post ID or object.
	 * @return array|null
	 */
	public static function get_file_data( $post ) {
		$post = get_post( $post );
		if ( ! $post || Maca_Downlist_Post_Types::FILE_POST_TYPE !== $post->post_type || 'publish' !== $post->post_status ) {
			return null;
		}

		$thumb_id    = (int) get_post_meta( $post->ID, self::META_THUMB_ID, true );
		$download_id = (int) get_post_meta( $post->ID, self::META_DOWNLOAD_ID, true );
		$info_url    = get_post_meta( $post->ID, self::META_INFO_URL, true );

		if ( ! $thumb_id && has_post_thumbnail( $post ) ) {
			$thumb_id = (int) get_post_thumbnail_id( $post );
		}

		$is_pdf       = $download_id ? Maca_Downlist_Downloads::is_pdf_file( $post->ID ) : false;
		$download_url = $download_id ? Maca_Downlist_Downloads::get_tracked_url( $post->ID, $is_pdf ? 'download' : 'redirect' ) : '';
		$view_url     = $is_pdf ? Maca_Downlist_Downloads::get_view_url( $post->ID ) : '';
		$thumb_url    = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'medium' ) : '';
		$file_type    = $download_id ? Maca_Downlist_File_Type::get_info( $download_id ) : null;
		$file_path    = $download_id ? get_attached_file( $download_id ) : '';

		return array(
			'id'               => $post->ID,
			'title'            => get_the_title( $post ),
			'description'      => apply_filters( 'the_content', $post->post_content ), // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
			'excerpt'          => has_excerpt( $post ) ? get_the_excerpt( $post ) : '',
			'thumbnail'        => $thumb_url,
			'is_pdf'           => $is_pdf,
			'is_video'         => false,
			'stream_url'       => '',
			'video_mime'       => '',
			'view_url'         => $view_url ? esc_url( $view_url ) : '',
			'download_url'     => $download_url ? esc_url( $download_url ) : '',
			'download_count'   => Maca_Downlist_Downloads::get_count( $post->ID ),
			'info_url'         => $info_url ? esc_url( $info_url ) : '',
			'sort_order'       => (int) get_post_meta( $post->ID, self::META_SORT_ORDER, true ),
			'version'          => '',
			'filename'         => $file_path ? wp_basename( $file_path ) : '',
			'file_type'        => $file_type,
			'comments_enabled' => false,
			'comments_count'   => 0,
		);
	}
}
