<?php
echo '<h2 class="pwp-main__heading">' . __( 'Favourites', 'patterns-store' ) . '</h2>';
?>
<div class="pwp-archive__content">
	<?php
	$already_exist_ids = get_user_meta( get_current_user_id(), 'tb_favourite_ids', true );
	$has_favourite     = false;
	if ( is_array( $already_exist_ids ) && ! empty( $already_exist_ids ) ) {
		$post_args = array(
			'post__in'            => $already_exist_ids,
			'post_type'           => 'download',
			'post_status'         => 'publish',
			'ignore_sticky_posts' => true,
		);

		$favourite_post_query = new wp_query( $post_args );
		if ( $favourite_post_query->have_posts() ) :
			$has_favourite = true;
			while ( $favourite_post_query->have_posts() ) :
				$favourite_post_query->the_post();
				/* grab the url for the full size featured image */
				$featured_img_url = get_the_post_thumbnail_url( get_the_ID(), 'post-thumbnail' );

				/*Type*/
				if ( patterns_store_is_theme( get_the_ID() ) ) {
					$first_term_name = get_the_terms( get_the_ID(), 'theme_type' )[0]->slug;
				} else {
					$first_term_name = get_the_terms( get_the_ID(), 'download_type' )[0]->slug;
				}

				/*Price*/
				$tb_download_price = (int) edd_get_download_price( get_the_ID() );
				if ( $tb_download_price > 0 ) :
					$filter_class = 'pwp-list__item_pro';
				else :
					$filter_class = 'pwp-list__item_free';
				endif;

				$demo_url = get_post_meta( get_the_ID(), 'gutentor_edd_demo_url', true );
				?>
				<div aria-label="<?php echo esc_attr( get_the_title() ); ?>" class="pwp-list__item pwp-item-active <?php echo esc_attr( $filter_class ); ?>" data-id="<?php echo esc_attr( get_the_ID() ); ?>" data-type="<?php echo esc_attr( $first_term_name ); ?>">
					<div class="pwp-list__item_preview pwp-archive__img_loaded">
					<span class="pwp-favourite_item_remove" data-download-id="<?php echo esc_attr( get_the_ID() ); ?>">
						<i class="fas fa-times"></i>
					</span>
						<img src="<?php echo esc_url( $featured_img_url ); ?>" loading="lazy">
						<span class="pwp-archive__author">
						<i class="fas fa-user"></i>
								<?php echo esc_html__( 'By : ', 'patterns-store' ) . esc_html( ucwords( get_the_author() ) ); ?>
							</span>
					</div>
					<div class="pwp-list__item_footer">
						<div class="pwp-list__item_price">
								<span>
								<?php
								if ( $tb_download_price > 0 ) :
									edd_price( get_the_ID() );
								else :
									echo esc_html__( 'Free', 'patterns-store' );
								endif;
								?>
								</span>
						</div>
						<div class="pwp-list__item_meta">
							<a class="pwp-list__item_title_link" href="<?php echo esc_url( get_the_permalink( get_the_ID() ) ); ?>">
								<h4><?php the_title(); ?> </h4>
							</a>
							<?php
							$pages = get_pages(
								array(
									'child_of'  => get_the_ID(),
									'post_type' => 'download',
								)
							);
							$count = count( $pages );
							if ( $count > 0 ) {
								?>
								<span class="pwp-list__item-tk-count"><?php echo $count; ?> <?php esc_html_e( 'Templates', 'patterns-store' ); ?></span>
								<?php
							}
							?>
						</div>
						<div class="pwp-list__item_actions">
							<a class="pwp-item__preview_link" href="<?php echo esc_url( $demo_url ); ?>" target="_blank"><?php echo esc_html__( 'Preview', 'patterns-store' ); ?></a>
							<button type="button" tabindex="0" class="pwp-list__item_btn pwp-list__item_buy_btn" data-id="<?php echo esc_attr( get_the_ID() ); ?>" data-is_pro="<?php echo esc_attr( ( $tb_download_price > 0 ) ? 'pro' : 'free' ); ?>">
								<?php
								if ( $tb_download_price > 0 ) :
									echo esc_html__( 'Purchase', 'patterns-store' );
								else :
									echo esc_html__( 'Get It Free', 'patterns-store' );
								endif;
								?>
							</button>
						</div>
					</div>
				</div>
				<?php
			endwhile;
			wp_reset_postdata();
		endif;
	}
	if ( ! $has_favourite ) {
		echo '<span class="pwp-archive__content-no-item">' . esc_html__( 'No favourite item available!', 'patterns-store' ) . '</span>';
	}
	?>
</div>
