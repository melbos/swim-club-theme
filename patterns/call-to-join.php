<?php
/**
 * Title: Call to join
 * Slug: swim-club/call-to-join
 * Categories: swim-club-sections
 * Keywords: cta, registration, banner
 * Description: An accent band with a headline and buttons for registration.
 * Viewport Width: 1400
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":"Call to join"},"tagName":"section","align":"full","className":"b-cta is-style-accent","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-cta is-style-accent"><!-- wp:group {"className":"b-cta__inner","layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group b-cta__inner"><!-- wp:group {"className":"b-cta__text","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group b-cta__text"><!-- wp:paragraph {"className":"c-eyebrow"} -->
<p class="c-eyebrow"><?php echo esc_html__( 'New season', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Registration is open.', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-lead"} -->
<p class="c-lead"><?php echo esc_html__( 'Fill in the online form and a coach will contact you to arrange a free first training session.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-dark"} -->
<div class="wp-block-button is-style-dark"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/join/' ) ); ?>"><?php echo esc_html__( 'Join the club', 'swim-club' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/programmes/swimming-school/#price' ) ); ?>"><?php echo esc_html__( 'Fees and groups', 'swim-club' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
