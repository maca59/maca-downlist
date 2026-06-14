<?php
/**
 * File type label with icon (below description text).
 *
 * @package Maca_Downlist
 * @var array $maca_downlist_file
 */

defined( 'ABSPATH' ) || exit;

if ( empty( $maca_downlist_file['file_type'] ) || ! is_array( $maca_downlist_file['file_type'] ) ) {
	return;
}

$maca_downlist_type = $maca_downlist_file['file_type'];
$maca_downlist_icon = isset( $maca_downlist_type['icon'] ) ? $maca_downlist_type['icon'] : 'generic';
$maca_downlist_svg  = Maca_Downlist_File_Type::get_icon_svg( $maca_downlist_icon );
?>
<p class="sf-file-type">
	<span class="sf-file-type-icon sf-file-type-icon--<?php echo esc_attr( $maca_downlist_icon ); ?>">
		<?php
		if ( $maca_downlist_svg ) {
			echo wp_kses( $maca_downlist_svg, Maca_Downlist_File_Type::get_icon_svg_allowed_html() );
		}
		?>
	</span>
	<span class="sf-file-type-label">
		<?php echo esc_html( $maca_downlist_type['label'] ); ?>
		<?php if ( ! empty( $maca_downlist_type['extension'] ) ) : ?>
			<span class="sf-file-type-ext">(<?php echo esc_html( $maca_downlist_type['extension'] ); ?>)</span>
		<?php endif; ?>
	</span>
</p>
