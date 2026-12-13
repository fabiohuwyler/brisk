<?php
/**
 * Title: Promise statement
 * Slug: brisk/promise
 * Categories: brisk
 * Description: A big three-line statement with a short note.
 *
 * @package Brisk
 */

?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:paragraph {"className":"is-style-brisk-label"} -->
<p class="is-style-brisk-label"><?php esc_html_e( '(03) Our promise', 'brisk' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"fontSize":"xx-large","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<h2 class="wp-block-heading has-xx-large-font-size" style="margin-top:var(--wp--preset--spacing--40)"><?php echo wp_kses_post( __( 'Ride it for a week.<br>Not right?<br>We adjust it free.', 'brisk' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"brisk-narrow","style":{"typography":{"fontWeight":"600"}}} -->
<p class="brisk-narrow" style="font-weight:600"><?php esc_html_e( 'Bring it back within seven days and we will fine-tune anything that does not feel right, no questions asked.', 'brisk' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
