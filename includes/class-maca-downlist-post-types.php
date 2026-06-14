<?php
/**
 * Custom post types and taxonomies.
 *
 * @package Maca_Downlist
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class Maca_Downlist_Post_Types
 */
class Maca_Downlist_Post_Types {

	const FILE_POST_TYPE = 'maca_downlist_file';
	const LIST_TAXONOMY  = 'maca_downlist_list';
	const MENU_SLUG      = 'maca-downlist';

	/**
	 * Initialize hooks.
	 */
	public function init() {
		add_action( 'init', array( $this, 'register_post_types' ) );
		add_action( 'init', array( $this, 'register_taxonomies' ) );
	}

	/**
	 * Register file post type.
	 */
	public function register_post_types() {
		$labels = array(
			'name'               => _x( 'Files', 'post type general name', 'maca-downlist' ),
			'singular_name'      => _x( 'File', 'post type singular name', 'maca-downlist' ),
			'menu_name'          => _x( 'Files', 'admin menu', 'maca-downlist' ),
			'all_items'          => __( 'All Files', 'maca-downlist' ),
			'add_new'            => _x( 'Add New', 'file', 'maca-downlist' ),
			'add_new_item'       => __( 'Add New File', 'maca-downlist' ),
			'edit_item'          => __( 'Edit File', 'maca-downlist' ),
			'new_item'           => __( 'New File', 'maca-downlist' ),
			'view_item'          => __( 'View File', 'maca-downlist' ),
			'search_items'       => __( 'Search Files', 'maca-downlist' ),
			'not_found'          => __( 'No files found.', 'maca-downlist' ),
			'not_found_in_trash' => __( 'No files found in Trash.', 'maca-downlist' ),
		);

		$args = array(
			'labels'              => $labels,
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => self::MENU_SLUG,
			'menu_icon'           => 'dashicons-download',
			'capability_type'     => 'post',
			'capabilities'        => array(
				'edit_post'              => 'manage_options',
				'read_post'              => 'manage_options',
				'delete_post'            => 'manage_options',
				'edit_posts'             => 'manage_options',
				'edit_others_posts'      => 'manage_options',
				'publish_posts'          => 'manage_options',
				'read_private_posts'     => 'manage_options',
				'delete_posts'           => 'manage_options',
				'delete_private_posts'   => 'manage_options',
				'delete_published_posts' => 'manage_options',
				'delete_others_posts'    => 'manage_options',
				'edit_private_posts'     => 'manage_options',
				'edit_published_posts'   => 'manage_options',
				'create_posts'           => 'manage_options',
			),
			'map_meta_cap'        => false,
			'hierarchical'        => false,
			'supports'            => array( 'title', 'editor', 'thumbnail' ),
			'has_archive'         => false,
			'rewrite'             => false,
			'query_var'           => false,
			'show_in_rest'        => true,
		);

		register_post_type( self::FILE_POST_TYPE, $args );
	}

	/**
	 * Register list taxonomy for grouping files.
	 */
	public function register_taxonomies() {
		$labels = array(
			'name'              => _x( 'Lists', 'taxonomy general name', 'maca-downlist' ),
			'singular_name'     => _x( 'List', 'taxonomy singular name', 'maca-downlist' ),
			'search_items'      => __( 'Search Lists', 'maca-downlist' ),
			'all_items'         => __( 'All Lists', 'maca-downlist' ),
			'edit_item'         => __( 'Edit List', 'maca-downlist' ),
			'update_item'       => __( 'Update List', 'maca-downlist' ),
			'add_new_item'      => __( 'Add New List', 'maca-downlist' ),
			'new_item_name'     => __( 'New List Name', 'maca-downlist' ),
			'menu_name'         => __( 'Lists', 'maca-downlist' ),
		);

		$args = array(
			'labels'            => $labels,
			'hierarchical'      => true,
			'public'            => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'capabilities'      => array(
				'manage_terms' => 'manage_options',
				'edit_terms'   => 'manage_options',
				'delete_terms' => 'manage_options',
				'assign_terms' => 'manage_options',
			),
			'rewrite'           => array(
				'slug' => 'maca-downlist-list',
			),
		);

		register_taxonomy( self::LIST_TAXONOMY, self::FILE_POST_TYPE, $args );
	}
}
