<?php
/**
 * Title: Image and list
 * Slug: brisk/split
 * Categories: brisk
 * Description: A full-width image beside a large list.
 *
 * @package Brisk
 */

?>
<!-- wp:group {"align":"full","className":"brisk-split","backgroundColor":"base-2","style":{"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group brisk-split has-base-2-background-color has-background alignfull" style="padding-top:0;padding-bottom:0;padding-left:0;padding-right:0"><!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"0","left":"0"}}},"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"width":"45%"} -->
<div class="wp-block-column" style="flex-basis:45%"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"brisk-fill","aspectRatio":"4/5","scale":"cover","style":{"color":{"duotone":"var:preset|duotone|brand"}}} -->
<figure class="wp-block-image size-full brisk-fill"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/abstract-sphere-tall.jpg" alt="" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"55%","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|40"}}}} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40)"><!-- wp:paragraph {"className":"is-style-brisk-label"} -->
<p class="is-style-brisk-label"><?php esc_html_e( '(05) Why us', 'brisk' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"fontSize":"large","style":{"typography":{"lineHeight":"1.35"}}} -->
<ul class="wp-block-list has-large-font-size" style="line-height:1.35"><!-- wp:list-item -->
<li><?php esc_html_e( 'Same mechanic, every visit', 'brisk' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Quote before work starts', 'brisk' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Parts we would ride ourselves', 'brisk' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Free safety check with every service', 'brisk' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
