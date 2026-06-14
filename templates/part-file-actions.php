<?php
/**
 * File action buttons (download, view PDF, info).
 *
 * @package Maca_Downlist
 * @var array $maca_downlist_file File data from Maca_Downlist_Meta::get_file_data().
 */

defined( 'ABSPATH' ) || exit;

if ( ! empty( $maca_downlist_file['info_url'] ) ) : ?>
	<a class="sf-btn sf-btn-info" href="<?php echo esc_url( $maca_downlist_file['info_url'] ); ?>" target="_blank" rel="noopener noreferrer">
		<?php esc_html_e( 'More information', 'maca-downlist' ); ?>
	</a>
<?php endif; ?>

<?php if ( ! empty( $maca_downlist_file['is_pdf'] ) && ! empty( $maca_downlist_file['view_url'] ) ) : ?>
	<a class="sf-btn sf-btn-info sf-btn-view" href="<?php echo esc_url( $maca_downlist_file['view_url'] ); ?>" target="_blank" rel="noopener noreferrer">
		<?php esc_html_e( 'View', 'maca-downlist' ); ?>
	</a>
<?php endif; ?>

<?php if ( ! empty( $maca_downlist_file['download_url'] ) ) : ?>
	<a class="sf-btn sf-btn-download" href="<?php echo esc_url( $maca_downlist_file['download_url'] ); ?>"<?php echo ! empty( $maca_downlist_file['is_pdf'] ) ? '' : ' download'; ?>>
		<?php esc_html_e( 'Download', 'maca-downlist' ); ?>
	</a>
<?php endif; ?>
