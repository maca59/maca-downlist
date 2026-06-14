<?php
/**
 * Frontend file list template.
 *
 * @package Maca_Downlist
 * @var array  $files
 * @var string $layout
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="sf-file-list sf-layout-<?php echo esc_attr( $layout ); ?>">
	<?php foreach ( $files as $maca_downlist_file ) : ?>
		<?php include MACA_DOWNLIST_PLUGIN_DIR . 'templates/file-item.php'; ?>
	<?php endforeach; ?>
</div>
