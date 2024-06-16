<?php // phpcs:ignore Class file names should be based on the class name with "class-" prepended.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The parent class of all api class of this plugin.
 *
 * @link       https://patternswp.com/
 * @since      1.0.0
 *
 * @package    Patterns_Store
 * @subpackage Patterns_Store/includes/api
 */

/**
 * The common variables and methods of api of the plugin.
 *
 * Define namespace, vresion and other common properties and methods.
 *
 * @package    Patterns_Store
 * @subpackage Patterns_Store/includes/api
 * @author     codersantosh <codersantosh@gmail.com>
 */
if ( ! class_exists( 'Patterns_Store_Api' ) ) {

	/**
	 * Patterns_Store_Api
	 *
	 * @package Patterns_Store
	 * @since 1.0.1
	 */
	class Patterns_Store_Api extends WP_REST_Controller {

		/**
		 * Rest route namespace.
		 *
		 * @var Patterns_Store_Api
		 */
		public $namespace = 'patterns-store/';

		/**
		 * Rest route version.
		 *
		 * @var Patterns_Store_Api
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
		 * Constructor
		 *
		 * @since    1.0.0
		 */
		public function __construct() {}

		/**
		 * Initialize the class
		 */
		public function run() {

			/*Custom Rest Routes*/
			add_action( 'rest_api_init', array( $this, 'register_routes' ) );
		}

		/**
		 * Response data of user.
		 * Used by the child classes.
		 *
		 * @since 1.0.0
		 *
		 * @param int $user_id User id.
		 * @return array.
		 */
		protected function get_user_data( $user_id ) {
			if ( $user_id ) {
				$user_data = get_userdata( $user_id );
				if ( $user_data ) {
					$user_info = $user_data->data;
					if ( $user_info ) {
						return array(
							'id'   => absint( $user_info->ID ),
							'name' => esc_html( $user_info->display_name ),
							'slug' => esc_html( $user_info->user_login ),
							'img'  => esc_url( get_avatar_url( $user_info->ID, array( 'size' => 32 ) ) ),
						);
					}
				}
			}

			return array(
				'id'   => 0,
				'name' => __( 'Not Found!', 'patterns-store' ),
				'slug' => '',
				'img'  => esc_url( get_avatar_url( 0, array( 'size' => 32 ) ) ),
			);
		}

		/**
		 * Gets an instance of this object.
		 * Prevents duplicate instances which avoid artefacts and improves performance.
		 *
		 * @static
		 * @access public
		 * @return object
		 * @since 1.0.1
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
		 * Throw error on object clone
		 *
		 * The whole idea of the singleton design pattern is that there is a single
		 * object therefore, we don't want the object to be cloned.
		 *
		 * @access public
		 * @return void
		 * @since 1.0.0
		 */
		public function __clone() {
			// Cloning instances of the class is forbidden.
			_doing_it_wrong( __FUNCTION__, esc_html__( 'Cheatin&#8217; huh?', 'patterns-store' ), '1.0.0' );
		}

		/**
		 * Disable unserializing of the class
		 *
		 * @access public
		 * @return void
		 * @since 1.0.0
		 */
		public function __wakeup() {
			// Unserializing instances of the class is forbidden.
			_doing_it_wrong( __FUNCTION__, esc_html__( 'Cheatin&#8217; huh?', 'patterns-store' ), '1.0.0' );
		}
	}
}
