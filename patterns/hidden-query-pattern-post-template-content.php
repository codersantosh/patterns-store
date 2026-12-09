<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/**
 * Title: Content inside post template of pattern
 * Slug: patterns-store/hidden-query-pattern-post-template-content
 * Inserter: no
 *
 * @package    Patterns_Store
 * @subpackage Patterns_Store/patterns
 * @since      1.0.0
 */

?>

<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"0px"},"border":{"radius":"5px","color":"#d3d9de","style":"solid","width":"1px"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide has-border-color" style="border-color:#d3d9de;border-style:solid;border-width:1px;border-radius:5px"><!-- wp:group {"align":"wide","className":"ps-ls-itm-preview at-pos at-z-idx is-style-default","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide ps-ls-itm-preview at-pos at-z-idx is-style-default"><!-- wp:group {"className":"ps-ls-itm-actions at-pos at-z-idx at-vis at-opa at-trs at-tf","layout":{"type":"constrained"}} -->
<div class="wp-block-group ps-ls-itm-actions at-pos at-z-idx at-vis at-opa at-trs at-tf"><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"tagName":"button","style":{"spacing":{"padding":{"left":"12px","right":"12px","top":"6px","bottom":"6px"}},"typography":{"fontSize":"0.75rem"}},"patterns-store-pattern-button-type":"pattern-copy"} -->
<div class="wp-block-button has-custom-font-size" style="font-size:0.75rem"><button type="button" class="wp-block-button__link wp-element-button" style="padding-top:6px;padding-right:12px;padding-bottom:6px;padding-left:12px"><?php esc_html_e( 'Copy', 'patterns-store' ); ?></button></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:post-featured-image {"isLink":true,"width":"100%","height":"clamp(15vw, 30vh, 400px)","align":"wide","style":{"spacing":{"margin":{"bottom":"0px","top":"0px"}},"border":{"radius":{"bottomLeft":"0px","bottomRight":"0px"}}}} /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"20px","padding":{"top":"15px","bottom":"15px","left":"15px","right":"15px"}},"border":{"radius":{"bottomLeft":"5px","bottomRight":"5px"}}},"backgroundColor":"default","layout":{"type":"constrained"}} -->
<div class="wp-block-group has-default-background-color has-background" style="border-bottom-left-radius:5px;border-bottom-right-radius:5px;padding-top:15px;padding-right:15px;padding-bottom:15px;padding-left:15px"><!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"5px"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:post-title {"level":4,"isLink":true,"style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"typography":{"fontSize":"15px","fontStyle":"normal","fontWeight":"600"}},"textColor":"base"} /-->

<!-- wp:paragraph {"placeholder":"<?php esc_attr_e( 'Relation', 'patterns-store' ); ?>","metadata":{"bindings":{"content":{"source":"patterns-store/pattern-data","args":{"key":"patterns_store_pattern_relation"}}}},"style":{"elements":{"link":{"color":{"text":"var:preset|color|primary"}}},"typography":{"fontSize":"13px"}},"textColor":"tertiary"} -->
<p class="has-tertiary-color has-text-color has-link-color" style="font-size:13px"></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:separator {"className":"is-style-wide","style":{"color":{"background":"#d3d9de"}}} -->
<hr class="wp-block-separator has-text-color has-alpha-channel-opacity has-background is-style-wide" style="background-color:#d3d9de;color:#d3d9de"/>
<!-- /wp:separator -->

<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:post-author {"avatarSize":24,"showBio":false,"isLink":true} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"5px"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"tagName":"button","textColor":"quinary","className":"is-style-outline","style":{"spacing":{"padding":{"left":"12px","right":"12px","top":"6px","bottom":"6px"}},"typography":{"fontSize":"0.75rem"},"elements":{"link":{"color":{"text":"var:preset|color|quinary"}}}},"borderColor":"quinary","patterns-store-pattern-button-type":"pattern-preview"} -->
<div class="wp-block-button has-custom-font-size is-style-outline" style="font-size:0.75rem"><button type="button" class="wp-block-button__link has-quinary-color has-text-color has-link-color has-border-color has-quinary-border-color wp-element-button" style="padding-top:6px;padding-right:12px;padding-bottom:6px;padding-left:12px"><?php esc_html_e( 'Preview', 'patterns-store' ); ?></button></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
