<?php
/**
 * Title: About intro
 * Slug: brisk/intro
 * Categories: brisk
 * Description: Section label beside a large lead statement.
 *
 * @package Brisk
 */

?>
<!-- wp:group {"anchor":"about","align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"default"}} -->
<div id="about" class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"25%"} -->
<div class="wp-block-column" style="flex-basis:25%"><!-- wp:paragraph {"className":"is-style-brisk-label"} -->
<p class="is-style-brisk-label"><?php esc_html_e( '(01) About', 'brisk' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"75%"} -->
<div class="wp-block-column" style="flex-basis:75%"><!-- wp:paragraph {"className":"brisk-lead","fontSize":"x-large"} -->
<p class="brisk-lead has-x-large-font-size"><?php esc_html_e( 'We fix bikes like they were our own. One mechanic per bike, honest quotes before we touch a bolt, and a test ride before you get it back.', 'brisk' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
