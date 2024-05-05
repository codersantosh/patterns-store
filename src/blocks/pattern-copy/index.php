<?php
/**
 * Block Name: Pattern Copy
 * Description: A button which will copy the current pattern code to the clipboard.
 *
 * @package patterns-store
 */

/**
 * Registers the `dynamic block` block on the server.
 */
function patterns_store_register_block_pattern_copy() {
	register_block_type(
		__DIR__
	);
}
add_action( 'init', 'patterns_store_register_block_pattern_copy' );
