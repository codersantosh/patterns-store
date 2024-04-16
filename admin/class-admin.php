<?php // phpcs:ignore Class file names should be based on the class name with "class-" prepended.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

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
	 * Menu info.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $menu_info    The ID of this plugin.
	 */
	private $menu_info;

	/**
	 * Gets an instance of this object.
	 * Prevents duplicate instances which avoid artefacts and improves performance.
	 *
	 * @static
	 * @access public
	 * @return object
	 * @since 1.0.0
	 */
	public static function get_instance() {
		// Store the instance locally to avoid private static replication.
		static $instance = null;

		// Only run these methods if they haven't been ran previously.
		if ( null === $instance ) {

			$instance = new self();
		}

		// Always return the instance.
		return $instance;
	}

	/**
	 * Add Admin Page Menu page.
	 *
	 * @since    1.0.0
	 */
	public function add_admin_menu() {

		$white_label     = patterns_store_include()->get_white_label();
		$this->menu_info = $white_label['admin_menu_page'];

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
		echo '<div id="' . esc_attr( PATTERNS_STORE_PLUGIN_NAME ) . '"></div>';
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
		$admin_scripts_bases = array( 'toplevel_page_' . PATTERNS_STORE_PLUGIN_NAME );
		if ( ! ( isset( $screen->base ) && in_array( $screen->base, $admin_scripts_bases, true ) ) ) {
			return;
		}

		/* Atomic CSS */
		wp_enqueue_style( 'atomic' );

		/*Scripts dependency files*/
		$deps_file = PATTERNS_STORE_PATH . 'build/admin/admin.asset.php';

		/*Fallback dependency array*/
		$dependency = array();
		$version    = PATTERNS_STORE_VERSION;

		/*Set dependency and version*/
		if ( file_exists( $deps_file ) ) {
			$deps_file  = require $deps_file;
			$dependency = $deps_file['dependencies'];
			$version    = $deps_file['version'];
		}

		wp_enqueue_script( PATTERNS_STORE_PLUGIN_NAME, PATTERNS_STORE_URL . 'build/admin/admin.js', $dependency, $version, true );

		wp_enqueue_style( 'google-fonts-open-sans', PATTERNS_STORE_URL . 'assets/library/fonts/open-sans.css', '', $version );
		wp_enqueue_style( PATTERNS_STORE_PLUGIN_NAME, PATTERNS_STORE_URL . 'build/admin/admin.css', array( 'wp-components' ), $version );

		$localize = apply_filters(
			'patterns_store_admin_localize',
			array(
				'version'            => $version,
				'root_id'            => PATTERNS_STORE_PLUGIN_NAME,
				'nonce'              => wp_create_nonce( 'wp_rest' ),
				'store'              => 'patterns-store',
				'rest_url'           => get_rest_url(),
				'base_url'           => menu_page_url( $this->menu_info['menu_slug'], false ),
				'PATTERNS_STORE_URL' => PATTERNS_STORE_URL,
				'has_pro'            => function_exists( 'patterns_store_pro_run' ),
				'has_edd_recurring'  => class_exists( 'EDD_Recurring' ),
				'postType'           => patterns_store_include()->post_type,
				'white_label'        => patterns_store_include()->get_white_label(),
				'wp_block_link'      => admin_url( 'edit.php?post_type=wp_block' ),
			)
		);

		wp_set_script_translations( PATTERNS_STORE_PLUGIN_NAME, PATTERNS_STORE_PLUGIN_NAME );
		wp_localize_script( PATTERNS_STORE_PLUGIN_NAME, 'PatternsStoreLocalize', $localize );
	}

	/**
	 * Get settings schema
	 * Schema: http://json-schema.org/draft-04/schema#
	 *
	 * @access public
	 *
	 * @since 1.0.0
	 *
	 * @return array settings schema for this plugin.
	 */
	public function get_settings_schema() {

		$setting_properties = apply_filters(
			'patterns_store_options_properties',
			array(

				/*
				===Settings===
				*/
				/* Product */
				'products'       => array(
					'type'       => 'object',
					'properties' => array(
						'offRename' => array(
							'type' => 'boolean',
						),
						'offKits'   => array(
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
						'offEddApi' => array(
							'type' => 'boolean',
						),
					),
				),
				/* Pricing */
				'pricing'        => array(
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
						'planContent'    => array(
							'type'       => 'object',
							'properties' => array(
								'title'           => array(
									'type' => 'boolean',
								),
								'subTitle'        => array(
									'type' => 'boolean',
								),
								'price'           => array(
									'type' => 'boolean',
								),
								'purchaseButton'  => array(
									'type' => 'boolean',
								),
								'planDesc'        => array(
									'type' => 'boolean',
								),
								'activationInfo'  => array(
									'type' => 'boolean',
								),
								'licenseDesc'     => array(
									'type' => 'boolean',
								),
								'recurringInfo'   => array(
									'type' => 'boolean',
								),
								'recurringDesc'   => array(
									'type' => 'boolean',
								),
								'productTypeInfo' => array(
									'type' => 'boolean',
								),
								'sort'            => array(
									'type'  => 'array',
									'items' => array(
										'type' => 'string',
										'enum' => array(
											'price',
											'title',
											'subTitle',
											'activationInfo',
											'purchaseButton',
											'planDesc',
											'licenseDesc',
											'recurringInfo',
											'recurringDesc',
											'productTypeInfo',
										),
									),
								),
								'sepEl'           => array(
									'type' => 'string',
								),
							),
						),
						'patternPlan'    => array(
							'type'       => 'object',
							'properties' => array(
								'filterLabel' => array( 'type' => 'string' ),
								'filterDesc'  => array( 'type' => 'string' ),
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
								'filterDesc'  => array( 'type' => 'string' ),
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
								'filterDesc'  => array( 'type' => 'string' ),
								'title'       => array( 'type' => 'string' ),
								'subtitle'    => array( 'type' => 'string' ),
								'desc'        => array(
									'type'  => 'array',
									'items' => array( 'type' => 'string' ),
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
									'filterDesc'  => array( 'type' => 'string' ),
									'limit'       => array( 'type' => 'integer' ),
									'desc'        => array(
										'type'  => 'array',
										'items' => array( 'type' => 'string' ),
									),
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
											'filterDesc'  => array( 'type' => 'string' ),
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
					),
				),

				/* Reset */
				'previewPattern' => array(
					'type'       => 'object',
					'properties' => array(
						'header' => array(
							'type' => 'integer',
						),
						'footer' => array(
							'type' => 'integer',
						),
					),
				),
				/* Reset */
				'deleteAll'      => array(
					'type' => 'boolean',
				),
			),
		);

		return array(
			'type'       => 'object',
			'properties' => $setting_properties,
		);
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

		register_setting(
			'patterns_store_settings_group',
			PATTERNS_STORE_OPTION_NAME,
			array(
				'type'         => 'object',
				'default'      => $defaults,
				'show_in_rest' => array(
					'schema' => $this->get_settings_schema(),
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

		$pattern_meta = patterns_store_table_pattern_meta()->get_by( 'pattern_id', absint( $post_id ) );
		if ( ! is_wp_error( $pattern_meta ) ) {
			$data = array(
				'contains_block_types' => $used_blocks,
				'pattern_id'           => absint( $post_id ),
			);
			if ( $pattern_meta && ! empty( (array) $pattern_meta ) ) {
				$meta_id = patterns_store_table_pattern_meta()->update(
					$pattern_meta->id,
					$data
				);
			} else {
				$meta_id = patterns_store_table_pattern_meta()->insert( wp_slash( (array) $data ) );
			}
			if ( is_wp_error( $meta_id ) ) {
				error_log( esc_html__( 'Error occurred on update_contains_block_types_meta: ', 'patterns-store' ) .print_r( $meta_id, true ) );//phpcs:ignore
			}
		} else {
            error_log( esc_html__( 'Error occurred on update_contains_block_types_meta: ', 'patterns-store' ) . print_r( $pattern_meta, true ) );//phpcs:ignore
		}
	}

	/**
	 * Enqueue scripts for the block editor.
	 *
	 * @throws Error If the build files don't exist.
	 */
	public function block_editor_assets() {
		if ( get_post_type() === patterns_store_include()->post_type ) {
			/*Scripts dependency files*/
			$deps_file = PATTERNS_STORE_PATH . 'build/editor/editor.asset.php';

			/*Fallback dependency array*/
			$dependency = array();
			$version    = PATTERNS_STORE_VERSION;

			/*Set dependency and version*/
			if ( file_exists( $deps_file ) ) {
				$deps_file  = require $deps_file;
				$dependency = $deps_file['dependencies'];
				$version    = $deps_file['version'];
			}

			wp_enqueue_script( PATTERNS_STORE_PLUGIN_NAME, PATTERNS_STORE_URL . 'build/editor/editor.js', $dependency, $version, true );

			wp_enqueue_style( PATTERNS_STORE_PLUGIN_NAME, PATTERNS_STORE_URL . 'build/editor/editor.css', array(), $version );

			$localize = apply_filters(
				'patterns_store_admin_localize',
				array(
					'version'            => $version,
					'root_id'            => PATTERNS_STORE_PLUGIN_NAME,
					'nonce'              => wp_create_nonce( 'wp_rest' ),
					'store'              => 'patterns-store',
					'rest_url'           => get_rest_url(),
					'base_url'           => menu_page_url( $this->menu_info['menu_slug'], false ),
					'PATTERNS_STORE_URL' => PATTERNS_STORE_URL,
					'has_pro'            => function_exists( 'patterns_store_pro_run' ),
					'has_edd_recurring'  => class_exists( 'EDD_Recurring' ),
					'postType'           => patterns_store_include()->post_type,
					'white_label'        => patterns_store_include()->get_white_label(),
				)
			);

			wp_set_script_translations( PATTERNS_STORE_PLUGIN_NAME, PATTERNS_STORE_PLUGIN_NAME );
			wp_localize_script( PATTERNS_STORE_PLUGIN_NAME, 'PatternsStoreLocalize', $localize );

		}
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


if ( ! function_exists( 'patterns_store_admin' ) ) {
	/**
	 * Return instance of  Patterns_Store_Admin class
	 *
	 * @since 1.0.0
	 *
	 * @return Patterns_Store_Admin
	 */
	function patterns_store_admin() {//phpcs:ignore
		return Patterns_Store_Admin::get_instance();
	}
}
