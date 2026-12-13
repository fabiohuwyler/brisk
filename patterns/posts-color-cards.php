<?php
/**
 * Title: Colour-block post cards
 * Slug: brisk/posts-color-cards
 * Categories: brisk, posts
 * Description: Three latest posts as solid colour cards with big numbers.
 *
 * @package Brisk
 */

?>
<!-- wp:group {"anchor":"journal","align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|70"}}},"layout":{"type":"default"}} -->
<div id="journal" class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group"><!-- wp:heading {"fontSize":"xx-large","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
<h2 class="wp-block-heading has-xx-large-font-size" style="margin-top:0;margin-bottom:0"><?php esc_html_e( 'Journal', 'brisk' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"className":"is-style-brisk-label"} -->
<p class="is-style-brisk-label" style="margin-top:0;margin-bottom:0"><?php esc_html_e( '(10) Latest notes', 'brisk' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:separator {"className":"is-style-brisk-thick","style":{"spacing":{"margin":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|50"}}}} -->
<hr class="wp-block-separator is-style-brisk-thick has-alpha-channel-opacity" style="margin-top:var(--wp--preset--spacing--30);margin-bottom:var(--wp--preset--spacing--50)"/>
<!-- /wp:separator -->

<!-- wp:query {"queryId":25,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide","className":"brisk-color-cards brisk-numbered"} -->
<div class="wp-block-query alignwide brisk-color-cards brisk-numbered">
<!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"className":"brisk-color-card","backgroundColor":"contrast","textColor":"base","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|40"},"elements":{"link":{"color":{"text":"currentColor"}}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group brisk-color-card has-base-color has-text-color has-contrast-background-color has-background has-link-color" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50)"><!-- wp:paragraph {"className":"brisk-num"} -->
<p class="brisk-num"></p>
<!-- /wp:paragraph -->

<!-- wp:post-title {"isLink":true,"fontSize":"x-large","style":{"typography":{"fontWeight":"500"}}} /-->

<!-- wp:post-excerpt {"excerptLength":18,"moreText":"Read →"} /-->

<!-- wp:post-date {"style":{"spacing":{"margin":{"top":"auto"}}}} /-->
</div>
<!-- /wp:group -->
<!-- /wp:post-template -->
</div>
<!-- /wp:query -->
</div>
<!-- /wp:group -->
