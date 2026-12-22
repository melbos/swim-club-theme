<?php
/**
 * Title: Join the club page
 * Slug: swim-club/page-join
 * Categories: swim-club-pages
 * Description: Registration in steps next to what happens next, free places and prices. Add your form in the card; with Swim Club Manager use the page “Join the club (Swim Club Manager)”.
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
<p class="c-crumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html__( 'Home', 'swim-club' ); ?></a> / <span aria-current="page"><?php echo esc_html__( 'Join', 'swim-club' ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo esc_html__( 'Joining the club', 'swim-club' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-lead"} -->
<p class="c-lead"><?php echo esc_html__( 'Registration takes two minutes. The coach calls you within a few days and suggests a group.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"metadata":{"name":"Registration"},"tagName":"section","align":"full","className":"b-join","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-join"><!-- wp:columns {"className":"c-layout"} -->
<div class="wp-block-columns c-layout"><!-- wp:column {"width":"66.66%","className":"c-layout__main"} -->
<div class="wp-block-column c-layout__main" style="flex-basis:66.66%"><!-- wp:group {"className":"is-style-card c-form-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-form-card"><!-- wp:list {"ordered":true,"className":"c-form-steps"} -->
<ol class="wp-block-list c-form-steps"><!-- wp:list-item -->
<li><?php echo esc_html__( '1. Child', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( '2. Parent', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( '3. Programme', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( '4. Consent', 'swim-club' ); ?></li>
<!-- /wp:list-item --></ol>
<!-- /wp:list -->

<!-- wp:group {"className":"c-form-placeholder","layout":{"type":"default"}} -->
<div class="wp-block-group c-form-placeholder"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Registration form', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Add your registration form here, for example with a form plugin.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33.33%","className":"c-layout__side"} -->
<div class="wp-block-column c-layout__side" style="flex-basis:33.33%"><!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'What happens next', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"ordered":true} -->
<ol class="wp-block-list"><!-- wp:list-item -->
<li><?php echo esc_html__( 'The coach calls you and suggests a group.', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( 'You get access to the parent account.', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( 'The first payment slip arrives by email.', 'swim-club' ); ?></li>
<!-- /wp:list-item --></ol>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Registration is open', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Free places: SS 1, SS 3 and Advanced A. Beginners: the next course starts on 1 October.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Prices', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted"><?php echo esc_html__( 'Registration fee €30, membership from €35 a month.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-more"} -->
<p class="c-more"><a href="<?php echo esc_url( home_url( '/programmes/swimming-school/#price' ) ); ?>"><?php echo esc_html__( 'All programmes and prices', 'swim-club' ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
