<?php
/**
 * Locale-specific admin user guides.
 *
 * @package Maca_Downlist
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class Maca_Downlist_Guide
 */
class Maca_Downlist_Guide {

	const GUIDES_DIR = 'admin/guides';

	/**
	 * Supported guide locales (slug => native label).
	 *
	 * @return array<string, string>
	 */
	public static function get_available_locales() {
		return array(
			'en'    => 'English',
			'sv_SE' => 'Svenska',
			'da_DK' => 'Dansk',
			'nb_NO' => 'Norsk',
			'fi_FI' => 'Suomi',
			'de_DE' => 'Deutsch',
			'fr_FR' => 'Français',
			'es_ES' => 'Español',
		);
	}

	/**
	 * Resolve guide locale slug from WordPress locale.
	 *
	 * @param string|null $locale Optional locale (e.g. from ?guide_locale=).
	 * @return string
	 */
	public static function get_locale_slug( $locale = null ) {
		if ( null === $locale && isset( $_GET['guide_locale'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only guide language switcher.
			// Do not use sanitize_key() — it lowercases locale parts (sv_SE → sv_se) and breaks file names on Linux.
			$locale = sanitize_text_field( wp_unslash( $_GET['guide_locale'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		}

		if ( null === $locale || '' === $locale ) {
			$locale = is_admin() ? get_user_locale() : determine_locale();
		}

		$locale = str_replace( '-', '_', strtolower( $locale ) );

		$map = array(
			'en'    => 'en',
			'en_us' => 'en',
			'en_gb' => 'en',
			'sv'    => 'sv_SE',
			'sv_se' => 'sv_SE',
			'da'    => 'da_DK',
			'da_dk' => 'da_DK',
			'nb'    => 'nb_NO',
			'nb_no' => 'nb_NO',
			'no'    => 'nb_NO',
			'fi'    => 'fi_FI',
			'fi_fi' => 'fi_FI',
			'de'    => 'de_DE',
			'de_de' => 'de_DE',
			'fr'    => 'fr_FR',
			'fr_fr' => 'fr_FR',
			'es'    => 'es_ES',
			'es_es' => 'es_ES',
		);

		if ( isset( $map[ $locale ] ) ) {
			return $map[ $locale ];
		}

		$available = array_keys( self::get_available_locales() );
		if ( in_array( $locale, $available, true ) ) {
			return $locale;
		}

		return 'en';
	}

	/**
	 * Path to guide template for a locale.
	 *
	 * @param string $slug Locale slug.
	 * @return string|null
	 */
	public static function get_guide_path( $slug ) {
		$slug      = self::get_locale_slug( $slug );
		$available = array_keys( self::get_available_locales() );

		if ( ! in_array( $slug, $available, true ) ) {
			$slug = 'en';
		}

		$file = MACA_DOWNLIST_PLUGIN_DIR . self::GUIDES_DIR . '/' . $slug . '.php';

		if ( is_readable( $file ) ) {
			return $file;
		}

		$fallback = MACA_DOWNLIST_PLUGIN_DIR . self::GUIDES_DIR . '/en.php';
		return is_readable( $fallback ) ? $fallback : null;
	}

	/**
	 * Guide page title for locale.
	 *
	 * @param string $slug Locale slug.
	 * @return string
	 */
	public static function get_title( $slug ) {
		$titles = array(
			'en'    => 'maca DownList — User Guide',
			'sv_SE' => 'maca DownList — användarguide',
			'da_DK' => 'maca DownList — brugervejledning',
			'nb_NO' => 'maca DownList — brukerveiledning',
			'fi_FI' => 'maca DownList — käyttöopas',
			'de_DE' => 'maca DownList — Benutzerhandbuch',
			'fr_FR' => 'maca DownList — guide utilisateur',
			'es_ES' => 'maca DownList — guía de usuario',
		);

		return isset( $titles[ $slug ] ) ? $titles[ $slug ] : $titles['en'];
	}

	/**
	 * URL to guide in a specific locale.
	 *
	 * @param string $slug Locale slug.
	 * @return string
	 */
	public static function get_locale_url( $slug ) {
		return add_query_arg(
			array(
				'page'          => 'maca-downlist-guide',
				'guide_locale'  => $slug,
			),
			admin_url( 'admin.php' )
		);
	}

	/**
	 * Render guide language switcher.
	 *
	 * @param string $current Current locale slug.
	 */
	public static function render_language_switcher( $current ) {
		$locales = self::get_available_locales();
		echo '<p class="sf-guide-languages"><span class="sf-guide-languages-label">';
		esc_html_e( 'Guide language:', 'maca-downlist' );
		echo '</span> ';

		$links = array();
		foreach ( $locales as $slug => $label ) {
			if ( $slug === $current ) {
				$links[] = '<strong>' . esc_html( $label ) . '</strong>';
			} else {
				$links[] = '<a href="' . esc_url( self::get_locale_url( $slug ) ) . '">' . esc_html( $label ) . '</a>';
			}
		}
		echo wp_kses_post( implode( ' · ', $links ) );
		echo '</p>';
	}
}
