<?php
$args  = array(
	'posts_per_page' => 100,
);
$title = __( 'Websites', 'patterns-store' );
if ( isset( $_GET['payment'] ) ) {
	$args['payment'] = $_GET['payment'];
	$title          .= ' from Payment ' . esc_html( $_GET['payment'] );
}
echo '<h2 class="tb-main__heading">' . $title . '</h2>';

patterns_store_author_sites( $args );
