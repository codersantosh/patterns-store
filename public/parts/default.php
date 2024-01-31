<?php
/**
 * Dashboard default page
 *
 * @package    Patterns_Store
 * @subpackage Patterns_Store/Dashboard
 * @author codersantosh <codersantosh@gmail.com>
 * @link       http://example.com
 * @since      1.0.0
 * @version    1.0.0
 */

echo '<h2 class="pwp-main__heading">' . esc_html__( 'Dashboard', 'patterns-store' ) . '</h2>';
$pwp_current_user = wp_get_current_user();
$author_id        = $pwp_current_user->ID;
$author_email     = $pwp_current_user->user_email;
?>
	<div class="pwp-account__connection">
		<div class="at-row">
			<div class="at-md-12">
				<h3 class="pwp-account__heading">
					<?php echo esc_html__( 'Account details', 'patterns-store' ); ?>
				</h3>
			</div>
			<div class="at-md-12">
				<div class="pwp-account__profile">
					<div class="pwp-account__pic">
						<?php
						$avatar_args['class'] = 'img-circle';
						$avatar_size          = 40;
						echo get_avatar( $author_email, $avatar_size, '', '', $avatar_args );
						?>
					</div>
					<div class="pwp-account__info">
						<h5><a href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>"><?php echo ucfirst( esc_html( $pwp_current_user->display_name ) ); ?></a></h5>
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
							" class="pwp-btn pwp-btn__primary">
							<?php echo esc_html__( 'Edit Details', 'patterns-store' ); ?>
						</a>
					</div>

				</div>
			</div>

		</div>
		<div class="at-row">
			<div class="at-md-12">
				<h3 class="pwp-account__heading">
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
				<div class="at-md-12">
					<h3 class="pwp-account__heading">
						<a class="pwp-btn pwp-btn__primary" href="<?php echo esc_url( add_query_arg( 'action', 'websites', get_permalink() ) ); ?>">
							<?php echo esc_html__( 'All Connected Sites', 'patterns-store' ); ?>
						</a>
					</h3>
				</div>
			<?php
		}
		?>
	</div>
<?php
