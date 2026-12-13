<?php
/**
 * Title: Featured post, split
 * Slug: brisk/posts-featured
 * Categories: brisk, posts
 * Description: The latest post as a big split hero: title panel beside a tall image.
 * Block Types: core/query
 *
 * @package Brisk
 */

?>
<!-- wp:query {"queryId":21,"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"full","className":"brisk-featured"} -->
<div class="wp-block-query alignfull brisk-featured">
<!-- wp:post-template -->
<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"0","left":"0"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"50%","className":"brisk-featured-panel","backgroundColor":"base-2","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column brisk-featured-panel has-base-2-background-color has-background" style="flex-basis:50%;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--60)"><!-- wp:post-terms {"term":"category","separator":" ","className":"brisk-pills"} /-->

<!-- wp:post-title {"level":2,"isLink":true,"fontSize":"xx-large","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} /-->

<!-- wp:post-excerpt {"excerptLength":28,"fontSize":"medium","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} /-->

<!-- wp:group {"className":"brisk-meta","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group brisk-meta"><!-- wp:post-date /-->

<!-- wp:separator {"className":"brisk-meta-line"} -->
<hr class="wp-block-separator brisk-meta-line has-alpha-channel-opacity"/>
<!-- /wp:separator -->

<!-- wp:post-author-name /-->
</div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/5","className":"brisk-fill-image"} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
<!-- /wp:post-template -->
</div>
<!-- /wp:query -->
