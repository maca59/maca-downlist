<?php
/**
 * Plugin Name:       maca DownList
 * Plugin URI:        https://maca.se/maca-downlist/
 * Description:       Create downloadable file lists with thumbnails, shortcode, and Gutenberg block. Grid or list layout; organize files into lists.
 * Version:           1.6.5
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            maca development
 * Author URI:        https://maca.se/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       maca-downlist
 * Domain Path:       /languages
 *
 * @package Maca_Downlist
 */

defined( 'ABSPATH' ) || exit;

define( 'MACA_DOWNLIST_VERSION', '1.6.5' );
define( 'MACA_DOWNLIST_PLUGIN_FILE', __FILE__ );
define( 'MACA_DOWNLIST_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'MACA_DOWNLIST_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'MACA_DOWNLIST_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );
define( 'MACA_DOWNLIST_ORG_BUILD', true );
define( 'MACA_DOWNLIST_PRO_INFO_URL', 'https://maca.se/maca-downlist/' );

require_once MACA_DOWNLIST_PLUGIN_DIR . 'includes/class-maca-downlist-autoloader.php';
require_once MACA_DOWNLIST_PLUGIN_DIR . 'includes/class-maca-downlist-migration.php';
require_once MACA_DOWNLIST_PLUGIN_DIR . 'includes/class-maca-downlist.php';

register_activation_hook( __FILE__, array( 'Maca_Downlist', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'Maca_Downlist', 'deactivate' ) );

/**
 * Returns the main plugin instance.
 *
 * @return Maca_Downlist
 */
function maca_downlist() {
	return Maca_Downlist::instance();
}

/**
 * Bootstrap plugin after WordPress is ready.
 */
function maca_downlist_bootstrap() {
	Maca_Downlist_Migration::maybe_run();
	maca_downlist()->run();
}

if ( did_action( 'plugins_loaded' ) ) {
	maca_downlist_bootstrap();
} else {
	add_action( 'plugins_loaded', 'maca_downlist_bootstrap' );
}
