<?php
/**
 * Post Meta source for the block bindings.
 *
 * @since 1.0.0
 * @package Pattern Store
 * @subpackage Block Bindings
 */

add_action( 'init', 'patterns_store_register_block_bindings' );

/**
 * Registers pattern-data source in the block bindings registry.
 *
 * @since 1.0.0
 */
function patterns_store_register_block_bindings() {
	register_block_bindings_source(
		'patterns-store/pattern-data',
		array(
			'label'              => __( 'Pattern data', 'patterns-store' ),
			'get_value_callback' => 'patterns_store_binding_get_data',
			'uses_context'       => array( 'postId', 'postType' ),
		)
	);

	register_block_bindings_source(
		'patterns-store/pattern-type-link',
		array(
			'label'              => __( 'Pattern type link', 'patterns-store' ),
			'get_value_callback' => 'patterns_store_binding_get_pattern_type_link',
		)
	);
}

/**
 * Gets value of pattern data.
 *
 * @since 1.0.0
 *
 * @param array    $source_args    Array containing source arguments used to look up the override value.
 *                                 Example: array( "key" => "foo" ).
 * @param WP_Block $block_instance The block instance.
 * @return mixed The value computed for the source.
 */
function patterns_store_binding_get_data( array $source_args, $block_instance ) {
	if ( empty( $source_args['key'] ) ) {
		return null;
	}

	if ( empty( $block_instance->context['postId'] ) ) {
		return null;
	}
	$post_id = $block_instance->context['postId'];

	// If a post isn't public, we need to prevent unauthorized users from accessing the post meta.
	$post = get_post( $post_id );

	if ( 'edd_price' === $source_args['key'] ) {
		$price = get_post_meta( $post_id, $source_args['key'], true );

		if ( $price ) {
			$price = esc_html( html_entity_decode( edd_currency_filter( '' ) ) . edd_format_amount( $price ) );
		} else {
			$price = esc_html__( 'Free', 'patterns-store' );
		}
		return $price;
	}

	if ( 'patterns_store_pattern_relation' === $source_args['key'] ) {

		if ( $post->post_parent ) {
			$pattern_kit = get_post( $post->post_parent );
			if ( $pattern_kit ) {
				$post_title = get_the_title( $pattern_kit );
				$post_link  = get_the_permalink( $pattern_kit );
				$html       = esc_html__( 'in', 'patterns-store' ) . ' <a href="' . esc_url( $post_link ) . '" data-type="link">' . esc_html( $post_title ) . '</a>';
				return $html;
			}
			return '';
		} else {
			$args = array(
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'post_parent'    => $post_id,
				'post_status'    => 'publish',
			);

			$patterns = get_children( $args );

			return count( $patterns ) . ' ' . esc_html__( 'Patterns', 'patterns-store' );
		}
	}
	return get_post_meta( $post_id, $source_args['key'], true );
}




/**
 * Gets value of pattern data.
 *
 * @since 1.0.0
 *
 * @param array    $source_args    Array containing source arguments used to look up the override value.
 *                                 Example: array( "key" => "foo" ).
 * @param WP_Block $block_instance The block instance.
 * @return mixed The value computed for the source.
 */
function patterns_store_binding_get_pattern_type_link( array $source_args, $block_instance ) {//phpcs:ignore
	if ( empty( $source_args['key'] ) ) {
		return null;
	}

	if ( ! in_array( $source_args['key'], array( 'all', 'all-access', 'pattern-kits', 'patterns' ), true ) ) {
		return null;
	}

	if ( ! ( isset( $_SERVER['REQUEST_URI'] ) && ! empty( $_SERVER['REQUEST_URI'] ) ) ) {
		return null;
	}
	$request_uri = sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) );
	$current_url = strtok( $request_uri, '?' );

	if ( 'all' === $source_args['key'] ) {
		return esc_url( $current_url );
	}

	$query_args = array();
	if ( isset( $_GET ) && ! empty( $_GET ) ) {//phpcs:ignore
		foreach ( $_GET as $key => $value ) {//phpcs:ignore
			$sanitized_key                = sanitize_text_field( $key );
			$sanitized_value              = sanitize_text_field( $value );
			$query_args[ $sanitized_key ] = $sanitized_value;
		}
	}

	$query_args['product-type'] = $source_args['key'];

	return esc_url( add_query_arg( $query_args, $current_url ) );
}
