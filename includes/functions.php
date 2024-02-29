<?php
/**
 * Reusable functions.
 *
 * @package Patterns_Store
 * @since 1.0.0
 * @author     codersantosh <codersantosh@gmail.com>
 */

if ( ! function_exists( 'patterns_store_default_options' ) ) :
	/**
	 * Get the Plugin Default Options.
	 *
	 * @since 1.0.0
	 *
	 * @return array Default Options
	 *
	 * @author     codersantosh <codersantosh@gmail.com>
	 */
	function patterns_store_default_options() {
		$default_options = array(
			'products'    => array(
				'offKits'   => false, /* disable pattern kits and sell only patterns */
				'offRename' => false, /* disable renaming downloads to pattern */
				'allAccess' => 0, /* All access product id, will be excluded from the rest api too */
				'excluded'  => array(), /*  Exclude from rest api */
				'eddSlug'   => defined( 'EDD_SLUG' ) ? EDD_SLUG : 'downloads',
				'offDirect' => false, /* Disable direct checkput */
			),
			'pricing'     => array(
				'template'       => 0,
				'title'          => __( 'Plans & pricing', 'patterns-store' ),
				'subtitle'       => __( 'Launch your website today. Choose a plan and get started!', 'patterns-store' ),
				'planView'       => array(
					'column' => 'variation',
					'view'   => '',
				),
				'patternPlan'    => array(
					'title'       => __( 'Pattern plan', 'patterns-store' ),
					'subtitle'    => __( 'Get started!', 'patterns-store' ),
					'filterLabel' => __( 'Pattern', 'patterns-store' ),
					'desc'        => array(
						__( 'Individual design sections or layouts.', 'patterns-store' ),
						__( 'Standalone design components.', 'patterns-store' ),
						__( 'Provides specific styling and structure.', 'patterns-store' ),
						__( 'Offers flexibility to mix and match with other patterns.', 'patterns-store' ),
						__( 'Ideal for users who need specific design elements for their website.', 'patterns-store' ),
					),
				),
				'patternKitPlan' => array(
					'title'       => __( 'Pattern kit plan', 'patterns-store' ),
					'subtitle'    => __( 'Save up to 40%', 'patterns-store' ),
					'filterLabel' => __( 'Pattern kit', 'patterns-store' ),
					'desc'        => array(
						__( 'Collection of related patterns bundled together.', 'patterns-store' ),
						__( 'Offers a cohesive set of design elements for a specific purpose or theme.', 'patterns-store' ),
						__( 'Simplifies the design process by providing a unified look and feel.', 'patterns-store' ),
						__( 'Saves time by avoiding the need to select and style individual patterns.', 'patterns-store' ),
						__( 'Great for users who want a consistent and professionally designed website.', 'patterns-store' ),
					),
				),
				'allAccessPlan'  => array(
					'title'       => __( 'All access plan', 'patterns-store' ),
					'subtitle'    => __( 'Save up to 90%', 'patterns-store' ),
					'filterLabel' => __( 'All access', 'patterns-store' ),
					'desc'        => array(
						__( 'Get access to all available patterns and kits.', 'patterns-store' ),
						__( 'Unlocks a wide variety of design options.', 'patterns-store' ),
						__( 'Cost-effective for those who need a diverse range of design elements.', 'patterns-store' ),
						__( "Simplifies decision-making as you don't have to choose individual items.", 'patterns-store' ),
						__( 'Ideal for users who want flexibility and access to the entire library of design resources.', 'patterns-store' ),
					),
				),
				'onLicense'      => true,
				'licView'        => 'select',
				'license'        => array(
					array(
						'filterLabel' => __( '1 site license', 'patterns-store' ),
						'limit'       => 1,
						'desc'        => array(
							__( '1 site license', 'patterns-store' ),
						),
					),
					array(
						'filterLabel' => __( '5 sites license', 'patterns-store' ),
						'limit'       => 5,
						'desc'        => array(
							__( '5 sites license', 'patterns-store' ),
						),
					),
					array(
						'filterLabel' => __( '25 sites license', 'patterns-store' ),
						'limit'       => 25,
						'desc'        => array(
							__( '25 sites license', 'patterns-store' ),
						),
					),
					array(
						'filterLabel' => __( 'Unlimited site license', 'patterns-store' ),
						'limit'       => 0,
						'desc'        => array(
							__( 'Unlimited site license', 'patterns-store' ),
						),
					),
				),
				'recView'        => 'button',
				'recurring'      => array(
					'tabs'    => array( 'year', 'lifetime' ),
					'details' => array(
						array(
							'filterLabel' => __( 'Annually', 'patterns-store' ),
							'label'       => __( 'Annual', 'patterns-store' ),
							'id'          => 'year',
							'desc'        => array(
								__( 'Recurring billing on a yearly basis.', 'patterns-store' ),
								__( 'Priority support for a year.', 'patterns-store' ),
								__( 'Access to 1 year updates.', 'patterns-store' ),
							),
						),
						array(
							'filterLabel' => __( 'Lifetime', 'patterns-store' ),
							'label'       => __( 'Lifetime', 'patterns-store' ),
							'id'          => 'lifetime',
							'desc'        => array(
								__( 'One-time payment for lifetime access.', 'patterns-store' ),
								__( 'Priority support for a lifetime.', 'patterns-store' ),
								__( 'Access to lifetime updates.', 'patterns-store' ),
							),
						),
					),
				),
			),
			'dashboard'   => array(
				'template'      => 0,
				'onLoginInfo'   => true,
				'menuHeading'   => esc_html__( 'Navigations', 'patterns-store' ),
				'pages'         => array(
					array(
						'on'     => true,
						'menu'   => __( 'Dashboard', 'patterns-store' ),
						'slug'   => 'dashboard',
						'typeId' => 0,

					),
					array(
						'on'     => true,
						'menu'   => __( 'Profile', 'patterns-store' ),
						'slug'   => 'profile',
						'typeId' => 0,
					),
					array(
						'on'     => true,
						'menu'   => __( 'Purchase history', 'patterns-store' ),
						'slug'   => 'purchases',
						'typeId' => 0,
					),
					array(
						'on'     => true,
						'menu'   => __( 'Purchased items', 'patterns-store' ),
						'slug'   => 'purchased-items',
						'typeId' => 0,
					),
					array(
						'on'     => true,
						'menu'   => __( 'Support', 'patterns-store' ),
						'slug'   => 'support',
						'typeId' => 0,
					),
				),
				'socialHeading' => esc_html__( 'Get in touch with us', 'patterns-store' ),
				'logout'        => array(
					'on'   => true,
					'menu' => __( 'Logout', 'patterns-store' ),
				),
				'social'        => array(
					array(
						'on'     => true,
						'icon'   => array(),
						'link'   => '#',
						'target' => '',
					),
					array(
						'on'     => true,
						'icon'   => array(),
						'link'   => '#',
						'target' => '',
					),
				),

			),
			'maintenance' => array(
				'on'       => false,
				'access'   => 'admin',
				'template' => 0,
			),
		);

		return apply_filters( 'patterns_store_default_options', $default_options );
	}
