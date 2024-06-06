<?php // phpcs:ignore Class file names should be based on the class name with "class-" prepended.
// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Custom theme json manager.
 *
 * A class definition manage custom theme json.
 *
 * @link       https://patternswp.com/
 * @since      1.0.0
 *
 * @package    Patterns_Store
 * @subpackage Patterns_Store/custom_theme_json_manager
 */

/**
 * Custom theme json manager.
 * There's potential for loading multiple styles simultaneously, like light and dark modes.
 * Or simply changing theme css, like in festivals or any occations.
 *
 * A class definition that includes attributes and functions used to manage custom theme json package.
 * Uploading theme json package zip file
 * Zip file extraction
 * Sanitiztion of theme.json and Global CSS creation from theme.json
 * Generating @font-face CSS from theme.json pointing to the assets folder
 * Custom CSS file handling
 * CSS bundling
 * Theme json package selection
 * and finaly loadding CSS files according to the selected theme json package.
 *
 * @since      1.0.0
 * @package    Patterns_Store
 * @subpackage Patterns_Store/custom_theme_json_manager
 * @author     codersantosh <codersantosh@gmail.com>
 */
class Patterns_Store_Custom_Theme_Json_Manager {

	/**
	 * Rest route namespace.
	 *
	 * @var string
	 */
	public $namespace = 'patterns-store/';

	/**
	 * The base of this controller's route.
	 *
	 * @since 4.7.0
	 * @var string
	 */
	protected $rest_base;

	/**
	 * Rest route version.
	 *
	 * @var string
	 */
	public $version = 'v1';

	/**
	 * Whether the controller supports batching.
	 *
	 * @since 1.0.0
	 * @var array
	 */
	protected $allow_batch = array( 'v1' => true );

	/**
	 * Table name.
	 *
	 * @var string
	 */
	public $type;

	/**
	 * Getting thing started.
	 *
	 * @since 1.0.0
	 * @access private
	 * @return void.
	 */
	private function __construct() {
		$this->type      = 'patterns-store-custom-theme-json';
		$this->rest_base = 'theme-json';
	}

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
	 * Initialize the class
	 */
	public function run() {
		/*Custom Rest Routes*/
		add_action( 'rest_api_init', array( $this, 'register_routes' ) );
	}

	/**
	 * Register REST API route
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return void.
	 */
	public function register_routes() {

		$namespace = $this->namespace . $this->version;

		register_rest_route(
			$namespace,
			'/' . $this->rest_base . '/(?P<id>[\d]+)',
			array(
				'args'        => array(
					'id' => array(
						'description' => __( 'Unique pattern id for the theme json package.', 'patterns-store' ),
						'type'        => 'integer',
					),
				),
				array(
					'methods'             => WP_REST_Server::READABLE,
					'callback'            => array( $this, 'get_item' ),
					'permission_callback' => array( $this, 'get_item_permissions_check' ),
				),
				array(
					'methods'             => WP_REST_Server::EDITABLE,
					'callback'            => array( $this, 'update_item' ),
					'permission_callback' => array( $this, 'update_item_permissions_check' ),
					'args'                => rest_get_endpoint_args_for_schema( $this->get_item_schema(), WP_REST_Server::EDITABLE ),
				),
				'allow_batch' => $this->allow_batch,
				'schema'      => array( $this, 'get_item_schema' ),
			)
		);
	}

	/**
	 * Checks if a given request has access to read pattern theme json.
	 *
	 * @since 1.0.0
	 * @access public
	 * @param WP_REST_Request $request Full details about the request.
	 * @return boolean
	 */
	public function get_item_permissions_check( $request ) {
		return true;
		return current_user_can( 'manage_options' );
	}

	/**
	 * Retrieves a single pattern theme json.
	 *
	 * @since 1.0.0
	 *
	 * @param WP_REST_Request $request Full details about the request.
	 * @return WP_REST_Response|WP_Error Response object on success, or WP_Error object on failure.
	 */
	public function get_item( $request ) {
		/* Here $request['id'] is pattern id.*/
		$theme_json_package = $this->get_theme_json_package( $request['id'] );

		if ( is_wp_error( $theme_json_package ) ) {
			return $theme_json_package;
		}

		$data = $this->prepare_item_for_response( $theme_json_package, $request );
		return rest_ensure_response( $data );
	}

	/**
	 * Checks if a given request has access to update a pattern theme json.
	 *
	 * @since 1.0.0
	 * @access public
	 * @param WP_REST_Request $request Full details about the request.
	 * @return boolean
	 */
	public function update_item_permissions_check( $request ) {
		return current_user_can( 'manage_options' );
	}

	/**
	 * Updates a single pattern theme json.
	 *
	 * @since 1.0.0
	 * @access public
	 * @param WP_REST_Request $request Full details about the request.
	 * @return WP_REST_Response|WP_Error Response object on success, or WP_Error object on failure.
	 */
	public function update_item( $request ) {

		$prepared_pattern_theme_json = $this->prepare_item_for_database( $request );

		if ( is_wp_error( $prepared_pattern_theme_json ) ) {
			return new WP_Error(
				'rest_user_cannot_update_pattern_theme_json',
				__( 'Sorry, invalid data.', 'patterns-store' ),
				array( 'status' => rest_authorization_required_code() )
			);
		}
		$pattern_theme_json = wp_slash( (array) $prepared_pattern_theme_json );

		$pattern_theme_json_id = 'write json to file';

		if ( is_wp_error( $pattern_theme_json_id ) ) {
			return $pattern_theme_json_id;
		}

		$pattern_theme_json = 'get theme json';

		/** Same hook as insert */
		do_action( "rest_insert_{$this->type}", $pattern_theme_json, $request, true );

		$response = $this->prepare_item_for_response( $pattern_theme_json, $request );

		return rest_ensure_response( $response );
	}

