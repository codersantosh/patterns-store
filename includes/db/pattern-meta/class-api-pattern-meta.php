<?php // phpcs:ignore Class file names should be based on the class name with "class-" prepended.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/**
 * Custom Pattern Meta Api class
 *
 * @package Patterns Store
 * @subpackage Patterns_Store_Api_Pattern_Meta
 * @since 1.0.0
 */

/**
 * Everything related to Pattern Meta api.
 *
 * This class is for interacting with the pattern-meta database table with api request
 *
 * @since 1.0.0
 *
 * @package    Patterns_Store
 * @subpackage Patterns_Store_Api_Pattern_Meta
 * @author     codersantosh <codersantosh@gmail.com>
 *
 * @see Patterns_Store_Table_Pattern_Meta
 */

if ( ! class_exists( 'Patterns_Store_Api_Pattern_Meta' ) ) {
	/**
	 * Everything related to pattern-meta api.
	 *
	 * Parent class defines some basics, common functions and extends WP_Rest_Controller
	 * This class Patterns_Store_Api_Pattern_Meta does the real work
	 *
	 * @since 1.0.0
	 * @see Patterns_Store_Api and WP_Rest_Controller
	 */
	class Patterns_Store_Api_Pattern_Meta extends Patterns_Store_Api {

		/**
		 * Getting thing started.
		 *
		 * Get respective table name from respective class and set type to @var type,
		 * set @var rest_base
		 *
		 * @since 1.0.0
		 * @access public
		 * @see Patterns_Store_Api construct
		 * @return void.
		 */
		private function __construct() {
			parent::__construct();

			$this->type      = patterns_store_table_pattern_meta()->table_name;
			$this->rest_base = 'pattern-meta';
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
							'description' => __( 'Unique pattern id for the pattern-meta.', 'patterns-store' ),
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
		 * Checks if a given request has access to read pattern meta.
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
		 * Retrieves a single pattern meta.
		 *
		 * @since 1.0.0
		 *
		 * @param WP_REST_Request $request Full details about the request.
		 * @return WP_REST_Response|WP_Error Response object on success, or WP_Error object on failure.
		 */
		public function get_item( $request ) {
			$pattern_meta = patterns_store_table_pattern_meta()->get_by( 'pattern_id', absint( $request['id'] ) );

			if ( is_wp_error( $pattern_meta ) ) {
				return $pattern_meta;
			}

			$data     = $this->prepare_item_for_response( $pattern_meta, $request );
			$response = rest_ensure_response( $data );

			return $response;
		}

		/**
		 * Checks if a given request has access to update a pattern meta.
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
		 * Updates a single pattern meta.
		 *
		 * @since 1.0.0
		 * @access public
		 * @param WP_REST_Request $request Full details about the request.
		 * @return WP_REST_Response|WP_Error Response object on success, or WP_Error object on failure.
		 */
		public function update_item( $request ) {
			/* Update pricing data */
			if ( $request->get_param( 'is-pricing-data' ) ) {
				return $this->update_pricing( $request );
			}

			/* Update theme json css */
			if ( $request->get_param( 'is-theme-json-css' ) ) {
				return $this->update_css( $request );
			}

			$pattern_meta = patterns_store_table_pattern_meta()->get_by( 'pattern_id', absint( $request['pattern_id'] ) );

			if ( ! $pattern_meta ) {
				return new WP_Error(
					'rest_user_cannot_update_pattern_meta',
					__( 'Sorry, you are not allowed to edit this pattern meta.', 'patterns-store' ),
					array( 'status' => rest_authorization_required_code() )
				);
			}

			$prepared_pattern_meta = $this->prepare_item_for_database( $request );

			if ( is_wp_error( $prepared_pattern_meta ) ) {
				return new WP_Error(
					'rest_user_cannot_update_pattern_meta',
					__( 'Sorry, invalid data.', 'patterns-store' ),
					array( 'status' => rest_authorization_required_code() )
				);
			}
			$prepared_meta = wp_slash( (array) $prepared_pattern_meta );

			if ( isset( $pattern_meta->id ) && $pattern_meta->id ) {
				$pattern_meta_id = patterns_store_table_pattern_meta()->update(
					$pattern_meta->id,
					$prepared_meta
				);
			} else {
				$pattern_meta_id = patterns_store_table_pattern_meta()->insert( $prepared_meta );
			}

			if ( is_wp_error( $pattern_meta_id ) ) {
				if ( is_wp_error( $pattern_meta_id ) ) {
					return $pattern_meta_id;
				}
				return new WP_Error(
					'rest_user_cannot_update_pattern_meta',
					__( 'Sorry, you are not allowed to update this pattern meta.', 'patterns-store' ),
					array( 'status' => rest_authorization_required_code() )
				);
			}

			$pattern_meta = patterns_store_table_pattern_meta()->get_by( 'id', $pattern_meta_id );

			/** Same hook as insert */
			do_action( "rest_insert_{$this->type}", $pattern_meta, $request, true );

			$response = $this->prepare_item_for_response( $pattern_meta, $request );

			return rest_ensure_response( $response );
		}

		/**
		 * Updates a single pattern meta.
		 *
		 * @since 1.0.0
		 * @access public
		 * @param WP_REST_Request $request Full details about the request.
		 * @return WP_REST_Response|WP_Error Response object on success, or WP_Error object on failure.
		 */
		public function update_pricing( $request ) {
			$pattern_id   = absint( $request->get_param( 'pattern_id' ) );
			$product_type = sanitize_key( $request->get_param( 'product-type' ) );

			if ( ! $pattern_id || ! $product_type ) {
				if ( ! $pattern_id ) {
					return new WP_Error(
						'rest_user_cannot_update_pattern_price',
						__( 'Sorry, you are not allowed to edit this pattern.', 'patterns-store' ),
						array( 'status' => rest_authorization_required_code() )
					);
				}
			}
			$plans = array(
				array(
					'index'                                => 1,
					'name'                                 => __( 'Personal Plan', 'patterns-store' ),
					'amount'                               => 19.99,
					'patterns_store_item_activation_limit' => 1,
					'recurring'                            => 'yes',
					'trial-quantity'                       => '',
					'trial-unit'                           => 'day',
					'period'                               => 'year',
					'times'                                => 0,
					'signup_fee'                           => 0,
				),
				array(
					'index'                                => 2,
					'name'                                 => __( 'Professional Plan', 'patterns-store' ),
					'amount'                               => 49.99,
					'patterns_store_item_activation_limit' => 5,
					'recurring'                            => 'yes',
					'trial-quantity'                       => '',
					'period'                               => 'year',
					'times'                                => '',
					'signup_fee'                           => '',
				),
				array(
					'index'                                => 3,
					'name'                                 => __( 'Business Plan', 'patterns-store' ),
					'amount'                               => 99.99,
					'patterns_store_item_activation_limit' => 25,
					'recurring'                            => 'yes',
					'trial-quantity'                       => '',
					'period'                               => 'year',
					'times'                                => '',
					'signup_fee'                           => '',
				),
				array(
					'index'                                => 4,
					'name'                                 => __( 'Agency Plan', 'patterns-store' ),
					'amount'                               => 149.99,
					'patterns_store_item_activation_limit' => 0,
					'recurring'                            => 'yes',
					'trial-quantity'                       => '',
					'period'                               => 'year',
					'times'                                => '',
					'signup_fee'                           => '',
				),
				array(
					'index'                                => 5,
					'name'                                 => __( 'Personal Plan', 'patterns-store' ),
					'amount'                               => 29.99,
					'patterns_store_item_activation_limit' => 1,
					'recurring'                            => 'no',
				),
				array(
					'index'                                => 6,
					'name'                                 => __( 'Professional Plan', 'patterns-store' ),
					'amount'                               => 79.99,
					'patterns_store_item_activation_limit' => 5,
					'recurring'                            => 'no',
				),
				array(
					'index'                                => 7,
					'name'                                 => __( 'Business Plan', 'patterns-store' ),
					'amount'                               => 159.99,
					'patterns_store_item_activation_limit' => 25,
					'recurring'                            => 'no',
				),
				array(
					'index'                                => 8,
					'name'                                 => __( 'Agency Plan', 'patterns-store' ),
					'amount'                               => 249.99,
					'patterns_store_item_activation_limit' => 0,
					'recurring'                            => 'no',
				),
			);
			if ( 'pattern-kits' === $product_type ) {
				$plans[0]['amount'] = 24.99;
				$plans[1]['amount'] = 59.99;
				$plans[2]['amount'] = 119.99;
				$plans[3]['amount'] = 179.99;
				$plans[4]['amount'] = 34.99;
				$plans[5]['amount'] = 89.99;
				$plans[6]['amount'] = 169.99;
				$plans[7]['amount'] = 259.99;
			} elseif ( 'pattern' === $product_type ) {
				$plans[0]['amount'] = 9.99;
				$plans[1]['amount'] = 19.99;
				$plans[2]['amount'] = 39.99;
				$plans[3]['amount'] = 89.99;
				$plans[4]['amount'] = 24.99;
				$plans[5]['amount'] = 49.99;
				$plans[6]['amount'] = 89.99;
				$plans[7]['amount'] = 199.99;
			} elseif ( 'section' === $product_type ) {
				$plans[0]['amount'] = 5.99;
				$plans[1]['amount'] = 9.99;
				$plans[2]['amount'] = 17.99;
				$plans[3]['amount'] = 37.99;
				$plans[4]['amount'] = 14.99;
				$plans[5]['amount'] = 18.99;
				$plans[6]['amount'] = 34.99;
				$plans[7]['amount'] = 74.99;
			} elseif ( 'all-access' === $product_type ) {/* no other plans */
				$plans = array(
					array(
						'index'          => 0,
						'name'           => __( 'Annual Plan', 'patterns-store' ),
						'amount'         => 599.99,
						'patterns_store_item_activation_limit' => 0,
						'recurring'      => 'yes',
						'trial-quantity' => '',
						'period'         => 'year',
						'times'          => '',
						'signup_fee'     => '',
					),
					array(
						'index'     => 1,
						'name'      => __( 'Lifetime Plan', 'patterns-store' ),
						'amount'    => 1199.99,
						'patterns_store_item_activation_limit' => 0,
						'recurring' => 'no',
					),
				);
			}
			$new_plans = array();
			$i         = 1;
			foreach ( $plans as $plan ) {
				$new_plans[ $i ] = $plan;
				++$i;
			}

			$plans = apply_filters( 'patterns_store_default_edd_variable_prices', $new_plans, $request );

			update_post_meta( $pattern_id, '_edd_product_type', 'service' );
			update_post_meta( $pattern_id, '_variable_pricing', true );
			update_post_meta( $pattern_id, 'edd_variable_prices', $plans );

			$pattern_prices = get_post_meta( $pattern_id, 'edd_variable_prices', true );
			if ( ! $pattern_prices ) {
				return new WP_Error(
					'rest_user_cannot_update_pattern_meta',
					__( 'Sorry, you are not allowed to update this pattern meta.', 'patterns-store' ),
					array( 'status' => rest_authorization_required_code() )
				);

			}

			return rest_ensure_response( $pattern_prices );
		}

		/**
		 * Get CSS without empty selector
		 * Call after minification of CSS
		 *
		 * @since    1.0.0
		 * @access   public
		 *
		 * @param string $minified_css CSS.
		 * @return string
		 */
		public function get_css_without_empty_selector_after_minify( $minified_css ) {
			$css_explode        = explode( '}', $minified_css );
			$result             = '';
			$double_braces_open = false;
			foreach ( $css_explode as $index => $item ) {
				/*check if double braces*/
				$is_double_braces = substr_count( $item, '{' ) > 1;
				if ( $is_double_braces || ( '' !== $item && '{' !== substr( $item, -1 ) ) ) {
					if ( $is_double_braces ) {
						$inner_explode = explode( '{', $item );/*max 0,1,2 array,2optional if css property present*/
						$inner_item    = $inner_explode[0] . '{';
						if ( isset( $inner_explode[2] ) && '' !== $inner_explode[2] ) {
							$inner_item .= $inner_explode[1] . '{' . $inner_explode[2] . '}';
						}
						$result .= $inner_item;
					} else {
						$result .= $item . '}';
					}

					/*check if double braces*/
					if ( $is_double_braces ) {
						$double_braces_open = true;
					}
				}
				/*close double braces*/
				if ( $double_braces_open && '' !== $item ) {
					$result            .= '}';
					$double_braces_open = false;
				}

				/*
				How about more than double braces
				Not needed for now
				*/
			}
			return $result;
		}

		/**
		 * Minify CSS
		 *
		 * @since    1.0.0
		 * @access   public
		 *
		 * @param string $css CSS.
		 * @return string
		 */
		public function minify_css( $css = '' ) {

			// Return if no CSS.
			if ( ! $css ) {
				return '';
			}

			// remove comments.
			$css = preg_replace( '!/\*[^*]*\*+([^/][^*]*\*+)*/!', '', $css );

			// Normalize whitespace.
			$css = preg_replace( '/\s+/', ' ', $css );

			// Remove ; before }.
			$css = preg_replace( '/;(?=\s*})/', '', $css );

			// Remove space after , : ; { } */ >.
			$css = preg_replace( '/(,|:|;|\{|}|\*\/|>) /', '$1', $css );

			// Remove space before , ; { }.
			$css = preg_replace( '/ (,|;|\{|})/', '$1', $css );

			// Strips leading 0 on decimal values (converts 0.5px into .5px).
			$css = preg_replace( '/(:| )0\.([0-9]+)(%|em|ex|px|in|cm|mm|pt|pc)/i', '${1}.${2}${3}', $css );

			// Strips units if value is 0 (converts 0px to 0).
			$css = preg_replace( '/(:| )(\.?)0(%|em|ex|px|in|cm|mm|pt|pc)/i', '${1}0', $css );

			// Trim.
			$css = trim( $css );

			/*
			Double call it to fix media query issue
			get_css_without_empty_selector
			*/
			$css = $this->get_css_without_empty_selector_after_minify( $css );
			$css = $this->get_css_without_empty_selector_after_minify( $css );

			// Return minified CSS.
			return $css;
		}

		/**
		 * Create CSS file or update css file from theme json.
		 *
		 * @since 1.0.0
		 * @access public
		 * @param WP_REST_Request $request Full details about the request.
		 * @return WP_REST_Response|WP_Error Response object on success, or WP_Error object on failure.
		 */
		public function update_css( $request ) {
			$pattern_id = absint( $request->get_param( 'pattern_id' ) );

			if ( ! $pattern_id ) {
					return new WP_Error(
						'rest_user_cannot_update_pattern_price',
						__( 'Sorry, you are not allowed to edit this pattern.', 'patterns-store' ),
						array( 'status' => rest_authorization_required_code() )
					);
			}

			$message       = array();
			$generated_css = '';

			try {
				$theme_json = patterns_store_sanitize_theme_json( $request->get_param( 'theme-json' ) );
				if ( ! $theme_json ) {
					throw new Exception( esc_html__( 'Invalid or empty theme.json.', 'patterns-store' ) );
				}

				$theme_json_css = patterns_store_get_theme_json_style( $theme_json );
				if ( ! $theme_json_css ) {
					throw new Exception( esc_html__( 'Empty CSS.', 'patterns-store' ) );
				}

				$minified_css = $this->minify_css( $theme_json_css );
				if ( ! $minified_css ) {
					throw new Exception( esc_html__( 'Empty minified CSS.', 'patterns-store' ) );
				}

				$file_system = patterns_store_file_system();
				$upload_dir  = wp_upload_dir();

				/* First check if style with the post id present */
				$css_prefix = $pattern_id;
				$css_path   = $upload_dir['basedir'] . '/patterns-store/p-' . $css_prefix . '.css';

				$dir = trailingslashit( $upload_dir['basedir'] ) . 'patterns-store' . DIRECTORY_SEPARATOR;

				if ( ! $file_system->is_dir( $dir ) ) {
					$message[] = $dir . __( ' not exists', 'patterns-store' );
					if ( $file_system->mkdir( $dir ) ) {
						$message[] = $dir . __( ' created', 'patterns-store' );
					} else {
						$message[] = $dir . __( ' create permission issue', 'patterns-store' );
					}
				}
				if ( ! $file_system->put_contents( $css_path, $minified_css, 0644 ) ) {
					$message[] = __( 'Permission denied to create css file ', 'patterns-store' ) . 'p-' . $post_id . '.css';
				} else {
					$generated_css = $file_system->get_contents( $css_path );
				}
			} catch ( Exception $e ) {
				$message[] = $e->getMessage();
			}

			return rest_ensure_response(
				array(
					'generated_css' => $generated_css,
					'message'       => $message,
				)
			);
		}

		/**
		 * Prepares a single pattern meta output for response.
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

			$data['id'] = absint( $item->id );

			$data['theme_json'] = '';
			if ( $item->theme_json ) {
				$theme_json         = json_decode( stripslashes( $item->theme_json ), true );
				$theme_json         = WP_Theme_JSON::remove_insecure_properties( $theme_json );
				$data['theme_json'] = wp_json_encode( $theme_json );
			}

			$data['generated_css'] = '';
			if ( $item->pattern_id ) {
				$file_system = patterns_store_file_system();
				$upload_dir  = wp_upload_dir();

				$css_prefix = absint( $item->pattern_id );
				$css_path   = $upload_dir['basedir'] . '/patterns-store/p-' . $css_prefix . '.css';

				if ( file_exists( $css_path ) ) {
					$data['generated_css'] = wp_strip_all_tags( $file_system->get_contents( $css_path ) );
				}
			}

			$data['image_sources']        = esc_html( $item->image_sources );
			$data['viewport_width']       = esc_html( $item->viewport_width );
			$data['block_types']          = esc_html( $item->block_types );
			$data['wp_locale']            = esc_html( $item->wp_locale );
			$data['wp_version']           = esc_html( $item->wp_version );
			$data['contains_block_types'] = esc_html( $item->contains_block_types );
			$data['footnotes']            = esc_html( $item->footnotes );
			$data['created_at']           = esc_html( $item->created_at );
			$data['updated_at']           = esc_html( $item->updated_at );
			$data['ip_address']           = patterns_store_sanitize_ip( $item->ip_address );
			$data['pattern_id']           = absint( $item->pattern_id );

			/* Extra data fro our app */
			$data['created_details'] = array(
				'date' => esc_html( $item->created_at ),
				'ago'  => sprintf(
				/* translators: time */
					esc_html__( '%s ago', 'patterns-store' ),
					human_time_diff( strtotime( $item->created_at ) )
				),
			);
			$data['updated_details'] = array(
				'date' => esc_html( $item->updated_at ),
				'ago'  => sprintf(
				/* translators: time */
					esc_html__( '%s ago', 'patterns-store' ),
					human_time_diff( strtotime( $item->updated_at ) )
				),
			);

			// Wrap the data in a response object.
			$response = rest_ensure_response( $data );

			/**
			 * Filters the pattern meta data for a REST API response.
			 *
			 * The dynamic portion of the hook name, `$this->type`, refers to the patterns_store_table_pattern_meta()->table_name.
			 *
			 * @since 1.0.0
			 *
			 * @param WP_REST_Response $response The response object.
			 * @param patterns_store_table_pattern_meta          $item     Pattern meta  object.
			 * @param WP_REST_Request  $request  Request object.
			 */
			return apply_filters( "rest_prepare_{$this->type}", $response, $item, $request );
		}

		/**
		 * Retrieves the pattern meta's schema, conforming to JSON Schema.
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
				// Base properties for every pattern meta.
				'properties' => array(
					'id'                   => array(
						'description' => __( 'Unique identifier for the pattern meta.', 'patterns-store' ),
						'type'        => 'integer',
						'context'     => array( 'view', 'edit' ),
						'readonly'    => true,
					),
					'theme_json'           => array(
						'description' => __( 'Custom theme json used in the pattern.', 'patterns-store' ),
						'type'        => 'string',
						'context'     => array( 'view', 'edit' ),
						'arg_options' => array(
							'sanitize_callback' => 'patterns_store_sanitize_theme_json',
						),
					),
					'image_sources'        => array(
						'description' => __( 'Image sources used in pattern.', 'patterns-store' ),
						'type'        => 'string',
						'context'     => array( 'view', 'edit' ),
					),
					'viewport_width'       => array(
						'description' => __( 'Pattern view port width.', 'patterns-store' ),
						'type'        => 'string',
						'context'     => array( 'view', 'edit' ),
					),
					'block_types'          => array(
						'description' => __( 'Pattern block types.', 'patterns-store' ),
						'type'        => 'string',
						'context'     => array( 'view', 'edit' ),
					),
					'wp_locale'            => array(
						'description' => __( 'Pattern language.', 'patterns-store' ),
						'type'        => 'string',
						'context'     => array( 'view', 'edit' ),
					),
					'wp_version'           => array(
						'description' => __( 'Pattern lest WordPress version.', 'patterns-store' ),
						'type'        => 'string',
						'context'     => array( 'view', 'edit' ),
					),
					'contains_block_types' => array(
						'description' => __( 'Pattern contain block types.', 'patterns-store' ),
						'type'        => 'string',
						'context'     => array( 'view', 'edit' ),
					),
					'footnotes'            => array(
						'description' => __( 'Pattern footnotes.', 'patterns-store' ),
						'type'        => 'string',
						'context'     => array( 'view', 'edit' ),
					),

					'created_at'           => array(
						'description' => __( "The date the pattern-meta was published, in the site's timezone.", 'patterns-store' ),
						'type'        => 'string',
						'format'      => 'date-time',
						'context'     => array( 'view', 'edit' ),
						'readonly'    => true,
					),
					'updated_at'           => array(
						'description' => __( "The date the pattern-meta was updated, in the site's timezone.", 'patterns-store' ),
						'type'        => 'string',
						'format'      => 'date-time',
						'context'     => array( 'view', 'edit' ),
						'readonly'    => true,
					),
					'ip_address'           => array(
						'description' => __( 'The IP address of the pattern created.', 'patterns-store' ),
						'type'        => 'string',
						'context'     => array( 'view', 'edit' ),
						'arg_options' => array(
							'sanitize_callback' => 'patterns_store_sanitize_ip',
						),
						'readonly'    => true,
					),
					'pattern_id'           => array(
						'description' => __( 'Pattern id', 'patterns-store' ),
						'type'        => 'integer',
						'context'     => array( 'view', 'edit' ),
					),
				),
			);

			/**
			 * Filters the pattern-meta's schema.
			 *
			 * @param array $schema Item schema data.
			 */
			$schema = apply_filters( "rest_{$this->type}_item_schema", $schema );

			return $this->add_additional_fields_schema( $schema );
		}



		/**
		 * Prepares a single pattern-meta for create or update.
		 *
		 * @since 1.0.0
		 * @access public
		 * @param WP_REST_Request $request Request object.
		 * @return stdClass|WP_Error patterns_store_table_pattern_meta object or WP_Error.
		 */
		protected function prepare_item_for_database( $request ) {
			$prepared_pattern_meta = new stdClass();
			$schema                = $this->get_item_schema();

			/*Image sources.*/
			if ( ! empty( $schema['properties']['theme_json'] ) && isset( $request['theme_json'] ) ) {
				$prepared_pattern_meta->theme_json = $request['theme_json'];
			}

			/*Image sources.*/
			if ( ! empty( $schema['properties']['image_sources'] ) && isset( $request['image_sources'] ) ) {
				$prepared_pattern_meta->image_sources = $request['image_sources'];
			}

			/*Viewport width.*/
			if ( ! empty( $schema['properties']['viewport_width'] ) && isset( $request['viewport_width'] ) ) {
				$prepared_pattern_meta->viewport_width = $request['viewport_width'];
			}

			/*Block types.*/
			if ( ! empty( $schema['properties']['block_types'] ) && isset( $request['block_types'] ) ) {
				$prepared_pattern_meta->block_types = $request['block_types'];
			}

			/*wp locale.*/
			if ( ! empty( $schema['properties']['wp_locale'] ) && isset( $request['wp_locale'] ) ) {
				$prepared_pattern_meta->wp_locale = $request['wp_locale'];
			}

			/*wp version.*/
			if ( ! empty( $schema['properties']['wp_version'] ) && isset( $request['wp_version'] ) ) {
				$prepared_pattern_meta->wp_version = $request['wp_version'];
			}

			/*contains_block_types.*/
			if ( ! empty( $schema['properties']['contains_block_types'] ) && isset( $request['contains_block_types'] ) ) {
				$prepared_pattern_meta->contains_block_types = $request['contains_block_types'];
			}

			/*footnotes.*/
			if ( ! empty( $schema['properties']['footnotes'] ) && isset( $request['footnotes'] ) ) {
				$prepared_pattern_meta->footnotes = $request['footnotes'];
			}

			/*footnotes.*/
			if ( ! empty( $schema['properties']['footnotes'] ) && isset( $request['footnotes'] ) ) {
				$prepared_pattern_meta->footnotes = $request['footnotes'];
			}

			/*created_at.*/
			if ( ! empty( $schema['properties']['created_at'] ) && ! empty( $request['created_at'] ) ) {
				if ( '0000-00-00 00:00:00' !== $request['created_at'] ) {
					$prepared_pattern_meta->created_at = $request['created_at'];
				}
			} elseif ( ! $prepared_pattern_meta->id ) {
				$prepared_pattern_meta->created_at = gmdate( 'Y-m-d H:i:s' );
			}

			/*updated_at.*/
			$prepared_pattern_meta->updated_at = gmdate( 'Y-m-d H:i:s' );

			/*ip address.*/
			$prepared_pattern_meta->ip_address = patterns_store_api_get_ip_address( $request );

			/*pattern_id.*/
			if ( isset( $schema['properties']['pattern_id'], $request['pattern_id'] ) ) {
				$prepared_pattern_meta->pattern_id = $request['pattern_id'];
			}

			/**
			 * Filters a pattern meta before it is inserted via the REST API.
			 *
			 * @since 1.0.0
			 *
			 * @param stdClass        $prepared_pattern_meta An object representing a single pattern meta prepared
			 *                                       for inserting or updating the database.
			 * @param WP_REST_Request $request       Request object.
			 */
			return apply_filters( "rest_pre_insert_{$this->type}", $prepared_pattern_meta, $request );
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
 * Return instance of  Patterns_Store_Api_Pattern_Meta class
 *
 * @since 1.0.0
 *
 * @return Patterns_Store_Api_Pattern_Meta
 */
function patterns_store_api_pattern_meta() {//phpcs:ignore
	return Patterns_Store_Api_Pattern_Meta::get_instance();
}
patterns_store_api_pattern_meta()->run();
