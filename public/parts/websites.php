<?php
$user_id = get_current_user_id();

$query_args = array(
	'author'   => array( $user_id ),
	'per_page' => 6,
);

$title = __( 'Websites', 'patterns-store' );
if ( isset( $_GET['payment'] ) ) {
	$args['payment'] = $_GET['payment'];
	$title          .= ' from Payment ' . esc_html( $_GET['payment'] );
}
echo '<h2 class="pwp-main__heading">' . $title . '</h2>';

patterns_store_author_sites( $query_args );
