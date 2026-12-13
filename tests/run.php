<?php
/**
 * Dependency-free test runner for Patterns Store.
 *
 * @package Patterns_Store
 */

error_reporting( E_ALL );
date_default_timezone_set( 'UTC' );
set_error_handler(
	function ( $severity, $message, $file, $line ) {
		throw new ErrorException( $message, 0, $severity, $file, $line );
	}
);

define( 'ABSPATH', '/tmp/opencode/ps-tj/' );
define( 'PATTERNS_STORE_PATH', '/tmp/opencode/ps-tj/' );
define( 'PATTERNS_STORE_URL', 'https://example.test/wp-content/plugins/patterns-store/' );
define( 'PATTERNS_STORE_OPTION_NAME', 'patterns_store_options' );
define( 'PATTERNS_STORE_PLUGIN_NAME', 'patterns-store' );
define( 'PATTERNS_STORE_VERSION', '1.0.7' );

$GLOBALS['options_store'] = array();
$GLOBALS['posts_store']   = array();
$GLOBALS['filters_applied'] = array();

class Fake_Filesystem {
	public function get_contents( $file ) {
		return file_get_contents( $file );
	}
	public function put_contents( $file, $contents, $mode = false ) {
		return false !== file_put_contents( $file, $contents );
	}
	public function exists( $file ) {
		return file_exists( $file );
	}
}
$GLOBALS['wp_filesystem'] = new Fake_Filesystem();

class WP_Theme_JSON_Data {
	private $data;
	public function __construct( $data = null, $origin = 'default' ) {
		$this->data = is_array( $data ) ? $data : array();
	}
	public function get_theme_json() {
		return $this->data;
	}
	public function get_data() {
		return $this->data;
	}
}
class WP_Theme_JSON {
	private $data;
	public function __construct( $data = null, $origin = 'default' ) {
		$this->data = is_array( $data ) ? $data : array();
	}
	public function get_data() {
		return $this->data;
	}
	public function get_raw_data() {
		return $this->data;
	}
	public function merge( $other ) {
	}
	public function get_stylesheet() {
		return '';
	}
}

function __( $s, $d = null ) {
	return $s;
}
function esc_html__( $s, $d = null ) {
	return $s;
}
function esc_html_e( $s, $d = null ) {
	echo $s;
}
function esc_html( $s ) {
	return htmlspecialchars( is_scalar( $s ) ? (string) $s : '', ENT_QUOTES, 'UTF-8' );
}
function esc_attr( $s ) {
	return htmlspecialchars( is_scalar( $s ) ? (string) $s : '', ENT_QUOTES, 'UTF-8' );
}
function esc_url( $s ) {
	return trim( (string) $s );
}
function esc_url_raw( $s ) {
	return trim( (string) $s );
}
function wp_kses_post( $s ) {
	$s = preg_replace( '#<(script|style)[^>]*>.*?</\1>#is', '', (string) $s );
	return strip_tags( $s, '<h1><h2><h3><br><p><a><strong><em><ul><ol><li><blockquote>' );
}
function sanitize_text_field( $s ) {
	return is_scalar( $s ) ? trim( strip_tags( (string) $s ) ) : '';
}
function sanitize_key( $k ) {
	return preg_replace( '/[^a-z0-9_\-]/', '', strtolower( (string) $k ) );
}
function wp_unslash( $v ) {
	return $v;
}
function absint( $i ) {
	return abs( (int) $i );
}
function apply_filters( $tag, $value = null ) {
	$GLOBALS['filters_applied'][] = $tag;
	return $value;
}
function add_action() {
	return true;
}
function add_filter() {
	return true;
}
function do_action() {
	return true;
}
function get_option( $key, $default = false ) {
	return array_key_exists( $key, $GLOBALS['options_store'] ) ? $GLOBALS['options_store'][ $key ] : $default;
}
function update_option( $key, $value ) {
	$GLOBALS['options_store'][ $key ] = $value;
	return true;
}
function add_option( $key, $value ) {
	$GLOBALS['options_store'][ $key ] = $value;
	return true;
}
function delete_option( $key ) {
	unset( $GLOBALS['options_store'][ $key ] );
	return true;
}
function WP_Filesystem() {
	return true;
}
function wp_json_file_decode( $file, $options = array() ) {
	$contents = @file_get_contents( $file );
	if ( false === $contents ) {
		return null;
	}
	$decoded = json_decode( $contents, true );
	return null === $decoded ? null : $decoded;
}
function wp_upload_dir() {
	return array(
		'basedir' => '/tmp/opencode/ps-uploads',
		'baseurl' => 'https://example.test/wp-content/uploads',
	);
}
function wp_json_encode( $data ) {
	return json_encode( $data );
}
function _wp_to_kebab_case( $string ) {
	return strtolower( preg_replace( '/(?<!^)[A-Z]/', '-$0', $string ) );
}
function trailingslashit( $s ) {
	return rtrim( $s, '/' ) . '/';
}
function get_post( $id ) {
	return $GLOBALS['posts_store'][ $id ] ?? false;
}
function rest_get_route_for_post_type_items( $pt ) {
	return '/wp-json/wp/v2/' . $pt;
}

