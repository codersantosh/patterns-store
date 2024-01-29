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
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version = PATTERNS_STORE_VERSION;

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
			self::$settings = patterns_store_get_options();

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
	 * Register scripts and styles
	 *
	 * @since    1.0.0
	 * @access   public
	 * @return void
	 */
	public function register_scripts_and_styles() {
		/* Atomic css */
		wp_register_style( 'atomic', PATTERNS_STORE_URL . 'assets/library/atomic-css/atomic.min.css', array(), $this->version );
	}

	/**
	 *
	 * Solution for this https://github.com/codersantosh/wp-react-plugin-boilerplate/issues/8
	 *
	 * @since 1.0.0
	 *
	 * @param array  $option_group callback param.
	 * @param string $option_name callback param.
	 * @param array  $args callback param.
	 * @return void
	 */
	public function fix_schema( $option_group, $option_name, $args ) {

		if ( 'patterns_store_options' === $option_name ) {
			$my_options      = get_option( $option_name, $args['default'] );
			$my_options_keys = array_keys( $my_options );

			$schema_properties      = $args['show_in_rest']['schema']['properties'];
			$schema_properties_keys = array_keys( $schema_properties );

			$different_keys = array_diff( $my_options_keys, $schema_properties_keys );

			if ( $different_keys ) {
				foreach ( $different_keys as $key ) {
					unset( $my_options[ $key ] );
				}
				update_option( $option_name, $my_options );
			}
		}
	}

	/**
	 * Assets loads on frontend public
	 *
	 * @since 1.0.0
	 */
	public function block_public_assets() {
		/* Atomic CSS */
		wp_enqueue_style( 'atomic' );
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
		$plugin_args = apply_filters(
			'patterns_store_plugin_tax_args',
			array(
				'hierarchical'          => false,
				'labels'                => apply_filters( 'patterns_store_plugin_tax_labels', $plugin_tax_labels ),
				'show_ui'               => true,
				'query_var'             => 'download_plugin',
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
		register_taxonomy( 'download_plugin', array( 'download' ), $plugin_args );

		// Associate the taxonomy with the 'download' post type.
		register_taxonomy_for_object_type( 'download_plugin', 'download' );

		register_post_meta(
			$this->post_type,
			'pwp_viewport_width',
			array(
				'type'              => 'number',
				'description'       => __( 'The width of the pattern in the block inserter.', 'patterns-store' ),
				'single'            => true,
				'default'           => 800,
				'sanitize_callback' => 'absint',
				'auth_callback'     => array( $this, 'can_edit_this_pattern' ),
				'show_in_rest'      => array(
					'schema' => array(
						'minimum' => 200,
						'maximum' => 2000,
					),
				),
			)
		);

		register_post_meta(
			$this->post_type,
			'pwp_block_types',
			array(
				'type'              => 'string',
				'description'       => __( 'A list of block types this pattern supports for transforms.', 'patterns-store' ),
				'single'            => false,
				'sanitize_callback' => function( $value, $key, $type ) {
					return preg_replace( '/[^a-z0-9-\/]/', '', $value );
				},
				'auth_callback'     => array( $this, 'can_edit_this_pattern' ),
				'show_in_rest'      => array(
					'schema' => array(
						'type' => 'string',
					),
				),
			)
		);

		register_post_meta(
			$this->post_type,
			'pwp_wp_version',
			array(
				'type'              => 'string',
				'description'       => __( 'The earliest WordPress version compatible with this pattern.', 'patterns-store' ),
				'single'            => true,
				'sanitize_callback' => 'sanitize_text_field',
				'auth_callback'     => array( $this, 'can_edit_this_pattern' ),
				'show_in_rest'      => array(
					'schema' => array(
						'type' => 'string',
					),
				),
			)
		);

		register_post_meta(
			$this->post_type,
			'pwp_contains_block_types',
			array(
				'type'              => 'string',
				'description'       => __( 'A list of block types used in this pattern', 'patterns-store' ),
				'single'            => true,
				'default'           => '',
				'sanitize_callback' => 'sanitize_text_field',
				'auth_callback'     => array( $this, 'can_edit_this_pattern' ),
				'show_in_rest'      => array(
					'schema' => array(
						'type' => 'string',
					),
				),
			)
		);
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
				'get_callback' => function() {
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
				'get_callback' => function() {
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
				'get_callback' => function( $response_data ) {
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
			'author_meta',
			array(
				'get_callback' => function( $post ) {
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
				'get_callback' => function( $post ) {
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
							'url'    => PATTERNS_STORE_URL . 'assets/img/logo-200-200.png',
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
		if ( $this->get_settings()['products']['disableKits'] ) {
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
		if ( $this->get_settings()['products']['disableKits'] ) {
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
		if ( $this->get_settings()['products']['disableRename'] ) {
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
		if ( $this->get_settings()['products']['disableDirect'] ) {
			return $button_behavior;
		}
		return 'direct';
	}

	/**
	 * Get the activation limit for a price ID.
	 *
	 * @since 3.5
	 * @param $download_id
	 * @param $price_id
	 *
	 * @return bool|int
	 */
	public function get_price_activation_limit( $download_id, $price_id ) {
		$download = edd_get_download( $download_id );

		if ( ! $download ) {
			return 0;
		}

		$prices = $download->get_prices();

		if ( isset( $prices[ $price_id ]['pwp_activation_limit'] ) && is_numeric( $prices[ $price_id ]['pwp_activation_limit'] ) ) {
			return absint( $prices[ $price_id ]['pwp_activation_limit'] );
		}

		return false;
	}

	/**
	 * Disable "Software Licensing Settings" section in Advanced Settings view for Variable Pricing.
	 *
	 * @since 3.7
	 *
	 * @param int   $download_id Download ID.
	 * @param int   $price_id    Price ID.
	 * @param array $args        Custom parameters.
	 */
	public function add_activation_limit( $download_id, $price_id, $args ) {
		if ( ! $this->get_settings()['pricing']['onLicense'] ) {
			return '';
		}

		$limit = $this->get_price_activation_limit( $download_id, $price_id );
		?>
		<div class="edd-custom-price-option-section edd-custom-price-option-section--software-licensing">
			<span class="edd-custom-price-option-section-title"><?php esc_html_e( 'Activation limit settings', 'patterns-store' ); ?></span>
			<div class="edd-custom-price-option-section-content edd-form-row">
				<div class="edd-form-group edd-form-row__column">
					<label for="edd_variable_prices[<?php echo esc_attr( $price_id ); ?>][pwp_activation_limit]" class="edd-form-group__label"><?php esc_html_e( 'Activation Limit', 'patterns-store' ); ?><span alt="f223" class="edd-help-tip dashicons dashicons-editor-help" title="<?php printf( '<strong>%s</strong>: %s', esc_html__( 'Activation Limit', 'patterns-store' ), esc_html__( 'For each variable pricing option, set the number of activations allowed.', 'patterns-store' ) ); ?>"></span></label>
					<div class="edd-form-group__control">
						<input class="edd-form-group__input small-text" type="number" min="0" step="1" name="edd_variable_prices[<?php echo esc_attr( $price_id ); ?>][pwp_activation_limit]" id="edd_variable_prices[<?php echo esc_attr( $price_id ); ?>][pwp_activation_limit]" value="<?php echo false !== $limit ? absint( $limit ) : ''; ?>">
					</div>
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * Given a post ID, parse out the block types and update the `pwp_contains_block_types` meta field.
	 *
	 * @param int $pattern_id Pattern ID.
	 */
	public function update_contains_block_types_meta( $pattern_id ) {
		$pattern    = get_post( $pattern_id );
		$blocks     = parse_blocks( $pattern->post_content );
		$all_blocks = _flatten_blocks( $blocks );

		// Get the list of block names and convert it to a single string.
		$block_names = wp_list_pluck( $all_blocks, 'blockName' );
		$block_names = array_filter( $block_names ); // Filter out null values (extra line breaks).
		$block_names = array_unique( $block_names );
		sort( $block_names );
		$used_blocks = implode( ',', $block_names );

		update_post_meta( $pattern_id, 'pwp_contains_block_types', $used_blocks );
	}

	/**
	 * Authentication callback for custom post meta
	 *
	 * @param bool   $allowed   Whether the current user is allowed to edit the post meta.
	 * @param string $meta_key  The name of the custom meta key.
	 * @param int    $post_id   The ID of the post for which the meta key is associated.
	 * @param int    $user_id   The ID of the user making the request.
	 * @param string $cap       The capability required to edit the post meta.
	 * @param array  $caps      An array of all the capabilities of the user making the request.
	 *
	 * @return bool             True if the user has the necessary permissions, false otherwise.
	 */
	public function can_edit_this_pattern( $allowed, $meta_key, $post_id, $user_id, $cap, $caps ) {
		return current_user_can( 'edit_post', $post_id );
	}

	/**
	 * Enqueue scripts for the block editor.
	 *
	 * @throws Error If the build files don't exist.
	 */
	public function block_editor_assets() {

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
	 * Disable the block directory in wp-admin for patterns.
	 *
	 * The block directory file isn't loaded on the frontend, so this is only needed for site admins who can open
	 * the pattern in the "real" wp-admin editor.
	 */
	public function disable_block_directory() {
		if ( is_admin() && get_post_type() === $this->post_type ) {
			remove_action( 'enqueue_block_editor_assets', 'wp_enqueue_editor_block_directory_assets' );
			remove_action( 'enqueue_block_editor_assets', 'gutenberg_enqueue_block_editor_assets_block_directory' );
		}
	}

	/**
	 * Filter the collection parameters:
	 * - set a new default for per_page.
	 * - add a new parameter, `author_name`, for a user's nicename slug.
	 * - add a new parameter to filter between curated, community, and all patterns.
	 *
	 * @param array $query_params JSON Schema-formatted collection parameters.
	 * @return array Filtered parameters.
	 */
	public function filter_patterns_collection_params( $query_params ) {

		$query_params['author_name'] = array(
			'description'       => __( 'Limit result set to patterns by a single author.', 'patterns-store' ),
			'type'              => 'string',
			'validate_callback' => function( $value ) {
				$user = get_user_by( 'slug', $value );
				return (bool) $user;
			},
		);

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

		/* Filter patterns kits and patterns */
		if ( $request->get_param( 'product-type' ) && in_array( $request->get_param( 'product-type' ), array( 'patterns', 'pattern-kits' ), true ) ) {
			$product_type = $request->get_param( 'product-type' );
			if ( 'pattern-kits' === $product_type ) {
				$args['post_parent'] = 0;
			} else {
				$args['post_parent__not_in'] = array( 0 );
			}

			$post_not_in = $args['post__not_in'];

			/* Exclude all access product */
			$all_access = absint( $this->get_settings()['products']['allAccess'] );
			if ( $all_access ) {
				$post_not_in[] = $all_access;
			}

			/* Exclude items */
			$excluded = $this->get_settings()['products']['excluded'];
			if ( $excluded && is_array( $excluded ) ) {
				$post_not_in = array_unique( array_merge( $post_not_in, $excluded ) );
			}

			$args['post__not_in'] = $post_not_in;

			/* edd_price meta has single price for all prices, edd_variable_prices has multiple prices */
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
		}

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

		$do_filter = false;
		if ( $request->get_param( 'product-type' ) && in_array( $request->get_param( 'product-type' ), array( 'patterns', 'pattern-kits' ), true ) ) {
			$do_filter = true;
		}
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
			unset( $response->data['author'] );

			foreach ( $response->get_links() as $key => $val ) {
				$response->remove_link( $key );
			}
		}

		/* if user has access can copy or use pattern content*/
		$access                   = patterns_store_has_pattern_access();
		$response->data['access'] = $access;

		if ( ! $access['has_access'] ) {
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


}


if ( ! function_exists( 'patterns_store_include' ) ) {
	/**
	 * Return instance of  Patterns_Store_Table_Fonts class
	 *
	 * @since 1.0.0
	 *
	 * @return Patterns_Store_Table_Fonts
	 */
	function patterns_store_include() {
		return Patterns_Store_Include::get_instance();
	}
}
