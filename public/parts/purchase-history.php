<?php
echo '<h2 class="pwp-main__heading">' . __( 'Purchase History', 'patterns-store-dashboard' ) . '</h2>';
$howtos = array(
	array(
		'url'  => 'https://templateberg.com/how-to-import-gutenberg-templates/',
		'desc' => esc_html__( 'How to Import Gutenbreg Templates' ),
	),
);
echo '<div class="at-row">';
foreach ( $howtos as $howto ) {
	?>
	<div class="at-lg-4 at-sm-12">
		<div class="pwp-account__details">
			<div class="pwp-connection__wrap">
				<div class="pwp-connection__pic">
					<img src="<?php echo admin_url( 'images/w-logo-blue.png' ); ?>" alt="<?php echo esc_attr( $howto['desc'] ); ?>" width="80" height="80">
				</div>
				<div class="pwp-connection__desc">
					<p>
						<?php echo esc_html( $howto['desc'] ); ?>
					</p>
					<a id="patterns-store-open-manage-connection" href="<?php echo esc_url( $howto['url'] ); ?>" class="pwp-btn pwp-btn__primary" target="_blank">
						<?php echo esc_html__( 'Know More', 'patterns-store' ); ?>
					</a>
				</div>
			</div>
		</div>
	</div>
	<?php
}
echo '</div>';
echo do_shortcode( '[purchase_history]' );
