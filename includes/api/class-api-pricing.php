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
		 * Get Purchase Link from edd_get_purchase_link
		 *
		 * @since 1.0.0
		 * @access public
		 *
		 * @param int $download_id download_id.
		 * @param int $price_id price id.
		 * @return string $purchase_form from EDD
		 */
		public function get_purchase_link( $download_id, $price_id = 0 ) {

			$args = array(
				'download_id' => $download_id,
				'price'       => false,
			);
			if ( ! patterns_store_include()->get_settings()['products']['offDirect'] ) {
				$args['direct'] = 'true';
			}
			if ( $price_id ) {
				$args['price_id'] = $price_id;
			}

			return edd_get_purchase_link( apply_filters( 'patterns_store_get_purchase_link', $args ) );
		}

		/**
		 * Get formatted price
		 *
		 * @since 1.0.0
		 * @access public
		 *
		 * @param int $price price.
		 * @return string Price with currency.
		 */
		public function get_formatted_price( $price ) {
			return html_entity_decode( edd_currency_filter( '' ) ) . edd_format_amount( $price );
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

			$is_all_access_product = false;

			$setting_data = patterns_store_include()->get_settings();
			$product_data = $setting_data['products'];
			$pricing_data = $setting_data['pricing'];

			$all_access = absint( $pricing_data['allAccess'] );
			if ( $all_access === $item->ID ) {
				$is_all_access_product = true;
			}

			$off_kits = rest_sanitize_boolean( $product_data['offKits'] );

			$column_view = $pricing_data['planView']['column'];
			$on_license  = $pricing_data['onLicense'];

			$idx = 0;

			$data = array();

			/* When pattern kits is disabled, always pattern */
			if ( $off_kits ) {
				$product_type = 'pattern';
			} else {
				$product_type = $item->post_parent ? 'pattern' : 'pattern-kit';
			}

			/* Initial Product */
			$data['initial'] = array(
				'product-type' => $product_type,
			);

			/* For filtering */
			$filter_product_type = array();
			$filter_licenses     = array();
			$filter_recurring    = array();

			/* Pricing filters columns */
			$pricing_filter = array();

			$variable_price = $item->prices;

			$filter_product_type[] = $product_type;

			/* if product has variation */
			if ( 'variation' === $column_view && $variable_price ) {

				if ( ! $is_all_access_product ) {
					/* Main product */
					foreach ( $variable_price as $key => $variable ) {
						$pricing_filter[ $idx ]['pricing-html'] = $this->get_purchase_link( $item->ID, $variable['index'] );

						$pricing_filter[ $idx ]['product-type'] = $product_type;
						$pricing_filter[ $idx ]['price']        = $this->get_formatted_price( $variable['amount'] );

						if ( $on_license ) {
							$activation_limit                  = isset( $variable['patterns_store_item_activation_limit'] ) ? $variable['patterns_store_item_activation_limit'] : 0;
							$pricing_filter[ $idx ]['license'] = absint( $activation_limit );
							$filter_licenses[]                 = absint( $activation_limit );
						}

						if ( class_exists( 'EDD_Recurring' ) ) {
							$recurring_period                    = isset( $variable['period'] ) ? $variable['period'] : 'lifetime';
							$pricing_filter[ $idx ]['recurring'] = esc_attr( $recurring_period );
							$filter_recurring[]                  = esc_attr( $recurring_period );
						}

						++$idx;
					}

					/* Get pattern Kit from pattern*/
					if ( 'pattern' === $product_type && ! $off_kits ) {
						$pattern_kit_item = edd_get_download( $item->post_parent );

						if ( $pattern_kit_item ) {
							$filter_product_type[] = 'pattern-kit';

							$pattern_kit_variable_price = $pattern_kit_item->prices;
							if ( ! $pattern_kit_variable_price ) {
								$pricing_filter[ $idx ]['pricing-html'] = $this->get_purchase_link( $pattern_kit_item->ID );
								$pricing_filter[ $idx ]['product-type'] = 'pattern-kit';
								$pricing_filter[ $idx ]['price']        = $this->get_formatted_price( $pattern_kit_item->price );

								++$idx;

							} else {
								foreach ( $pattern_kit_variable_price as $key => $variable ) {
									$pricing_filter[ $idx ]['pricing-html'] = $this->get_purchase_link( $pattern_kit_item->ID, $variable['index'] );

									$pricing_filter[ $idx ]['product-type'] = 'pattern-kit';
									$pricing_filter[ $idx ]['price']        = $this->get_formatted_price( $variable['amount'] );

									if ( $on_license ) {
										$activation_limit                  = isset( $variable['patterns_store_item_activation_limit'] ) ? $variable['patterns_store_item_activation_limit'] : 0;
										$pricing_filter[ $idx ]['license'] = absint( $activation_limit );
										$filter_licenses[]                 = absint( $activation_limit );
									}

									if ( class_exists( 'EDD_Recurring' ) ) {
										$recurring_period                    = isset( $variable['period'] ) ? $variable['period'] : 'lifetime';
										$pricing_filter[ $idx ]['recurring'] = esc_attr( $recurring_period );
										$filter_recurring[]                  = esc_attr( $recurring_period );
									}

									++$idx;
								}
							}
						}
					}
				}

				/* All pattern plan*/
				if ( $all_access ) {
					$all_access_item = edd_get_download( $all_access );

					if ( $all_access_item ) {
						$filter_product_type[] = 'all-access';

						$pattern_kit_variable_price = $all_access_item->prices;
						if ( ! $pattern_kit_variable_price ) {
							$pricing_filter[ $idx ]['pricing-html'] = $this->get_purchase_link( $all_access_item->ID );
							$pricing_filter[ $idx ]['product-type'] = 'all-access';
							$pricing_filter[ $idx ]['price']        = $this->get_formatted_price( $all_access_item->price );

							++$idx;

						} else {
							foreach ( $pattern_kit_variable_price as $key => $variable ) {
								$pricing_filter[ $idx ]['pricing-html'] = $this->get_purchase_link( $all_access_item->ID, $variable['index'] );

								$pricing_filter[ $idx ]['product-type'] = 'all-access';
								$pricing_filter[ $idx ]['price']        = $this->get_formatted_price( $variable['amount'] );

								if ( $on_license ) {
									$activation_limit                  = isset( $variable['patterns_store_item_activation_limit'] ) ? $variable['patterns_store_item_activation_limit'] : 0;
									$pricing_filter[ $idx ]['license'] = absint( $activation_limit );
									$filter_licenses[]                 = absint( $activation_limit );
								}

								if ( class_exists( 'EDD_Recurring' ) ) {
									$recurring_period                    = isset( $variable['period'] ) ? $variable['period'] : 'lifetime';
									$pricing_filter[ $idx ]['recurring'] = esc_attr( $recurring_period );
									$filter_recurring[]                  = esc_attr( $recurring_period );
								}

								++$idx;
							}
						}
					}
				}
			} else { /* if product doesnot have variation */

				if ( ! $is_all_access_product ) {
					/* Main product */
					$pricing_filter[ $idx ]['pricing-html'] = $this->get_purchase_link( $item->ID );
					$pricing_filter[ $idx ]['product-type'] = $product_type;
					$pricing_filter[ $idx ]['price']        = $this->get_formatted_price( $item->price );

					/* Pattern Kit */
					if ( 'pattern' === $product_type ) {
						$pattern_kit_item = edd_get_download( $item->post_parent );
						if ( $pattern_kit_item ) {
							$filter_product_type[] = 'pattern-kit';

							++$idx;
							$pricing_filter[ $idx ]['pricing-html'] = $this->get_purchase_link( $pattern_kit_item->ID );
							$pricing_filter[ $idx ]['product-type'] = 'pattern-kit';
							$pricing_filter[ $idx ]['price']        = $this->get_formatted_price( $pattern_kit_item->price );

						}
					}
				}

				/* All  pattern plan*/
				if ( $all_access ) {
					$all_access_item = edd_get_download( $all_access );

					if ( $all_access_item ) {
						$filter_product_type[] = 'all-access';

						++$idx;
						$pricing_filter[ $idx ]['pricing-html'] = $this->get_purchase_link( $all_access_item->ID );
						$pricing_filter[ $idx ]['product-type'] = 'all-access';
						$pricing_filter[ $idx ]['price']        = $this->get_formatted_price( $all_access_item->price );

					}
				}
			}

			/* Filter data */
			if ( $filter_recurring ) {
				$filter_recurring = array_values( array_unique( $filter_recurring ) );

				if ( ! in_array( 'lifetime', $filter_recurring, true ) ) {
					$filter_recurring[] = 'lifetime';
				}
			}
			$data['filter_product_types'] = array_values( array_unique( $filter_product_type ) );
			$data['filter_licenses']      = array_values( array_unique( $filter_licenses ) );
			$data['filter_recurring']     = $filter_recurring;

			/* Pricing filter */
			$data['filter'] = $pricing_filter;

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
					'initial'              => array(
						'description' => __( 'Initial product details which request for the pricing.', 'patterns-store' ),
						'type'        => 'array',
						'context'     => array( 'view', 'edit' ),
						'readonly'    => true,
						'items'       => array(
							'type'       => 'object',
							'properties' => array(
								'properties' => array(
									'product-type' => array(
										'description' => __( 'Product type.', 'patterns-store' ),
										'type'        => 'string',
										'context'     => array( 'view', 'edit' ),
									),
								),
							),
						),
					),
					'filter'               => array(
						'description' => __( 'Pricing column with the filter data and checkout html.', 'patterns-store' ),
						'type'        => 'array',
						'context'     => array( 'view', 'edit' ),
						'readonly'    => true,
						'items'       => array(
							'type'       => 'object',
							'properties' => array(
								'pricing-html' => array(
									'description' => __( 'Pricing HTML.', 'patterns-store' ),
									'type'        => 'string',
									'context'     => array( 'view', 'edit' ),
								),
								'product-type' => array(
									'description' => __( 'Product type.', 'patterns-store' ),
									'type'        => 'string',
									'context'     => array( 'view', 'edit' ),
								),
								'price'        => array(
									'description' => __( 'Product price.', 'patterns-store' ),
									'type'        => 'string',
									'context'     => array( 'view', 'edit' ),
								),
								'license'      => array(
									'description' => __( 'Product activation limit.', 'patterns-store' ),
									'type'        => 'string',
									'context'     => array( 'view', 'edit' ),
								),
								'recurring'    => array(
									'description' => __( 'Product recurring.', 'patterns-store' ),
									'type'        => 'string',
									'context'     => array( 'view', 'edit' ),
								),

							),
						),
					),
					'filter_product_types' => array(
						'description' => __( 'Available products for filtering.', 'patterns-store' ),
						'type'        => 'array',
						'context'     => array( 'view', 'edit' ),
						'readonly'    => true,
						'items'       => array(
							'type' => 'string',
						),
					),
					'filter_licenses'      => array(
						'description' => __( 'Available license for filtering.', 'patterns-store' ),
						'type'        => 'array',
						'context'     => array( 'view', 'edit' ),
						'readonly'    => true,
						'items'       => array(
							'type' => 'string',
						),
					),
					'filter_recurring'     => array(
						'description' => __( 'Available recurring period for filtering.', 'patterns-store' ),
						'type'        => 'array',
						'context'     => array( 'view', 'edit' ),
						'readonly'    => true,
						'items'       => array(
							'type' => 'string',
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
function patterns_store_api_pricing() {//phpcs:ignore
	return Patterns_Store_Api_Pricing::get_instance();
}
patterns_store_api_pricing()->run();
