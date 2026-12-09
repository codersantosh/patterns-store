<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * Removes plugin settings, per-post/per-term metadata, the custom
 * pattern-meta table, cached pattern registrations, and uploaded
 * theme JSON packages. Core session tokens are not plugin data and
 * are left untouched.
 *
 * Multisite: options, metadata, tables, and uploads are per-site, and
 * WordPress runs this file once per site being uninstalled (inside a
 * switched-to-blog context on network-wide uninstall), so the
 * per-site deletes below are correct as-is.
 *
 * @package Patterns_Store
 * @since   1.0.6
 */

// If uninstall not called from WordPress, then exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

global $wpdb;

delete_option( 'patterns_store_options' );

// Custom pattern-meta table and its schema-version option (no drop
// helper exists on the table class, so drop directly by literal name).
$coder_table_name = $wpdb->prefix . 'patterns_store_pattern_meta';
delete_option( $coder_table_name . '_db_version' );
$wpdb->query( "DROP TABLE IF EXISTS `{$coder_table_name}`" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- literal prefixed table name constructed above.

// Per-post and per-term plugin metadata across the current site.
delete_metadata( 'post', 0, 'patterns_store_demo_url', '', true );
delete_metadata( 'term', 0, 'patterns_store_type', '', true );

// Cached block-pattern registrations (key derived in plugin-pattern.php).
delete_site_transient( 'wp_plugin_files_patterns-' . md5( rtrim( WP_PLUGIN_DIR . '/patterns-store', '/' ) ) );

// Uploaded theme JSON packages and generated CSS.
require_once ABSPATH . 'wp-admin/includes/file.php';
WP_Filesystem();
global $wp_filesystem;
$upload_dir          = wp_upload_dir();
$coder_packages_root = trailingslashit( $upload_dir['basedir'] ) . 'patterns-store';
if ( $wp_filesystem && $wp_filesystem->is_dir( $coder_packages_root ) ) {
	$wp_filesystem->rmdir( $coder_packages_root, true );
}

flush_rewrite_rules();