if ( ! is_dir( '/tmp/opencode/ps-tj' ) ) {
	mkdir( '/tmp/opencode/ps-tj', 0777, true );
}

$root = dirname( __DIR__ );
require $root . '/includes/functions.php';
require $root . '/public/class-public.php';
require $root . '/includes/class-custom-theme-json-manager.php';

$failures = array();
$checks   = 0;
function check( $cond, $label ) {
	global $failures, $checks;
	$checks++;
	if ( ! $cond ) {
		$failures[] = $label;
		echo "FAIL: $label\n";
	}
}
function run_case( $label, $fn ) {
	try {
		$fn();
	} catch ( Throwable $e ) {
		check( false, "$label threw " . get_class( $e ) . ': ' . $e->getMessage() );
	}
}

// --- Deep merge semantics ---
run_case(
	'deep-merge',
	function () {
		$GLOBALS['options_store'] = array(
			PATTERNS_STORE_OPTION_NAME => array(
				'products' => array(
					'offKits'  => true,
					'excluded' => array(),
				),
			),
		);
		$opts = patterns_store_get_options();
		check( $opts['products']['offKits'] === true, 'merge: stored offKits kept' );
		check( $opts['products']['offRename'] === true, 'merge: missing offRename filled from defaults' );
		check( $opts['products']['patternSlug'] === '', 'merge: missing patternSlug filled default empty' );
		check( $opts['products']['excluded'] === array(), 'merge: intentional empty excluded preserved' );
		check( $opts['deleteAll'] === false, 'merge: missing deleteAll filled false' );

		patterns_store_update_options( array( 'products' => array( 'patternSlug' => 'custom' ) ) );
		$stored = $GLOBALS['options_store'][ PATTERNS_STORE_OPTION_NAME ];
		check( $stored['products']['patternSlug'] === 'custom', 'update: partial patternSlug stored' );
		check( $stored['products']['offKits'] === true, 'update: partial update preserves offKits sibling' );
		check( $stored['products']['offRename'] === true, 'update: partial update preserves offRename default-filled' );

		patterns_store_update_options( 'deleteAll', true );
		check( $GLOBALS['options_store'][ PATTERNS_STORE_OPTION_NAME ]['deleteAll'] === true, 'update: single key set' );

		$GLOBALS['options_store'] = array();
		$opts = patterns_store_get_options();
		check( $opts['products']['offRename'] === true && $opts['deleteAll'] === false, 'get: no stored option -> defaults' );
		$GLOBALS['options_store'] = array( PATTERNS_STORE_OPTION_NAME => 'garbage-string' );
		$opts = patterns_store_get_options();
		check( $opts['products']['offRename'] === true, 'get: garbage stored option -> defaults' );
		$GLOBALS['options_store'] = array();
	}
);

