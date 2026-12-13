<?php
/**
 * Title: Category pills
 * Slug: brisk/category-pills
 * Categories: brisk, posts
 * Description: All categories as a row of accent pills.
 *
 * @package Brisk
 */

?>
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30","padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:paragraph {"className":"is-style-brisk-label"} -->
<p class="is-style-brisk-label"><?php esc_html_e( 'Browse by topic', 'brisk' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:categories {"className":"brisk-pill-list","showPostCounts":false} /-->
</div>
<!-- /wp:group -->
