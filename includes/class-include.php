<?php // phpcs:ignore Class file names should be based on the class name with "class-" prepended.
// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The common bothend functionality of the plugin.
 *
 * A class definition that includes attributes and functions used across both the
 * public-facing side of the site and the admin area.
 *
 * @link       https://patternswp.com/
 * @since      1.0.0
 *
 * @package    Patterns_Store
 * @subpackage Patterns_Store/includes
 */

/**
 * The common bothend functionality of the plugin.
 *
 * A class definition that includes attributes and functions used across both the
 * public-facing side of the site and the admin area.
 *
 * @since      1.0.0
 * @package    Patterns_Store
 * @subpackage Patterns_Store/includes
 * @author     codersantosh <codersantosh@gmail.com>
 */
class Patterns_Store_Include {

	/**
	 * The unique identifier of this plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $plugin_name    The string used to uniquely identify this plugin.
	 */
	protected $plugin_name = PATTERNS_STORE_PLUGIN_NAME;

	/**
	 * Post type.
	 *
	 * @since    1.0.0
	 * @access   public
	 * @var      string    $post_type    Post type.
	 */
	public $post_type = 'download';

	/**
	 * Post type category.
	 *
	 * @since    1.0.0
	 * @access   public
	 * @var      string    $post_type_category    Post type category.
	 */
	public $post_type_category = 'download_category';


	/**
	 * Post type keyword.
	 *
	 * @since    1.0.0
	 * @access   public
	 * @var      string    $post_type_keyword    Post type category.
	 */
	public $post_type_keyword = 'download_tag';

	/**
	 * Static property to store Options Settings
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      array    settings All settings for this plugin.
	 */
	private static $settings = null;

	/**
	 * Static property to store white label settings
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      array    settings All settings for this plugin.
	 */
	private static $white_label = null;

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
			/* Query only once */
			self::$settings    = patterns_store_get_options();
			self::$white_label = patterns_store_get_white_label();

