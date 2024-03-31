<?php // phpcs:ignore Class file names should be based on the class name with "class-" prepended.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/**
 * Custom Site Api class
 *
 * @package Patterns Store
 * @subpackage Patterns_Store_Api_Sites
 * @since 1.0.0
 */

/**
 * Everything related to site api.
 *
 * This class is for interacting with the sites' database table with api request
 *
 * @since 1.0.0
 *
 * @package    Patterns_Store
 * @subpackage Patterns_Store_Api_Sites
 * @author     codersantosh <codersantosh@gmail.com>
 *
 * @see Patterns_Store_Table_Sites
 */

if ( ! class_exists( 'Patterns_Store_Api_Sites' ) ) {
	/**
	 * Everything related to site api.
	 *
	 * Parent class defines some basics, common functions and extends WP_Rest_Controller
	 * This class Patterns_Store_Api_Sites does the real work
	 *
	 * @since 1.0.0
	 * @see Patterns_Store_Api and WP_Rest_Controller
	 */
	class Patterns_Store_Api_Sites extends Patterns_Store_Api {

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

			$this->type      = patterns_store_table_sites()->table_name;
			$this->rest_base = 'sites';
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
				'/' . $this->rest_base,
				array(
					array(
						'methods'             => WP_REST_Server::READABLE,
						'callback'            => array( $this, 'get_items' ),
						'permission_callback' => array( $this, 'get_items_permissions_check' ),
						'args'                => $this->get_collection_params(),
					),
					array(
						'methods'             => WP_REST_Server::CREATABLE,
						'callback'            => array( $this, 'create_item' ),
						'permission_callback' => array( $this, 'create_item_permissions_check' ),
						'args'                => rest_get_endpoint_args_for_schema( $this->get_item_schema(), WP_REST_Server::CREATABLE ),
					),
					'allow_batch' => $this->allow_batch,
					'schema'      => array( $this, 'get_item_schema' ),
				)
			);

			register_rest_route(
				$namespace,
				'/' . $this->rest_base . '/(?P<id>[\d]+)',
				array(
					'args'        => array(
						'id' => array(
							'description' => __( 'Unique identifier for the site.', 'patterns-store' ),
							'type'        => 'integer',
						),
					),
					array(
						'methods'             => WP_REST_Server::EDITABLE,
						'callback'            => array( $this, 'update_item' ),
						'permission_callback' => array( $this, 'update_item_permissions_check' ),
						'args'                => rest_get_endpoint_args_for_schema( $this->get_item_schema(), WP_REST_Server::EDITABLE ),
					),
					array(
						'methods'             => WP_REST_Server::DELETABLE,
						'callback'            => array( $this, 'delete_item' ),
						'permission_callback' => array( $this, 'delete_item_permissions_check' ),
					),
					'allow_batch' => $this->allow_batch,
					'schema'      => array( $this, 'get_item_schema' ),
				)
			);
		}


		/**
		 * Checks if a given request has access to read sites.
		 *
		 * @since 1.0.0
		 * @access public
		 * @param WP_REST_Request $request Full details about the request.
		 * @return boolean
		 */
		public function get_items_permissions_check( $request ) {
			return true;
			return current_user_can( 'manage_options' );
		}

		/**
		 * Get Items
		 *
		 * @since 1.0.0
		 * @access public
		 * @param WP_REST_Request $request Full details about the request.
		 * @return WP_REST_Response|WP_Error Response object on success, or WP_Error object on failure.
		 */
		public function get_items( $request ) {

			// Ensure a search string is set in case the orderby is set to 'relevance'.
			if ( ! empty( $request['orderby'] ) && 'relevance' === $request['orderby'] && empty( $request['search'] ) ) {
				return new WP_Error(
					'rest_no_search_site_defined',
					__( 'You need to define a search site to order by relevance.', 'patterns-store' ),
					array( 'status' => 400 )
				);
			}

			// Ensure an include parameter is set in case the orderby is set to 'include'.
			if ( ! empty( $request['orderby'] ) && 'include' === $request['orderby'] && empty( $request['include'] ) ) {
				return new WP_Error(
					'rest_orderby_include_missing_include',
					__( 'You need to define an include parameter to order by include.', 'patterns-store' ),
					array( 'status' => 400 )
				);
			}

			// Retrieve the list of registered collection query parameters.
			$registered = $this->get_collection_params();

			$args = array();

			/*
			 * We only take parameters exists on Patterns_Store_Query_Sites->query_var_defaults
			 * set the parameter's value on the query $args.
			*/
			$parameter_mappings = patterns_store_query_sites()->query_var_defaults;

			foreach ( $parameter_mappings as $api_param => $wp_param ) {
				if ( isset( $registered[ $api_param ], $request[ $api_param ] ) ) {
					$args[ $api_param ] = $request[ $api_param ];
				}
			}

			/**
			 * Filters Patterns_Store_Query_Sites arguments when querying sites via the REST API.
			 *
			 * @param array           $args    Array of arguments for Patterns_Store_Query_Sites.
			 * @param WP_REST_Request $request The REST API request.
			 */
			$query_args = apply_filters( "rest_{$this->type}_query", $args, $request );

			$sites = array();

			$sites_query = new Patterns_Store_Query_Sites( $query_args );

			if ( $sites_query->have_items() ) {
				while ( $sites_query->have_items() ) {
					$sites_query->the_item();
					$data    = $this->prepare_item_for_response( $sites_query->item, $request );
					$sites[] = $this->prepare_response_for_collection( $data );
				}
			}

			$page        = (int) $query_args['page'];
			$total_sites = $sites_query->found_items;

			if ( $total_sites < 1 ) {
				// Out-of-bounds, run the query again without LIMIT for total count.
				unset( $query_args['page'] );

				$query_args['count'] = true;
				$total_sites         = patterns_store_query_sites()->query( $query_args );
			}

			$max_pages = ceil( $total_sites / (int) $sites_query->query_vars['per_page'] );

			if ( $page > $max_pages && $total_sites > 0 ) {
				return new WP_Error(
					'rest_site_invalid_page_number',
					__( 'The page number requested is larger than the number of pages available.', 'patterns-store' ),
					array( 'status' => 400 )
				);
			}

			$response = rest_ensure_response( $sites );

			$response->header( 'X-WP-Total', (int) $total_sites );
			$response->header( 'X-WP-TotalPages', (int) $max_pages );

			/*All sites count without dependence of query args*/
			$all_site_count = patterns_store_query_sites()->query(
				array(
					'count' => true,
				)
			);

			$response->header( 'X-WP-Count-All', (int) $all_site_count );

			$request_params = $request->get_query_params();
			$base           = add_query_arg( urlencode_deep( $request_params ), rest_url( sprintf( '%s/%s', $this->namespace, $this->rest_base ) ) );

			if ( $page > 1 ) {
				$prev_page = $page - 1;

				if ( $prev_page > $max_pages ) {
					$prev_page = $max_pages;
				}

				$prev_link = add_query_arg( 'page', $prev_page, $base );
				$response->link_header( 'prev', $prev_link );
			}
			if ( $max_pages > $page ) {
				$next_page = $page + 1;
				$next_link = add_query_arg( 'page', $next_page, $base );

				$response->link_header( 'next', $next_link );
			}

			return $response;
		}

		/**
		 * Checks if a given request has access to create a site.
		 *
		 * @since 1.0.0
		 * @access public
		 * @param WP_REST_Request $request Full details about the request.
		 * @return boolean
		 */
		public function create_item_permissions_check( $request ) {
			return current_user_can( 'manage_options' );
		}

		/**
		 * Creates a single site.
		 *
		 * @since 1.0.0
		 * @access public
		 * @param WP_REST_Request $request Full details about the request.
		 * @return WP_REST_Response|WP_Error Response object on success, or WP_Error object on failure.
		 */
		public function create_item( $request ) {

			if ( ! empty( $request['id'] ) ) {
				return new WP_Error(
					'rest_site_exists',
					__( 'Cannot create existing site.', 'patterns-store' ),
					array( 'status' => 400 )
				);
			}

			$prepared_site = $this->prepare_item_for_database( $request );

			if ( is_wp_error( $prepared_site ) ) {
				return $prepared_site;
			}

			/*if @param object ATOMIC_WP_CUSTOM_TABLE assumed  the data is not sanitized*/
			$site_id = patterns_store_table_sites()->insert( wp_slash( (array) $prepared_site ) );

			if ( ! $site_id || is_wp_error( $site_id ) ) {
				if ( is_wp_error( $site_id ) ) {
					return $site_id;
				}
				return new WP_Error(
					'rest_site_error',
					__( 'Cannot create site.', 'patterns-store' ),
					array( 'status' => 400 )
				);
			}
			$site = patterns_store_query_sites()->get_site_by( 'id', $site_id );

			/**
			 * Fires after a single site is completely created or updated via the REST API.
			 *
			 * @since 1.0.0
			 *
			 * @param $site     Patterns_Store_Table_Sites $item inserted site object.
			 * @param WP_REST_Request $request  Request object.
			 * @param bool            $creating True when creating a site, false when updating.
			 */
			do_action( "rest_after_insert_{$this->type}", $site, $request, true );

			$response = $this->prepare_item_for_response( $site, $request );
			$response = rest_ensure_response( $response );

			$response->set_status( 201 );
			$response->header( 'Location', rest_url( sprintf( '%s/%s/%d', $this->namespace, $this->rest_base, $site_id ) ) );

			return $response;
		}

		/**
		 * Checks if a given request has access to delete a site.
		 *
		 * @since 1.0.0
		 * @access public
		 * @param WP_REST_Request $request Full details about the request.
		 * @return boolean.
		 */
		public function delete_item_permissions_check( $request ) {
			return current_user_can( 'manage_options' );
		}

		/**
		 * Deletes a single site.
		 *
		 * @since 1.0.0
		 * @access public
		 * @param WP_REST_Request $request Full details about the request.
		 * @return WP_REST_Response|WP_Error Response object on success, or WP_Error object on failure.
		 */
		public function delete_item( $request ) {
			$id = $request['id'];

			$site = patterns_store_query_sites()->get_site_by( 'id', $id );
			if ( ! $site ) {
				return new WP_Error(
					'rest_user_cannot_delete_site',
					__( 'The site does not exist.', 'patterns-store' ),
					array( 'status' => 404 )
				);
			}

			$data          = $this->prepare_item_for_response( $site, $request );
			$previous_site = $this->prepare_response_for_collection( $data );

			/*Delete from database*/
			$result = patterns_store_table_sites()->delete( $previous_site['id'] );
			if ( ! $result ) {
				return new WP_Error(
					'rest_cannot_delete',
					__( 'The site cannot be deleted.', 'patterns-store' ),
					array( 'status' => 500 )
				);
			}

			$response = rest_ensure_response( $previous_site );

			/**
			 * Fires before response.
			 *
			 * @param WP_REST_Response $response The response data.
			 * @param WP_REST_Request  $request  The request sent to the API.
			 */
			do_action( "rest_delete_{$this->type}", $response, $request );

			return $response;
		}

		/**
		 * Checks if a given request has access to update a site.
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
		 * Updates a single site.
		 *
		 * @since 1.0.0
		 * @access public
		 * @param WP_REST_Request $request Full details about the request.
		 * @return WP_REST_Response|WP_Error Response object on success, or WP_Error object on failure.
		 */
		public function update_item( $request ) {
			$id = $request['id'];

			$site = patterns_store_query_sites()->get_site_by( 'id', $id );
			if ( ! $site ) {
				return new WP_Error(
					'rest_user_cannot_delete_site',
					__( 'Sorry, you are not allowed to edit this site.', 'patterns-store' ),
					array( 'status' => rest_authorization_required_code() )
				);
			}

			$prepared_site = $this->prepare_item_for_database( $request );

			if ( is_wp_error( $prepared_site ) ) {
				return new WP_Error(
					'rest_user_cannot_update_site',
					__( 'Sorry, invalid data.', 'patterns-store' ),
					array( 'status' => rest_authorization_required_code() )
				);
			}

			/*if @param object ATOMIC_WP_CUSTOM_TABLE assumed  the data is not sanitized*/
			$site_id = patterns_store_table_sites()->update( $prepared_site->id, wp_slash( (array) $prepared_site ) );

			if ( is_wp_error( $site_id ) ) {
				if ( is_wp_error( $site_id ) ) {
					return $site_id;
				}
				return new WP_Error(
					'rest_user_cannot_update_site',
					__( 'Sorry, you are not allowed to update this site.', 'patterns-store' ),
					array( 'status' => rest_authorization_required_code() )
				);
			}

			$site = patterns_store_query_sites()->get_site_by( 'id', $site_id );

			/** Same hook as insert */
			do_action( "rest_insert_{$this->type}", $site, $request, true );

			$response = $this->prepare_item_for_response( $site, $request );

			return rest_ensure_response( $response );
		}

		/**
		 * Prepares a single site output for response.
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

			$data['id']             = absint( $item->id );
			$data['title']          = esc_html( $item->title );
			$data['url']            = esc_url( $item->url );
			$data['notes']          = wp_kses_post( $item->notes );
			$data['author']         = absint( $item->author );
			$data['created_at']     = esc_html( $item->created_at );
			$data['updated_at']     = esc_html( $item->updated_at );
			$data['ip_address']     = patterns_store_sanitize_ip( $item->ip_address );
			$data['status']         = esc_html( $item->status );
			$data['plugin_version'] = esc_html( $item->plugin_version );

			/* Extra data fro our app */
			$data['author_details']  = $this->get_user_data( $item->author );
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
			 * Filters the site data for a REST API response.
			 *
			 * The dynamic portion of the hook name, `$this->type`, refers to the patterns_store_table_sites()->table_name.
			 *
			 * @since 1.0.0
			 *
			 * @param WP_REST_Response $response The response object.
			 * @param Patterns_Store_Query_Sites          $item     Site object.
			 * @param WP_REST_Request  $request  Request object.
			 */
			return apply_filters( "rest_prepare_{$this->type}", $response, $item, $request );
		}

		/**
		 * Retrieves the site's schema, conforming to JSON Schema.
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
				// Base properties for every Site.
				'properties' => array(
					'id'             => array(
						'description' => __( 'Unique identifier for the site.', 'patterns-store' ),
						'type'        => 'integer',
						'context'     => array( 'view', 'edit' ),
						'readonly'    => true,
					),
					'title'          => array(
						'description' => __( 'Site name.', 'patterns-store' ),
						'type'        => 'string',
						'context'     => array( 'view', 'edit' ),
					),
					'url'            => array(
						'description' => __( 'Site URL.', 'patterns-store' ),
						'type'        => 'string',
						'context'     => array( 'view', 'edit' ),
						'arg_options' => array(
							'sanitize_callback' => 'esc_url_raw',
						),
					),
					'notes'          => array(
						'description' => __( 'Site notes.', 'patterns-store' ),
						'type'        => 'string',
						'context'     => array( 'view', 'edit' ),
					),
					'author'         => array(
						'description' => __( 'The ID for the author/user of the site.', 'patterns-store' ),
						'type'        => 'integer',
						'context'     => array( 'view', 'edit' ),
					),
					'created_at'     => array(
						'description' => __( "The date the site was published, in the site's timezone.", 'patterns-store' ),
						'type'        => 'string',
						'format'      => 'date-time',
						'context'     => array( 'view', 'edit' ),
						'readonly'    => true,
					),
					'updated_at'     => array(
						'description' => __( "The date the site was updated, in the site's timezone.", 'patterns-store' ),
						'type'        => 'string',
						'format'      => 'date-time',
						'context'     => array( 'view', 'edit' ),
						'readonly'    => true,
					),
					'ip_address'     => array(
						'description' => __( 'The IP address of the site.', 'patterns-store' ),
						'type'        => 'string',
						'context'     => array( 'view', 'edit' ),
						'arg_options' => array(
							'sanitize_callback' => 'patterns_store_sanitize_ip',
						),
						'readonly'    => true,
					),
					'status'         => array(
						'description' => __( 'Status of the site.', 'patterns-store' ),
						'type'        => 'string',
						'enum'        => array( 'active', 'inactive', 'denied', 'flag' ),
						'context'     => array( 'view', 'edit' ),
					),
					'plugin_version' => array(
						'description' => __( 'Version of the plugin installed on the site.', 'patterns-store' ),
						'type'        => 'string',
						'context'     => array( 'view', 'edit' ),
					),
				),
			);

			/**
			 * Filters the site's schema.
			 *
			 * @param array $schema Item schema data.
			 */
			$schema = apply_filters( "rest_{$this->type}_item_schema", $schema );

			return $this->add_additional_fields_schema( $schema );
		}


		/**
		 * Retrieves the query params for the sites' collection.
		 *
		 * @since 1.0.0
		 * @access public
		 * @return array Collection parameters.
		 */
		public function get_collection_params() {
			$query_params = parent::get_collection_params();

			$query_params['context']['default'] = 'view';

			$query_params['exclude'] = array(
				'description' => __( 'Ensure result set excludes specific IDs.', 'patterns-store' ),
				'type'        => 'array',
				'items'       => array(
					'type' => 'integer',
				),
			);

			$query_params['include'] = array(
				'description' => __( 'Limit result set to specific IDs.', 'patterns-store' ),
				'type'        => 'array',
				'items'       => array(
					'type' => 'integer',
				),
			);

			$query_params['offset'] = array(
				'description' => __( 'Offset the result set by a specific number of items.', 'patterns-store' ),
				'type'        => 'integer',
			);

			$query_params['order'] = array(
				'description' => __( 'Order sort attribute ascending or descending.', 'patterns-store' ),
				'type'        => 'string',
				'default'     => 'desc',
				'enum'        => array( 'asc', 'desc' ),
			);

			$query_params['orderby'] = array(
				'description' => __( 'Sort collection by site attribute.', 'patterns-store' ),
				'type'        => 'string',
				'default'     => 'created_at',
				'enum'        => array(
					'include',
					'id',
					'title',
					'author',
					'created_at',
					'updated_at',
					'plugin_version',
				),
			);

			$query_params['author'] = array(
				'description' => __( 'Limit result set to sites assigned to specific authors.', 'patterns-store' ),
				'type'        => 'array',
				'items'       => array(
					'type' => 'integer',
				),
			);

			$query_params['author_exclude'] = array(
				'description' => __( 'Ensure result set excludes sites assigned to specific authors.', 'patterns-store' ),
				'type'        => 'array',
				'items'       => array(
					'type' => 'integer',
				),
			);

			$query_params['created_at'] = array(
				'title'      => __( 'Date query created at from and to given dates.', 'patterns-store' ),
				'type'       => 'object',
				'properties' => array(
					'from' => array(
						'type' => 'string',
					),
					'to'   => array(
						'type' => 'string',
					),
				),
			);
			$query_params['updated_at'] = array(
				'title'      => __( 'Date query updated at from and to given dates.', 'patterns-store' ),
				'type'       => 'object',
				'properties' => array(
					'from' => array(
						'type' => 'string',
					),
					'to'   => array(
						'type' => 'string',
					),
				),
			);

			$query_params['plugin_version'] = array(
				'description' => __( 'Limit result set to which plugin version is active.', 'patterns-store' ),
				'type'        => 'string',
			);

			/**
			 * Filters collection parameters for the sites controller.
			 *
			 * @since 1.0.0
			 *
			 * @param array        $query_params JSON Schema-formatted collection parameters.
			 * @param Patterns_Store_Api_Sites $type    Type string.
			 */
			return apply_filters( "rest_{$this->type}_collection_params", $query_params, $this->type );
		}

		/**
		 * Prepares a single site for create or update.
		 *
		 * @since 1.0.0
		 * @access public
		 * @param WP_REST_Request $request Request object.
		 * @return stdClass|WP_Error Patterns_Store_Query_Sites object or WP_Error.
		 */
		protected function prepare_item_for_database( $request ) {
			$prepared_site = new stdClass();
			$schema        = $this->get_item_schema();

			/*
			The id.
			For update
			*/
			if ( isset( $request['id'] ) && $request['id'] ) {
				$existing_site = patterns_store_query_sites()->get_site_by( 'id', $request['id'] );

				if ( is_wp_error( $existing_site ) ) {
					return $existing_site;
				}
				$prepared_site->id = $existing_site->id;
			}

			/*Site name as title.*/
			if ( ! empty( $schema['properties']['title'] ) && isset( $request['title'] ) ) {
				$prepared_site->title = $request['title'];
			}

			/*Site url.*/
			if ( ! empty( $schema['properties']['url'] ) && isset( $request['url'] ) ) {
				$prepared_site->url = $request['url'];
			}

			/*Site notes.*/
			if ( ! empty( $schema['properties']['notes'] ) && isset( $request['notes'] ) ) {
				$prepared_site->notes = $request['notes'];
			}

			/*Site author.*/
			if ( ! empty( $schema['properties']['author'] ) && ! empty( $request['author'] ) ) {
				$prepared_site->author = $request['author'];
			} else {
				$prepared_site->author = get_current_user_id();
			}

			/*Site created_at.*/
			if ( ! empty( $schema['properties']['created_at'] ) && ! empty( $request['created_at'] ) ) {
				if ( '0000-00-00 00:00:00' !== $request['created_at'] ) {
					$prepared_site->created_at = $request['created_at'];
				}
			} elseif ( ! $prepared_site->id ) {
				$prepared_site->created_at = gmdate( 'Y-m-d H:i:s' );
			}

			/*Site updated_at.*/
			$prepared_site->updated_at = gmdate( 'Y-m-d H:i:s' );

			/*Site ip address.*/
			if ( ! empty( $schema['properties']['ip_address'] ) && isset( $request['ip_address'] ) ) {
				$prepared_site->ip_address = $request['ip_address'];
			}

			/*Site status.*/
			if ( ! empty( $schema['properties']['status'] ) && isset( $request['status'] ) ) {
				$prepared_site->status = $request['status'];
			}

			/*Site plugin version.*/
			if ( isset( $schema['properties']['plugin_version'], $request['plugin_version'] ) ) {
				$prepared_site->plugin_version = $request['plugin_version'];
			}

			/**
			 * Filters a site before it is inserted via the REST API.
			 *
			 * @since 1.0.0
			 *
			 * @param stdClass        $prepared_site An object representing a single site prepared
			 *                                       for inserting or updating the database.
			 * @param WP_REST_Request $request       Request object.
			 */
			return apply_filters( "rest_pre_insert_{$this->type}", $prepared_site, $request );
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
 * Return instance of  Patterns_Store_Api_Sites class
 *
 * @since 1.0.0
 *
 * @return Patterns_Store_Api_Sites
 */
function patterns_store_api_sites() {//phpcs:ignore
	return Patterns_Store_Api_Sites::get_instance();
}
patterns_store_api_sites()->run();
