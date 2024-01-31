<?php
/**
 * Dashboard template
 *
 * @package    Patterns_Store
 * @subpackage Patterns_Store/Dashboard
 * @author codersantosh <codersantosh@gmail.com>
 * @since      1.0.0
 * @version    1.0.0
 */

$dashboard_settings = patterns_store_include()->get_settings()['dashboard'];

do_action( 'patterns_store_before_dashboard' );
/* phpcs:ignore */
$dashboard_action = ! empty( $_GET['action'] ) ? esc_attr($_GET['action']) : 'dashboard';
$home             = get_bloginfo( 'url' );
$pwp_current_user = wp_get_current_user();
$author_id        = $pwp_current_user->ID;
$author_email     = $pwp_current_user->user_email;
?>
<div class="pwp-account">
	<div class="pwp-account__content">
		<div class="pwp-dashboard__container">
				<div class="pwp-dashboard__sidebar">
					<?php
					if ( $dashboard_settings['onAvatar'] ) {
						?>
						<div class="pwp-account__profile">
							<div class="pwp-account__pic">
								<?php
								$avatar_args['class'] = 'img-circle';
								$avatar_size          = 40;
								echo get_avatar( $author_email, $avatar_size, '', '', $avatar_args );
								?>
							</div>
							<div class="pwp-account__info">
								<h5><?php echo esc_html( $pwp_current_user->display_name ); ?></h5>
								<p><?php echo esc_html( $author_email ); ?></p>
							</div>
						</div>
						<?php
					}
					?>
					<div class="pwp-account__nav">
						<?php
						if ( $dashboard_settings['menuHeading'] ) {
							?>
							<h6 class="pwp-sub-heading"> <?php echo esc_html( $dashboard_settings['menuHeading'] ); ?></h6>
							<?php
						}
						if ( $dashboard_settings['pages'] ) {
							?>
							<ul class="pwp-list">
							<?php
							$menu_items = $dashboard_settings['pages'];
							foreach ( $menu_items as $key => $item ) {
								if ( ! $item['on'] ) {
									continue;
								}

								if ( $dashboard_action == $item['slug'] ) {
									$class = 'active';
								} else {
									$class = '';
								}
								?>
								<li class="<?php echo esc_attr( $item['slug'] . ' ' . $class ); ?>">
									<a href="<?php echo esc_url( add_query_arg( 'action', $item['slug'], get_permalink() ) ); ?>">
										<?php echo esc_html( $item['menu'] ); ?>
									</a>
								</li>
								<?php
							}
							if ( $dashboard_settings['logout']['on'] ) {
								?>
								<li class="pwp-dashboard-logout">
									<a href="<?php echo esc_url( wp_logout_url( home_url() ) ); ?>"><?php echo esc_html( $dashboard_settings['logout']['menu'] ); ?></a>
								</li>
								<?php
							}
							?>
						</ul>
							<?php
						}
						?>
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
					<div class="pwp-social__network">
						<h6 class="pwp-sub-heading"> <?php echo esc_html__( 'Get In Touch With Us', 'patterns-store' ); ?></h6>
						<ul class="pwp-list pwp-social__links">
							<?php
							foreach ( $author_social_sites as $icon => $url ) :
								if ( $url ) :
									?>
									<li>
										<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer nofollow"><i class="<?php echo $icon; ?>"></i></a>
								</li>
									<?php
								endif;
							endforeach;
							?>
						</ul>
					</div>
					<?php endif; ?>
				</div>
				<div class="pwp-dashboard__content">

					<div class="pwp-dashboard__top_header">
							<div class="pwp-dashboard__notification" style="display: none">
								<div class="pwp-dashboard__notification_item">
									<a href="#">
										<i class="far fa-bell"></i>
										<span class="pwp-dashboard__notify">1</span>
									</a>
								</div>
							</div>
							<a href="<?php echo esc_url( site_url() ); ?>" class="pwp-dashboard__logo">
								<?php
								$logo_url = wp_get_attachment_url( get_theme_mod( 'custom_logo' ) );
								if ( has_custom_logo() ) {
									?>
									<div class="pwp-dashboard__logo_thumb">
										<?php the_custom_logo(); ?>
									</div>
									<?php
								}
								?>
								<span class="pwp-dashboard__site_title"><?php echo esc_html__( 'Back To Home', 'patterns-store' ); ?></span>
							</a>

					</div>

					<div class="pwp-content__dashboard">
						<div>
							<span class="pwp-dashboard__btn"><i class="fas fa-bars"></i></span>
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

					$(document).on("click",".pwp-dashboard__btn",function() {
						$('.pwp-dashboard__container').toggleClass('pwp-show-sidebar');
						$('body').toggleClass('pwp-overflow');                    
					});
				}
			}
			$(document).ready(function() {
				mobileMenu()
			});
	})(jQuery);
</script>
