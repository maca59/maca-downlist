<?php
/**
 * Plugin credit / powered-by line.
 *
 * @package Maca_Downlist
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class Maca_Downlist_Credit
 */
class Maca_Downlist_Credit {

	const OPTION_FRONTEND_CREDIT = 'maca_downlist_show_frontend_credit';

	/**
	 * Whether to show the credit line.
	 *
	 * @param string $context admin|frontend.
	 * @return bool
	 */
	public static function should_show( $context ) {
		if ( 'frontend' === $context ) {
			$default = '1' === get_option( self::OPTION_FRONTEND_CREDIT, '0' );
		} else {
			$default = false;
		}

		return (bool) apply_filters( 'maca_downlist_show_credit', $default, $context );
	}

	/**
	 * HTML credit line.
	 *
	 * @param string $context admin|frontend.
	 * @return string
	 */
	public static function get_html( $context = 'frontend' ) {
		if ( ! self::should_show( $context ) ) {
			return '';
		}

		$plugin_url  = Maca_Downlist_Lists::get_pro_info_url();
		$author_url  = 'https://maca.se/';
		$version     = MACA_DOWNLIST_VERSION;

		$author_link = '<a href="' . esc_url( $author_url ) . '" target="_blank" rel="noopener noreferrer">maca development</a>';

		$line = sprintf(
			/* translators: 1: plugin name link, 2: version number, 3: linked "maca development" */
			__( 'Powered by %1$s version %2$s by %3$s', 'maca-downlist' ),
			'<a href="' . esc_url( $plugin_url ) . '" target="_blank" rel="noopener noreferrer">maca DownList</a>',
			esc_html( $version ),
			$author_link
		);

		$class = 'admin' === $context ? 'sf-plugin-credit sf-plugin-credit--admin' : 'sf-plugin-credit sf-plugin-credit--frontend';

		return '<p class="' . esc_attr( $class ) . '">' . wp_kses(
			$line,
			array(
				'a' => array(
					'href'   => array(),
					'target' => array(),
					'rel'    => array(),
				),
			)
		) . '</p>';
	}
}
