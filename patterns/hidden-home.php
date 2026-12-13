<?php
/**
 * Title: Blog home
 * Slug: brisk/hidden-home
 * Categories: brisk
 * Description: Featured post, headline ticker, then the numbered grid.
 * Inserter: no
 *
 * @package Brisk
 */

?>
<!-- wp:query {"queryId":31,"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"full","className":"brisk-featured"} -->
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

<!-- wp:group {"align":"full","className":"is-style-brisk-marquee brisk-title-ticker","backgroundColor":"accent","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"},"margin":{"top":"0","bottom":"0"}},"elements":{"link":{"color":{"text":"var:preset|color|contrast"}}}},"textColor":"contrast","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group is-style-brisk-marquee brisk-title-ticker has-contrast-color has-text-color has-accent-background-color has-background has-link-color alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30)"><!-- wp:query {"queryId":32,"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"brisk-title-row"} -->
<div class="wp-block-query brisk-title-row">
<!-- wp:post-template -->
<!-- wp:post-title {"level":0,"isLink":true,"fontFamily":"display","fontSize":"x-large","style":{"typography":{"textTransform":"uppercase","lineHeight":"1.1"}}} /-->
<!-- /wp:post-template -->
</div>
<!-- /wp:query -->

<!-- wp:query {"queryId":33,"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"brisk-title-row"} -->
<div class="wp-block-query brisk-title-row">
<!-- wp:post-template -->
<!-- wp:post-title {"level":0,"isLink":true,"fontFamily":"display","fontSize":"x-large","style":{"typography":{"textTransform":"uppercase","lineHeight":"1.1"}}} /-->
<!-- /wp:post-template -->
</div>
<!-- /wp:query -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"level":1,"fontSize":"xx-large","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
<h1 class="wp-block-heading has-xx-large-font-size" style="margin-top:0;margin-bottom:0"><?php esc_html_e( 'Journal', 'brisk' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"className":"is-style-brisk-label"} -->
<p class="is-style-brisk-label" style="margin-top:0;margin-bottom:0"><?php esc_html_e( 'All posts', 'brisk' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:separator {"align":"wide","className":"is-style-brisk-thick","style":{"spacing":{"margin":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|50"}}}} -->
<hr class="wp-block-separator is-style-brisk-thick alignwide has-alpha-channel-opacity" style="margin-top:var(--wp--preset--spacing--30);margin-bottom:var(--wp--preset--spacing--50)"/>
<!-- /wp:separator -->

<!-- wp:query {"queryId":34,"query":{"perPage":9,"pages":0,"offset":1,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide","className":"brisk-numbered brisk-hover"} -->
<div class="wp-block-query alignwide brisk-numbered brisk-hover">
<!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|60"}},"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/5"} /-->

<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--30)"><!-- wp:paragraph {"className":"brisk-num"} -->
<p class="brisk-num"></p>
<!-- /wp:paragraph -->

<!-- wp:post-date /-->
</div>
<!-- /wp:group -->

<!-- wp:post-title {"isLink":true,"fontSize":"large","style":{"spacing":{"margin":{"top":"var:preset|spacing|20"}}}} /-->

<!-- wp:post-terms {"term":"category","separator":" ","className":"brisk-pills"} /-->
<!-- /wp:post-template -->
<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Nothing here yet. Try a search instead.', 'brisk' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results -->
<!-- wp:query-pagination {"paginationArrow":"arrow","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}},"layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->
</div>
<!-- /wp:query -->
</div>
<!-- /wp:group -->
