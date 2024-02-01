<?php // phpcs:ignore Class file names should be based on the class name with "class-" prepended.
/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://patternswp.com/
 * @since      1.0.0
 *
 * @package    Patterns_Store
 * @subpackage Patterns_Store/Admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Define and execute the hooks for overall functionalities of the plugin and add the admin end like loading resources and defining settings.
 *
 * @package    Patterns_Store
 * @subpackage Patterns_Store/Admin
 * @author     codersantosh <codersantosh@gmail.com>
 */
class Patterns_Store_Admin {

	/**
	 * The ID of this plugin.
	 * Used on slug of plugin menu.
	 * Used on Root Div ID for React too.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;


	/**
	 * Menu info.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $menu_info;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string $plugin_name       The name of this plugin.
	 * @param      string $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version     = $version;

	}

	/**
	 * Add Admin Page Menu page.
	 *
	 * @since    1.0.0
	 */
	public function add_admin_menu() {

		$this->menu_info = apply_filters(
			'patterns_store_menu_info',
			array(
				'page_title' => esc_html__( 'Patterns Store Page', 'patterns-store' ),
				'menu_title' => esc_html__( 'Patterns Store', 'patterns-store' ),
				'menu_slug'  => $this->plugin_name,
				'icon_url'   => PATTERNS_STORE_URL . 'assets/img/logo-20-20.png',
				'position'   => null,
			)
		);

		add_menu_page(
			$this->menu_info['page_title'],
			$this->menu_info['menu_title'],
			'manage_options',
			$this->menu_info['menu_slug'],
			array( $this, 'add_setting_root_div' ),
			$this->menu_info['icon_url'],
			$this->menu_info['position'],
		);
	}

	/**
	 * Add Root Div For React.
	 *
	 * @since    1.0.0
	 */
	public function add_setting_root_div() {
		echo '<div id="' . esc_attr( $this->plugin_name ) . '"></div>';
	}

	/**
	 * Register the CSS/JavaScript Resources for the admin area.
	 *
	 * Use Condition to Load it Only When it is Necessary
	 *
	 * @since    1.0.0
	 */
	public function enqueue_resources() {

		$screen              = get_current_screen();
		$admin_scripts_bases = array( 'toplevel_page_' . $this->plugin_name );
		if ( ! ( isset( $screen->base ) && in_array( $screen->base, $admin_scripts_bases, true ) ) ) {
			return;
		}

		/* Atomic CSS */
		wp_enqueue_style( 'atomic' );

		/*Scripts dependency files*/
		$deps_file = PATTERNS_STORE_PATH . 'build/admin/admin.asset.php';

		/*Fallback dependency array*/
		$dependency = array();
		$version    = $this->version;

		/*Set dependency and version*/
		if ( file_exists( $deps_file ) ) {
			$deps_file  = require $deps_file;
			$dependency = $deps_file['dependencies'];
			$version    = $deps_file['version'];
		}

		wp_enqueue_script( $this->plugin_name, PATTERNS_STORE_URL . 'build/admin/admin.js', $dependency, $version, true );

		wp_enqueue_style( 'google-fonts-open-sans', PATTERNS_STORE_URL . 'assets/library/fonts/open-sans.css', '', $version );
		wp_enqueue_style( $this->plugin_name, PATTERNS_STORE_URL . 'build/admin/admin.css', array( 'wp-components' ), $version );

		$localize = apply_filters(
			'patterns_store_admin_localize',
			array(
				'version'            => $version,
				'root_id'            => $this->plugin_name,
				'nonce'              => wp_create_nonce( 'wp_rest' ),
				'store'              => 'patterns-store',
				'rest_url'           => get_rest_url(),
				'base_url'           => menu_page_url( $this->menu_info['menu_slug'], false ),
				'PATTERNS_STORE_URL' => PATTERNS_STORE_URL,
				'changelog'          => patterns_store_enqueue_parse_changelog(),
				'has_pro'            => function_exists( 'run_patterns_store_pro' ),
				'postType'           => patterns_store_include()->post_type,
			)
		);

		wp_set_script_translations( $this->plugin_name, $this->plugin_name );
		wp_localize_script( $this->plugin_name, 'PatternsStoreLocalize', $localize );
	}