			$instance = new self();
		}

		// Always return the instance.
		return $instance;
	}

	/**
	 * Get the settings from the class instance.
	 *
	 * @access public
	 * @return array|null
	 */
	public function get_settings() {
		return self::$settings;
	}

	/**
	 * Get options related to white label.
	 *
	 * @access public
	 * @return array|null
	 */
	public function get_white_label() {
		return self::$white_label;
	}

	/**
	 * Register scripts and styles
	 *
	 * @since    1.0.0
	 * @access   public
	 * @return void
	 */
	public function register_scripts_and_styles() {
		/* Atomic css */
		wp_register_style( 'atomic', PATTERNS_STORE_URL . 'assets/library/atomic-css/atomic.min.css', array(), PATTERNS_STORE_VERSION );
	}

	/**
	 * Registers , meta data, etc.
	 * For similar data https://api.wordpress.org/patterns/1.0/
	 *
	 * @since 1.0.0
	 */
	public function register_data() {

		// Taxonomy labels.
		$plugin_tax_labels = array(
			'name'                  => sprintf(
			/* translators: %s is a placeholder for the label singular name */
				_x( '%s Required Plugins', 'taxonomy general name', 'patterns-store' ),
				esc_html( edd_get_label_singular() )
			),
			'singular_name'         => sprintf(
			/* translators: %s is a placeholder for the label singular name */
				_x( '%s Required Plugin', 'taxonomy singular name', 'patterns-store' ),
				esc_html( edd_get_label_singular() )
			),
			'search_items'          => sprintf(
			/* translators: %s is a placeholder for the label singular name */
				esc_html__( 'Search %s Required Plugins', 'patterns-store' ),
				esc_html( edd_get_label_singular() )
			),
			'all_items'             => sprintf(
			/* translators: %s is a placeholder for the label singular name */
				esc_html__( 'All %s Required Plugins', 'patterns-store' ),
				esc_html( edd_get_label_singular() )
			),
			'parent_item'           => sprintf(
			/* translators: %s is a placeholder for the label singular name */
				esc_html__( 'Parent %s Required Plugin', 'patterns-store' ),
				esc_html( edd_get_label_singular() )
			),
			'parent_item_colon'     => sprintf(
			/* translators: %s is a placeholder for the label singular name */
				esc_html__( 'Parent %s Required Plugin:', 'patterns-store' ),
				esc_html( edd_get_label_singular() )
			),
			'edit_item'             => sprintf(
			/* translators: %s is a placeholder for the label singular name */
				esc_html__( 'Edit %s Required Plugin', 'patterns-store' ),
				esc_html( edd_get_label_singular() )
			),
			'update_item'           => sprintf(
			/* translators: %s is a placeholder for the label singular name */
				esc_html__( 'Update %s Required Plugin', 'patterns-store' ),
				esc_html( edd_get_label_singular() )
			),
			'add_new_item'          => sprintf(
			/* translators: %s is a placeholder for the label singular name */
				esc_html__( 'Add New %s Required Plugin', 'patterns-store' ),
				esc_html( edd_get_label_singular() )
			),
			'new_item_name'         => sprintf(
			/* translators: %s is a placeholder for the label singular name */
				esc_html__( 'New %s Required Plugin Name', 'patterns-store' ),
				esc_html( edd_get_label_singular() )
			),
			'menu_name'             => esc_html__( 'Required plugins', 'patterns-store' ),
			'choose_from_most_used' => sprintf(
			/* translators: %s is a placeholder for the label singular name */
				esc_html__( 'Choose from most used %s plugins', 'patterns-store' ),
				esc_html( edd_get_label_singular() )
			),
		);

		// Taxonomy arguments.
		$plugin_tax_args = apply_filters(
			'patterns_store_plugin_tax_args',
			array(
				'hierarchical'          => false,
				'labels'                => apply_filters( 'patterns_store_plugin_tax_labels', $plugin_tax_labels ),
				'show_ui'               => true,
				'query_var'             => 'patterns_store_pattern_plugin',
				'show_in_rest'          => true,
				'rest_base'             => 'required-plugins',
				'rest_controller_class' => 'WP_REST_Terms_Controller',
				'capabilities'          => array(
					'manage_terms' => 'manage_product_terms',
					'edit_terms'   => 'edit_product_terms',
					'assign_terms' => 'assign_product_terms',
					'delete_terms' => 'delete_product_terms',
				),
			)
		);

		// Register the custom taxonomy.
		register_taxonomy( 'patterns_store_pattern_plugin', array( 'download' ), $plugin_tax_args );

		// Associate the taxonomy with the 'download' post type.
		register_taxonomy_for_object_type( 'patterns_store_pattern_plugin', 'download' );
	}

	/**
	 * Adds extra fields to REST API responses.
	 */
	public function register_rest_fields() {
		/*
		 * Provide category and keyword slugs without embedding.
		 *
		 * Normally API clients would request these via `_embed` parameters, but that would returning the entire
		 * object, and Core only needs the slugs. We'd also have to include the `_links` field, because of a Core bug.
		 *
		 * @see https://core.trac.wordpress.org/ticket/49538
		 * @see https://core.trac.wordpress.org/ticket/49985
		 *
		 * Adding it here is faster for the server to generate, and for the client to download. It also makes the
		 * output easier for a human to visually parse.
		 */
		register_rest_field(
			$this->post_type,
			'category_slugs',
			array(
				'get_callback' => function () {
					$slugs = wp_list_pluck( wp_get_object_terms( get_the_ID(), $this->post_type_category ), 'slug' );

					return array_map( 'sanitize_title', $slugs );
				},

				'schema'       => array(
					'type'  => 'array',
					'items' => array(
						'type' => 'string',
					),
				),
			)
		);

		// See `category_slugs` registration for details.
		register_rest_field(
			$this->post_type,
			'keyword_slugs',
			array(
				'get_callback' => function () {
					$slugs = wp_list_pluck( wp_get_object_terms( get_the_ID(), $this->post_type_keyword ), 'slug' );

					return array_map( 'sanitize_title', $slugs );
				},

				'schema'       => array(
					'type'  => 'array',
					'items' => array(
						'type' => 'string',
					),
				),
			)
		);

		/*
		 * Provide the raw content without requiring the `edit` context.
		 *
		 * We need the raw content because it contains the source code for blocks (the comment delimiters). The rendered
		 * content is considered a "classic block", since it lacks these. The `edit` context would return both raw and
		 * rendered, but it requires more permissions and potentially exposes more content than we need.
		 */
		register_rest_field(
			$this->post_type,
			'pattern_content',
			array(
				'get_callback' => function ( $response_data ) {
					$pattern = get_post( $response_data['id'] );
					return patterns_store_decode_pattern_content( $pattern->post_content );
				},

				'schema'       => array(
					'type' => 'string',
				),
			)
		);

		/*
		 * Get the author's avatar.
		 */
		register_rest_field(
			$this->post_type,
			'author_data',
			array(
				'get_callback' => function ( $post ) {
					return array(
						'name'   => esc_html( get_the_author_meta( 'display_name', $post['author'] ) ),
						'url'    => esc_url( home_url( '/author/' . get_the_author_meta( 'user_nicename', $post['author'] ) ) ),
						'avatar' => get_avatar_url( $post['author'], array( 'size' => 64 ) ),
					);
				},

				'schema'       => array(
					'type'       => 'object',
					'properties' => array(
						'name'   => array(
							'type' => 'string',
						),
						'url'    => array(
							'type' => 'string',
						),
						'avatar' => array(
							'type' => 'string',
						),
					),
				),
			)
		);

		/*
		 * Get the all image sizes.
		 */
		register_rest_field(
			$this->post_type,
			'featured_images',
			array(
				'get_callback' => function ( $post ) {
					$featured_images = array();

					$featured_image_id = get_post_thumbnail_id( $post['id'] );

					if ( $featured_image_id ) {
						$full_size_image = wp_get_attachment_image_src( $featured_image_id, 'full' );

						$featured_images['full'] = array(
							'url'    => $full_size_image[0],
							'width'  => $full_size_image[1],
							'height' => $full_size_image[2],
						);

						$image_sizes = get_intermediate_image_sizes();

						foreach ( $image_sizes as $size_name ) {
							$size_image = wp_get_attachment_image_src( $featured_image_id, $size_name );

							$featured_images[ $size_name ] = array(
								'url'    => $size_image[0],
								'width'  => $size_image[1],
								'height' => $size_image[2],
							);
						}
					} else {
						$featured_images['full'] = array(
							'url'    => PATTERNS_STORE_URL . 'assets/img/logo.png',
							'width'  => 200,
							'height' => 200,
						);
					}
					return $featured_images;
				},
				'schema'       => null,
			)
		);
	}

	/**
	 * Add hierarchical true and update other args of EDD post type "download"
	 *
	 * @param array $download_args Download args.
	 */
	public function update_edd_download_post_type_args( $download_args ) {
		if ( $this->get_settings()['products']['offKits'] ) {
			return $download_args;
		}
		$download_args['hierarchical'] = true;
		return $download_args;
	}

	/**
	 * Add page-attributes support for the EDD post type "download"
	 *
	 * @param array $download_supports Download args.
	 */
	public function update_edd_download_supports( $download_supports ) {
		if ( $this->get_settings()['products']['offKits'] ) {
			return $download_supports;
		}

		$download_supports[] = 'page-attributes';
		return $download_supports;
	}

	/**
	 * Update name to Pattern and Patterns for the EDD post type "download"
	 *
	 * @param array $labels Download args.
	 */
	public function update_edd_default_downloads_name( $labels ) {
		if ( $this->get_settings()['products']['offRename'] ) {
			return $labels;
		}
		$labels['singular'] = __( 'Pattern', 'patterns-store' );
		$labels['plural']   = __( 'Patterns', 'patterns-store' );
		return $labels;
	}

	/**
	 * Direct to every patterns
	 *
	 * @param array $button_behavior Button args.
	 */
	public function update_to_direct( $button_behavior ) {
		if ( $this->get_settings()['products']['offDirect'] ) {
			return $button_behavior;
		}
		return 'direct';
	}

	/**
	 * Get the activation limit for a price ID.
	 *
	 * @since 1.0.0
	 * @param int $download_id Download id.
	 * @param int $price_id Price id.
	 *
	 * @return bool|int
	 */
	public function get_price_activation_limit( $download_id, $price_id ) {
		$download = edd_get_download( $download_id );

		if ( ! $download ) {
			return 0;
		}

		$prices = $download->get_prices();

		if ( isset( $prices[ $price_id ]['patterns_store_item_activation_limit'] ) && is_numeric( $prices[ $price_id ]['patterns_store_item_activation_limit'] ) ) {
			return absint( $prices[ $price_id ]['patterns_store_item_activation_limit'] );
		}

		return false;
	}

	/**
	 * Add activation limit settings.
	 *
	 * @since 1.0.0
	 *
	 * @param int   $download_id Download ID.
	 * @param int   $price_id    Price ID.
	 * @param array $args        Custom parameters.
	 */
	public function add_activation_limit( $download_id, $price_id, $args ) {//phpcs:ignore
		if ( ! $this->get_settings()['pricing']['onLicense'] ) {
			return '';
		}

		$limit = $this->get_price_activation_limit( $download_id, $price_id );
		?>
		<div class="edd-custom-price-option-section edd-custom-price-option-section--software-licensing">
			<span class="edd-custom-price-option-section-title"><?php esc_html_e( 'Pattern activation limit settings', 'patterns-store' ); ?></span>
			<div class="edd-custom-price-option-section-content edd-form-row">
				<div class="edd-form-group edd-form-row__column">
					<label for="edd_variable_prices[<?php echo esc_attr( $price_id ); ?>][patterns_store_item_activation_limit]" class="edd-form-group__label"><?php esc_html_e( 'Activation Limit', 'patterns-store' ); ?><span class="edd-help-tip dashicons dashicons-editor-help" title="<?php printf( '<strong>%s</strong>: %s', esc_html__( 'Activation Limit', 'patterns-store' ), esc_html__( 'For each variable pricing option, set the number of activations allowed.', 'patterns-store' ) ); ?>"></span></label>
					<div class="edd-form-group__control">
						<input class="edd-form-group__input small-text" type="number" min="0" step="1" name="edd_variable_prices[<?php echo esc_attr( $price_id ); ?>][patterns_store_item_activation_limit]" id="edd_variable_prices[<?php echo esc_attr( $price_id ); ?>][patterns_store_item_activation_limit]" value="<?php echo false !== $limit ? absint( $limit ) : ''; ?>">
					</div>
				</div>
			</div>
		</div>
		<?php
	}


	/**
	 * Restrict the set of blocks allowed in block patterns.
	 *
	 * @param bool|array              $allowed_block_types  Array of block type slugs, or boolean to enable/disable all.
	 * @param WP_Block_Editor_Context $block_editor_context The post resource data.
	 *
	 * @return bool|array A (possibly) filtered list of block types.
	 */
	public function remove_disallowed_blocks( $allowed_block_types, $block_editor_context ) {
		$disallowed_block_types = array(
			// Remove blocks that don't make sense in Block Patterns.
			'core/freeform', // Classic block.
			'core/legacy-widget',
			'core/more',
			'core/nextpage',
			'core/block', // Reusable blocks.
			'core/shortcode',
			'core/template-part',
		);

		if ( isset( $block_editor_context->post ) && $this->post_type === $block_editor_context->post->post_type ) {
			// This can be true if all block types are allowed, so to filter them we
			// need to get the list of all registered blocks first.
			if ( true === $allowed_block_types ) {
				$allowed_block_types = array_keys( WP_Block_Type_Registry::get_instance()->get_all_registered() );
			}
			$allowed_block_types = array_diff( $allowed_block_types, $disallowed_block_types );

		}

		return is_array( $allowed_block_types ) ? array_values( $allowed_block_types ) : $allowed_block_types;
	}


	/**
	 * Filter the collection parameters:
	 * - add a new parameter, `product-type`, for a parent and child.
	 * - add a new parameter, `type`, to filter free and pro..
	 *
	 * @param array $query_params JSON Schema-formatted collection parameters.
	 * @return array Filtered parameters.
	 */
	public function filter_patterns_collection_params( $query_params ) {

		$query_params['product-type'] = array(
			'description' => __( 'Top-level parent post acts as a "Pattern Kit" and their children acts as "Patterns"', 'patterns-store' ),
			'type'        => 'string',
			'default'     => '',
			'enum'        => array( '', 'patterns', 'pattern-kits' ),
		);

		$query_params['type'] = array(
			'description' => __( 'All, free or pro', 'patterns-store' ),
			'type'        => 'string',
			'default'     => '',
			'enum'        => array( '', 'pro', 'free' ),
		);

		return $query_params;
	}

	/**
	 * Filter the query args.
	 *
	 * @param array  $args array of query.
	 * @param object $request object.
	 * @return array Filtered args.
	 */
	public function filter_patterns_query_args( $args, $request ) {
		if ( ! $request->get_param( 'pattern-store' ) ) {
			return $args;
		}

		$setting_data = patterns_store_include()->get_settings();
		$product_data = $setting_data['products'];
		$all_access   = absint( $product_data['allAccess'] );
		$off_kits     = rest_sanitize_boolean( $product_data['offKits'] );
		$excluded     = $product_data['excluded'];

		/* Excluding posts */
		$post_not_in = $args['post__not_in'];

		/* Exclude all access product */
		if ( $all_access ) {
			$post_not_in[] = $all_access;
		}

		/* Exclude items */
		if ( $excluded && is_array( $excluded ) ) {
			$post_not_in = array_unique( array_merge( $post_not_in, array_map( 'absint', $excluded ) ) );
		}

		/* Filter patterns kits and patterns */
		if ( ! $off_kits && $request->get_param( 'product-type' ) && in_array( $request->get_param( 'product-type' ), array( 'patterns', 'pattern-kits' ), true ) ) {
			$product_type = $request->get_param( 'product-type' );
			if ( 'pattern-kits' === $product_type ) {
				$args['post_parent'] = 0;
			} else {
				$args['post_parent__not_in'] = array( 0 );
			}
		}

		/*
		Free and Pro filter
		edd_price meta has single price for all prices, edd_variable_prices has multiple prices.
		*/
		if ( $request->get_param( 'type' ) && in_array( $request->get_param( 'type' ), array( 'free', 'pro' ), true ) ) {
			if ( 'free' === $request->get_param( 'type' ) ) {
				$meta_query = array(
					'relation' => 'OR',
					array(
						'key'     => 'edd_price',
						'compare' => 'NOT EXISTS',
					),
					array(
						'key'     => 'edd_price',
						'value'   => 0,
						'compare' => '=',
						'type'    => 'NUMERIC',
					),
				);
			} else {
				$meta_query = array(
					array(
						'key'     => 'edd_price',
						'value'   => 0,
						'compare' => '>',
						'type'    => 'NUMERIC',
					),
				);
			}

			if ( empty( $args['meta_query'] ) ) {
				$args['meta_query'] = $meta_query;
			} else {
				$args['meta_query'] = array(
					'relation' => 'AND',
					$args['meta_query'],
					$meta_query,
				);
			}
		}

		/* Assigned post__not_in */
		$args['post__not_in'] = $post_not_in;

		return $args;
	}

	/**
	 * Filter the response data.
	 *
	 * @param WP_REST_Response $response The response object.
	 * @param WP_Post          $post     Post object.
	 * @param WP_REST_Request  $request  Request object.
	 * @return WP_REST_Response Filtered object.
	 */
	public function filter_response_fields( $response, $post, $request ) {

		$do_filter = ! current_user_can( 'edit_post', $post->ID );

		$do_filter = apply_filters(
			'patterns_store_remove_unnecessary_response_fields',
			$do_filter,
			$response,
			$post,
			$request
		);

		/* removed unnecessary data for pattern */
		if ( $do_filter ) {
			unset( $response->data['date'] );
			unset( $response->data['date_gmt'] );
			unset( $response->data['guid'] );
			unset( $response->data['modified'] );
			unset( $response->data['modified_gmt'] );
			unset( $response->data['type'] );

			foreach ( $response->get_links() as $key => $val ) {
				$response->remove_link( $key );
			}

			/* Add taxonomy terms data */
			if ( $request->get_param( 'id' ) ) {
				$response->data['patterns_tax_terms'] = array();

				$download_taxonomies = array( 'download_category', 'download_tag', 'patterns_store_pattern_plugin' );
				foreach ( $download_taxonomies as $tax ) {
					$terms = get_the_terms( $response->data['id'], $tax );

					if ( $terms && ! is_wp_error( $terms ) ) {

						$terms_data = array();
						foreach ( $terms as $idx => $term ) {
							$terms_data[ $idx ]['id']   = absint( $term->term_id );
							$terms_data[ $idx ]['name'] = esc_html( $term->name );
							$terms_data[ $idx ]['link'] = esc_url( get_term_link( $term->slug, $tax ) );
						}
						$response->data['patterns_tax_terms'][ $tax ] = $terms_data;
					}
				}
			}
		}

		/* if user has access can copy or use pattern content*/
		$account = array();
		if ( $request->has_param( 'account' ) ) {
			$account = $request->get_param( 'account' );
		}
		$access                   = patterns_store_has_pattern_access( $post->ID, $account );
		$response->data['access'] = $access;

		if ( ! $access['has_access'] ) {
			if ( ! current_user_can( 'edit_post', $post->ID ) ) {
				$response->data['content'] = '';
			}
			$response->data['pattern_content'] = '';
		}

		/* Get Edd Product for Edd data */
		$download = edd_get_download( $response->data['id'] );

		if ( $download ) {
			/* Add price */
			$price = (int) $download->get_price();
			if ( $price ) {
				$price                   = html_entity_decode( edd_currency_filter( '' ) ) . edd_format_amount( $price );
				$response->data['price'] = $price;
			} else {
				$response->data['price'] = $price;
			}

			/* Get meta data from pattern_meta table and add it to response data*/

			$pattern_meta = patterns_store_table_pattern_meta()->get_by( 'pattern_id', absint( $download->ID ) );

			if ( ! is_wp_error( $pattern_meta ) && $pattern_meta && isset( $pattern_meta->id ) ) {

				$response->data['patterns_meta'] = array(
					'viewport_width'       => esc_html( $pattern_meta->viewport_width ),
					'block_types'          => esc_html( $pattern_meta->block_types ),
					'wp_locale'            => esc_html( $pattern_meta->wp_locale ),
					'wp_version'           => esc_html( $pattern_meta->wp_version ),
					'contains_block_types' => esc_html( $pattern_meta->contains_block_types ),
					'footnotes'            => esc_html( $pattern_meta->footnotes ),
				);
			}

			/* Add product type  'pattern', or 'pattern-kit', need to break infinite loop by calling WP_REST_Posts_Controller*/
			if ( ! $post->patterns_store_filter_response_fields_break ) {
				$product_type = $download->post_parent ? 'pattern' : 'pattern-kit';

				$response->data['product-type'] = $product_type;

				/* for pattern-kit add patterns and for pattern add pattern-kit*/
				$get_adding_query_args = array();
				if ( 'pattern-kit' === $product_type ) {
					$parent_id = $download->ID;

					$get_adding_query_args = array(
						'post_parent' => $parent_id,
						'post_type'   => $this->post_type,
					);
				} else {

					$get_adding_query_args = array(
						'p'         => $download->post_parent,
						'post_type' => $this->post_type,
					);
				}

				$get_adding_query_posts = get_posts( $get_adding_query_args );

				$get_adding_post_ids = array();

				foreach ( $get_adding_query_posts as $new_post ) {
					$get_adding_post_ids[] = $new_post->ID;
				}

				if ( $get_adding_post_ids ) {
					$rest_post_controller = new WP_REST_Posts_Controller( $this->post_type );
					$responsed_posts      = array();
					foreach ( $get_adding_post_ids as $post_id ) {
						$rest_post = get_post( (int) $post_id );
						/* break infinite */
						$rest_post->patterns_store_filter_response_fields_break = true;

						$data              = $rest_post_controller->prepare_item_for_response( $rest_post, $request );
						$responsed_posts[] = $rest_post_controller->prepare_response_for_collection( $data );
					}
					$patterns = rest_ensure_response( $responsed_posts );

					/* add respective data */
					if ( 'pattern-kit' === $product_type ) {
						$response->data['patterns'] = $patterns->data;
					} else {
						$response->data['pattern-kit'] = $patterns->data[0];

					}
				}
			}
		}
		return $response;
	}

	/**
	 * Filter the response data.
	 * Dont return product info for other use except editor and admin.
	 *
	 * @param array $products The product.
	 * @return array if user is editor or admin return product or empty.
	 */
	public function filter_edd_api_products( $products ) {
		$setting_data = patterns_store_include()->get_settings();
		$product_data = $setting_data['products'];
		$off_edd_api  = rest_sanitize_boolean( $product_data['offEddApi'] );
		if ( $off_edd_api ) {
			return array();
		}

		return $products;
	}

	/**
	 * Callback function for shortcode "patterns-store-patterns"
	 *
	 * @return string             HTML container
	 */
	public function add_patterns_html() {
		return "<div id='patterns-store-patterns-container' class='patterns-store-patterns-container ps-cont alignfull'></div>";
	}

	/**
	 * Callback function for shortcode "patterns-store-pattern"
	 *
	 * @return string             HTML container
	 */
	public function add_pattern_html() {
		return "<div id='patterns-store-pattern-container' id='patterns-store-pattern-container'></div>";
	}

	/**
	 * Dynamic blocks are registered separately.
	 * Include all dynamic blocks files
	 *
	 * @since 1.0.0
	 */
	public function register_blocks() {
		// Get the list of directories inside the "blocks" folder.
		$directories = glob( PATTERNS_STORE_PATH . 'build/blocks/*', GLOB_ONLYDIR );

		// Loop through each directory and include the "index.php" file.
		foreach ( $directories as $directory ) {
			$index_file = $directory . '/index.php';

			if ( file_exists( $index_file ) ) {
				require $index_file;
			}
		}
	}
}


if ( ! function_exists( 'patterns_store_include' ) ) {
	/**
	 * Return instance of  Patterns_Store_Table_Fonts class
	 *
	 * @since 1.0.0
	 *
	 * @return Patterns_Store_Table_Fonts
	 */
	function patterns_store_include() {//phpcs:ignore
		return Patterns_Store_Include::get_instance();
	}
}
