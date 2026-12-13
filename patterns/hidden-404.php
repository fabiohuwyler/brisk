<?php
/**
 * Title: 404 content
 * Slug: brisk/hidden-404
 * Categories: brisk
 * Description: Not-found message with search.
 * Inserter: no
 *
 * @package Brisk
 */

?>
<!-- wp:group {"align":"wide","layout":{"type":"constrained","justifyContent":"left","contentSize":"760px"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"is-style-brisk-label"} -->
<p class="is-style-brisk-label"><?php esc_html_e( '(404) Not found', 'brisk' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"fontSize":"xx-large"} -->
<h1 class="wp-block-heading has-xx-large-font-size"><?php esc_html_e( 'This page took a wrong turn.', 'brisk' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Try a search, or head back to the start.', 'brisk' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php echo esc_attr_x( 'Search', 'search form label', 'brisk' ); ?>","showLabel":false,"buttonText":"<?php echo esc_attr_x( 'Search', 'search button text', 'brisk' ); ?>"} /--></div>
<!-- /wp:group -->
