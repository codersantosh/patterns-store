<?php //phpcs:ignore
/**
 * Single pattern live preview.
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
	<?php

	/* Main loop */
	while ( have_posts() ) :
		the_post();

		the_content();

	endwhile; // End of the loop.

	/* Wp footer */
	wp_footer();
	?>
</body>
</html>
