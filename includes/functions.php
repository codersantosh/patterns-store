<?php
/**
 * Reusable functions.
 *
 * @package Patterns_Store
 *
 * @since 1.0.0
 *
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
				'disableKits'   => false,
				'disableRename' => false,
				'allAccess'     => 0,
				'excluded'      => array(),
				'eddSlug'       => defined( 'EDD_SLUG' ) ? EDD_SLUG : 'downloads',
				'disableDirect' => false,
			),
			'maintenance' => array(
				'active'   => false,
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
		$options         = get_option( 'patterns_store_options' );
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
	 * Get the Plugin Saved Options.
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
		update_option( 'patterns_store_options', $options );
	}
endif;

if ( ! function_exists( 'patterns_store_file_system' ) ) {
	/**
	 *
	 *
	 * Get user roles with post edit access.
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
		$random = 0;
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
