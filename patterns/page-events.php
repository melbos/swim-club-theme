<?php
/**
 * Title: Events page
 * Slug: swim-club/page-events
 * Categories: swim-club-pages
 * Description: All club events: photo cards and the list of upcoming events.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1400
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cover {"metadata":{"name":"Page header"},"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/open-water.jpg' ) ); ?>","dimRatio":100,"gradient":"fade-side","minHeight":360,"isDark":true,"align":"full","className":"c-page-header","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull c-page-header" style="min-height:360px"><span aria-hidden="true" class="has-background-dim-100 wp-block-cover__background has-background-dim wp-block-cover__gradient-background has-background-gradient has-fade-side-gradient-background"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/open-water.jpg' ) ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"c-page-header__content","layout":{"type":"default"}} -->
<div class="wp-block-group c-page-header__content"><!-- wp:paragraph {"className":"c-crumb"} -->
<p class="c-crumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html__( 'Home', 'swim-club' ); ?></a> / <span aria-current="page"><?php echo esc_html__( 'Events', 'swim-club' ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo esc_html__( 'Events', 'swim-club' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-lead"} -->
<p class="c-lead"><?php echo esc_html__( 'Galas, open water swims, summer school and the Christmas swim. Everyone is welcome.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"metadata":{"name":"Events"},"tagName":"section","align":"full","className":"b-events-grid","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-events-grid"><!-- wp:group {"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":"15rem"}} -->
<div class="wp-block-group"><!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/open-water.jpg' ) ); ?>","dimRatio":100,"gradient":"fade-bottom","minHeight":340,"isDark":true,"className":"c-photo-card","layout":{"type":"constrained"}} -->
<div class="wp-block-cover c-photo-card" style="min-height:340px"><span aria-hidden="true" class="has-background-dim-100 wp-block-cover__background has-background-dim wp-block-cover__gradient-background has-background-gradient has-fade-bottom-gradient-background"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/open-water.jpg' ) ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"className":"c-photo-card__label"} -->
<p class="c-photo-card__label"><?php echo esc_html__( '20 July', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="<?php echo esc_url( home_url( '/events/mini-marathon/' ) ); ?>"><?php echo esc_html__( 'Mini marathon', 'swim-club' ); ?></a></h3>
<!-- /wp:heading --></div></div>
<!-- /wp:cover -->

<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/start.jpg' ) ); ?>","dimRatio":100,"gradient":"fade-bottom","minHeight":340,"isDark":true,"className":"c-photo-card","layout":{"type":"constrained"}} -->
<div class="wp-block-cover c-photo-card" style="min-height:340px"><span aria-hidden="true" class="has-background-dim-100 wp-block-cover__background has-background-dim wp-block-cover__gradient-background has-background-gradient has-fade-bottom-gradient-background"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/start.jpg' ) ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"className":"c-photo-card__label"} -->
<p class="c-photo-card__label"><?php echo esc_html__( '12 April', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="<?php echo esc_url( home_url( '/events/mini-marathon/' ) ); ?>"><?php echo esc_html__( 'Club swimming gala', 'swim-club' ); ?></a></h3>
<!-- /wp:heading --></div></div>
<!-- /wp:cover -->

<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/pool-outdoor.jpg' ) ); ?>","dimRatio":100,"gradient":"fade-bottom","minHeight":340,"isDark":true,"className":"c-photo-card","layout":{"type":"constrained"}} -->
<div class="wp-block-cover c-photo-card" style="min-height:340px"><span aria-hidden="true" class="has-background-dim-100 wp-block-cover__background has-background-dim wp-block-cover__gradient-background has-background-gradient has-fade-bottom-gradient-background"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/pool-outdoor.jpg' ) ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"className":"c-photo-card__label"} -->
<p class="c-photo-card__label"><?php echo esc_html__( 'July – August', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="<?php echo esc_url( home_url( '/programmes/swimming-school/' ) ); ?>"><?php echo esc_html__( 'Summer swimming school', 'swim-club' ); ?></a></h3>
<!-- /wp:heading --></div></div>
<!-- /wp:cover -->

<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/pool-indoor.jpg' ) ); ?>","dimRatio":100,"gradient":"fade-bottom","minHeight":340,"isDark":true,"className":"c-photo-card","layout":{"type":"constrained"}} -->
<div class="wp-block-cover c-photo-card" style="min-height:340px"><span aria-hidden="true" class="has-background-dim-100 wp-block-cover__background has-background-dim wp-block-cover__gradient-background has-background-gradient has-fade-bottom-gradient-background"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/pool-indoor.jpg' ) ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"className":"c-photo-card__label"} -->
<p class="c-photo-card__label"><?php echo esc_html__( 'December', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="<?php echo esc_url( home_url( '/events/mini-marathon/' ) ); ?>"><?php echo esc_html__( 'Christmas swim', 'swim-club' ); ?></a></h3>
<!-- /wp:heading --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"swim-club/call-to-join"} /-->
