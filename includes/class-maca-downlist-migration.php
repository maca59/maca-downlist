<?php
/**
 * Migrate legacy option keys from older plugin slugs to maca_downlist_*.
 *
 * @package Maca_Downlist
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class Maca_Downlist_Migration
 */
class Maca_Downlist_Migration {

	const OPTION_FLAG    = 'maca_downlist_migration_v1_done';
	const OPTION_FLAG_V2 = 'maca_downlist_migration_v2_done';

	/**
	 * Option key prefixes to copy when the new key does not exist yet.
	 *
	 * @return string[]
	 */
	private static function legacy_option_prefixes() {
		return array(
			'smartfiles_',
			'mc_smartfiles_',
			'mc-smartfiles_',
			'MACA_DOWNLIST_',
			'Maca_Downlist_',
		);
	}

	/**
	 * Run once per site.
	 */
	public static function maybe_run() {
		if ( ! get_option( self::OPTION_FLAG ) ) {
			self::migrate_options();
			update_option( self::OPTION_FLAG, MACA_DOWNLIST_VERSION, false );
		}

		if ( ! get_option( self::OPTION_FLAG_V2 ) ) {
			self::migrate_content();
			update_option( self::OPTION_FLAG_V2, MACA_DOWNLIST_VERSION, false );
		}

		/**
		 * Fires after maca DownList legacy data migration.
		 */
		do_action( 'maca_downlist_migration_complete' );
	}

	/**
	 * Copy legacy wp_options keys to maca_downlist_*.
	 */
	private static function migrate_options() {
		global $wpdb;

		$rows = array();
		foreach ( self::legacy_option_prefixes() as $prefix ) {
			$like = $wpdb->esc_like( $prefix ) . '%';
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
			$batch = $wpdb->get_results(
				$wpdb->prepare(
					"SELECT option_name, option_value, autoload FROM {$wpdb->options} WHERE option_name LIKE %s",
					$like
				)
			);
			if ( is_array( $batch ) ) {
				foreach ( $batch as $row ) {
					$rows[] = $row;
				}
			}
		}

		if ( ! $rows ) {
			return;
		}

		foreach ( $rows as $row ) {
			$legacy = (string) $row->option_name;
			if ( 0 === strpos( $legacy, 'maca_downlist_' ) ) {
				continue;
			}

			$new = self::map_option_name( $legacy );
			if ( $new === $legacy || get_option( $new, null ) !== null ) {
				continue;
			}

			add_option( $new, maybe_unserialize( $row->option_value ), '', $row->autoload );
		}
	}

	/**
	 * @param string $legacy Legacy option name.
	 * @return string
	 */
	private static function map_option_name( $legacy ) {
		$lower = strtolower( $legacy );

		if ( 0 === strpos( $lower, 'maca_downlist_' ) ) {
			return $lower;
		}

		foreach ( self::legacy_option_prefixes() as $prefix ) {
			$prefix_lower = strtolower( $prefix );
			if ( 0 === strpos( $lower, $prefix_lower ) ) {
				return 'maca_downlist_' . substr( $lower, strlen( $prefix_lower ) );
			}
		}

		return $lower;
	}

	/**
	 * Migrate legacy post types, taxonomies, and meta keys.
	 */
	private static function migrate_content() {
		global $wpdb;

		$post_type_map = array(
			'sf_file'           => Maca_Downlist_Post_Types::FILE_POST_TYPE,
			'smartfiles_file'   => Maca_Downlist_Post_Types::FILE_POST_TYPE,
			'mc_smartfiles_file' => Maca_Downlist_Post_Types::FILE_POST_TYPE,
		);

		foreach ( $post_type_map as $legacy_type => $new_type ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
			$wpdb->update(
				$wpdb->posts,
				array( 'post_type' => $new_type ),
				array( 'post_type' => $legacy_type ),
				array( '%s' ),
				array( '%s' )
			);
		}

		$taxonomy_map = array(
			'sf_list'            => Maca_Downlist_Post_Types::LIST_TAXONOMY,
			'smartfiles_list'    => Maca_Downlist_Post_Types::LIST_TAXONOMY,
			'mc_smartfiles_list' => Maca_Downlist_Post_Types::LIST_TAXONOMY,
		);

		foreach ( $taxonomy_map as $legacy_tax => $new_tax ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
			$wpdb->update(
				$wpdb->term_taxonomy,
				array( 'taxonomy' => $new_tax ),
				array( 'taxonomy' => $legacy_tax ),
				array( '%s' ),
				array( '%s' )
			);
		}

		$meta_map = array(
			'_sf_download_attachment_id' => Maca_Downlist_Meta::META_DOWNLOAD_ID,
			'_sf_info_url'                 => Maca_Downlist_Meta::META_INFO_URL,
			'_sf_thumbnail_id'             => Maca_Downlist_Meta::META_THUMB_ID,
			'_sf_sort_order'               => Maca_Downlist_Meta::META_SORT_ORDER,
			'_sf_download_count'           => Maca_Downlist_Downloads::META_COUNT,
			'_smartfiles_download_attachment_id' => Maca_Downlist_Meta::META_DOWNLOAD_ID,
		);

		foreach ( $meta_map as $legacy_key => $new_key ) {
			if ( $legacy_key === $new_key ) {
				continue;
			}
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
			$wpdb->query(
				$wpdb->prepare(
					"UPDATE {$wpdb->postmeta} SET meta_key = %s WHERE meta_key = %s",
					$new_key,
					$legacy_key
				)
			);
		}
	}
}
