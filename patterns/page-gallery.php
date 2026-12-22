<?php
/**
 * Title: Gallery page
 * Slug: swim-club/page-gallery
 * Categories: swim-club-pages
 * Description: Photo albums from competitions and events, with filters.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1400
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":"Page header"},"tagName":"section","align":"full","className":"b-plain-header","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-plain-header"><!-- wp:paragraph {"className":"c-crumb"} -->
<p class="c-crumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html__( 'Home', 'swim-club' ); ?></a> / <span aria-current="page"><?php echo esc_html__( 'Photo gallery', 'swim-club' ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo esc_html__( 'Photo gallery', 'swim-club' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-lead"} -->
<p class="c-lead"><?php echo esc_html__( 'Albums from competitions and events. Children are shown only with their family\'s consent.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-chips"} -->
<ul class="wp-block-list is-style-chips"><!-- wp:list-item {"className":"is-current"} -->
<li class="is-current"><a href="<?php echo esc_url( home_url( '/gallery/' ) ); ?>"><?php echo esc_html__( 'All', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/gallery/' ) ); ?>"><?php echo esc_html__( 'Competitions', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/gallery/' ) ); ?>"><?php echo esc_html__( 'Events', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/gallery/' ) ); ?>"><?php echo esc_html__( 'Summer', 'swim-club' ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></section>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Albums"},"tagName":"section","align":"full","className":"b-albums","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-albums"><!-- wp:group {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
<div class="wp-block-group"><!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/open-water.jpg' ) ); ?>","dimRatio":100,"gradient":"fade-bottom","minHeight":280,"isDark":true,"className":"c-photo-card","layout":{"type":"constrained"}} -->
<div class="wp-block-cover c-photo-card" style="min-height:280px"><span aria-hidden="true" class="has-background-dim-100 wp-block-cover__background has-background-dim wp-block-cover__gradient-background has-background-gradient has-fade-bottom-gradient-background"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/open-water.jpg' ) ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"className":"c-photo-card__label"} -->
<p class="c-photo-card__label"><?php echo esc_html__( '20 July · 48 photos', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="<?php echo esc_url( home_url( '/gallery/mini-marathon/' ) ); ?>"><?php echo esc_html__( 'Mini marathon', 'swim-club' ); ?></a></h3>
<!-- /wp:heading --></div></div>
<!-- /wp:cover -->

<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/backstroke.jpg' ) ); ?>","dimRatio":100,"gradient":"fade-bottom","minHeight":280,"isDark":true,"className":"c-photo-card","layout":{"type":"constrained"}} -->
<div class="wp-block-cover c-photo-card" style="min-height:280px"><span aria-hidden="true" class="has-background-dim-100 wp-block-cover__background has-background-dim wp-block-cover__gradient-background has-background-gradient has-fade-bottom-gradient-background"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/backstroke.jpg' ) ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"className":"c-photo-card__label"} -->
<p class="c-photo-card__label"><?php echo esc_html__( '22 March · 36 photos', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="<?php echo esc_url( home_url( '/gallery/mini-marathon/' ) ); ?>"><?php echo esc_html__( 'National championships for cadets', 'swim-club' ); ?></a></h3>
<!-- /wp:heading --></div></div>
<!-- /wp:cover -->

<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/pool-outdoor.jpg' ) ); ?>","dimRatio":100,"gradient":"fade-bottom","minHeight":280,"isDark":true,"className":"c-photo-card","layout":{"type":"constrained"}} -->
<div class="wp-block-cover c-photo-card" style="min-height:280px"><span aria-hidden="true" class="has-background-dim-100 wp-block-cover__background has-background-dim wp-block-cover__gradient-background has-background-gradient has-fade-bottom-gradient-background"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/pool-outdoor.jpg' ) ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"className":"c-photo-card__label"} -->
<p class="c-photo-card__label"><?php echo esc_html__( 'August · 60 photos', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="<?php echo esc_url( home_url( '/gallery/mini-marathon/' ) ); ?>"><?php echo esc_html__( 'Summer swimming school', 'swim-club' ); ?></a></h3>
<!-- /wp:heading --></div></div>
<!-- /wp:cover -->

<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/start.jpg' ) ); ?>","dimRatio":100,"gradient":"fade-bottom","minHeight":280,"isDark":true,"className":"c-photo-card","layout":{"type":"constrained"}} -->
<div class="wp-block-cover c-photo-card" style="min-height:280px"><span aria-hidden="true" class="has-background-dim-100 wp-block-cover__background has-background-dim wp-block-cover__gradient-background has-background-gradient has-fade-bottom-gradient-background"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/start.jpg' ) ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"className":"c-photo-card__label"} -->
<p class="c-photo-card__label"><?php echo esc_html__( '12 April · 52 photos', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="<?php echo esc_url( home_url( '/gallery/mini-marathon/' ) ); ?>"><?php echo esc_html__( 'Club swimming gala', 'swim-club' ); ?></a></h3>
<!-- /wp:heading --></div></div>
<!-- /wp:cover -->

<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/pool-indoor.jpg' ) ); ?>","dimRatio":100,"gradient":"fade-bottom","minHeight":280,"isDark":true,"className":"c-photo-card","layout":{"type":"constrained"}} -->
<div class="wp-block-cover c-photo-card" style="min-height:280px"><span aria-hidden="true" class="has-background-dim-100 wp-block-cover__background has-background-dim wp-block-cover__gradient-background has-background-gradient has-fade-bottom-gradient-background"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/pool-indoor.jpg' ) ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"className":"c-photo-card__label"} -->
<p class="c-photo-card__label"><?php echo esc_html__( 'July · 40 photos', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="<?php echo esc_url( home_url( '/gallery/mini-marathon/' ) ); ?>"><?php echo esc_html__( 'Children\'s summer camp', 'swim-club' ); ?></a></h3>
<!-- /wp:heading --></div></div>
<!-- /wp:cover -->

<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/open-water.jpg' ) ); ?>","dimRatio":100,"gradient":"fade-bottom","minHeight":280,"isDark":true,"className":"c-photo-card","layout":{"type":"constrained"}} -->
<div class="wp-block-cover c-photo-card" style="min-height:280px"><span aria-hidden="true" class="has-background-dim-100 wp-block-cover__background has-background-dim wp-block-cover__gradient-background has-background-gradient has-fade-bottom-gradient-background"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/open-water.jpg' ) ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"className":"c-photo-card__label"} -->
<p class="c-photo-card__label"><?php echo esc_html__( 'December · 24 photos', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="<?php echo esc_url( home_url( '/gallery/mini-marathon/' ) ); ?>"><?php echo esc_html__( 'Christmas swim', 'swim-club' ); ?></a></h3>
<!-- /wp:heading --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
