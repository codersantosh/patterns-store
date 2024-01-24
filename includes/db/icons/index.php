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

require_once trailingslashit( __DIR__ ) . 'class-db-sites.php';
require_once trailingslashit( __DIR__ ) . 'class-sites-query.php';
require_once trailingslashit( __DIR__ ) . 'class-sites-api.php';
