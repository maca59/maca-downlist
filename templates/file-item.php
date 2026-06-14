<?php
/**
 * Single file card template.
 *
 * @package Maca_Downlist
 * @var array  $maca_downlist_file
 * @var string $layout
 */

defined( 'ABSPATH' ) || exit;

$maca_downlist_is_list    = isset( $layout ) && 'list' === $layout;
$maca_downlist_card_class = $maca_downlist_is_list ? 'sf-file-card sf-file-card--list' : 'sf-file-card';
?>
<article class="<?php echo esc_attr( $maca_downlist_card_class ); ?>" id="sf-file-<?php echo esc_attr( $maca_downlist_file['id'] ); ?>">
	<div class="sf-file-thumb">
		<?php if ( ! empty( $maca_downlist_file['thumbnail'] ) ) : ?>
			<img src="<?php echo esc_url( $maca_downlist_file['thumbnail'] ); ?>" alt="<?php echo esc_attr( $maca_downlist_file['title'] ); ?>" loading="lazy" />
		<?php else : ?>
			<span class="sf-file-thumb-default" aria-hidden="true">
				<?php
				$maca_downlist_default_icon = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="48" height="48" role="img" focusable="false"><path fill="currentColor" d="M4 2h12.5L20 5.5V22H4V2zm2 2v4h8V4H6zm10 0v2h-2V4h2zM6 10h12v10H6V10z"/></svg>';
				echo wp_kses( $maca_downlist_default_icon, Maca_Downlist_File_Type::get_icon_svg_allowed_html() );
				?>
			</span>
		<?php endif; ?>
	</div>

	<?php if ( $maca_downlist_is_list ) : ?>
		<div class="sf-file-content">
			<?php include MACA_DOWNLIST_PLUGIN_DIR . 'templates/part-file-title.php'; ?>
			<?php if ( ! empty( $maca_downlist_file['description'] ) ) : ?>
				<div class="sf-file-description"><?php echo wp_kses_post( $maca_downlist_file['description'] ); ?></div>
			<?php endif; ?>
			<?php include MACA_DOWNLIST_PLUGIN_DIR . 'templates/part-file-type.php'; ?>
		</div>
		<div class="sf-file-actions">
			<?php include MACA_DOWNLIST_PLUGIN_DIR . 'templates/part-file-actions.php'; ?>
		</div>
	<?php else : ?>
		<div class="sf-file-body">
			<?php include MACA_DOWNLIST_PLUGIN_DIR . 'templates/part-file-title.php'; ?>
			<?php if ( ! empty( $maca_downlist_file['description'] ) ) : ?>
				<div class="sf-file-description"><?php echo wp_kses_post( $maca_downlist_file['description'] ); ?></div>
			<?php endif; ?>
			<?php include MACA_DOWNLIST_PLUGIN_DIR . 'templates/part-file-type.php'; ?>
			<div class="sf-file-actions">
				<?php include MACA_DOWNLIST_PLUGIN_DIR . 'templates/part-file-actions.php'; ?>
			</div>
		</div>
	<?php endif; ?>
</article>
