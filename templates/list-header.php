<?php
/**
 * List heading block (per taxonomy term).
 *
 * @package Maca_Downlist
 * @var array $list_header
 */

defined( 'ABSPATH' ) || exit;

if ( empty( $list_header['show_header'] ) ) {
	return;
}
?>
<header class="sf-list-header">
	<?php if ( ! empty( $list_header['heading'] ) ) : ?>
		<h2 class="sf-list-heading"><?php echo esc_html( $list_header['heading'] ); ?></h2>
	<?php endif; ?>
	<?php if ( ! empty( $list_header['intro'] ) ) : ?>
		<p class="sf-list-intro"><?php echo esc_html( $list_header['intro'] ); ?></p>
	<?php endif; ?>
</header>
