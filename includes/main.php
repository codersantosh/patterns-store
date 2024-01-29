<?php // phpcs:ignore Class file names should be based on the class name with "class-" prepended.
// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The file that defines the core plugin class
 *
 * A class definition that includes attributes and functions used across the plugin.
 *
 * @link       https://patternswp.com/
 * @since      1.0.0
 *
 * @package    Patterns_Store
 * @subpackage Patterns_Store/includes
 */

/**
 * The core plugin class.
 *
 * This is used to define internationalization, admin-specific hooks, and
 * public-facing site hooks.
 *
 * Also maintains the unique identifier of this plugin as well as the current
 * version of the plugin.
 *
 * @since      1.0.0
 * @package    Patterns_Store
 * @subpackage Patterns_Store/includes
 * @author     codersantosh <codersantosh@gmail.com>
 */
class Patterns_Store {

	/**
	 * The loader that's responsible for maintaining and registering all hooks that power
	 * the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      Patterns_Store_Loader    $loader    Maintains and registers all hooks for the plugin.
	 */
	protected $loader;

	/**
	 * The unique identifier of this plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $plugin_name    The string used to uniquely identify this plugin.
	 */
	protected $plugin_name;

	/**
	 * The current version of the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $version    The current version of the plugin.
	 */
	protected $version;

	/**
	 * Define the core functionality of the plugin.
	 *
	 * Set the plugin name and the plugin version that can be used throughout the plugin.
	 * Load the dependencies, define the locale, and set the hooks for the admin area and
	 * the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function __construct() {
		$this->version     = PATTERNS_STORE_VERSION;
		$this->plugin_name = PATTERNS_STORE_PLUGIN_NAME;

		$this->load_dependencies();
		$this->set_locale();
		$this->define_include_hooks();
		$this->define_admin_hooks();
		$this->define_public_hooks();

	}

	/**
	 * Load the required dependencies for this plugin.
	 *
	 * Include the following files that make up the plugin:
	 *
	 * - Patterns_Store_Loader. Orchestrates the hooks of the plugin.
	 * - Patterns_Store_I18n. Defines internationalization functionality.
	 * - Patterns_Store_Admin. Defines all hooks for the admin area.
	 * - Patterns_Store_Public. Defines all hooks for the public side of the site.
	 *
	 * Create an instance of the loader which will be used to register the hooks
	 * with WordPress.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function load_dependencies() {
		/* Library */
		require_once PATTERNS_STORE_PATH . 'includes/lib/index.php';

		/**
		 * API
		 * side of the site.
		 */
		require_once PATTERNS_STORE_PATH . 'includes/api/index.php';

		/* Sites */
		require_once PATTERNS_STORE_PATH . 'includes/db/index.php';

		/**Plugin Core Functions*/
		require_once PATTERNS_STORE_PATH . 'includes/functions.php';

		/**
		 * Maintenance
		 */
		require_once PATTERNS_STORE_PATH . 'includes/class-maintenance.php';

		/**
		 * The class responsible for orchestrating the actions and filters of the
		 * core plugin.
		 */
		require_once PATTERNS_STORE_PATH . 'includes/class-loader.php';

		/**
		 * The class responsible for defining internationalization functionality
		 * of the plugin.
		 */
		require_once PATTERNS_STORE_PATH . 'includes/class-i18n.php';

		/**
		 * The class responsible for defining all actions that occur in both admin and public area.
		 */
		require_once PATTERNS_STORE_PATH . 'includes/class-include.php';

		/**
		 * The class responsible for defining all actions that occur in the admin area.
		 */
		require_once PATTERNS_STORE_PATH . 'admin/class-admin.php';

		/**
		 * The class responsible for defining all actions that occur in the public-facing
		 * side of the site.
		 */
		require_once PATTERNS_STORE_PATH . 'public/class-public.php';

