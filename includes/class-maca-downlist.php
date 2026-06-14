<?php
/**
 * Main plugin class (WordPress.org distribution).
 *
 * @package Maca_Downlist
 */

defined( 'ABSPATH' ) || exit;

/**
 * class Maca_Downlist
 */
class Maca_Downlist {

	/**
	 * @var Maca_Downlist|null
	 */
	private static $instance = null;

	/**
	 * @var Maca_Downlist_Post_Types
	 */
	public $post_types;

	/**
	 * @var Maca_Downlist_Meta
	 */
	public $meta;

	/**
	 * @var Maca_Downlist_List_Meta
	 */
	public $list_meta;

	/**
	 * @var Maca_Downlist_Admin
	 */
	public $admin;

	/**
	 * @var Maca_Downlist_Frontend
	 */
	public $frontend;

	/**
	 * @var Maca_Downlist_Shortcode
	 */
	public $shortcode;

	/**
	 * @var Maca_Downlist_Block
	 */
	public $block;

	/**
	 * @var Maca_Downlist_Downloads
	 */
	public $downloads;

	/**
	 * Get singleton instance.
	 *
	 * @return Maca_Downlist
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Run the plugin.
	 */
	public function run() {
		$this->post_types = new Maca_Downlist_Post_Types();
		$this->meta       = new Maca_Downlist_Meta();
		$this->list_meta  = new Maca_Downlist_List_Meta();
		$this->admin      = new Maca_Downlist_Admin();
		$this->frontend   = new Maca_Downlist_Frontend();
		$this->shortcode  = new Maca_Downlist_Shortcode();
		$this->block      = new Maca_Downlist_Block();
		$this->downloads  = new Maca_Downlist_Downloads();

		$this->post_types->init();
		$this->meta->init();
		$this->list_meta->init();
		$this->admin->init();
		$this->frontend->init();
		$this->shortcode->init();
		$this->block->init();
		$this->downloads->init();
		Maca_Downlist_Lists::init();
	}

	/**
	 * Plugin activation.
	 */
	public static function activate() {
		require_once MACA_DOWNLIST_PLUGIN_DIR . 'includes/class-maca-downlist-post-types.php';

		$post_types = new Maca_Downlist_Post_Types();
		$post_types->register_post_types();
		$post_types->register_taxonomies();

		flush_rewrite_rules();
	}

	/**
	 * Plugin deactivation.
	 */
	public static function deactivate() {
		flush_rewrite_rules();
	}
}
