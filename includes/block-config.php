<?php // phpcs:ignore Class file names should be based on the class name with "class-" prepended.
// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* Update the query total label to reflect "patterns" found. */
add_filter( 'patterns_store_query_total_label', 'patterns_store_update_query_total_label', 10, 4 );

/**
 * Update the query total label to reflect "patterns" found.
 *
 * @param string   $label       The maybe-pluralized label to use, a result of `_n()`.
 * @param int      $found_posts The number of posts to use for determining pluralization.
 * @param WP_Block $block      Block instance.
 * @param WP_Query $total_query      WP_Query instance.
 * @return string Updated string with total placeholder.
 */
function patterns_store_update_query_total_label( $label, $found_posts, $block, $total_query ) {
	if ( patterns_store_include()->post_type !== $total_query->query['post_type'] ) {
		return $label;
	}

	global $wp_query;
	$current = is_string( $wp_query->get( 'type' ) ) ? strtolower( $wp_query->get( 'type' ) ) : '';

	if ( 'free' === $current ) {
		/* translators: %s: the result count. */
		return _n( '%s free pattern', '%s free patterns', $found_posts, 'patterns-store' );
	} elseif ( 'pro' === $current ) {
		/* translators: %s: the result count. */
		return _n( '%s premium pattern', '%s premium patterns', $found_posts, 'patterns-store' );
	}

	/* translators: %s: the result count. */
	return _n( '%s pattern', '%s patterns', $found_posts, 'patterns-store' );
}



/* Add the 'type' options on filter*/
add_filter( 'patterns_store_query_filter_options_type', 'patterns_store_query_filter_get_type_options', 10 );

/**
 * Update the query total label to reflect "patterns" found.
 *
 * @return array Type options.
 */
function patterns_store_query_filter_get_type_options() {
	global $wp_query;
	global $wp;

	$current = is_string( $wp_query->get( 'type' ) ) ? strtolower( $wp_query->get( 'type' ) ) : '';

	$label = __( 'Filter by', 'patterns-store' );
	switch ( $current ) {
		case 'free':
			$label = _x( 'Free', 'filter option label', 'patterns-store' );
			break;
		case 'pro':
			$label = _x( 'Pro', 'filter option label', 'patterns-store' );
			break;
		default:
			$label = _x( 'All', 'filter option label', 'patterns-store' );
			break;
	}

	return array(
		'label'    => $label,
		'title'    => __( 'Filter', 'patterns-store' ),
		'key'      => 'type',
		'action'   => home_url( $wp->request ),
		'options'  => array(
			'all'  => _x( 'All', 'filter option label', 'patterns-store' ),
			'free' => _x( 'Free', 'filter option label', 'patterns-store' ),
			'pro'  => _x( 'Pro', 'filter option label', 'patterns-store' ),
		),
		'selected' => array( $current ),
	);
}