		$this->loader = new Patterns_Store_Loader();

	}

	/**
	 * Define the locale for this plugin for internationalization.
	 *
	 * Uses the Patterns_Store_I18n class in order to set the domain and to register the hook
	 * with WordPress.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function set_locale() {

		$plugin_i18n = new Patterns_Store_I18n();

		$this->loader->add_action( 'plugins_loaded', $plugin_i18n, 'load_plugin_textdomain' );

	}

	/**
	 * Register all of the hooks related to both admin and public area functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_include_hooks() {

		/* Set EDD slug, after including edd includes php */
		$edd_slug = patterns_store_include()->get_settings()['products']['eddSlug'];

		if ( $edd_slug && ! defined( 'EDD_SLUG' ) ) {
			define( 'EDD_SLUG', $edd_slug );
		}

		$plugin_include = patterns_store_include();

		/* Register required data like categories, post meta etc */
		$this->loader->add_action( 'init', $plugin_include, 'register_data' );

		/* Register scripts and styles */
		$this->loader->add_action( 'init', $plugin_include, 'register_scripts_and_styles' );

		/* Adds required extra fields to REST API responses of posts type 'download'. */
		$this->loader->add_action( 'rest_api_init', $plugin_include, 'register_rest_fields' );

		/* Related to EDD */
		$this->loader->add_filter( 'edd_download_post_type_args', $plugin_include, 'update_edd_download_post_type_args' );
		$this->loader->add_filter( 'edd_download_supports', $plugin_include, 'update_edd_download_supports' );
		$this->loader->add_filter( 'edd_default_downloads_name', $plugin_include, 'update_edd_default_downloads_name' );
		$this->loader->add_filter( 'edd_get_download_button_behavior', $plugin_include, 'update_to_direct' );
		$this->loader->add_action( 'edd_download_price_option_row', $plugin_include, 'add_activation_limit', 800, 3 );

		/* Add meta 'pwp_contains_block_types' on post update for the post type only*/
		$this->loader->add_action( 'save_post_' . $plugin_include->post_type, $plugin_include, 'update_contains_block_types_meta' );

		/* Add block editor assets */
		$this->loader->add_action( 'enqueue_block_editor_assets', $plugin_include, 'block_editor_assets' );

		/* Removed blocks that are not allowed for creating patterns */
		$this->loader->add_filter( 'allowed_block_types_all', $plugin_include, 'remove_disallowed_blocks', 10, 3 );

		/* disable_block_directory for this post */
		$this->loader->add_action( 'enqueue_block_editor_assets', $plugin_include, 'disable_block_directory', 0 );

		/* Rest filter for this post type */
		$this->loader->add_filter( 'rest_' . $plugin_include->post_type . '_collection_params', $plugin_include, 'filter_patterns_collection_params' );
		$this->loader->add_filter( 'rest_' . $plugin_include->post_type . '_query', $plugin_include, 'filter_patterns_query_args', 10, 2 );
		$this->loader->add_action( "rest_prepare_{$plugin_include->post_type}", $plugin_include, 'filter_response_fields', 10, 3 );

		/* Solution for this https://github.com/codersantosh/wp-react-plugin-boilerplate/issues/8 */
		$this->loader->add_action( 'register_setting', $plugin_include, 'fix_schema', 10, 3 );

		/* Add assets to public/may be we can add block and replace this TODO */
		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_include, 'block_public_assets' );

	}

	/**
	 * Register all of the hooks related to the admin area functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_admin_hooks() {

		$plugin_admin = new Patterns_Store_Admin( $this->get_plugin_name(), $this->get_version() );

		$this->loader->add_action( 'admin_menu', $plugin_admin, 'add_admin_menu' );
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_resources' );

		/*Register Settings*/
		$this->loader->add_action( 'rest_api_init', $plugin_admin, 'register_settings' );
		$this->loader->add_action( 'admin_init', $plugin_admin, 'register_settings' );

	}

	/**
	 * Register all of the hooks related to the public-facing functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_public_hooks() {

		$plugin_public = new Patterns_Store_Public( $this->get_plugin_name(), $this->get_version() );

		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_public_resources' );
		$this->loader->add_filter( 'template_include', $plugin_public, 'single_pattern_preview' );

		add_shortcode( 'patterns_store_admin_dashboard', array( $plugin_public, 'add_dashboard_shortcode' ) );

	}

	/**
	 * Run the loader to execute all of the hooks with WordPress.
	 *
	 * @since    1.0.0
	 */
	public function run() {
		$this->loader->run();
	}

	/**
	 * The name of the plugin used to uniquely identify it within the context of
	 * WordPress and to define internationalization functionality.
	 *
	 * @since     1.0.0
	 * @return    string    The name of the plugin.
	 */
	public function get_plugin_name() {
		return $this->plugin_name;
	}

	/**
	 * The reference to the class that orchestrates the hooks with the plugin.
	 *
	 * @since     1.0.0
	 * @return    Patterns_Store_Loader    Orchestrates the hooks of the plugin.
	 */
	public function get_loader() {
		return $this->loader;
	}

	/**
	 * Retrieve the version number of the plugin.
	 *
	 * @since     1.0.0
	 * @return    string    The version number of the plugin.
	 */
	public function get_version() {
		return $this->version;
	}

}
