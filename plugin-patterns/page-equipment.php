<?php
/**
 * Title: Equipment page (Swim Club Manager)
 * Slug: swim-club/scm-page-equipment
 * Categories: swim-club-pages
 * Description: The equipment catalogue from Swim Club Manager with a page header and how to order.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1400
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cover {"metadata":{"name":"Page header"},"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/start.jpg' ) ); ?>","dimRatio":100,"gradient":"fade-side","minHeight":360,"isDark":true,"align":"full","className":"c-page-header","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull c-page-header" style="min-height:360px"><span aria-hidden="true" class="has-background-dim-100 wp-block-cover__background has-background-dim wp-block-cover__gradient-background has-background-gradient has-fade-side-gradient-background"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/start.jpg' ) ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"c-page-header__content","layout":{"type":"default"}} -->
<div class="wp-block-group c-page-header__content"><!-- wp:paragraph {"className":"c-crumb"} -->
<p class="c-crumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html__( 'Home', 'swim-club' ); ?></a> / <span aria-current="page"><?php echo esc_html__( 'Equipment catalogue', 'swim-club' ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo esc_html__( 'Equipment catalogue', 'swim-club' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-lead"} -->
<p class="c-lead"><?php echo esc_html__( 'Club kit for children and adults. Order it from the parent account in your child\'s name and collect it at the club office.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"metadata":{"name":"Equipment catalogue"},"tagName":"section","align":"full","className":"b-equipment","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-equipment"><!-- wp:shortcode -->
[swimclma_equipment_catalog]
<!-- /wp:shortcode -->

<!-- wp:group {"className":"is-style-card c-note-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-note-card"><!-- wp:group {"className":"c-docs-note","layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group c-docs-note"><!-- wp:paragraph -->
<p><strong><?php echo esc_html__( 'How do I order?', 'swim-club' ); ?></strong> <?php echo esc_html__( 'Sign in to the parent account and choose your child. If you have no account, write to club@example.com.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/login/' ) ); ?>"><?php echo esc_html__( 'Sign in to the account', 'swim-club' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
