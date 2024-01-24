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

	$menu['purchase-templates'] = array(
		'action' => 'purchase-templates',
		'name'   => __( 'Purchase Templates', 'patterns-store' ),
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

		case 'purchase-templates':
			require_once PATTERNS_STORE_PATH . 'public/parts/purchase-templates.php';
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

function patterns_store_author_sites( $args = array() ) {
	$user_id         = get_current_user_id();
	$child_post_args = array(
		// 'post_type'        => patterns_store_sites()->post_type,
		'post_status'      => 'published',
		'posts_per_page'   => isset( $args['posts_per_page'] ) ? $args['posts_per_page'] : 3,
		'author__in'       => $user_id,
		'suppress_filters' => true,
	);
	if ( isset( $args['payment'] ) ) {
		$used_sites_info = maybe_unserialize( get_post_meta( $args['payment'], 'patterns_store_purchased_used_sites', true ) );
		$post_in         = array();
		if ( is_array( $used_sites_info ) && ! empty( $used_sites_info ) ) {
			foreach ( $used_sites_info as $key => $single_info ) {
				$post_in[] = $single_info['site_id'];
			}
		}
		if ( ! empty( $post_in ) ) {
			$child_post_args['post__in'] = $post_in;
		}
	}
	$loop = new WP_Query( $child_post_args );
	echo '<div class="grid-row">';

	if ( $loop->have_posts() ) :
		while ( $loop->have_posts() ) :
			$loop->the_post();
			$item_site_url   = get_post_meta( get_the_ID(), 'patterns_store_site_url', true );
			$item_site_title = get_post_meta( get_the_ID(), 'patterns_store_site_title', true );
			?>
			<div class="grid-lg-4 grid-sm-12">
				<div class="tb-account__details">
					<div class="tb-connection__wrap">
						<div class="tb-connection__pic">
							<img src="<?php echo admin_url( 'images/w-logo-blue.png' ); ?>" alt="<?php echo esc_attr( $item_site_title ); ?>" width="80" height="80">
						</div>
						<div class="tb-connection__desc">
							<p>
								<?php echo esc_html( $item_site_title ); ?>
								<span>  <?php echo esc_html( $item_site_url ); ?></span>
							</p>
							<a id="pwp-d-open-manage-connection" href="<?php echo esc_url( $item_site_url ); ?>" class="tb-btn tb-btn__primary" target="_blank"><?php echo esc_html__( 'Visit Site', 'patterns-store' ); ?></a>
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
	wp_reset_postdata();
}
