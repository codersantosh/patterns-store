<?php
echo '<h2 class="pwp-main__heading">' . __( 'Purchase Templates', 'patterns-store' ) . '</h2>';
?>
<div class="pwp-archive__content">
		<?php

		$all_purchased_templates = edd_get_users_purchased_products( get_current_user_id(), 'publish' );
		$id                      = array();
		if ( is_array( $all_purchased_templates ) && ! empty( $all_purchased_templates ) ) {
			foreach ( $all_purchased_templates as $template ) {
				$id[] = $template->ID;
			}
		}

		if ( is_array( $id ) && ! empty( $id ) ) {
			$post_args = array(
				'posts_per_page' => 100,
				'post_type'      => 'download',
				'order'          => 'DESC',
				// 'paged'               => $paged,
				'post__in'       => $id,
				'post_status'    => 'publish',
			);

			$favourite_post_query = new WP_Query( $post_args );
			if ( $favourite_post_query->have_posts() ) :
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
							</div>
						</div>

					</div>
					<?php
				endwhile;
				wp_reset_postdata();
			endif;
		} else {
			echo '<span class="pwp-archive__content-no-item">' . esc_html__( 'You have not made any purchases!', 'patterns-store' ) . '</span>';
		}
		?>
</div>
