<?php
/**
 * Single pattern preview.
 */
$preview_pattern = patterns_store_include()->get_settings()['previewPattern'];

/**
 * Function to retrieve and display the content of a pattern based on its ID.
 *
 * @param int    $pattern_id The ID of the pattern.
 * @param string $post_type The post type of the pattern.
 */
function patterns_store_display_post_content( $pattern_id, $post_type ) {
	$args = array(
		'post_type' => $post_type,
		'p'         => $pattern_id,
	);

	$query = new WP_Query( $args );

	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			the_content();
		}
	}

	wp_reset_postdata();
}

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body>
	<?php
	/* Header */
	if ( $preview_pattern['header'] ) {
		patterns_store_display_post_content( $preview_pattern['header'], 'wp_block' );
	}

	/* Main loop */
	while ( have_posts() ) :
		the_post();

		the_content();

	endwhile; // End of the loop.

	/* Footer */
	if ( $preview_pattern['footer'] ) {
		patterns_store_display_post_content( $preview_pattern['footer'], 'wp_block' );
	}

	/* Wp footer */
	wp_footer();
	?>
</body>
</html>
