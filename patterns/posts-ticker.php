<?php
/**
 * Title: Headline ticker
 * Slug: brisk/posts-ticker
 * Categories: brisk, posts
 * Description: Latest post titles scrolling across an accent band.
 *
 * @package Brisk
 */

?>
<!-- wp:group {"align":"full","className":"is-style-brisk-marquee brisk-title-ticker","backgroundColor":"accent","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"},"margin":{"top":"0","bottom":"0"}},"elements":{"link":{"color":{"text":"var:preset|color|contrast"}}}},"textColor":"contrast","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group is-style-brisk-marquee brisk-title-ticker has-contrast-color has-text-color has-accent-background-color has-background has-link-color alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30)"><!-- wp:query {"queryId":26,"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"brisk-title-row"} -->
<div class="wp-block-query brisk-title-row">
<!-- wp:post-template -->
<!-- wp:post-title {"level":0,"isLink":true,"fontFamily":"display","fontSize":"x-large","style":{"typography":{"textTransform":"uppercase","lineHeight":"1.1"}}} /-->
<!-- /wp:post-template -->
</div>
<!-- /wp:query -->

<!-- wp:query {"queryId":27,"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"brisk-title-row"} -->
<div class="wp-block-query brisk-title-row">
<!-- wp:post-template -->
<!-- wp:post-title {"level":0,"isLink":true,"fontFamily":"display","fontSize":"x-large","style":{"typography":{"textTransform":"uppercase","lineHeight":"1.1"}}} /-->
<!-- /wp:post-template -->
</div>
<!-- /wp:query -->
</div>
<!-- /wp:group -->