	/**
	 * Register settings.
	 * Common callback function of rest_api_init and admin_init
	 * Schema: http://json-schema.org/draft-04/schema#
	 *
	 * Add your own settings fields here
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public function register_settings() {
		$defaults = patterns_store_default_options();

		$options_properties = apply_filters(
			'patterns_store_options_properties',
			array(

				/*
				===Settings===
				*/
				/* Product */
				'products'    => array(
					'type'       => 'object',
					'properties' => array(
						'offKits'   => array(
							'type' => 'boolean',
						),
						'offRename' => array(
							'type' => 'boolean',
						),
						'allAccess' => array(
							'type' => 'integer',
						),
						'excluded'  => array(
							'type'  => 'array',
							'items' => array(
								'type' => 'integer',
							),
						),
						'eddSlug'   => array(
							'type' => 'string',
						),
						'offDirect' => array(
							'type' => 'boolean',
						),
					),
				),
				/* Pricing */
				'pricing'     => array(
					'type'       => 'object',
					'properties' => array(
						'template'       => array(
							'type' => 'integer',
						),
						'title'          => array( 'type' => 'string' ),
						'subtitle'       => array( 'type' => 'string' ),
						'planView'       => array(
							'type'       => 'object',
							'properties' => array(
								'column' => array(
									'type' => 'string',
									'enum' => array(
										'',
										'variation',
									),
								),
								'view'   => array(
									'type' => 'string',
									'enum' => array(
										'',
										'select',
										'button',
									),
								),
							),
						),
						'patternPlan'    => array(
							'type'       => 'object',
							'properties' => array(
								'filterLabel' => array( 'type' => 'string' ),
								'title'       => array( 'type' => 'string' ),
								'subtitle'    => array( 'type' => 'string' ),
								'desc'        => array(
									'type'  => 'array',
									'items' => array( 'type' => 'string' ),
								),
							),
						),
						'patternKitPlan' => array(
							'type'       => 'object',
							'properties' => array(
								'filterLabel' => array( 'type' => 'string' ),
								'title'       => array( 'type' => 'string' ),
								'subtitle'    => array( 'type' => 'string' ),
								'desc'        => array(
									'type'  => 'array',
									'items' => array( 'type' => 'string' ),
								),
							),
						),
						'allAccessPlan'  => array(
							'type'       => 'object',
							'properties' => array(
								'filterLabel' => array( 'type' => 'string' ),
								'title'       => array( 'type' => 'string' ),
								'subtitle'    => array( 'type' => 'string' ),
								'desc'        => array(
									'type'  => 'array',
									'items' => array( 'type' => 'string' ),
								),
							),
						),
						'recView'        => array(
							'type' => 'string',
							'enum' => array(
								'',
								'select',
								'button',
							),
						),
						'recurring'      => array(
							'type'       => 'object',
							'properties' => array(
								'tabs'    => array(
									'type'  => 'array',
									'items' => array( 'type' => 'string' ),
								),
								'details' => array(
									'type'  => 'array',
									'items' => array(
										'type'       => 'object',
										'properties' => array(
											'filterLabel' => array( 'type' => 'string' ),
											'label'       => array( 'type' => 'string' ),
											'id'          => array( 'type' => 'string' ),
											'desc'        => array(
												'type'  => 'array',
												'items' => array( 'type' => 'string' ),
											),
										),
									),
								),
							),
						),
						'onLicense'      => array( 'type' => 'boolean' ),
						'licView'        => array(
							'type' => 'string',
							'enum' => array(
								'',
								'select',
								'button',
							),
						),
						'license'        => array(
							'type'  => 'array',
							'items' => array(
								'type'       => 'object',
								'properties' => array(
									'filterLabel' => array( 'type' => 'string' ),
									'limit'       => array( 'type' => 'integer' ),
									'desc'        => array(
										'type'  => 'array',
										'items' => array( 'type' => 'string' ),
									),
								),
							),
						),
					),
				),