// --- Changelog parser ---
run_case(
	'changelog-parser',
	function () {
		file_put_contents(
			'/tmp/opencode/ps-tj/readme.txt',
			"== Changelog ==\n\n= 1.2.6 – 2026-12-09 =\n\n* First line <script>alert(1)</script>kept\n* Second line\n\n= 1.2.5 – 2024-11-12 =\n\n* Older entry\n"
		);
		$out = patterns_store_parse_changelog();
		check( strpos( $out, '1.2.6' ) === false, 'changelog: version heading stripped' );
		check( strpos( $out, 'First line' ) !== false, 'changelog: first entry present' );
		check( strpos( $out, 'Second line' ) !== false, 'changelog: second entry present' );
		check( strpos( $out, '<script' ) === false, 'changelog: script stripped' );
		check( substr_count( $out, "\n" ) >= 3, 'changelog: lines joined with newlines' );
		check( strpos( $out, 'Older entry' ) !== false, 'changelog: older entries retained' );
	}
);

// --- Theme JSON data normalization ---
run_case(
	'theme-json-data',
	function () {
		file_put_contents( '/tmp/opencode/ps-tj/valid.json', '{"version":2,"settings":{"typography":{"fontFamilies":[]}}}' );
		file_put_contents( '/tmp/opencode/ps-tj/invalid.json', '{not json' );
		$valid = patterns_store_get_theme_json_data( '/tmp/opencode/ps-tj/valid.json' );
		check( $valid instanceof WP_Theme_JSON, 'theme json: valid file -> WP_Theme_JSON' );
		check( ( $valid->get_raw_data()['version'] ?? null ) === 2, 'theme json: valid data preserved' );
		$invalid = patterns_store_get_theme_json_data( '/tmp/opencode/ps-tj/invalid.json' );
		check( $invalid instanceof WP_Theme_JSON, 'theme json: invalid file -> empty WP_Theme_JSON (no TypeError)' );
		check( $invalid->get_raw_data() === array(), 'theme json: invalid file -> empty data array' );
		$missing = patterns_store_get_theme_json_data( '/tmp/opencode/ps-tj/does-not-exist.json' );
		check( null === $missing, 'theme json: missing file -> null (existing contract)' );
	}
);

// --- parse_settings guards ---
run_case(
	'parse-settings',
	function () {
		$mgr  = Patterns_Store_Custom_Theme_Json_Manager::get_instance();
		$meth = new ReflectionMethod( $mgr, 'parse_settings' );
		$meth->setAccessible( true );
		check( $meth->invoke( $mgr, array() ) === array(), 'parse_settings: empty settings -> [] no warnings' );
		check( $meth->invoke( $mgr, array( 'typography' => array() ) ) === array(), 'parse_settings: no fontFamilies -> []' );
		check( $meth->invoke( $mgr, array( 'typography' => array( 'fontFamilies' => 'garbage' ) ) ) === array(), 'parse_settings: string fontFamilies -> []' );
		$fonts = $meth->invoke(
			$mgr,
			array(
				'typography' => array(
					'fontFamilies' => array(
						array(
							array(
								'fontFamily' => 'Inter, sans-serif',
								'fontFace'   => array(
									array(
										'fontWeight' => '400',
										'src'        => array( 'file:./assets/fonts/inter.woff2', 123 ),
									),
								),
							),
						),
					),
				),
			)
		);
		check( is_array( $fonts ) && count( $fonts ) === 1, 'parse_settings: one family converted' );
		$src = $fonts[0][0]['src'] ?? array();
		check( isset( $src[0] ) && false !== strpos( (string) $src[0], '/theme-json-package/' ), 'parse_settings: file:./ src rewritten to package URL' );
	}
);

