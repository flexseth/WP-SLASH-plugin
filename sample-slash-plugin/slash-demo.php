<?php
/**
 * Plugin Name: SLASH Architecture Demo
 * Description: Minimal working boilerplate using Singletons, Loaders, Actions, Screens, and Handlers.
 * Version:     1.0.0
 * Author:      The WordPress Contributors
 * Text Domain: slash-demo
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Slash_Demo {

	/**
	 * Single instance of the class.
	 *
	 * @var Slash_Demo|null
	 */
	private static $instance = null;

	/**
	 * Plugin version and path properties.
	 */
	public $version = '1.0.0';
	public $file;
	public $plugin_dir;
	public $plugin_url;

	/**
	 * Main Singleton Instance.
	 *
	 * @return Slash_Demo
	 */
	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
			self::$instance->setup_constants();
			self::$instance->includes();
		}

		return self::$instance;
	}

	/**
	 * Prevent cloning or unserializing.
	 */
	private function __construct() {}
	public function __clone() {}
	public function __wakeup() {}

	/**
	 * Setup plugin paths and URLs.
	 */
	private function setup_constants() {
		$this->file       = __FILE__;
		$this->plugin_dir = plugin_dir_path( $this->file );
		$this->plugin_url = plugin_dir_url( $this->file );
	}

	/**
	 * Load the central Loader file.
	 */
	private function includes() {
		require_once $this->plugin_dir . 'includes/loader.php';
		slash_demo_load_files();
	}
}

/**
 * Global wrapper function to access the Singleton anywhere.
 *
 * @return Slash_Demo
 */
function slash_demo() {
	return Slash_Demo::instance();
}

// Boot the plugin on plugins_loaded.
add_action( 'plugins_loaded', 'slash_demo' );
