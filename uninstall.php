<?php
/**
 * Uninstall maca DownList — removes plugin options only (posts and media remain).
 *
 * @package Maca_Downlist
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'maca_downlist_default_layout' );
delete_option( 'maca_downlist_show_frontend_credit' );
delete_option( 'maca_downlist_migration_v1_done' );
delete_option( 'maca_downlist_migration_v2_done' );

// Legacy option keys from older plugin slugs.
$maca_downlist_legacy_options = array(
	'smartfiles_default_layout',
	'smartfiles_license_key',
	'smartfiles_license_data',
	'maca_downlist_license_key',
	'maca_downlist_license_data',
);

foreach ( $maca_downlist_legacy_options as $maca_downlist_option_name ) {
	delete_option( $maca_downlist_option_name );
}