// --- Zip flatten detection + protection overwrite ---
run_case(
	'zip-flatten-protections',
	function () {
		$mgr    = Patterns_Store_Custom_Theme_Json_Manager::get_instance();
		$find   = new ReflectionMethod( $mgr, 'find_single_wrapper_directory' );
		$find->setAccessible( true );
		$f      = array( 'type' => 'f' );
		$d      = array( 'type' => 'd' );
		$prot   = array( 'index.php' => $f, '.htaccess' => $f );

		check( null === $find->invoke( $mgr, $prot + array( 'theme.json' => $f, 'assets' => $d ) ), 'flatten: root-level zip not flattened' );
		check( 'my-theme' === $find->invoke( $mgr, $prot + array( 'my-theme' => $d ) ), 'flatten: wrapped zip detected despite pre-written protections' );
		check( 'my-theme' === $find->invoke( $mgr, array( 'my-theme' => $d ) ), 'flatten: wrapped zip without protections detected' );
		check( null === $find->invoke( $mgr, $prot + array( 'my-theme' => $d, 'extra.css' => $f ) ), 'flatten: wrapper plus extra root file not flattened' );
		check( null === $find->invoke( $mgr, $prot + array( 'theme.json' => $f ) ), 'flatten: single root file not flattened' );
		check( null === $find->invoke( $mgr, $prot + array( 'assets' => $d, 'fonts' => $d ) ), 'flatten: two top-level dirs not flattened' );
		check( null === $find->invoke( $mgr, false ), 'flatten: non-array dirlist -> null' );
		check( null === $find->invoke( $mgr, array() ), 'flatten: empty dirlist -> null' );

		$dir = '/tmp/opencode/ps-tj/pkg-protect';
		if ( ! is_dir( $dir ) ) {
			mkdir( $dir, 0777, true );
		}
		file_put_contents( $dir . '/index.php', "<?php // PWNED\n" );
		file_put_contents( $dir . '.htaccess', "AddHandler evil .php\n" );
		$write = new ReflectionMethod( $mgr, 'write_package_protections' );
		$write->setAccessible( true );
		check( true === $write->invoke( $mgr, $dir ), 'protections: writer reports success' );
		check( "<?php\n// Silence is golden.\n" === file_get_contents( $dir . '/index.php' ), 'protections: payload index.php overwritten with silence file' );
		$deny = "<FilesMatch \"\\.(php|phtml|phar|cgi|pl|asp|aspx|shtml|shtm|ini)$\">\nRequire all denied\n</FilesMatch>\nOptions -ExecCGI\n";
		check( $deny === file_get_contents( $dir . '/.htaccess' ), 'protections: payload .htaccess overwritten with deny file' );
		check( false === $write->invoke( $mgr, '' ), 'protections: empty dir -> false (fail-closed)' );
	}
);

// --- Slug regex (extracted from plugin-pattern.php) ---
run_case(
	'slug-regex',
	function () use ( $root ) {
		$code = file_get_contents( $root . '/includes/lib/plugin-pattern/plugin-pattern.php' );
		check( preg_match( "/preg_match\( '(\/.+?\/)', \\\$pattern\['slug'\] \)/", $code, $m ) === 1, 'slug regex found in lib' );
		if ( ! isset( $m[1] ) ) {
			return;
		}
		$re = $m[1];
		check( strpos( $re, 'A-z' ) === false, 'slug regex no longer uses [A-z] range' );
		check( preg_match( $re, 'patterns-store/query-pattern-grid' ) === 1, 'slug regex: valid slug passes' );
		check( preg_match( $re, 'Bad Slug!' ) === 0, 'slug regex: spaces/bang rejected' );
		check( preg_match( $re, 'a[b' ) === 0, 'slug regex: [ rejected (A-z bug)' );
		check( preg_match( $re, 'a`b' ) === 0, 'slug regex: backtick rejected (A-z bug)' );
		check( preg_match( $re, 'a^b' ) === 0, 'slug regex: caret rejected (A-z bug)' );
	}
);

