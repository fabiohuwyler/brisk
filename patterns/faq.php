<?php
/**
 * Title: FAQ
 * Slug: brisk/faq
 * Categories: brisk
 * Description: Questions as an accordion beside a heading.
 *
 * @package Brisk
 */

?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|70"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:paragraph {"className":"is-style-brisk-label"} -->
<p class="is-style-brisk-label"><?php esc_html_e( '(08) FAQ', 'brisk' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"fontSize":"xx-large","style":{"spacing":{"margin":{"top":"var:preset|spacing|20"}}}} -->
<h2 class="wp-block-heading has-xx-large-font-size" style="margin-top:var(--wp--preset--spacing--20)"><?php esc_html_e( 'Questions', 'brisk' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"66.66%"} -->
<div class="wp-block-column" style="flex-basis:66.66%"><!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Do I need an appointment?', 'brisk' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'For services, yes: book a drop-off slot online. Quick fixes can just walk in during opening hours.', 'brisk' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'How long does a service take?', 'brisk' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Most full services are ready within two working days. We message you as soon as your bike is done.', 'brisk' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Can you work on e-bikes?', 'brisk' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Yes, on the bike itself. Motor and battery issues go to the manufacturer, and we can handle that for you.', 'brisk' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Do you sell parts and accessories?', 'brisk' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'We stock the parts we fit most often and can order almost anything else within a few days.', 'brisk' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
