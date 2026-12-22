<?php
/**
 * Title: Sponsors
 * Slug: swim-club/sponsors
 * Categories: swim-club-sections
 * Keywords: partners, logos, supporters
 * Description: A grid of sponsor logos and a button for new sponsors. Replace the boxes with logo images.
 * Viewport Width: 1400
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":"Sponsors"},"tagName":"section","align":"full","className":"b-sponsors","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-sponsors"><!-- wp:group {"className":"c-section-head","layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group c-section-head"><!-- wp:group {"className":"c-section-head__text","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group c-section-head__text"><!-- wp:paragraph {"className":"c-eyebrow"} -->
<p class="c-eyebrow"><?php echo esc_html__( 'Thank you', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Our sponsors and partners', 'swim-club' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"grid","columnCount":6,"minimumColumnWidth":"10rem"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"c-logo-box","layout":{"type":"constrained"}} -->
<div class="wp-block-group c-logo-box"><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Sponsor logo', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-logo-box","layout":{"type":"constrained"}} -->
<div class="wp-block-group c-logo-box"><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Sponsor logo', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-logo-box","layout":{"type":"constrained"}} -->
<div class="wp-block-group c-logo-box"><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Sponsor logo', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-logo-box","layout":{"type":"constrained"}} -->
<div class="wp-block-group c-logo-box"><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Sponsor logo', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-logo-box","layout":{"type":"constrained"}} -->
<div class="wp-block-group c-logo-box"><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Sponsor logo', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-logo-box","layout":{"type":"constrained"}} -->
<div class="wp-block-group c-logo-box"><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Sponsor logo', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/sponsors/' ) ); ?>"><?php echo esc_html__( 'Become a sponsor', 'swim-club' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></section>
<!-- /wp:group -->
