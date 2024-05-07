<?php
/**
 * Block Name: Pattern Preview
 * Description: A button which will show preview the current pattern.
 *
 * @package patterns-store
 */

/**
 * Registers the `dynamic block` block on the server.
 */
function patterns_store_register_block_pattern_preview() {
	register_block_type(
		__DIR__
	);
}
add_action( 'init', 'patterns_store_register_block_pattern_preview' );
