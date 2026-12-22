<?php
/**
 * Title: About the club page
 * Slug: swim-club/page-about
 * Categories: swim-club-pages
 * Description: Key figures, the club story, coaches, the board, pools, contact details and sponsors.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1400
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cover {"metadata":{"name":"Page header"},"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/backstroke.jpg' ) ); ?>","dimRatio":100,"gradient":"fade-side","minHeight":360,"isDark":true,"align":"full","className":"c-page-header","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull c-page-header" style="min-height:360px"><span aria-hidden="true" class="has-background-dim-100 wp-block-cover__background has-background-dim wp-block-cover__gradient-background has-background-gradient has-fade-side-gradient-background"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/backstroke.jpg' ) ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"c-page-header__content","layout":{"type":"default"}} -->
<div class="wp-block-group c-page-header__content"><!-- wp:paragraph {"className":"c-crumb"} -->
<p class="c-crumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html__( 'Home', 'swim-club' ); ?></a> / <span aria-current="page"><?php echo esc_html__( 'About the club', 'swim-club' ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo esc_html__( 'About the club', 'swim-club' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-lead"} -->
<p class="c-lead"><?php echo esc_html__( 'A swimming club since 1965. We teach children to swim, take them to competitions and bring together adults who love the sea and the pool.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"metadata":{"name":"Key figures"},"tagName":"section","align":"full","className":"b-tiles","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-tiles"><!-- wp:group {"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"10rem"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"c-tile c-tile--figure","layout":{"type":"default"}} -->
<div class="wp-block-group c-tile c-tile--figure"><!-- wp:paragraph {"className":"c-tile__value"} -->
<p class="c-tile__value">320</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-tile__label"} -->
<p class="c-tile__label"><?php echo esc_html__( 'members', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-tile c-tile--figure","layout":{"type":"default"}} -->
<div class="wp-block-group c-tile c-tile--figure"><!-- wp:paragraph {"className":"c-tile__value"} -->
<p class="c-tile__value">12</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-tile__label"} -->
<p class="c-tile__label"><?php echo esc_html__( 'licensed coaches', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-tile c-tile--figure","layout":{"type":"default"}} -->
<div class="wp-block-group c-tile c-tile--figure"><!-- wp:paragraph {"className":"c-tile__value"} -->
<p class="c-tile__value">57</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-tile__label"} -->
<p class="c-tile__label"><?php echo esc_html__( 'medals last season', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-tile c-tile--figure","layout":{"type":"default"}} -->
<div class="wp-block-group c-tile c-tile--figure"><!-- wp:paragraph {"className":"c-tile__value"} -->
<p class="c-tile__value">1965</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-tile__label"} -->
<p class="c-tile__label"><?php echo esc_html__( 'year founded', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Our story"},"tagName":"section","align":"full","className":"b-story","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-story"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"width":"58%"} -->
<div class="wp-block-column" style="flex-basis:58%"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Our story', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-lead"} -->
<p class="c-lead"><?php echo esc_html__( 'A short history of the club goes here: who founded it, the first pool, the first medals and the people who built it. The club writes the text; the theme gives it room.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-more"} -->
<p class="c-more"><a href="<?php echo esc_url( home_url( '/about/history/' ) ); ?>"><?php echo esc_html__( 'From the club history', 'swim-club' ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"42%"} -->
<div class="wp-block-column" style="flex-basis:42%"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"4/3","scale":"cover","className":"is-style-rounded-photo"} -->
<figure class="wp-block-image size-large is-style-rounded-photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/start.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Swimmers diving in at a race start', 'swim-club' ); ?>" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Coaches and board"},"tagName":"section","align":"full","className":"b-coaches is-style-white","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-coaches is-style-white"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Coaches', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted"><?php echo esc_html__( 'The club adds photos of the coaches. Until then the theme shows this outline.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"13rem"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"is-style-card c-coach","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-coach"><!-- wp:group {"className":"c-avatar c-avatar--silhouette","layout":{"type":"default"}} -->
<div class="wp-block-group c-avatar c-avatar--silhouette"></div>
<!-- /wp:group -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Head coach', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'Competitors, cadets', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-coach","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-coach"><!-- wp:group {"className":"c-avatar c-avatar--silhouette","layout":{"type":"default"}} -->
<div class="wp-block-group c-avatar c-avatar--silhouette"></div>
<!-- /wp:group -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Coach', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'Advanced school', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-coach","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-coach"><!-- wp:group {"className":"c-avatar c-avatar--silhouette","layout":{"type":"default"}} -->
<div class="wp-block-group c-avatar c-avatar--silhouette"></div>
<!-- /wp:group -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Coach', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'Swimming school', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-coach","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-coach"><!-- wp:group {"className":"c-avatar c-avatar--silhouette","layout":{"type":"default"}} -->
<div class="wp-block-group c-avatar c-avatar--silhouette"></div>
<!-- /wp:group -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Coach', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'Beginners, adults', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:columns {"className":"c-layout c-layout--board"} -->
<div class="wp-block-columns c-layout c-layout--board"><!-- wp:column {"width":"66.66%","className":"c-layout__main"} -->
<div class="wp-block-column c-layout__main" style="flex-basis:66.66%"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Board', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:table {"hasFixedLayout":false,"className":"is-style-clean c-board"} -->
<figure class="wp-block-table is-style-clean c-board"><table><tbody><tr><td><span class="c-muted"><?php echo esc_html__( 'President', 'swim-club' ); ?></span></td><td><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></td></tr><tr><td><span class="c-muted"><?php echo esc_html__( 'Vice president', 'swim-club' ); ?></span></td><td><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></td></tr><tr><td><span class="c-muted"><?php echo esc_html__( 'Secretary', 'swim-club' ); ?></span></td><td><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></td></tr><tr><td><span class="c-muted"><?php echo esc_html__( 'Treasurer', 'swim-club' ); ?></span></td><td><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33.33%","className":"c-layout__side"} -->
<div class="wp-block-column c-layout__side" style="flex-basis:33.33%"><!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Pools', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-links"} -->
<ul class="wp-block-list is-style-links"><!-- wp:list-item -->
<li><strong><?php echo esc_html__( 'Small pool', 'swim-club' ); ?></strong><br><span class="c-muted"><?php echo esc_html__( 'Pool address', 'swim-club' ); ?></span></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php echo esc_html__( '50 m pool', 'swim-club' ); ?></strong><br><span class="c-muted"><?php echo esc_html__( 'Pool address', 'swim-club' ); ?></span></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph {"className":"c-more"} -->
<p class="c-more"><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php echo esc_html__( 'Open in maps', 'swim-club' ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Contact"},"tagName":"section","align":"full","anchor":"contact","className":"b-about-contact","layout":{"type":"constrained"}} -->
<section id="contact" class="wp-block-group alignfull b-about-contact"><!-- wp:columns {"className":"c-layout"} -->
<div class="wp-block-columns c-layout"><!-- wp:column {"width":"66.66%","className":"c-layout__main"} -->
<div class="wp-block-column c-layout__main" style="flex-basis:66.66%"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Contact', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"12rem"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"c-tile","layout":{"type":"default"}} -->
<div class="wp-block-group c-tile"><!-- wp:paragraph -->
<p><strong><?php echo esc_html__( 'Club office', 'swim-club' ); ?></strong><br><?php echo esc_html__( 'Pool address, street and number', 'swim-club' ); ?><br><?php echo esc_html__( 'Mon–Fri, 17:00–19:00', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-tile","layout":{"type":"default"}} -->
<div class="wp-block-group c-tile"><!-- wp:paragraph -->
<p><strong><?php echo esc_html__( 'Email and phone', 'swim-club' ); ?></strong><br><a href="mailto:club@example.com">club@example.com</a><br>+00 00 000 0000</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-tile","layout":{"type":"default"}} -->
<div class="wp-block-group c-tile"><!-- wp:paragraph -->
<p><strong><?php echo esc_html__( 'Club details', 'swim-club' ); ?></strong><br><?php echo esc_html__( 'Tax number of the club', 'swim-club' ); ?><br><?php echo esc_html__( 'IBAN of the club', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33.33%","className":"c-layout__side"} -->
<div class="wp-block-column c-layout__side" style="flex-basis:33.33%"><!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Write to us', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'Questions about registration, groups or competitions: we answer within two working days.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="mailto:club@example.com"><?php echo esc_html__( 'Send an email', 'swim-club' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"className":"c-sponsor-strip","layout":{"type":"flex"}} -->
<div class="wp-block-group c-sponsor-strip"><!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted"><?php echo esc_html__( 'Sponsors and partners', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"c-logo-box c-logo-box--small","layout":{"type":"constrained"}} -->
<div class="wp-block-group c-logo-box c-logo-box--small"><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Sponsor logo', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-logo-box c-logo-box--small","layout":{"type":"constrained"}} -->
<div class="wp-block-group c-logo-box c-logo-box--small"><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Sponsor logo', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-logo-box c-logo-box--small","layout":{"type":"constrained"}} -->
<div class="wp-block-group c-logo-box c-logo-box--small"><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Sponsor logo', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-logo-box c-logo-box--small","layout":{"type":"constrained"}} -->
<div class="wp-block-group c-logo-box c-logo-box--small"><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Sponsor logo', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-logo-box c-logo-box--small","layout":{"type":"constrained"}} -->
<div class="wp-block-group c-logo-box c-logo-box--small"><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Sponsor logo', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-logo-box c-logo-box--small","layout":{"type":"constrained"}} -->
<div class="wp-block-group c-logo-box c-logo-box--small"><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Sponsor logo', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
