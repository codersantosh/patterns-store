<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @link       https://www.acmeit.org/
 * @since      1.0.0
 *
 * @package    Patterns_Store
 * @subpackage Patterns_Store/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @package    Patterns_Store
 * @subpackage Patterns_Store/public
 * @author     codersantosh <codersantosh@gmail.com>
 */
class Patterns_Store_Public {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string $plugin_name       The name of the plugin.
	 * @param      string $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version     = $version;
	}

	/**
	 * Check if is pattern preview
	 *
	 * @since    1.0.0
	 * @return boolean true if pattern previewing.
	 */
	public function is_pattern_preview() {
		if ( is_single() && get_post_type() === patterns_store_include()->post_type && isset( $_GET['view'] ) && 'patterns-store-pattern-only' === $_GET['view'] && 'patterns-store-pattern-only' === $_GET['view'] ) {
			return true;
		}
		return false;
	}

	/**
	 * Load pattern style.
	 *
	 * @since    1.0.0
	 * @return void.
	 */
	public function load_pattern_style() {

		$file_system = patterns_store_file_system();
		$upload_dir  = wp_upload_dir();

		/* First check if style with the post id present */
		$css_prefix = absint( get_the_ID() );
		$css_path   = $upload_dir['basedir'] . '/patterns-store/p-' . $css_prefix . '.css';

		if ( file_exists( $css_path ) ) {

			/* remove default global stuyles */
			wp_dequeue_style( 'global-styles' );

			$css_url = trailingslashit( $upload_dir['baseurl'] ) . 'patterns-store/p-' . $css_prefix . '.css';
			wp_enqueue_style( 'patterns-store-custom-theme-json-style-' . $css_prefix, esc_url( $css_url ), array(), filemtime( $css_path ) );
		} else {
			$pattern_kit = get_post_parent();
			if ( $pattern_kit ) {

				$css_prefix = absint( $pattern_kit->ID );
				$css_path   = $upload_dir['basedir'] . '/patterns-store/p-' . $css_prefix . '.css';

				if ( file_exists( $css_path ) ) {
					/* remove default global stuyles */
					wp_dequeue_style( 'global-styles' );

					$css_url = trailingslashit( $upload_dir['baseurl'] ) . 'patterns-store/p-' . $css_prefix . '.css';
					wp_enqueue_style( 'patterns-store-custom-theme-json-style-' . $css_prefix, esc_url( $css_url ), array(), filemtime( $css_path ) );
				}
			}
		}
	}

	/**
	 * Register the JavaScript and stylesheets for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_public_resources() {

		/* Atomic CSS */
		wp_enqueue_style( 'atomic' );

		$version = $this->version;

		wp_enqueue_style( $this->plugin_name, PATTERNS_STORE_URL . 'build/public/public.css', array( 'wp-components' ), $version );

		/*Scripts dependency files*/
		$deps_file = PATTERNS_STORE_PATH . 'build/public/public.asset.php';

		/*Fallback dependency array*/
		$dependency = array();

		/*Set dependency and version*/
		if ( file_exists( $deps_file ) ) {
			$deps_file  = require $deps_file;
			$dependency = $deps_file['dependencies'];
			$version    = $deps_file['version'];
		}

		wp_enqueue_script( $this->plugin_name, PATTERNS_STORE_URL . 'build/public/public.js', $dependency, $version, true );
		wp_set_script_translations( $this->plugin_name, $this->plugin_name );

		wp_add_inline_script(
			$this->plugin_name,
			sprintf(
				"var pwpPatternsData = JSON.parse( decodeURIComponent( '%s' ) );",
				rawurlencode(
					wp_json_encode(
						array(
							'thumbnailVersion'       => 1, // cachebuster for the generated thumbnail image.
							'PATTERNS_STORE_URL'     => PATTERNS_STORE_URL,
							'site_url'               => esc_url( home_url() ),
							'currentPattternId'      => is_singular( patterns_store_include()->post_type ) ? intval( get_the_ID() ) : null,
							'rest_url'               => get_rest_url(),
							'pricingData'            => patterns_store_include()->get_settings()['pricing'],
							'hasEddRecurring'        => function_exists( 'EDD_Recurring' ),
							'patterns_store_archive' => patterns_store_archive(),
						)
					)
				),
			),
			'before'
		);

		if ( $this->is_pattern_preview() ) {
			$this->load_pattern_style();
		}
	}

	/**
	 * Check if the view parameter is set in the URL.
	 *
	 * @since    1.0.0
	 * @param string $template The path of the template to include.
	 */
	public function single_pattern_preview( $template ) {
		if ( $this->is_pattern_preview() ) {

			remove_action( 'edd_after_download_content', 'edd_append_purchase_link' );
			$template = PATTERNS_STORE_PATH . 'public/templates/pattern-only-preview.php';

		}
		return $template;
	}
}
