<?php
/**
 * Customer dashboard menu items
 *
 * @return   `array
 * @since    1.0.0
 */
function patterns_store_dashboard_build_menu() {
	$menu = array();

	$menu['dashboard'] = array(
		'action' => 'dashboard',
		'name'   => __( 'Dashboard', 'patterns-store' ),
	);

	$menu['websites'] = array(
		'action' => 'websites',
		'name'   => __( 'Websites', 'patterns-store' ),
	);

	$menu['profile'] = array(
		'action' => 'profile',
		'name'   => __( 'Profile', 'patterns-store' ),
	);

	$menu['purchases'] = array(
		'action' => 'purchases',
		'name'   => __( 'Purchase History', 'patterns-store' ),
	);

	$menu['purchased-items'] = array(
		'action' => 'purchased-items',
		'name'   => __( 'Purchased Items', 'patterns-store' ),
	);

	$menu['favourites'] = array(
		'action' => 'favourite',
		'name'   => __( 'Favourites', 'patterns-store' ),
	);

	$menu['support'] = array(
		'action' => 'support',
		'name'   => __( 'Support', 'patterns-store' ),
	);

	$menu = apply_filters( 'patterns_store_menu_links', $menu );

	return $menu;
}

/**
 * Customer dashboard page content
 *
 * @since    1.0.0
 */
function patterns_store_dashboard_build_page_content() {
	$action = ! empty( $_GET['action'] ) ? $_GET['action'] : '';

	ob_start();

	switch ( $action ) {
		case 'websites':
			require_once PATTERNS_STORE_PATH . 'public/parts/websites.php';
			break;

		case 'profile':
			echo '<h2 class="tb-main__heading">' . __( 'Profile', 'patterns-store' ) . '</h2>';
			echo do_shortcode( '[edd_profile_editor]' );
			break;

		case 'purchases':
			if ( isset( $_GET['payment_key'] ) ) {
				echo '<h2 class="tb-main__heading">' . __( 'Purchase Details', 'patterns-store' ) . '</h2>';
				?>
					<a href="
				<?php
				echo esc_url(
					add_query_arg(
						array(
							'action' => 'purchases',
						),
						get_permalink()
					)
				)
				?>
								">
					<?php _e( 'Back to Purchase History', 'patterns-store' ); ?>
					</a>
					<?php
					echo do_shortcode( '[edd_receipt]' );
			} else {
				require_once PATTERNS_STORE_PATH . 'public/parts/purchase-history.php';
			}
			break;

		case 'purchased-items':
			require_once PATTERNS_STORE_PATH . 'public/parts/purchased-items.php';
			break;

		case 'favourite':
			require_once PATTERNS_STORE_PATH . 'public/parts/favourite.php';
			break;

		case 'support':
			require_once PATTERNS_STORE_PATH . 'public/parts/support.php';
			break;

		case 'fes_become_vendor':
			echo '<h2 class="tb-main__heading">' . __( 'Become a Vendor', 'patterns-store' ) . '</h2>';
			echo do_shortcode( '[fes_registration_form]' );
			break;

		default:
			require_once PATTERNS_STORE_PATH . 'public/parts/default.php';
			break;
	}

			$dashboard_content = ob_get_clean();

			$dashboard_content = apply_filters( 'patterns_store_page_content', $dashboard_content, $action );

			return $dashboard_content;
}

/**
 * Function create pagination
 *
 * @param  [array] $attr
 * @return String
 */
function patterns_store_author_has_sites() {

	$user_id         = get_current_user_id();
	$child_post_args = array(
		// 'post_type'        => patterns_store_sites()->post_type,
		'post_status'      => 'published',
		'posts_per_page'   => 1,
		'author__in'       => $user_id,
		'suppress_filters' => true,
	);
	$loop            = new WP_Query( $child_post_args );
	echo '<div class="grid-row">';

	if ( $loop->have_posts() ) {
		return true;
	}
	return false;
}

function patterns_store_author_sites( $query_args = array() ) {

	$sites_query = new Patterns_Store_Query_Sites( $query_args );

	$total_sites = $sites_query->found_items;

	echo '<div class="grid-row">';

	if ( $sites_query->have_items() ) :
		while ( $sites_query->have_items() ) :
			$sites_query->the_item();
			$item = $sites_query->item;

			?>
			<div class="grid-lg-4 grid-sm-12">
				<div class="tb-account__details">
					<div class="tb-connection__wrap">
						<div class="tb-connection__pic">
							<img src="<?php echo admin_url( 'images/w-logo-blue.png' ); ?>" alt="<?php echo esc_attr( $item->title ); ?>" width="80" height="80">
						</div>
						<div class="tb-connection__desc">
							<p>
								<?php echo esc_html( $item->title ); ?>
								<span>  <?php echo esc_url( $item->url ); ?></span>
							</p>
							<a id="pwp-d-open-manage-connection" href="<?php echo esc_url( $item->url ); ?>" class="tb-btn tb-btn__primary" target="_blank"><?php echo esc_html__( 'Visit Site', 'patterns-store' ); ?></a>
						</div>
					</div>
				</div>
			</div>
								<?php
							endwhile;
	else :
		?>
		<div class="grid-sm-12">
			<p class="pwp-d-no-sites-info">
				<?php esc_html_e( 'No sites info found', 'patterns-store' ); ?>
			</p>
		</div>
		<?php
	endif;
	echo '</div>';
}
