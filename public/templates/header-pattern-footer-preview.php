<?php
/**
 * Single patter preview.
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body>
	Header
	<?php
	// Start the loop.
	while ( have_posts() ) :
		the_post();

		the_content();

		endwhile; // End of the loop.
		// Output the wp_footer() hook content and the HTML footer.
	wp_footer();
	?>
	Footer
</body>
</html>
