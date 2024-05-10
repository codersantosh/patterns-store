<?php
/**
 * Server-side rendering of the `query-filter` block.
 *
 * @package Patterns Store
 */

/**
 * Registers the `dynamic block` block on the server.
 */
function patterns_store_gutenberg_blocks_query_filter() {
	register_block_type_from_metadata(
		__DIR__,
	);
}
add_action( 'init', 'patterns_store_gutenberg_blocks_query_filter' );