endif;


if ( ! function_exists( 'patterns_store_get_options' ) ) :
	/**
	 * Get the Plugin Saved Options.
	 * Recommended to use static variable for caching.
	 *
	 * @since 1.0.0
	 *
	 * @param string $key optional option key.
	 *
	 * @return mixed All Options Array Or Options Value
	 *
	 * @author     codersantosh <codersantosh@gmail.com>
	 */
	function patterns_store_get_options( $key = '' ) {
		$options         = get_option( PATTERNS_STORE_OPTION_NAME );
		$default_options = patterns_store_default_options();

		if ( ! empty( $key ) ) {
			if ( isset( $options[ $key ] ) ) {
				return $options[ $key ];
			}
			return isset( $default_options[ $key ] ) ? $default_options[ $key ] : false;
		} else {
			if ( ! is_array( $options ) ) {
				$options = array();
			}
			return array_merge( $default_options, $options );
		}
	}
endif;

if ( ! function_exists( 'patterns_store_update_options' ) ) :
	/**
	 * Update the Plugin Options.
	 *
	 * @since 1.0.0
	 *
	 * @param string|array $key_or_data array of options or single option key.
	 * @param string       $val value of option key.
	 *
	 * @return mixed All Options Array Or Options Value
	 *
	 * @author     codersantosh <codersantosh@gmail.com>
	 */
	function patterns_store_update_options( $key_or_data, $val = '' ) {
		if ( is_string( $key_or_data ) ) {
			$options                 = patterns_store_get_options();
			$options[ $key_or_data ] = $val;
		} else {
			$options = $key_or_data;
		}
		update_option( PATTERNS_STORE_OPTION_NAME, $options );
	}
