<?php
/**
 * Optional plugin update checker for private / self-hosted builds (maca.se).
 *
 * Excluded from the WordPress.org distribution zip. Enable with:
 * add_filter( 'maca_downlist_enable_custom_updater', '__return_true' );
 *
 * @package Maca_Downlist
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class Maca_Downlist_Updater
 */
class Maca_Downlist_Updater {

	/**
	 * Initialize hooks.
	 */
	public function init() {
		add_filter( 'pre_set_site_transient_update_plugins', array( $this, 'check_for_update' ) );
		add_filter( 'plugins_api', array( $this, 'plugin_info' ), 20, 3 );
	}

	/**
	 * Check remote for updates when a custom update URL is configured.
	 *
	 * Filters allow premium hosts to inject update metadata without modifying core files.
	 *
	 * @param object $transient Update transient.
	 * @return object
	 */
	public function check_for_update( $transient ) {
		if ( empty( $transient->checked ) ) {
			return $transient;
		}

		$remote = apply_filters( 'maca_downlist_update_remote', null );

		if ( empty( $remote ) || empty( $remote['version'] ) || empty( $remote['package'] ) ) {
			return $transient;
		}

		if ( version_compare( MACA_DOWNLIST_VERSION, $remote['version'], '<' ) ) {
			$plugin_info              = new stdClass();
			$plugin_info->slug        = dirname( MACA_DOWNLIST_PLUGIN_BASENAME );
			$plugin_info->plugin      = MACA_DOWNLIST_PLUGIN_BASENAME;
			$plugin_info->new_version = $remote['version'];
			$plugin_info->url         = isset( $remote['url'] ) ? $remote['url'] : '';
			$plugin_info->package     = $remote['package'];
			$transient->response[ MACA_DOWNLIST_PLUGIN_BASENAME ] = $plugin_info;
		}

		return $transient;
	}

	/**
	 * Provide plugin details for custom update server.
	 *
	 * @param false|object|array $result Result.
	 * @param string             $action Action.
	 * @param object             $args   Arguments.
	 * @return false|object|array
	 */
	public function plugin_info( $result, $action, $args ) {
		if ( 'plugin_information' !== $action || empty( $args->slug ) ) {
			return $result;
		}

		if ( dirname( MACA_DOWNLIST_PLUGIN_BASENAME ) !== $args->slug ) {
			return $result;
		}

		$remote = apply_filters( 'maca_downlist_update_remote', null );
		if ( empty( $remote ) ) {
			return $result;
		}

		$info                 = new stdClass();
		$info->name           = 'maca-downlist';
		$info->slug           = dirname( MACA_DOWNLIST_PLUGIN_BASENAME );
		$info->version        = isset( $remote['version'] ) ? $remote['version'] : MACA_DOWNLIST_VERSION;
		$info->author         = '<a href="https://maca.se">maca development</a>';
		$info->homepage       = isset( $remote['url'] ) ? $remote['url'] : 'https://maca.se';
		$info->requires       = '6.0';
		$info->tested         = '6.8';
		$info->download_link  = isset( $remote['package'] ) ? $remote['package'] : '';
		$info->sections       = array(
			'description' => isset( $remote['description'] ) ? $remote['description'] : __( 'Premium downloadable file lists for WordPress.', 'maca-downlist' ),
			'changelog'   => isset( $remote['changelog'] ) ? $remote['changelog'] : '',
		);

		return $info;
	}
}
