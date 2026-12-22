<?php
/**
 * Title: Parent account page
 * Slug: swim-club/page-account
 * Categories: swim-club-pages
 * Description: What a parent sees after signing in: fees, the next session, attendance, competition entries, equipment and consent. The data comes from Swim Club Manager.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1400
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":"Page header"},"tagName":"section","align":"full","className":"b-plain-header b-account-header","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-plain-header b-account-header"><!-- wp:paragraph {"className":"c-crumb"} -->
<p class="c-crumb"><span aria-current="page"><?php echo esc_html__( 'Parent account', 'swim-club' ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo esc_html__( 'Hello, Parent Name', 'swim-club' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-chips"} -->
<ul class="wp-block-list is-style-chips"><!-- wp:list-item {"className":"is-current"} -->
<li class="is-current"><a href="#"><?php echo esc_html__( 'Child One · SS 2', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#"><?php echo esc_html__( 'Child Two · Cadets', 'swim-club' ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></section>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Parent account"},"tagName":"section","align":"full","className":"b-account","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-account"><!-- wp:group {"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"13rem"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"is-style-card c-account-card c-account-card--due","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-account-card c-account-card--due"><!-- wp:paragraph {"className":"c-tile__label"} -->
<p class="c-tile__label"><?php echo esc_html__( 'Fee · December', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-tile__value"} -->
<p class="c-tile__value"><?php echo esc_html__( 'Not paid', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Payment slip', 'swim-club' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-account-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-account-card"><!-- wp:paragraph {"className":"c-tile__label"} -->
<p class="c-tile__label"><?php echo esc_html__( 'Next session', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-tile__value"} -->
<p class="c-tile__value"><?php echo esc_html__( 'Tue 17:45', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'Small pool · Name Surname', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-account-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-account-card"><!-- wp:paragraph {"className":"c-tile__label"} -->
<p class="c-tile__label"><?php echo esc_html__( 'Attendance this season', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-tile__value"} -->
<p class="c-tile__value">38 / 44</p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<div class="c-bars"><div class="c-bar-row"><span class="c-bar-row__label"></span><span class="c-bar" role="img" aria-label="86 %"><i style="width:86%"></i></span><b class="c-bar-row__value">86 %</b></div></div>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-account-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-account-card"><!-- wp:paragraph {"className":"c-tile__label"} -->
<p class="c-tile__label"><?php echo esc_html__( 'Competition', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-tile__value"} -->
<p class="c-tile__value"><?php echo esc_html__( 'Records gala', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-pill c-status c-status--warn"} -->
<p class="is-style-pill c-status c-status--warn"><?php echo esc_html__( 'Confirm by 10 Feb', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:columns {"className":"c-layout"} -->
<div class="wp-block-columns c-layout"><!-- wp:column {"width":"66.66%","className":"c-layout__main"} -->
<div class="wp-block-column c-layout__main" style="flex-basis:66.66%"><!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Membership fees', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:table {"hasFixedLayout":false,"className":"is-style-clean"} -->
<figure class="wp-block-table is-style-clean"><table><tbody><tr><td><?php echo esc_html__( 'December', 'swim-club' ); ?></td><td><?php echo esc_html__( '€40', 'swim-club' ); ?></td><td><span class="c-badge c-badge--warn"><?php echo esc_html__( 'Not paid', 'swim-club' ); ?></span></td><td><a href="#"><?php echo esc_html__( 'Payment slip', 'swim-club' ); ?></a></td></tr><tr><td><?php echo esc_html__( 'November', 'swim-club' ); ?></td><td><?php echo esc_html__( '€40', 'swim-club' ); ?></td><td><span class="c-badge c-badge--ok"><?php echo esc_html__( 'Paid', 'swim-club' ); ?></span></td><td><a href="#"><?php echo esc_html__( 'Receipt', 'swim-club' ); ?></a></td></tr><tr><td><?php echo esc_html__( 'October', 'swim-club' ); ?></td><td><?php echo esc_html__( '€40', 'swim-club' ); ?></td><td><span class="c-badge c-badge--ok"><?php echo esc_html__( 'Paid', 'swim-club' ); ?></span></td><td><a href="#"><?php echo esc_html__( 'Receipt', 'swim-club' ); ?></a></td></tr><tr><td><?php echo esc_html__( 'September', 'swim-club' ); ?></td><td><?php echo esc_html__( '€40 + registration', 'swim-club' ); ?></td><td><span class="c-badge c-badge--ok"><?php echo esc_html__( 'Paid', 'swim-club' ); ?></span></td><td><a href="#"><?php echo esc_html__( 'Receipt', 'swim-club' ); ?></a></td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Attendance by month', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:html -->
<div class="c-bars"><div class="c-bar-row"><span class="c-bar-row__label"><?php echo esc_html__( 'September', 'swim-club' ); ?></span><span class="c-bar" role="img" aria-label="92"><i style="width:92%"></i></span><b class="c-bar-row__value">92 %</b></div><div class="c-bar-row"><span class="c-bar-row__label"><?php echo esc_html__( 'October', 'swim-club' ); ?></span><span class="c-bar" role="img" aria-label="88"><i style="width:88%"></i></span><b class="c-bar-row__value">88 %</b></div><div class="c-bar-row"><span class="c-bar-row__label"><?php echo esc_html__( 'November', 'swim-club' ); ?></span><span class="c-bar" role="img" aria-label="75"><i style="width:75%"></i></span><b class="c-bar-row__value">75 %</b></div><div class="c-bar-row"><span class="c-bar-row__label"><?php echo esc_html__( 'December', 'swim-club' ); ?></span><span class="c-bar" role="img" aria-label="60"><i style="width:60%"></i></span><b class="c-bar-row__value">60 %</b></div></div>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33.33%","className":"c-layout__side"} -->
<div class="wp-block-column c-layout__side" style="flex-basis:33.33%"><!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Competition entries', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><strong><?php echo esc_html__( 'Records gala · 15 February', 'swim-club' ); ?></strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'The coach suggests: 50 m backstroke, 50 m freestyle', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Coming', 'swim-club' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Not coming', 'swim-club' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Club equipment', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'Cap, T-shirt, backpack. The order goes in the child\'s name.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-more"} -->
<p class="c-more"><a href="<?php echo esc_url( home_url( '/equipment/' ) ); ?>"><?php echo esc_html__( 'Equipment catalogue', 'swim-club' ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Details and consent', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-links c-consent"} -->
<ul class="wp-block-list is-style-links c-consent"><!-- wp:list-item -->
<li><?php echo esc_html__( 'The child may be shown on the public group list', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( 'Competition photos may be published', 'swim-club' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph {"className":"c-more"} -->
<p class="c-more"><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php echo esc_html__( 'Edit contact details', 'swim-club' ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'Everything on this page comes from Swim Club Manager; the theme only gives it its look.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></section>
<!-- /wp:group -->
