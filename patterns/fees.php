<?php
/**
 * Title: Membership fees
 * Slug: swim-club/fees
 * Categories: swim-club-sections
 * Keywords: prices, membership, pricing
 * Description: Three price cards, with one highlighted.
 * Viewport Width: 1400
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":"Fees"},"tagName":"section","align":"full","anchor":"fees","className":"b-pricing","layout":{"type":"constrained"}} -->
<section id="fees" class="wp-block-group alignfull b-pricing"><!-- wp:group {"className":"c-section-head","layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group c-section-head"><!-- wp:group {"className":"c-section-head__text","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group c-section-head__text"><!-- wp:paragraph {"className":"c-eyebrow"} -->
<p class="c-eyebrow"><?php echo esc_html__( 'Fees', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Membership fees', 'swim-club' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"15rem"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"is-style-card c-price","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-price"><!-- wp:paragraph {"className":"c-price__name"} -->
<p class="c-price__name"><?php echo esc_html__( 'Swimming school', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-price__amount"} -->
<p class="c-price__amount"><strong><?php echo esc_html__( '€40', 'swim-club' ); ?></strong> <?php echo esc_html__( 'per month', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-links c-price__list"} -->
<ul class="wp-block-list is-style-links c-price__list"><!-- wp:list-item -->
<li><?php echo esc_html__( '2 sessions a week', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( 'Small groups', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( 'Coach in the water', 'swim-club' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/join/' ) ); ?>"><?php echo esc_html__( 'Join', 'swim-club' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-price is-featured","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-price is-featured"><!-- wp:paragraph {"className":"c-price__name"} -->
<p class="c-price__name"><?php echo esc_html__( 'Competitive squad', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-price__amount"} -->
<p class="c-price__amount"><strong><?php echo esc_html__( '€55', 'swim-club' ); ?></strong> <?php echo esc_html__( 'per month', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-links c-price__list"} -->
<ul class="wp-block-list is-style-links c-price__list"><!-- wp:list-item -->
<li><?php echo esc_html__( 'Up to 10 sessions a week', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( 'Competition entries', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( 'Training camps', 'swim-club' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/join/' ) ); ?>"><?php echo esc_html__( 'Join', 'swim-club' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-price","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-price"><!-- wp:paragraph {"className":"c-price__name"} -->
<p class="c-price__name"><?php echo esc_html__( 'Masters', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-price__amount"} -->
<p class="c-price__amount"><strong><?php echo esc_html__( '€35', 'swim-club' ); ?></strong> <?php echo esc_html__( 'per month', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-links c-price__list"} -->
<ul class="wp-block-list is-style-links c-price__list"><!-- wp:list-item -->
<li><?php echo esc_html__( '2 sessions a week', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( 'Technique coaching', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( 'Open water season', 'swim-club' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/join/' ) ); ?>"><?php echo esc_html__( 'Join', 'swim-club' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"c-note","fontSize":"small"} -->
<p class="c-note has-small-font-size"><?php echo esc_html__( 'Siblings get a 20% discount. The yearly membership and insurance are paid once, at registration.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></section>
<!-- /wp:group -->
