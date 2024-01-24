<?php
do_action( 'patterns_store_before_dashboard' );
$action       = ! empty( $_GET['action'] ) ? $_GET['action'] : 'dashboard';
$home         = get_bloginfo( 'url' );
$current_user = wp_get_current_user();
$author_id    = $current_user->ID;
$author_email = $current_user->user_email;
?>
<div class="tb-account">
	<div class="tb-account__content">
		<div class="tb-dashboard__container">
				<div class="tb-dashboard__sidebar">
					<div class="tb-account__profile">
						<div class="tb-account__pic">
							<?php
							$avatar_args['class'] = 'img-circle';
							$avatar_size          = 40;
							echo get_avatar( $author_email, $avatar_size, '', '', $avatar_args );
							?>
						</div>
						<div class="tb-account__info">
							<h5><?php echo ucfirst( esc_html( $current_user->display_name ) ); ?></h5>
							<p><?php echo esc_html( $author_email ); ?></p>
						</div>
					</div>

					<div class="tb-account__nav">
						<h6 class="tb-sub-heading"> <?php echo esc_html__( 'Navigations', 'patterns-store' ); ?></h6>
						<ul class="tb-list">
							<?php
							$menu_items = patterns_store_dashboard_build_menu();
							foreach ( $menu_items as $item => $value ) {
								if ( $action == $value['action'] ) {
									$class = 'active';
								} else {
									$class = '';
								}
								?>
								<li class="<?php echo $value['action'] . ' ' . $class; ?>">
									<a href="<?php echo add_query_arg( 'action', $value['action'], get_permalink() ); ?>">
										<?php echo $value['name']; ?>
									</a>
								</li>
								<?php
							}
							?>
							<li class="tb-dashboard-logout">
								<a href="<?php echo wp_logout_url( home_url() ); ?>"><?php echo esc_html__( 'Logout', 'patterns-store' ); ?></a>
							</li>
						</ul>
					</div>
					<?php
					$facebook  = get_the_author_meta( 'facebook', $author_id );
					$twitter   = get_the_author_meta( 'twitter', $author_id );
					$linkedin  = get_the_author_meta( 'linkedin', $author_id );
					$instagram = get_the_author_meta( 'instagram', $author_id );
					if ( $facebook || $twitter || $linkedin || $instagram ) :
						$author_social_sites = array(
							'fab fa-facebook-f'  => ( $facebook ) ? $facebook : '',
							'fab fa-twitter'     => ( $twitter ) ? $twitter : '',
							'fab fa-instagram'   => ( $instagram ) ? $instagram : '',
							'fab fa-linkedin-in' => ( $linkedin ) ? $linkedin : '',
						);
						?>
					<div class="tb-social__network">
						<h6 class="tb-sub-heading"> <?php echo esc_html__( 'Get In Touch With Us', 'patterns-store' ); ?></h6>
						<ul class="tb-list tb-social__links">
							<?php
							foreach ( $author_social_sites as $icon => $url ) :
								if ( $url ) :
									?>
									<li><a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer nofollow"><i class="<?php echo $icon; ?>"></i></a></li>
									<?php
								endif;
							endforeach;
							?>
						</ul>
					</div>
					<?php endif; ?>
				</div>
				<div class="tb-dashboard__content">

					<div class="tb-dashboard__top_header">
							<div class="tb-dashboard__notification" style="display: none">
								<div class="tb-dashboard__notification_item">
									<a href="#">
										<i class="far fa-bell"></i>
										<span class="tb-dashboard__notify">1</span>
									</a>
								</div>
							</div>
							<a href="<?php echo esc_url( site_url() ); ?>" class="tb-dashboard__logo">
								<div class="tb-dashboard__logo_thumb">
									<img src="<?php echo PATTERNS_STORE_URL . 'assets/templateberg-logo.png'; ?>" alt="Templateberg">
								</div>
								<span class="tb-dashboard__site_title"><?php echo esc_html__( 'Back To Home', 'patterns-store' ); ?></span>
							</a>

					</div>

					<div class="tb-content__dashboard">
						<div>
							<span class="tb-dashboard__btn"><i class="fas fa-bars"></i></span>
						</div>
						<?php
						 echo patterns_store_dashboard_build_page_content();
						?>
					</div>
				</div>
		</div>
	</div>
	<div class="clear"></div>
</div>
<script>
	(function ($) {
		
			function mobileMenu() {
				if ($(window).width() < 767) {

					$(document).on("click",".tb-dashboard__btn",function() {
						$('.tb-dashboard__container').toggleClass('tb-show-sidebar');
						$('body').toggleClass('tb-overflow');                    
					});
				}
			}
			$(document).ready(function() {
				mobileMenu()
			});
	})(jQuery);
</script>
