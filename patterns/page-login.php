<?php
/**
 * Title: Sign in page
 * Slug: swim-club/page-login
 * Categories: swim-club-pages
 * Description: Sign in to the parent account, with a note for parents who have no access yet.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1400
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":"Sign in"},"tagName":"section","align":"full","className":"b-login","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-login"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"width":"55%"} -->
<div class="wp-block-column" style="flex-basis:55%"><!-- wp:group {"className":"is-style-card c-login-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-login-card"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo esc_html__( 'Parent account', 'swim-club' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-lead"} -->
<p class="c-lead"><?php echo esc_html__( 'Fees, attendance, competitions and equipment for your child.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:loginout {"displayLoginAsForm":true,"redirectToCurrent":false,"className":"c-login-form"} /-->

<!-- wp:group {"className":"c-login-links","layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group c-login-links"><!-- wp:paragraph -->
<p><a href="<?php echo esc_url( wp_lostpassword_url() ); ?>"><?php echo esc_html__( 'Forgotten password?', 'swim-club' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php echo esc_html__( 'No access yet', 'swim-club' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"45%"} -->
<div class="wp-block-column" style="flex-basis:45%"><!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/pool-indoor.jpg' ) ); ?>","dimRatio":100,"gradient":"fade-bottom","minHeight":460,"isDark":true,"className":"c-login-photo","layout":{"type":"constrained"}} -->
<div class="wp-block-cover c-login-photo" style="min-height:460px"><span aria-hidden="true" class="has-background-dim-100 wp-block-cover__background has-background-dim wp-block-cover__gradient-background has-background-gradient has-fade-bottom-gradient-background"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/pool-indoor.jpg' ) ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php echo esc_html__( 'No access yet?', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'You get access by email when the coach confirms the registration. If the message has not arrived, write to club@example.com with your child\'s name.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
