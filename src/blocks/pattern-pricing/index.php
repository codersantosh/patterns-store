<?php
/**
 * Server-side rendering of the `pattern-pricing` block.
 *
 * @package Patterns Store
 */

/**
 * Modify html of pattern pricing.
 *
 * @param string  $html_button Button HTML.
 * @param integer $post_id    Post id.
 *
 * @return string HTML of block.
 */
function patterns_store_pricing_modify_html_button( $html_button, $post_id ) {

	// Create a DOMDocument object.
	$dom = new DOMDocument();

	// it loads the content without adding enclosing html/body tags and also the doctype declaration.
	$dom->loadHTML( $html_button, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD );

	// Find the button wrap div.
	$button_wrap                = $dom->getElementsByTagName( 'div' )->item( 0 );
	$button_wrap_existing_class = $button_wrap->getAttribute( 'class' );
	$button_wrap->setAttribute( 'class', $button_wrap_existing_class . ' wp-block-patterns-store-pattern-pricing' );

	// Find the button element.
	$button = $dom->getElementsByTagName( 'button' )->item( 0 );

	if ( $button ) {
		// Add extra class to the button.
		$existing_class = $button->getAttribute( 'class' );
		$button->setAttribute( 'class', $existing_class . ' pattern-store-button-pricing' );

		$button->setAttribute( 'disabled', 'disabled' );
		$button->setAttribute( 'data-id', esc_attr( $post_id ) );
	}

	// Save the modified HTML.
	$new_html_button = $dom->saveHTML();

	return $new_html_button;
}

/**
 * Renders the `pattern-pricing` block on the server.
 *
 * @param array    $attributes Block attributes.
 * @param string   $content    Block default content.
 * @param WP_Block $block      Block instance.
 *
 * @return string Content replace by given attributes.
 */
function patterns_store_gutenberg_blocks_pattern_pricing( $attributes, $content, $block ) {

	$current_post_id = $block->context['postId'];
	if ( ! $current_post_id ) {
		return $content;
	}

	$block_instance = $block->parsed_block;
	if ( ! isset( $block_instance['innerBlocks'][0]['innerHTML'] ) || ! $block_instance['innerBlocks'][0]['innerHTML'] ) {
		return $content;
	}

	$inner_content                     = patterns_store_pricing_modify_html_button( $block_instance['innerBlocks'][0]['innerHTML'], $current_post_id );
	$block_instance['innerBlocks']     = array();
	$block_instance['innerHTML']       = $inner_content;
	$block_instance['innerContent']    = array();
	$block_instance['innerContent'][0] = $inner_content;

	$content = ( new WP_Block( $block_instance ) )->render( array( 'dynamic' => false ) );

	return $content;
}

/**
 * Registers the `dynamic block` block on the server.
 */
function patterns_store_register_block_pattern_pricing() {
	register_block_type_from_metadata(
		__DIR__,
		array(
			'render_callback' => 'patterns_store_gutenberg_blocks_pattern_pricing',
		)
	);
}
add_action( 'init', 'patterns_store_register_block_pattern_pricing' );
