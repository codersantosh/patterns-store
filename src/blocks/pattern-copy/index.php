<?php
/**
 * Server-side rendering of the `pattern-copy` block.
 *
 * @package Patterns Store
 */
function patterns_store_modify_html_button( $html_button, $new_text, $extra_class = '' ) {

	// Create a DOMDocument object.
	$dom = new DOMDocument();

	// it loads the content without adding enclosing html/body tags and also the doctype declaration.
	$dom->loadHTML( $html_button, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD );

	// Find the button wrap div.
	$button_wrap                = $dom->getElementsByTagName( 'div' )->item( 0 );
	$button_wrap_existing_class = $button_wrap->getAttribute( 'class' );
	$button_wrap->setAttribute( 'class', $button_wrap_existing_class . ' wp-block-patterns-store-pattern-copy' );

	// Find the button element.
	$button = $dom->getElementsByTagName( 'button' )->item( 0 );

	if ( $button ) {
		// Set the new text for the button.
		$button->nodeValue = $new_text;//phpcs:ignore

		// Add extra class to the button.
		if ( $extra_class ) {
			$existing_class = $button->getAttribute( 'class' );
			$button->setAttribute( 'class', $existing_class . ' ' . $extra_class );
		}
		$button->setAttribute( 'disabled', 'disabled' );
		$button->setAttribute( 'data-label', esc_attr( $new_text ) );
	}

	// Save the modified HTML.
	$new_html_button = $dom->saveHTML();

	return $new_html_button;
}


/**
 * Renders the `pattern-copy` block on the server.
 *
 * @param array    $attributes Block attributes.
 * @param string   $content    Block default content.
 * @param WP_Block $block      Block instance.
 *
 * @return string Content replace by given attributes.
 */
function patterns_store_gutenberg_blocks_pattern_copy( $attributes, $content, $block ) {

	$block_instance = $block->parsed_block;
	$wrap_instance  = $block_instance;

	$inner_content                    = patterns_store_modify_html_button( $wrap_instance['innerBlocks'][0]['innerHTML'], 'Changed' );
	$wrap_instance['innerBlocks']     = array();
	$wrap_instance['innerHTML']       = $inner_content;
	$wrap_instance['innerContent']    = array();
	$wrap_instance['innerContent'][0] = $inner_content;

	$content = ( new WP_Block( $wrap_instance ) )->render( array( 'dynamic' => false ) );

	return $content;
}

/**
 * Registers the `dynamic block` block on the server.
 */
function patterns_store_register_block_pattern_copy() {
	register_block_type_from_metadata(
		__DIR__,
		array(
			'render_callback' => 'patterns_store_gutenberg_blocks_pattern_copy',
		)
	);
}
add_action( 'init', 'patterns_store_register_block_pattern_copy' );