				/* Dashboard */
				'dashboard'   => array(
					'type'       => 'object',
					'properties' => array(
						'template'      => array(
							'type' => 'integer',
						),
						'onLoginInfo'      => array(
							'type' => 'boolean',
						),
						'menuHeading'   => array(
							'type' => 'string',
						),
						'pages'         => array(
							'type'  => 'array',
							'items' => array(
								'type'       => 'object',
								'properties' => array(
									'on'     => array(
										'type' => 'boolean',
									),
									'menu'   => array(
										'type' => 'string',
									),
									'slug'   => array(
										'type' => 'string',
										'sanitize_callback' => 'sanitize_key',
									),
									'typeId' => array(
										'type' => 'integer',
									),
								),
							),
						),
						'logout'        => array(
							'type'       => 'object',
							'properties' => array(
								'on'   => array(
									'type' => 'boolean',
								),
								'menu' => array(
									'type' => 'string',
								),
							),
						),
						'socialHeading' => array(
							'type' => 'string',
						),
						'social'        => array(
							'type'  => 'array',
							'items' => array(
								'type'       => 'object',
								'properties' => array(
									'on'     => array(
										'type' => 'boolean',
									),
									'icon'   => array(
										'type'       => 'object',
										'properties' => array(
											'id'  => array(
												'type' => 'string',
											),
											'svg' => array(
												'type' => 'string',
											),
										),
									),
									'link'   => array(
										'type' => 'string',
										'sanitize_callback' => 'esc_url_raw',
									),
									'target' => array(
										'type' => 'string',
										'enum' => array(
											'',
											'_blank',
										),
									),
								),
							),
						),

					),
				),
				/* Maintenance */
				'maintenance' => array(
					'type'       => 'object',
					'properties' => array(
						'on'       => array(
							'type' => 'boolean',
						),
						'access'   => array(
							'type' => 'string',
							'enum' => array(
								'non',
								'login',
								'admin',
								'roles',
							),
						),
						'roles'    => array(
							'type'  => 'array',
							'items' => array( 'type' => 'string' ),
						),
						'template' => array(
							'type' => 'integer',
						),
					),
				),
			),
		);

		register_setting(
			'patterns_store_settings_group',
			'patterns_store_options',
			array(
				'type'         => 'object',
				'default'      => $defaults,
				'show_in_rest' => array(
					'schema' => array(
						'type'       => 'object',
						'properties' => $options_properties,
					),
				),
			)
		);
	}

	/**
	 * Given a post ID, parse out the block types and update the `pwp_contains_block_types` meta field.
	 *
	 * @param int $post_id Pattern ID.
	 */
	public function update_contains_block_types_meta( $post_id ) {
		$pattern    = get_post( $post_id );
		$blocks     = parse_blocks( $pattern->post_content );
		$all_blocks = _flatten_blocks( $blocks );

		// Get the list of block names and convert it to a single string.
		$block_names = wp_list_pluck( $all_blocks, 'blockName' );
		$block_names = array_filter( $block_names ); // Filter out null values (extra line breaks).
		$block_names = array_unique( $block_names );
		sort( $block_names );
		$used_blocks = implode( ',', $block_names );

		update_post_meta( $post_id, 'pwp_contains_block_types', $used_blocks );
	}

	/**
	 * Enqueue scripts for the block editor.
	 *
	 * @throws Error If the build files don't exist.
	 */
	public function block_editor_assets() {
		/* TODO */
	}


	/**
	 * Disable the block directory in wp-admin for patterns.
	 *
	 * The block directory file isn't loaded on the frontend, so this is only needed for site admins who can open
	 * the pattern in the "real" wp-admin editor.
	 */
	public function disable_block_directory() {
		if ( is_admin() && get_post_type() === patterns_store_include()->post_type ) {
			remove_action( 'enqueue_block_editor_assets', 'wp_enqueue_editor_block_directory_assets' );
			remove_action( 'enqueue_block_editor_assets', 'gutenberg_enqueue_block_editor_assets_block_directory' );
		}
	}
}
