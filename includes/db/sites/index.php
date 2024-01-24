<?php
/**
 * Includes necessary files
 *
 * @package Patterns Store
 * @since 1.0.0
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once trailingslashit( __DIR__ ) . 'class-table-sites.php';
require_once trailingslashit( __DIR__ ) . 'class-query-sites.php';
require_once trailingslashit( __DIR__ ) . 'class-api-sites.php';