endif;

if ( ! function_exists( 'patterns_store_file_system' ) ) {
	/**
	 *
	 * WordPress file system wrapper
	 *
	 * @since 1.0.0
	 *
	 * @return string|WP_Error directory path or WP_Error object if no permission
	 */
	function patterns_store_file_system() {
		global $wp_filesystem;
		if ( ! $wp_filesystem ) {
			require_once ABSPATH . 'wp-admin' . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'file.php';
		}

		WP_Filesystem();
		return $wp_filesystem;
	}
}

if ( ! function_exists( 'patterns_store_enqueue_parse_changelog' ) ) {

	/**
	 * Parse changelog
	 * Both JavaScript and CSS
	 *
	 * @since 1.0.0
	 *
	 * @return string
	 */
	function patterns_store_enqueue_parse_changelog() {

		$wp_filesystem = patterns_store_file_system();

		$changelog_file = apply_filters( 'patterns_store_changelog_file', PATTERNS_STORE_PATH . 'readme.txt' );

		/*Check if the changelog file exists and is readable.*/
		if ( ! $changelog_file || ! is_readable( $changelog_file ) ) {
			return '';
		}

		$content = $wp_filesystem->get_contents( $changelog_file );

		if ( ! $content ) {
			return '';
		}

		$matches   = null;
		$regexp    = '~==\s*Changelog\s*==(.*)($)~Uis';
		$changelog = '';

		if ( preg_match( $regexp, $content, $matches ) ) {
			$changes = explode( '\r\n', trim( $matches[1] ) );

			foreach ( $changes as $index => $line ) {
				$changelog .= wp_kses_post( preg_replace( '~(=\s*Version\s*(\d+(?:\.\d+)+)\s*=|$)~Uis', '<span class="title">${1}</span>', $line ) );
			}
		}

		return wp_kses_post( $changelog );
	}
}


if ( ! function_exists( 'patterns_store_decode_pattern_content' ) ) {

	/**
	 * Process post content, replacing broken encoding & removing refs.
	 *
	 * Some image URLs have &s, which are double-encoded and sanitized to become malformed,
	 * for example, `https://img.rawpixel.com/s3fs-private/rawpixel_images/website_content/a010-markuss-0964.jpg?w=1200\u0026amp;h=1200\u0026amp;fit=clip\u0026amp;crop=default\u0026amp;dpr=1\u0026amp;q=75\u0026amp;vib=3\u0026amp;con=3\u0026amp;usm=15\u0026amp;cs=srgb\u0026amp;bg=F4F4F3\u0026amp;ixlib=js-2.2.1\u0026amp;s=7d494bd5db8acc2a34321c15ed18ace5`.
	 *
	 * @param string $content The raw post content.
	 *
	 * @return string
	 */
	function patterns_store_decode_pattern_content( $content ) {
		// Sometimes the initial `\` is missing, so look for both versions.
		$content = str_replace( array( '\u0026amp;', 'u0026amp;' ), '&', $content );
		// Remove `ref` from all content.
		$content = preg_replace( '/"ref":\d+,?/', '', $content );
		return $content;
	}
}

if ( ! function_exists( 'patterns_store_has_pattern_access' ) ) {
	/**
	 * Check if the user with the email has access to the pattern
	 *
	 * TODO
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @see Reference to a function, method, or class that is heavily-relied on within
	 * @link URL that provides more information. This should never be used to reference another function, hook, class, or method,
	 *
	 * @param string      $email user email.
	 * @param int         $pattern_id pattern id.
	 * @param int         $site_id Site id.
	 * @param null|object $request request details (optional).
	 * @return array array with message.
	 */
	function patterns_store_has_pattern_access( $email = '', $pattern_id = 0, $site_id = 0, $request = null ) {
		$random = 1;
		if ( $random ) {
			return array(
				'has_access' => true,
				'msg'        => __( 'You have access', 'patterns-store' ),
				'code'       => 5,
			);
		}
		return array(
			'has_access' => false,
			'msg'        => __( 'You don\'t have access', 'patterns-store' ),
			'code'       => 10,
		);
	}
}
