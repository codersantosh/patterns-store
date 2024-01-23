<?php // phpcs:ignore Class file names should be based on the class name with "class-" prepended.
// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/**
 * Maintenance functions.
 *
 * @link       https://patternswp.com/
 * @since      1.0.0
 *
 * @package    Patterns_Store
 * @subpackage Patterns_Store/includes/api
 */

/**
 * Maintenance coming soon mode functionalities.
 *
 * This class is for maintenance mode.
 *
 * @package    Patterns_Store
 * @subpackage Patterns_Store/includes
 * @author     codersantosh <codersantosh@gmail.com>
 */

if ( ! class_exists( 'Patterns_Store_Maintenance' ) ) :

	/**
	 * Create Maintenance mode.
	 *
	 * @package Patterns_Store
	 * @since 1.0.0
	 */
	class Patterns_Store_Maintenance {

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
		 * Initialize the class and set its properties.
		 *
		 * @since    1.0.0
		 */
		public function __construct() {
			/* Register scripts */
			add_action( 'template_redirect', array( $this, 'redirect_to_maintenance' ), 999999, 1 );
		}

		/**
		 * Coming Soon (Maintenance) request
		 *
		 * @since    1.0.0
		 * @access   public
		 *
		 * @return void
		 */
		public function redirect_to_maintenance() {
			$settings = patterns_store_include()->get_settings();
			if ( isset( $settings['maintenance'] ) ) {
				$maintainance = $settings['maintenance'];

				if ( $maintainance['active'] ) {

					$access = $maintainance['access'];

					$template = absint( $maintainance['template'] );

					$redirect = true;
					if ( -1 != $template && get_the_ID() !== $template ) {
						if ( 'non' === $access ) {
							$redirect = true;
						} elseif ( is_user_logged_in() ) {
							if ( 'logged-in' === $access ) {
								$redirect = false;
							}
							if ( 'admin' === $access && current_user_can( 'administrator' ) ) {
								$redirect = false;
							}
						}

						if ( $redirect ) {
							wp_safe_redirect( get_the_permalink( $template ) );
							die;
						}
					}
				}
			}
		}
	}
endif;

/**
 * Return instance of  Patterns_Store_Maintenance class
 *
 * @since 1.0.0
 *
 * @return Patterns_Store_Maintenance
 */
function patterns_store_maintenance() {
	return Patterns_Store_Maintenance::get_instance();
}
patterns_store_maintenance();
