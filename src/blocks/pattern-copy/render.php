<?php //phpcs:ignore

$variant = $attributes['variant'] ?? 'default';

$current_post_id = $block->context['postId'];
if ( ! $current_post_id ) {
	return '';
}

$label         = '';
$label_success = '';

$classes        = array( 'is-small', 'pattern-store-button' );
$button_classes = 'pattern-store-button';

if ( 'small' === $variant ) {
	$classes[] = 'is-variant-small';
	$classes[] = 'is-style-outline';
}

$item = get_post( $current_post_id );

$access       = patterns_store_has_pattern_access( $current_post_id );
$product_type = $item->post_parent ? 'pattern-kit' : 'pattern-kit';
if ( ! $access['has_access'] ) {
	$label           = __( 'Access Denied ! ', 'patterns-store' );
	$button_classes .= ' pattern-store-button-no-access';
} elseif ( 'pattern-kit' === $product_type ) {
	$label           = __( 'View Patterns', 'patterns-store' );
	$button_classes .= ' pattern-store-button-pattern-kit';
} elseif ( 'pattern' === $product_type ) {
	$label           = __( 'Copy', 'patterns-store' );
	$label_success   = __( 'Copied', 'patterns-store' );
	$button_classes .= ' pattern-store-button-pattern';
}

if ( ! $label ) {
	return '';
}
?>
<div <?php echo get_block_wrapper_attributes( [ 'class' => implode( ' ', $classes ) ] ); // phpcs:ignore ?>>
	<button
		class="wp-block-button__link wp-element-button <?php echo esc_attr( $button_classes ); ?>"
		disabled="disabled"
		data-label="<?php echo esc_attr( $label ); ?>"
		data-label-success="<?php echo esc_attr( $label_success ); ?>"
		data-id="<?php echo esc_attr( $current_post_id ); ?>"
	>
		<?php echo esc_attr( $label ); ?>
	</button>
	<?php
	if ( $access['has_access'] && 'pattern' === $product_type ) {
		?>
		<input class="wp-block-patterns-store-copy-button__content" type="hidden" value="<?php echo rawurlencode( wp_json_encode( $item->post_content ) ); ?>" />
		<?php
	}
	?>
</div>
