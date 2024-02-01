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

/**
 * Get the menu item based on the provided slug or return the first menu item if no match is found.
 *
 * @param string $current_slug The current slug to match against.
 * @param array  $menu The menu array containing menu items.
 *
 * @return array The menu item corresponding to the provided slug or the first menu item if no match is found.
 */
function patterns_store_get_current_menu( $current_slug, $menu ) {
	// Validate $current_slug.
	if ( ! is_string( $current_slug ) || empty( $current_slug ) ) {
		return false;
	}

	// Validate $menu.
	if ( ! is_array( $menu ) || empty( $menu ) ) {
		return false;
	}

	foreach ( $menu as $item ) {
		if ( $item['slug'] === $current_slug ) {
			return $item;
		}
	}

	// If no match is found, return the first menu item.
	return $menu[0];
}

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
				if ( $dashboard_settings['onLoginInfo'] ) {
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
					$menu_items = $dashboard_settings['pages'];
					if ( $dashboard_settings['pages'] ) {
						?>
						<ul class="pwp-list">
						<?php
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
				$social = $dashboard_settings['social'];
				if ( $social ) {
					?>
					<div class="pwp-social__network">
						<?php
						if ( $dashboard_settings['socialHeading'] ) {
							?>
							<h6 class="pwp-sub-heading"> <?php echo esc_html( $dashboard_settings['socialHeading'] ); ?></h6>
							<?php
						}
						?>
						<ul class="pwp-list pwp-social__links">
							<?php
							foreach ( $social as $key => $item ) {
								if ( ! $item['on'] || ! isset( $item['icon']['svg'] ) || ! $item['icon']['svg'] ) {
									continue;
								}
								?>
								<li>
									<a href="<?php echo esc_url( $item['link'] ); ?>" target="<?php echo esc_attr( $item['target'] ? $item['target'] : '_self' ); ?>">
										<?php echo $item['icon']['svg']; ?>
									</a>
								</li>
								<?php
							}
							?>
						</ul>
					</div>
					<?php
				}
				?>
			</div>
			<div class="pwp-dashboard__content">
				<div class="pwp-content__dashboard">
					<?php
					$current_menu = patterns_store_get_current_menu( $dashboard_action, $menu_items );
					if ( $current_menu && $current_menu['typeId'] ) {
						$page_id = $current_menu['typeId'];

						// Perform WP Query.
						$page_query = new WP_Query( array( 'page_id' => absint( $page_id ) ) );

						// Check if there are results.
						if ( $page_query->have_posts() ) {
							// Loop through the results.
							while ( $page_query->have_posts() ) {
								$page_query->the_post();
								?>
								<div class="pwp-account__content">
									<div class="at-row">
										<?php the_title( '<div class="at-md-12"><h3 class="pwp-main__heading">', '</h3></div>' ); ?>
										<div class="at-md-12">
											<?php
											the_content();
											?>
										</div>
									</div>
								</div>
								<?php

							}
						} else {
							esc_html_e( 'Page not found.', 'patterns-store' );
						}
						wp_reset_postdata();
					} else {
						esc_html_e( 'Page not selected.', 'patterns-store' );
					}
					?>
				</div>
			</div>
		</div>
	</div>
	<div class="clear"></div>
</div>