	/**
	 * Get list of files in a folder path.
	 *
	 * @since 1.0.0
	 * @access private
	 *
	 * @param string $dir Folder path.
	 * @param string $url Folder url.
	 * @return array list of files.
	 */
	private function list_files_recursively( $dir, $url ) {

		$file_system = patterns_store_file_system();

		$result = array();

		// Check if the directory exists.
		if ( ! $file_system->is_dir( $dir ) ) {
			return $result;
		}

		// Get the list of files and directories.
		$files = $file_system->dirlist( $dir );

		foreach ( $files as $file => $fileinfo ) {
			$full_path = $dir . DIRECTORY_SEPARATOR . $file;
			$full_url  = $url . '/' . $file;
			// If it's a directory, recursively get its contents.
			if ( 'd' === $fileinfo['type'] ) {
				// $result[ $file ] = $this->list_files_recursively( $full_path, $full_url );
				$result = array_merge( $result, $this->list_files_recursively( $full_path, $full_url ) );
			} else {
				// If it's a file, add its name and path to the result.
				$result[] = array(
					'name' => $file,
					'path' => $full_url,
				);
			}
		}

		return $result;
	}

	/**
	 * Get list of files in theme json packages.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @param integer $pattern_id pattern id.
	 * @return array list of files.
	 */
	public function get_theme_json_package( $pattern_id ) {

		$file_system = patterns_store_file_system();
		$upload_dir  = wp_upload_dir();

		$package_prefix = absint( $pattern_id );
		$package_path   = $upload_dir['basedir'] . '/patterns-store/theme-json-package-' . $package_prefix;
		$package_url    = $upload_dir['baseurl'] . '/patterns-store/theme-json-package-' . $package_prefix;

		// List all files and directories inside the package path.
		$files = $this->list_files_recursively( $package_path, $package_url );

		return $files;
	}

	/**
	 * Prepares a single pattern theme json output for response.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @param object          $theme_json_package theme json package files lists.
	 * @param WP_REST_Request $request Full details about the request.
	 * @return WP_REST_Response
	 */
	public function prepare_item_for_response( $theme_json_package, $request ) {

		$data = array();

		$data['id'] = absint( $request['id'] );

		$data['themeJsonPackage'] = $theme_json_package;

		// Wrap the data in a response object.
		$response = rest_ensure_response( $data );

		/**
		 * Filters the pattern theme json data for a REST API response.
		 *
		 * The dynamic portion of the hook name, `$this->type`.
		 *
		 * @since 1.0.0
		 *
		 * @param WP_REST_Response $response The response object.
		 * @param $theme_json_package Pattern theme json  object.
		 * @param WP_REST_Request  $request  Request object.
		 */
		return apply_filters( "rest_prepare_{$this->type}", $response, $theme_json_package, $request );
	}

	/**
	 * Retrieves the pattern theme json's schema, conforming to JSON Schema.
	 *
	 * @since 1.0.0
	 * @access public
	 * @return array Item schema data.
	 */
	public function get_item_schema() {

		$schema = array(
			'$schema'    => 'http://json-schema.org/draft-04/schema#',
			'title'      => $this->type,
			'type'       => 'object',
			// Base properties for every pattern theme json.
			'properties' => array(
				'id'                 => array(
					'description' => __( 'Pattern id', 'patterns-store' ),
					'type'        => 'integer',
					'context'     => array( 'view', 'edit' ),
					'readonly'    => true,
				),
				'name'               => array(
					'description' => __( 'Theme json name.', 'patterns-store' ),
					'type'        => 'string',
					'context'     => array( 'view', 'edit' ),
				),
				'theme_json_package' => array(
					'description' => __( 'Custom theme json used in the pattern.', 'patterns-store' ),
					'type'        => 'array',
					'context'     => array( 'view', 'edit' ),
					'arg_options' => array(
						'sanitize_callback' => 'patterns_store_sanitize_theme_json',
					),
				),
			),
		);

		/**
		 * Filters the pattern theme json's schema.
		 *
		 * @param array $schema Item schema data.
		 */
		$schema = apply_filters( "rest_{$this->type}_item_schema", $schema );

		return $schema;
	}

	/**
	 * Prepares a single pattern-theme-json for create or update.
	 *
	 * @since 1.0.0
	 * @access public
	 * @param WP_REST_Request $request Request object.
	 * @return stdClass|WP_Error data object or WP_Error.
	 */
	protected function prepare_item_for_database( $request ) {
		$prepared_pattern_theme_json = new stdClass();
		$schema                      = $this->get_item_schema();

		/*Image sources.*/
		if ( ! empty( $schema['properties']['theme_json_package'] ) && isset( $request['theme_json_package'] ) ) {
			$prepared_pattern_theme_json->theme_json_package = $request['theme_json_package'];
		}

		/**
		 * Filters a pattern theme json before it is inserted via the REST API.
		 *
		 * @since 1.0.0
		 *
		 * @param stdClass        $prepared_pattern_theme_json An object representing a single pattern theme json prepared
		 *                                       for inserting or updating the database.
		 * @param WP_REST_Request $request       Request object.
		 */
		return apply_filters( "rest_pre_insert_{$this->type}", $prepared_pattern_theme_json, $request );
	}
}

/**
 * Return instance of  Patterns_Store_Custom_Theme_Json_Manager class
 *
 * @since 1.0.0
 *
 * @return Patterns_Store_Custom_Theme_Json_Manager
 */
function patterns_store_custom_theme_json_manager() {//phpcs:ignore
	return Patterns_Store_Custom_Theme_Json_Manager::get_instance();
}
patterns_store_custom_theme_json_manager()->run();
