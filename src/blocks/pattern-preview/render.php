<?php //phpcs:ignore

$current_post_id = $block->context['postId'];
if ( ! $current_post_id ) {
	return '';
}
$classes = array( 'pattern-store-button' );

$label = __( 'Preview', 'patterns-store' );
?>
<div <?php echo get_block_wrapper_attributes( [ 'class' => implode( ' ', $classes ) ] ); // phpcs:ignore ?>>
	<button
		class="wp-block-button__link wp-element-button pattern-store-button-preview"
		disabled="disabled"
		data-label="<?php echo esc_attr( $label ); ?>"
		data-id="<?php echo esc_attr( $current_post_id ); ?>"
	>
		<?php echo esc_attr( $label ); ?>
	</button>
</div>
