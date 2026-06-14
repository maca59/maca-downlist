<?php
/**
 * File meta box view (WordPress.org build).
 *
 * @package Maca_Downlist
 * @var int    $maca_downlist_download_id
 * @var int    $maca_downlist_thumb_id
 * @var string $maca_downlist_info_url
 * @var int    $maca_downlist_sort_order
 * @var string $maca_downlist_download_filename
 * @var string $maca_downlist_download_preview_url
 * @var WP_Post $post
 */

defined( 'ABSPATH' ) || exit;

$maca_downlist_thumb_url = $maca_downlist_thumb_id ? wp_get_attachment_image_url( $maca_downlist_thumb_id, 'medium' ) : '';
$maca_downlist_has_file  = (bool) $maca_downlist_download_id;
$maca_downlist_max_bytes = wp_max_upload_size();
?>
<div class="sf-meta-box maca-downlist-meta-box">
	<p class="description">
		<?php esc_html_e( 'Use the post title as the file headline and the editor for the descriptive text shown on the front end.', 'maca-downlist' ); ?>
	</p>

	<div class="sf-field sf-field-thumbnail">
		<label><strong><?php esc_html_e( 'Thumbnail image', 'maca-downlist' ); ?></strong></label>
		<div class="sf-media-preview" id="maca-downlist-thumb-preview">
			<?php if ( $maca_downlist_thumb_url ) : ?>
				<img src="<?php echo esc_url( $maca_downlist_thumb_url ); ?>" alt="" />
			<?php endif; ?>
		</div>
		<input type="hidden" name="maca_downlist_thumbnail_id" id="maca_downlist_thumbnail_id" value="<?php echo esc_attr( $maca_downlist_thumb_id ); ?>" />
		<p>
			<button type="button" class="button maca-downlist-select-media" data-target="thumb"><?php esc_html_e( 'Select thumbnail', 'maca-downlist' ); ?></button>
			<button type="button" class="button maca-downlist-remove-media" data-target="thumb" <?php echo $maca_downlist_thumb_id ? '' : 'style="display:none"'; ?>><?php esc_html_e( 'Remove', 'maca-downlist' ); ?></button>
		</p>
	</div>

	<div class="sf-field sf-field-download">
		<label><strong><?php esc_html_e( 'Download file', 'maca-downlist' ); ?></strong></label>
		<?php if ( $maca_downlist_has_file ) : ?>
			<p class="description">
				<?php esc_html_e( 'To publish an updated file: keep this post and click Replace file.', 'maca-downlist' ); ?>
			</p>
		<?php endif; ?>
		<p class="description">
			<?php
			printf(
				/* translators: %s: maximum upload size */
				esc_html__( 'Maximum upload size for this file: %s', 'maca-downlist' ),
				esc_html( size_format( $maca_downlist_max_bytes ) )
			);
			?>
		</p>
		<div class="sf-media-preview" id="maca-downlist-download-preview">
			<?php if ( $maca_downlist_has_file && $maca_downlist_download_filename ) : ?>
				<p class="sf-file-name-row">
					<strong><?php esc_html_e( 'Filename', 'maca-downlist' ); ?>:</strong>
					<span class="sf-filename"><?php echo esc_html( $maca_downlist_download_filename ); ?></span>
				</p>
				<?php if ( $maca_downlist_download_preview_url ) : ?>
					<p class="sf-file-preview-row">
						<a href="<?php echo esc_url( $maca_downlist_download_preview_url ); ?>" class="sf-preview-link" target="_blank" rel="noopener"><?php esc_html_e( 'Preview current file', 'maca-downlist' ); ?></a>
					</p>
				<?php endif; ?>
			<?php endif; ?>
		</div>
		<input type="hidden" name="maca_downlist_download_attachment_id" id="maca_downlist_download_attachment_id" value="<?php echo esc_attr( $maca_downlist_download_id ); ?>" />
		<p>
			<button type="button" class="button button-primary maca-downlist-select-media" data-target="download" data-has-file="<?php echo $maca_downlist_has_file ? '1' : '0'; ?>">
				<?php echo $maca_downlist_has_file ? esc_html__( 'Replace file', 'maca-downlist' ) : esc_html__( 'Select file', 'maca-downlist' ); ?>
			</button>
			<button type="button" class="button maca-downlist-remove-media" data-target="download" <?php echo $maca_downlist_has_file ? '' : 'style="display:none"'; ?>><?php esc_html_e( 'Remove', 'maca-downlist' ); ?></button>
		</p>
	</div>

	<div class="sf-field">
		<label for="maca_downlist_info_url"><strong><?php esc_html_e( 'More information URL (optional)', 'maca-downlist' ); ?></strong></label>
		<input type="url" class="widefat" name="maca_downlist_info_url" id="maca_downlist_info_url" value="<?php echo esc_attr( $maca_downlist_info_url ); ?>" placeholder="https://example.com/file-details" />
	</div>

	<div class="sf-field">
		<label for="maca_downlist_sort_order"><strong><?php esc_html_e( 'Sort order', 'maca-downlist' ); ?></strong></label>
		<input type="number" class="small-text" name="maca_downlist_sort_order" id="maca_downlist_sort_order" value="<?php echo esc_attr( $maca_downlist_sort_order ); ?>" min="0" step="1" />
		<p class="description"><?php esc_html_e( 'Lower numbers appear first within a list.', 'maca-downlist' ); ?></p>
	</div>
</div>
