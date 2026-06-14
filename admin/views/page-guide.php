<?php
/**
 * Admin guide page shell (content loaded per locale).
 *
 * @package Maca_Downlist
 */

defined( 'ABSPATH' ) || exit;

$maca_downlist_guide_locale = Maca_Downlist_Guide::get_locale_slug();
$maca_downlist_guide_path   = Maca_Downlist_Guide::get_guide_path( $maca_downlist_guide_locale );
$maca_downlist_guide_title  = Maca_Downlist_Guide::get_title( $maca_downlist_guide_locale );
?>
<div class="wrap sf-guide">
	<h1><?php echo esc_html( $maca_downlist_guide_title ); ?></h1>

	<?php Maca_Downlist_Guide::render_language_switcher( $maca_downlist_guide_locale ); ?>

	<div class="sf-guide-content">
		<?php
		if ( $maca_downlist_guide_path ) {
			include $maca_downlist_guide_path;
		} else {
			echo '<p>' . esc_html__( 'Guide file not found.', 'maca-downlist' ) . '</p>';
		}
		?>
	</div>
</div>
