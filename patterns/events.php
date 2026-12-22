<?php
/**
 * Title: Events
 * Slug: swim-club/events
 * Categories: swim-club-sections
 * Keywords: calendar, meet, camp
 * Description: Three upcoming events with a photo, date and place.
 * Viewport Width: 1400
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":"Events"},"tagName":"section","align":"full","className":"b-events","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-events"><!-- wp:group {"className":"c-section-head","layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group c-section-head"><!-- wp:group {"className":"c-section-head__text","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group c-section-head__text"><!-- wp:paragraph {"className":"c-eyebrow"} -->
<p class="c-eyebrow"><?php echo esc_html__( 'Events', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Coming up', 'swim-club' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"c-more"} -->
<p class="c-more"><a href="<?php echo esc_url( home_url( '/events/' ) ); ?>"><?php echo esc_html__( 'All events', 'swim-club' ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"is-style-card c-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-card"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"3/2","scale":"cover"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/start.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Swimmers diving in at a race start', 'swim-club' ); ?>" style="aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"c-card__body","layout":{"type":"constrained"}} -->
<div class="wp-block-group c-card__body"><!-- wp:paragraph {"className":"is-style-pill is-style-pill--accent"} -->
<p class="is-style-pill is-style-pill--accent"><?php echo esc_html__( '12 April', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/events/' ) ); ?>"><?php echo esc_html__( 'Spring club meet', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'City pool, 09:00', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-card"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"3/2","scale":"cover"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/open-water.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Swimmers in open water near boats', 'swim-club' ); ?>" style="aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"c-card__body","layout":{"type":"constrained"}} -->
<div class="wp-block-group c-card__body"><!-- wp:paragraph {"className":"is-style-pill is-style-pill--accent"} -->
<p class="is-style-pill is-style-pill--accent"><?php echo esc_html__( '20 July', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/events/' ) ); ?>"><?php echo esc_html__( 'Open water swim', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'Town beach, 10:00', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-card"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"3/2","scale":"cover"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/pool-outdoor.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'An outdoor pool with lanes', 'swim-club' ); ?>" style="aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"c-card__body","layout":{"type":"constrained"}} -->
<div class="wp-block-group c-card__body"><!-- wp:paragraph {"className":"is-style-pill is-style-pill--accent"} -->
<p class="is-style-pill is-style-pill--accent"><?php echo esc_html__( '1–12 August', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/events/' ) ); ?>"><?php echo esc_html__( 'Summer swimming school', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'Outdoor pool, mornings', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
