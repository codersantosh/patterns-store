<?php
echo '<h2 class="tb-main__heading">' . __( 'Dashboard', 'patterns-store' ) . '</h2>';
$current_user = wp_get_current_user();
$author_id    = $current_user->ID;
$author_email = $current_user->user_email;
?>
	<div class="tb-account__connection">
		<div class="grid-row">
			<div class="grid-md-12">
				<h3 class="tb-account__heading">
					<?php echo esc_html__( 'Account details', 'patterns-store' ); ?>
				</h3>
			</div>
			<div class="grid-md-12">
				<div class="tb-account__profile">
					<div class="tb-account__pic">
						<?php
						$avatar_args['class'] = 'img-circle';
						$avatar_size          = 40;
						echo get_avatar( $author_email, $avatar_size, '', '', $avatar_args );
						?>
					</div>
					<div class="tb-account__info">
						<h5><a href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>"><?php echo ucfirst( esc_html( $current_user->display_name ) ); ?></a></h5>
						<p><?php echo esc_html( $author_email ); ?></p>
						<a id="patterns-store-open-manage-connection" href="
						<?php
						echo esc_url(
							add_query_arg(
								array(
									'action' => 'profile',
								),
								get_permalink()
							)
						)
						?>
							" class="tb-btn tb-btn__primary">
							<?php echo esc_html__( 'Edit Details', 'patterns-store' ); ?>
						</a>
					</div>

				</div>
			</div>

		</div>
		<div class="grid-row">
			<div class="grid-md-12">
				<h3 class="tb-account__heading">
					<?php echo esc_html__( 'Websites', 'patterns-store' ); ?>
				</h3>
			</div>
		</div>
		<?php

		$query_args = array(
			'author'   => array( $author_id ),
			'per_page' => 6,
		);

		patterns_store_author_sites(
			$query_args
		);
		if ( patterns_store_author_has_sites() ) {
			?>
				<div class="grid-md-12">
					<h3 class="tb-account__heading">
						<a class="tb-btn tb-btn__primary" href="<?php echo add_query_arg( 'action', 'websites', get_permalink() ); ?>">
							<?php echo esc_html__( 'All Connected Sites', 'patterns-store' ); ?>
						</a>
					</h3>
				</div>
			<?php
		}
		?>
	</div>
<?php
