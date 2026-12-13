<?php
/**
 * Title: Testimonials
 * Slug: brisk/testimonials
 * Categories: brisk
 * Description: One large quote over three smaller quotes.
 *
 * @package Brisk
 */

?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|70"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:paragraph {"className":"is-style-brisk-label"} -->
<p class="is-style-brisk-label"><?php esc_html_e( '(07) Kind words', 'brisk' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"brisk-lead","fontSize":"x-large","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
<p class="brisk-lead has-x-large-font-size" style="margin-top:var(--wp--preset--spacing--50)"><?php esc_html_e( '“I dropped off a rusty heap and picked up a bike I want to ride every single day. They even noticed the wobble I had stopped noticing.”', 'brisk' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo wp_kses_post( __( '— <strong>Marco R.</strong>, daily rider', 'brisk' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:columns {"style":{"spacing":{"margin":{"top":"var:preset|spacing|70"},"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns" style="margin-top:var(--wp--preset--spacing--70)"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:separator {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}},"className":"is-style-wide"} -->
<hr class="wp-block-separator is-style-wide has-alpha-channel-opacity" style="margin-bottom:var(--wp--preset--spacing--40)"/>
<!-- /wp:separator -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"400","lineHeight":"1.3"}}} -->
<p style="font-weight:400;line-height:1.3"><?php esc_html_e( '“Quickest turnaround in town, and they actually explain what they did.”', 'brisk' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo wp_kses_post( __( '— <strong>Lena M.</strong>, commuter', 'brisk' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:separator {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}},"className":"is-style-wide"} -->
<hr class="wp-block-separator is-style-wide has-alpha-channel-opacity" style="margin-bottom:var(--wp--preset--spacing--40)"/>
<!-- /wp:separator -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"400","lineHeight":"1.3"}}} -->
<p style="font-weight:400;line-height:1.3"><?php esc_html_e( '“My old steel frame has never shifted this smoothly. Not even when it was new.”', 'brisk' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo wp_kses_post( __( '— <strong>Jonas B.</strong>, weekend rider', 'brisk' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:separator {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}},"className":"is-style-wide"} -->
<hr class="wp-block-separator is-style-wide has-alpha-channel-opacity" style="margin-bottom:var(--wp--preset--spacing--40)"/>
<!-- /wp:separator -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"400","lineHeight":"1.3"}}} -->
<p style="font-weight:400;line-height:1.3"><?php esc_html_e( '“The fitting fixed a knee niggle I had for two seasons. Worth every franc.”', 'brisk' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo wp_kses_post( __( '— <strong>Aylin K.</strong>, gravel racer', 'brisk' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