// --- DOM button mutators ---
run_case(
	'dom-mutators',
	function () {
		$pub = Patterns_Store_Public::get_instance();
		$GLOBALS['posts_store'][42] = (object) array(
			'ID' => 42,
			'post_parent' => 7,
			'post_type' => 'pattern',
			'post_content' => '<!-- wp:paragraph --><p>Hi</p><!-- /wp:paragraph -->',
		);
		$GLOBALS['posts_store'][7] = (object) array( 'ID' => 7, 'post_parent' => 0, 'post_type' => 'pattern', 'post_content' => '' );

		$out = $pub->add_button_class( '<span>no anchor here</span>' );
		check( strpos( $out, 'no anchor here' ) !== false && strpos( $out, 'ps-btn-active' ) === false, 'dom: add_button_class without anchor returns content unchanged (no class added)' );

		$out = $pub->add_button_class( '<a class="wp-block-button__link" href="#">कपि गर्नुहोस्</a>' );
		check( strpos( $out, 'ps-btn-active' ) !== false, 'dom: Nepali label class added' );
		// DOMDocument serializes non-ASCII text as numeric entities; browsers render it identically.
		check( strpos( html_entity_decode( $out, ENT_QUOTES, 'UTF-8' ), 'कपि गर्नुहोस्' ) !== false, 'dom: UTF-8 label preserved (entity-decoded equivalence)' );
		check( strpos( $out, '<?xml' ) === false, 'dom: no XML PI leaked into output' );

		$out = $pub->patterns_copy_modify_html_button( '<div class="wp-block-button"><button type="button">Copy</button></div>', 999 );
		check( $out === '', 'dom: copy with missing post returns empty (no warnings)' );

		$out = $pub->patterns_copy_modify_html_button( '<div class="wp-block-button"><button type="button">Copy</button></div>', 42 );
		check( strpos( $out, 'patterns-store-pattern-copy' ) !== false, 'dom: copy wrapper class added' );
		check( strpos( $out, 'data-id="42"' ) !== false, 'dom: copy data-id set' );
		check( strpos( $out, 'wp-block-patterns-store-copy-button__content' ) !== false, 'dom: copy hidden content input inserted' );
	}
);

// --- Metadata sync ---
run_case(
	'metadata',
	function () use ( $root ) {
		$main    = file_get_contents( $root . '/patterns-store.php' );
		$readme  = file_get_contents( $root . '/readme.txt' );
		$pkg     = json_decode( file_get_contents( $root . '/package.json' ), true );
		$header  = preg_match( '/^ \* Version:\s+(\S+)/m', $main, $m ) ? $m[1] : '';
		$const   = preg_match( "/define\( 'PATTERNS_STORE_VERSION', '([^']+)' \)/", $main, $m ) ? $m[1] : '';
		$stable  = preg_match( '/^Stable tag: (.+)$/m', $readme, $m ) ? trim( $m[1] ) : '';
		$section = substr( $readme, strpos( $readme, '== Changelog ==' ) );
		$latest  = preg_match( '/^= ([0-9]+\.[0-9]+\.[0-9]+)[^\n]*=$/m', $section, $m ) ? $m[1] : '';
		check( $header === '1.0.7', "metadata: header 1.0.7 (got $header)" );
		check( $const === $header, 'metadata: constant matches header' );
		check( ( $pkg['version'] ?? '' ) === $header, 'metadata: package.json version matches header' );
		check( $stable === $header, 'metadata: Stable tag matches header' );
		check( $latest === $header, 'metadata: newest changelog entry matches header' );
		check( strpos( $main, 'Tested up to' ) === false, 'metadata: no Tested up to in header' );
		check( preg_match( '/^Requires PHP: 8\.0$/m', $readme ) === 1, 'metadata: readme Requires PHP 8.0' );
		check( preg_match( '/^Tested up to: 7\.2$/m', $readme ) === 1, 'metadata: readme Tested up to 7.2' );
		$uninstall = file_exists( $root . '/uninstall.php' ) ? file_get_contents( $root . '/uninstall.php' ) : '';
		check( strpos( $uninstall, 'DROP TABLE IF EXISTS' ) !== false, 'uninstall: drops pattern-meta table' );
		check( strpos( $uninstall, 'patterns_store_demo_url' ) !== false, 'uninstall: deletes demo_url meta' );
		check( strpos( $uninstall, 'patterns_store_type' ) !== false, 'uninstall: deletes term type meta' );
	}
);

echo "\n$checks checks, " . count( $failures ) . " failures\n";
if ( $failures ) {
	echo "FAILED:\n - " . implode( "\n - ", $failures ) . "\n";
	exit( 1 );
}
echo "ALL TESTS PASSED\n";
