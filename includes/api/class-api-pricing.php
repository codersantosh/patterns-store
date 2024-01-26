<?php // phpcs:ignore Class file names should be based on the class name with "class-" prepended.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Pricing content api.
 *
 * @link       https://patternswp.com/
 * @since      1.0.0
 *
 * @package    Patterns_Store
 * @subpackage Patterns_Store/Patterns_Store_Api_Pricing
 */

/**
 * Pricing content api.
 *
 * This class is for api of Pricing content, which returns Pricing content based on the api params.
 *
 * @package    Patterns_Store
 * @subpackage Patterns_Store/Patterns_Store_Api_Pricing
 * @author     codersantosh <codersantosh@gmail.com>
 */

if ( ! class_exists( 'Patterns_Store_Api_Pricing' ) ) {

	/**
	 * Patterns_Store_Api_Pricing
	 *
	 * @package Patterns_Store
	 * @since 1.0.0
	 */
	class Patterns_Store_Api_Pricing extends Patterns_Store_Api {

		/**
		 * Constructor
		 *
		 * @since    1.0.0
		 */
		private function __construct() {}

		/**
		 * Initialize the class
		 */
		public function run() {

			$this->rest_base = 'pricing';

			/*Custom Rest Routes*/
			add_action( 'rest_api_init', array( $this, 'register_routes' ) );
		}

		/**
		 * Register REST API route.
		 *
		 * @since    1.0.0
		 */
		public function register_routes() {
			$namespace = $this->namespace . $this->version;

			register_rest_route(
				$namespace,
				'/' . $this->rest_base . '/(?P<id>[\d]+)',
				array(
					'args'        => array(
						'id' => array(
							'description' => __( 'Unique identifier for the item.', 'patterns-store' ),
							'type'        => 'integer',
						),
					),
					array(
						'methods'             => WP_REST_Server::READABLE,
						'callback'            => array( $this, 'get_item' ),
						'permission_callback' => array( $this, 'get_item_permissions_check' ),
					),
					'allow_batch' => $this->allow_batch,
					'schema'      => array( $this, 'get_item_schema' ),
				)
			);
		}

		/**
		 * Checks if a given request has access to read and manage settings.
		 *
		 * @since 1.0.0
		 *
		 * @param WP_REST_Request $request Full details about the request.
		 * @return bool True for everyone.
		 */
		public function get_item_permissions_check( $request ) {
			return true;
		}

		/**
		 * Retrieves a single pricing.
		 *
		 * @since 1.0.0
		 *
		 * @param WP_REST_Request $request Full details about the request.
		 * @return WP_REST_Response|WP_Error Response object on success, or WP_Error object on failure.
		 */
		public function get_item( $request ) {
			$download = edd_get_download( $request['id'] );

			if ( ! $download ) {
				return $download;
			}

			$data     = $this->prepare_item_for_response( $download, $request );
			$response = rest_ensure_response( $data );

			return $response;
		}

		/**
		 * Prepares a single item output for response.
		 *
		 * @since 1.0.0
		 * @access public
		 *
		 * @param object          $item single item row data.
		 * @param WP_REST_Request $request Full details about the request.
		 * @return WP_REST_Response
		 */
		public function prepare_item_for_response( $item, $request ) {
			$data = array();

			$data['title'] = sprintf(
			/* translators: %s is a placeholder for the product name */
				_x( '%s Plans & Pricing', 'taxonomy general name', 'patterns-store' ),
				esc_html( $item->post_title )
			);
			$data['sub-title'] = __( 'Launch your website today. Choose a plan and get started.', 'patterns-store' );

			/* Pricing */
			$pricing = array();

			$pattern_kit = 0;

			$idx = 0;

			/* Main product */
			$pricing[ $idx ]['product-type-tab'] = '*';
			$pricing[ $idx ]['recurring-tab']    = '*';
			$pricing[ $idx ]['title']            = esc_html( $item->post_title );
			if ( $item->post_parent ) {
				$pricing[ $idx ]['plan-title'] = __( 'Pattern Plan', 'patterns-store' );

				$pattern_kit = $item->post_parent;

			} else {
				$pricing[ $idx ]['plan-title'] = __( 'Patterns Kit Plan', 'patterns-store' );
			}
			$pricing[ $idx ]['sub-title']         = __( '20% off', 'patterns-store' );
			$pricing[ $idx ]['pricing-html']      = edd_get_purchase_link( array( 'download_id' => $item->ID ) );
			$pricing[ $idx ]['pricing-main-desc'] = array(
				__( '1 Year Support', 'patterns-store' ),
				__( '1 Year Updates', 'patterns-store' ),
			);
			$pricing[ $idx ]['pricing-sub-desc']  = array(
				__( '12+ Widgets', 'patterns-store' ),
				__( 'Advanced Widgets Options', 'patterns-store' ),
			);

			/* Pattern Kit */
			if ( $pattern_kit ) {
				$pattern_kit_item = edd_get_download( $pattern_kit );

				if ( $pattern_kit_item ) {
					$idx++;
					$pricing[ $idx ]['product-type-tab']  = '*';
					$pricing[ $idx ]['recurring-tab']     = '*';
					$pricing[ $idx ]['title']             = esc_html( $pattern_kit_item->post_title );
					$pricing[ $idx ]['plan-title']        = __( 'Patterns Kit Plan', 'patterns-store' );
					$pricing[ $idx ]['sub-title']         = __( '20% off', 'patterns-store' );
					$pricing[ $idx ]['pricing-html']      = edd_get_purchase_link( array( 'download_id' => $pattern_kit_item->ID ) );
					$pricing[ $idx ]['pricing-main-desc'] = array(
						__( '1 Year Support', 'patterns-store' ),
						__( '1 Year Updates', 'patterns-store' ),
					);
					$pricing[ $idx ]['pricing-sub-desc']  = array(
						__( '12+ Widgets', 'patterns-store' ),
						__( 'Advanced Widgets Options', 'patterns-store' ),
					);
				}
			}

			/* All  pattern plan*/
			$all_access = absint( patterns_store_include()->get_settings()['products']['allAccess'] );
			if ( $all_access ) {
				$all_access_item = edd_get_download( $all_access );

				if ( $all_access_item ) {
					$idx++;

					$pricing[ $idx ]['product-type-tab']  = '*';
					$pricing[ $idx ]['recurring-tab']     = '*';
					$pricing[ $idx ]['title']             = esc_html( $all_access_item->post_title );
					$pricing[ $idx ]['plan-title']        = __( 'All access plan', 'patterns-store' );
					$pricing[ $idx ]['sub-title']         = __( '20% off', 'patterns-store' );
					$pricing[ $idx ]['pricing-html']      = edd_get_purchase_link( array( 'download_id' => $all_access_item->ID ) );
					$pricing[ $idx ]['pricing-main-desc'] = array(
						__( '1 Year Support', 'patterns-store' ),
						__( '1 Year Updates', 'patterns-store' ),
					);
					$pricing[ $idx ]['pricing-sub-desc']  = array(
						__( '12+ Widgets', 'patterns-store' ),
						__( 'Advanced Widgets Options', 'patterns-store' ),
					);
				}
			}

			$data['pricing'] = $pricing;

			// Wrap the data in a response object.
			$response = rest_ensure_response( $data );

			/**
			 * Filters the item data for a REST API response.
			 *
			 * @since 1.0.0
			 *
			 * @param WP_REST_Response $response The response object.
			 * @param Patterns_Store_Api_Pricing          $item     Item object.
			 * @param WP_REST_Request  $request  Request object.
			 */
			return apply_filters( "rest_prepare_{$this->type}", $response, $item, $request );
		}
		/**
		 * Retrieves the item's schema, conforming to JSON Schema.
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
				// Base properties for every Item.
				'properties' => array(
					'title'             => array(
						'description' => __( 'Main title', 'patterns-store' ),
						'type'        => array( 'string' ),
						'context'     => array( 'view', 'edit' ),
						'readonly'    => true,
					),
					'sub-title'         => array(
						'description' => __( 'Sub title', 'patterns-store' ),
						'type'        => array( 'string' ),
						'context'     => array( 'view', 'edit' ),
						'readonly'    => true,
					),
					'product-type-tabs' => array(
						'description' => __( 'Includes mainly Pattern, Pattern Kits and All Access Tab', 'patterns-store' ),
						'type'        => 'array',
						'context'     => array( 'view', 'edit' ),
						'readonly'    => true,
						'items'       => array(
							'type'       => 'object',
							'properties' => array(
								'properties' => array(
									'id'    => array(
										'description' => __( 'Tab id', 'patterns-store' ),
										'type'        => 'string',
										'context'     => array( 'view', 'edit' ),
									),
									'title' => array(
										'description' => __( 'Tab title', 'patterns-store' ),
										'type'        => 'string',
										'context'     => array( 'view', 'edit' ),
									),
								),
							),
						),

					),
					'recurring-tabs'    => array(
						'description' => __( 'Includes recurring period supported by EDD eg Weekly, Yearly for non-recurring Lifetime.', 'patterns-store' ),
						'type'        => 'array',
						'context'     => array( 'view', 'edit' ),
						'readonly'    => true,
						'items'       => array(
							'type'       => 'object',
							'properties' => array(
								'id'    => array(
									'description' => __( 'Tab id', 'patterns-store' ),
									'type'        => 'string',
									'context'     => array( 'view', 'edit' ),
								),
								'title' => array(
									'description' => __( 'Tab title', 'patterns-store' ),
									'type'        => 'string',
									'context'     => array( 'view', 'edit' ),
								),
							),
						),

					),
					'pricing'           => array(
						'description' => __( 'Pricing plan for product type tabs and recurring tab.', 'patterns-store' ),
						'type'        => 'array',
						'context'     => array( 'view', 'edit' ),
						'readonly'    => true,
						'items'       => array(
							'type'       => 'object',
							'properties' => array(
								'product-type-tab'  => array(
									'description' => __( 'Tab id of product type', 'patterns-store' ),
									'type'        => 'string',
									'context'     => array( 'view', 'edit' ),
								),
								'recurring-tab'     => array(
									'description' => __( 'Tab id of recurring', 'patterns-store' ),
									'type'        => 'string',
									'context'     => array( 'view', 'edit' ),
								),
								'title'             => array(
									'description' => __( 'Tab title', 'patterns-store' ),
									'type'        => 'string',
									'context'     => array( 'view', 'edit' ),
								),
								'plan-title'        => array(
									'description' => __( 'Plan title', 'patterns-store' ),
									'type'        => 'string',
									'context'     => array( 'view', 'edit' ),
								),
								'sub-title'         => array(
									'description' => __( 'Sub title', 'patterns-store' ),
									'type'        => 'string',
									'context'     => array( 'view', 'edit' ),
								),
								'pricing-html'      => array(
									'description' => __( 'Pricing HTML.', 'patterns-store' ),
									'type'        => 'string',
									'context'     => array( 'view', 'edit' ),
								),
								'pricing-main-desc' => array(
									'description' => __( 'Pricing main description.', 'patterns-store' ),
									'type'        => 'array',
									'items'       => array(
										'type' => 'string',
									),
									'context'     => array( 'view', 'edit' ),
								),
								'pricing-sub-desc'  => array(
									'description' => __( 'Pricing sub description.', 'patterns-store' ),
									'type'        => 'array',
									'items'       => array(
										'type' => 'string',
									),
									'context'     => array( 'view', 'edit' ),
								),
							),
						),

					),

				),
			);

			/**
			 * Filters the item's schema.
			 *
			 * @param array $schema Item schema data.
			 */

			$schema = apply_filters( "rest_{$this->type}_item_schema", $schema );

			$this->schema = $schema;

			return $this->add_additional_fields_schema( $this->schema );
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
	}
}

/**
 * Return instance of  Patterns_Store_Api_Pricing class
 *
 * @since 1.0.0
 *
 * @return Patterns_Store_Api_Pricing
 */
function patterns_store_api_pricing() {
	return Patterns_Store_Api_Pricing::get_instance();
}
patterns_store_api_pricing()->run();
