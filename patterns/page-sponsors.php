<?php
/**
 * Title: Sponsors and donations page
 * Slug: swim-club/page-sponsors
 * Categories: swim-club-pages
 * Description: Main sponsors, partners, sponsorship packages and donations.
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
<p class="c-crumb"><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php echo esc_html__( 'About the club', 'swim-club' ); ?></a> / <span aria-current="page"><?php echo esc_html__( 'Sponsors and donations', 'swim-club' ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo esc_html__( 'Sponsors and donations', 'swim-club' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-lead"} -->
<p class="c-lead"><?php echo esc_html__( 'The club lives on membership fees, the town and the people who support it. Thank you to everyone who helps children swim.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"metadata":{"name":"Sponsors"},"tagName":"section","align":"full","className":"b-sponsor-logos","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-sponsor-logos"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Main sponsors', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"15rem"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"c-logo-box c-logo-box--large","layout":{"type":"constrained"}} -->
<div class="wp-block-group c-logo-box c-logo-box--large"><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Sponsor logo', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-logo-box c-logo-box--large","layout":{"type":"constrained"}} -->
<div class="wp-block-group c-logo-box c-logo-box--large"><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Sponsor logo', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-logo-box c-logo-box--large","layout":{"type":"constrained"}} -->
<div class="wp-block-group c-logo-box c-logo-box--large"><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Sponsor logo', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:heading {"level":3,"fontSize":"x-large"} -->
<h3 class="wp-block-heading has-x-large-font-size"><?php echo esc_html__( 'Partners and friends of the club', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:group {"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"10rem"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"c-logo-box","layout":{"type":"constrained"}} -->
<div class="wp-block-group c-logo-box"><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Partner logo', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-logo-box","layout":{"type":"constrained"}} -->
<div class="wp-block-group c-logo-box"><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Partner logo', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-logo-box","layout":{"type":"constrained"}} -->
<div class="wp-block-group c-logo-box"><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Partner logo', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-logo-box","layout":{"type":"constrained"}} -->
<div class="wp-block-group c-logo-box"><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Partner logo', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-logo-box","layout":{"type":"constrained"}} -->
<div class="wp-block-group c-logo-box"><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Partner logo', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-logo-box","layout":{"type":"constrained"}} -->
<div class="wp-block-group c-logo-box"><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Partner logo', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-logo-box","layout":{"type":"constrained"}} -->
<div class="wp-block-group c-logo-box"><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Partner logo', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-logo-box","layout":{"type":"constrained"}} -->
<div class="wp-block-group c-logo-box"><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Partner logo', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Become a sponsor"},"tagName":"section","align":"full","className":"b-become-sponsor is-style-white","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-become-sponsor is-style-white"><!-- wp:columns {"className":"c-layout"} -->
<div class="wp-block-columns c-layout"><!-- wp:column {"width":"66.66%","className":"c-layout__main"} -->
<div class="wp-block-column c-layout__main" style="flex-basis:66.66%"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Become a sponsor', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-lead"} -->
<p class="c-lead"><?php echo esc_html__( 'Your logo on T-shirts and caps, on the website and at the club gala. Packages are agreed each season.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"11rem"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Friend of the club', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'logo on the website and in the gala programme', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Event sponsor', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'name and logo at a gala or the marathon', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Main sponsor', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'logo on the kit and all materials', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php echo esc_html__( 'Get in touch', 'swim-club' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33.33%","className":"c-layout__side"} -->
<div class="wp-block-column c-layout__side" style="flex-basis:33.33%"><!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Donations', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Pay into the club account, marked “Donation”.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'IBAN of the club', 'swim-club' ); ?><br><?php echo esc_html__( 'Reference: donation', 'swim-club' ); ?><br><?php echo esc_html__( 'Tax number of the club', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo esc_html__( 'We send a donation receipt on request.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
