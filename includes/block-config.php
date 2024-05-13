<?php // phpcs:ignore Class file names should be based on the class name with "class-" prepended.
// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* Update the query total label to reflect "patterns" found. */
add_filter( 'patterns_store_query_total_label', 'patterns_store_update_query_total_label', 10, 4 );

/**
 * Callback of patterns_store_query_total_label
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
 * Call back of patterns_store_query_filter_options_type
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

/* Modify many query for  patterns_store_include()->post_type*/
add_filter( 'pre_get_posts', 'patterns_store_modify_patterns_query', 10 );

/**
 * Callback function pre_get_posts
 * Update the query to show patters according to the "curation" &
 * sort order filters.
 *
 * @param WP_Query $query The WP_Query instance (passed by reference).
 */
function patterns_store_modify_patterns_query( $query ) {
	if ( is_admin()
	|| ! ( $query->is_main_query() && ( patterns_store_is_pattern_tax() || is_post_type_archive( patterns_store_include()->post_type ) ) )
	) {
		return;
	}
	/* Get settings */
	$setting_data = patterns_store_include()->get_settings();
	$product_data = $setting_data['products'];
	$pricing_data = $setting_data['pricing'];
	$all_access   = absint( $pricing_data['allAccess'] );
	$off_kits     = rest_sanitize_boolean( $product_data['offKits'] );
	$excluded     = $product_data['excluded'];

	/* Modify post not in */
	$post_not_in = $query->get( 'post__not_in' );

	/* Exclude items */
	if ( $excluded && is_array( $excluded ) ) {
		$post_not_in = array_unique( array_merge( $post_not_in, array_map( 'absint', $excluded ) ) );
	}

	/* Filter patterns kits and patterns */
	$product_type = isset( $_GET['product-type'] ) && $_GET['product-type'] ? sanitize_text_field( $_GET['product-type'] ) : '';//phpcs:ignore

	/* All access is special product */
	if ( 'all-access' === $product_type ) {
		$query->set( 'post__in', array( $all_access ) );
	}
	if ( ! $off_kits && $product_type && in_array( $product_type, array( 'patterns', 'pattern-kits' ), true ) ) {
		if ( $all_access ) {
			$post_not_in[] = $all_access;
		}

		if ( 'pattern-kits' === $product_type ) {
			$query->set( 'post_parent__in', array( 0 ) );
		} else {
			$query->set( 'post_parent__not_in', array( 0 ) );
		}
	}

	/*
	Free and Pro filter
	edd_price meta has single price for all prices, edd_variable_prices has multiple prices.
	*/
	$type = isset( $_GET['type'] ) && $_GET['type'] ? sanitize_text_field( $_GET['type'] ) : '';//phpcs:ignore;

	if ( $type && in_array( $type, array( 'free', 'pro' ), true ) ) {
		if ( 'free' === $type ) {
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

		$existing_meta_query = $query->get( 'meta_query' );

		if ( empty( $existing_meta_query ) ) {
			$query->set(
				'meta_query',
				$meta_query
			);
		} else {
			$query->set(
				'meta_query',
				array(
					'relation' => 'AND',
					$args['meta_query'],
					$meta_query,
				)
			);
		}
	}

	/* Assigned post__not_in */
	$query->set( 'post__not_in', $post_not_in );

	/*
	Add search: since we are replacing s from search
	Check if $_GET['search'] is set and has a value.
	*/
    if ( isset( $_GET['search'] ) && $_GET['search'] ) {/* phpcs:ignore */
		$query->set( 's', esc_attr( $_GET['search'] ) );//phpcs:ignore
	}

	/*
	Add categories filter
	Check if $_GET['pattern-categories'] is set and has a value.
	*/
    if ( isset( $_GET['pattern-categories'] ) && $_GET['pattern-categories'] ) {/* phpcs:ignore */
		$taxquery = array(
			array(
				'taxonomy'         => patterns_store_include()->category,
				'field'            => 'slug',
				'terms'            => esc_attr( $_GET['pattern-categories'] ),/* phpcs:ignore */
				'include_children' => false,
			),
		);

		$query->set( 'tax_query', $taxquery );
	}
}

/* Modify search block */
add_filter( 'render_block_core/search', 'patterns_store_add_additional_field_search_block' );

/**
 * Inject the current category into the search form.
 *
 * @param string $block_content block content.
 *
 * @return string
 */
function patterns_store_add_additional_field_search_block( $block_content ) {
	global $wp_query;
	if ( patterns_store_include()->post_type !== $wp_query->get( 'post_type' ) ) {
		return $block_content;
	}

	/* Replace action to post type archive page */
	$block_content = preg_replace( '/action="([^"]*)"/', 'action="' . get_post_type_archive_link( patterns_store_include()->post_type ) . '"', $block_content );

	// Replace inputy name s to input name search.
	$block_content = preg_replace( '/name="s"/', 'name="search"', $block_content );
	// Check if $_GET['search'] is set and has a value.
	if ( isset( $_GET['search'] ) && $_GET['search'] ) {/* phpcs:ignore */
		// Replace the value in the input field.
		$block_content = preg_replace( '/<input.*?value=""/', '<input value="' . esc_attr( $_GET['search'] ) . '"', $block_content );/* phpcs:ignore */
	}

	$category_inputs = '';
	$query_var       = 'pattern-categories';
	if ( isset( $wp_query->query[ $query_var ] ) ) {
		$values = (array) $wp_query->query[ $query_var ];
		foreach ( $values as $value ) {
			$category_inputs .= sprintf( '<input type="hidden" name="%s" value="%s" />', esc_attr( $query_var ), esc_attr( $value ) );
		}
	}

	return str_replace( '</form>', $category_inputs . '</form>', $block_content );
}


/* Modify archive title */
add_filter( 'render_block_core/query-title', 'patterns_store_update_archive_title', 10, 3 );


/**
 * Get a list of the categories.
 *
 * @return array
 */
function get_applied_filter_list() {
	global $wp_query;
	$terms = array();
	$taxes = array(
		'pattern-categories' => patterns_store_include()->category,
	);
	foreach ( $taxes as $query_var => $taxonomy ) {
		if ( ! isset( $wp_query->query[ $query_var ] ) ) {
			continue;
		}
		$values = (array) $wp_query->query[ $query_var ];
		foreach ( $values as $value ) {
			$key  = ( 'cat' === $query_var ) ? 'id' : 'slug';
			$term = get_term_by( $key, $value, $taxonomy );
			if ( $term ) {
				$terms[] = $term;
			}
		}
	}
	return $terms;
}
/**
 * Callback of render_block_core/query-title.
 * Update the archive title for all filter views.
 *
 * @param string   $block_content The block content.
 * @param array    $block         The full block, including name and attributes.
 * @param WP_Block $instance      The block instance.
 */
function patterns_store_update_archive_title( $block_content, $block, $instance ) {//phpcs:ignore
	global $wp_query;

	if ( patterns_store_is_pattern_tax() || is_post_type_archive( patterns_store_include()->post_type ) ) {
		// Skip output if there are no results. The `query-no-results` has an h1.
		if ( ! $wp_query->found_posts ) {
			return '';
		}
		$attributes = $block['attrs'];

		$term_names = get_applied_filter_list();
		if ( ! empty( $term_names ) ) {
			$term_names = wp_list_pluck( $term_names, 'name' );
			// translators: %s list of terms used for filtering.
			$title = sprintf( __( 'Patterns: %s', 'patterns-store' ), implode( ', ', $term_names ) );
		} else {
			$author = isset( $wp_query->query['author_name'] ) ? get_user_by( 'slug', $wp_query->query['author_name'] ) : false;
			if ( $author ) {
				// Translators: %s is the display name of the author.
				$title = sprintf( __( 'Author: %s', 'patterns-store' ), $author->display_name );
			} else {
				$title = __( 'All patterns', 'patterns-store' );
			}
		}

		if ( isset( $_GET['search'] ) && $_GET['search'] ) {//phpcs:ignore
			$title = __( 'Search results', 'patterns-store' );
		}

		$tag_name         = isset( $attributes['level'] ) ? 'h' . (int) $attributes['level'] : 'h1';
		$align_class_name = empty( $attributes['textAlign'] ) ? '' : "has-text-align-{$attributes['textAlign']}";

		// Required to prevent `block_to_render` from being null in `get_block_wrapper_attributes`.
		$parent                             = WP_Block_Supports::$block_to_render;
		WP_Block_Supports::$block_to_render = $block;
		$wrapper_attributes                 = get_block_wrapper_attributes( array( 'class' => $align_class_name ) );
		WP_Block_Supports::$block_to_render = $parent;

		return sprintf(
			'<%1$s %2$s>%3$s</%1$s>',
			$tag_name,
			$wrapper_attributes,
			$title
		);
	}
	return $block_content;
}
