<?php
/**
 * Title: Quick links
 * Slug: swim-club/quick-links
 * Categories: swim-club-sections
 * Description: Four cards that take visitors straight to the schedule, programmes, competitions and registration.
 * Viewport Width: 1400
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":"Quick links"},"tagName":"section","align":"full","className":"b-quick-links","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-quick-links"><!-- wp:group {"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"14rem"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"is-style-card c-quick","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-quick"><!-- wp:paragraph {"className":"c-quick__icon c-icon--clock"} -->
<p class="c-quick__icon c-icon--clock"></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/schedule/' ) ); ?>"><?php echo esc_html__( 'Training schedule', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo esc_html__( 'Groups, times and pools for this week.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-quick","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-quick"><!-- wp:paragraph {"className":"c-quick__icon c-icon--swim"} -->
<p class="c-quick__icon c-icon--swim"></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/programmes/' ) ); ?>"><?php echo esc_html__( 'Programmes', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo esc_html__( 'Swimming school, recreation and competition.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-quick","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-quick"><!-- wp:paragraph {"className":"c-quick__icon c-icon--trophy"} -->
<p class="c-quick__icon c-icon--trophy"></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/competitions/' ) ); ?>"><?php echo esc_html__( 'Competitions', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo esc_html__( 'Calendar, entries and results.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-quick","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-quick"><!-- wp:paragraph {"className":"c-quick__icon c-icon--pen"} -->
<p class="c-quick__icon c-icon--pen"></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/join/' ) ); ?>"><?php echo esc_html__( 'Join the club', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo esc_html__( 'Online registration in two minutes.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
