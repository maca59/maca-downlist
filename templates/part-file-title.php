<?php
/**
 * File title with optional version badge.
 *
 * @package Maca_Downlist
 * @var array $maca_downlist_file
 */

defined( 'ABSPATH' ) || exit;
?>
<h3 class="sf-file-title">
	<?php echo esc_html( $maca_downlist_file['title'] ); ?>
	<?php if ( ! empty( $maca_downlist_file['version'] ) ) : ?>
		<span class="sf-file-version"><?php echo esc_html( $maca_downlist_file['version'] ); ?></span>
	<?php endif; ?>
</h3>
