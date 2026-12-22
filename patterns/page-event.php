<?php
/**
 * Title: Event page
 * Slug: swim-club/page-event
 * Categories: swim-club-pages
 * Description: One event: key facts, timetable, courses, registration, photos, sponsors and other events.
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
<p class="c-crumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html__( 'Home', 'swim-club' ); ?></a> / <a href="<?php echo esc_url( home_url( '/events/' ) ); ?>"><?php echo esc_html__( 'Events', 'swim-club' ); ?></a> / <span aria-current="page"><?php echo esc_html__( 'Mini marathon', 'swim-club' ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo esc_html__( 'Mini marathon', 'swim-club' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-lead"} -->
<p class="c-lead"><?php echo esc_html__( 'An open water swim for children and adults. Three courses, safety boats along the whole course and lunch for everyone who takes part.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#register"><?php echo esc_html__( 'Register for the marathon', 'swim-club' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/documents/' ) ); ?>"><?php echo esc_html__( 'Rules (PDF)', 'swim-club' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"metadata":{"name":"Key facts"},"tagName":"section","align":"full","className":"b-tiles","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-tiles"><!-- wp:group {"className":"c-tiles","layout":{"type":"grid","columnCount":5,"minimumColumnWidth":"10rem"}} -->
<div class="wp-block-group c-tiles"><!-- wp:group {"className":"c-tile","layout":{"type":"default"}} -->
<div class="wp-block-group c-tile"><!-- wp:paragraph {"className":"c-tile__label"} -->
<p class="c-tile__label"><?php echo esc_html__( 'Date', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-tile__value"} -->
<p class="c-tile__value"><?php echo esc_html__( '20 July', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-tile","layout":{"type":"default"}} -->
<div class="wp-block-group c-tile"><!-- wp:paragraph {"className":"c-tile__label"} -->
<p class="c-tile__label"><?php echo esc_html__( 'Place', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-tile__value"} -->
<p class="c-tile__value"><?php echo esc_html__( 'Town beach', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-tile","layout":{"type":"default"}} -->
<div class="wp-block-group c-tile"><!-- wp:paragraph {"className":"c-tile__label"} -->
<p class="c-tile__label"><?php echo esc_html__( 'Courses', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-tile__value"} -->
<p class="c-tile__value"><?php echo esc_html__( '400 m · 1.5 · 3 km', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-tile","layout":{"type":"default"}} -->
<div class="wp-block-group c-tile"><!-- wp:paragraph {"className":"c-tile__label"} -->
<p class="c-tile__label"><?php echo esc_html__( 'Entry fee', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-tile__value"} -->
<p class="c-tile__value"><?php echo esc_html__( '€15', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-tile","layout":{"type":"default"}} -->
<div class="wp-block-group c-tile"><!-- wp:paragraph {"className":"c-tile__label"} -->
<p class="c-tile__label"><?php echo esc_html__( 'Entries until', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-tile__value"} -->
<p class="c-tile__value"><?php echo esc_html__( '15 July', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"About the event"},"tagName":"section","align":"full","className":"b-event","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-event"><!-- wp:columns {"className":"c-layout"} -->
<div class="wp-block-columns c-layout"><!-- wp:column {"width":"66.66%","className":"c-layout__main"} -->
<div class="wp-block-column c-layout__main" style="flex-basis:66.66%"><!-- wp:list {"className":"is-style-chips"} -->
<ul class="wp-block-list is-style-chips"><!-- wp:list-item {"className":"is-current"} -->
<li class="is-current"><a href="#timetable"><?php echo esc_html__( 'Timetable', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#courses"><?php echo esc_html__( 'Courses', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/documents/' ) ); ?>"><?php echo esc_html__( 'Rules', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/results/' ) ); ?>"><?php echo esc_html__( 'Results', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#gallery"><?php echo esc_html__( 'Gallery', 'swim-club' ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:heading {"className":"c-anchor","anchor":"timetable"} -->
<h2 class="wp-block-heading c-anchor" id="timetable"><?php echo esc_html__( 'Timetable', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list {"ordered":true,"className":"is-style-timeline"} -->
<ol class="wp-block-list is-style-timeline"><!-- wp:list-item -->
<li><strong>08:00</strong> <?php echo esc_html__( 'Registration and caps', 'swim-club' ); ?> <span class="c-muted"><?php echo esc_html__( 'Town beach', 'swim-club' ); ?></span></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>09:30</strong> <?php echo esc_html__( 'Children\'s race, 400 m', 'swim-club' ); ?> <span class="c-muted"><?php echo esc_html__( 'up to 12 years', 'swim-club' ); ?></span></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>10:15</strong> <?php echo esc_html__( '1.5 km race', 'swim-club' ); ?> <span class="c-muted"><?php echo esc_html__( 'recreational swimmers', 'swim-club' ); ?></span></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>11:00</strong> <?php echo esc_html__( '3 km race', 'swim-club' ); ?> <span class="c-muted"><?php echo esc_html__( 'all ages from 14', 'swim-club' ); ?></span></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>12:30</strong> <?php echo esc_html__( 'Prizes and lunch', 'swim-club' ); ?> <span class="c-muted"><?php echo esc_html__( 'Club terrace', 'swim-club' ); ?></span></li>
<!-- /wp:list-item --></ol>
<!-- /wp:list -->

<!-- wp:heading {"className":"c-anchor","anchor":"courses"} -->
<h2 class="wp-block-heading c-anchor" id="courses"><?php echo esc_html__( 'Courses', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"12rem"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"is-style-card c-course","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-course"><!-- wp:paragraph {"className":"c-course__distance"} -->
<p class="c-course__distance">400 m</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Children\'s race', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted"><?php echo esc_html__( 'along the shore, up to 2 m deep', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-course","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-course"><!-- wp:paragraph {"className":"c-course__distance"} -->
<p class="c-course__distance"><?php echo esc_html__( '1.5 km', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Recreational', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted"><?php echo esc_html__( 'one lap round the buoys', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-course","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-course"><!-- wp:paragraph {"className":"c-course__distance"} -->
<p class="c-course__distance">3 km</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Marathon', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted"><?php echo esc_html__( 'two laps, 90 minute time limit', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33.33%","className":"c-layout__side"} -->
<div class="wp-block-column c-layout__side" style="flex-basis:33.33%"><!-- wp:group {"anchor":"register","className":"is-style-card c-register-card","layout":{"type":"constrained"}} -->
<div id="register" class="wp-block-group is-style-card c-register-card"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Registration', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Register online in two minutes. For a participant under 18, a parent sends the registration and accepts the rules.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/register/' ) ); ?>"><?php echo esc_html__( 'Register', 'swim-club' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Last year', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted"><?php echo esc_html__( '120 swimmers · results and photos', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-more"} -->
<p class="c-more"><a href="<?php echo esc_url( home_url( '/results/' ) ); ?>"><?php echo esc_html__( 'Last year\'s results', 'swim-club' ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Gallery"},"tagName":"section","align":"full","anchor":"gallery","className":"b-photos is-style-white","layout":{"type":"constrained"}} -->
<section id="gallery" class="wp-block-group alignfull b-photos is-style-white"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Gallery', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:gallery {"linkTo":"none","columns":5} -->
<figure class="wp-block-gallery has-nested-images columns-5 is-cropped"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","lightbox":{"enabled":true}} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/open-water.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Swimmers at the marathon start', 'swim-club' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"large","linkDestination":"none","lightbox":{"enabled":true}} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/start.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Swimmers diving in', 'swim-club' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"large","linkDestination":"none","lightbox":{"enabled":true}} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/backstroke.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Backstroke', 'swim-club' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"large","linkDestination":"none","lightbox":{"enabled":true}} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/pool-outdoor.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'The outdoor pool', 'swim-club' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"large","linkDestination":"none","lightbox":{"enabled":true}} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/pool-indoor.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'The indoor pool', 'swim-club' ); ?>"/></figure>
<!-- /wp:image --></figure>
<!-- /wp:gallery -->

<!-- wp:group {"className":"c-sponsor-strip","layout":{"type":"flex"}} -->
<div class="wp-block-group c-sponsor-strip"><!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted"><?php echo esc_html__( 'Marathon sponsors', 'swim-club' ); ?></p>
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
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Other events"},"tagName":"section","align":"full","className":"b-other-events","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-other-events"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Other events', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"15rem"}} -->
<div class="wp-block-group"><!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/start.jpg' ) ); ?>","dimRatio":100,"gradient":"fade-bottom","minHeight":280,"isDark":true,"className":"c-photo-card","layout":{"type":"constrained"}} -->
<div class="wp-block-cover c-photo-card" style="min-height:280px"><span aria-hidden="true" class="has-background-dim-100 wp-block-cover__background has-background-dim wp-block-cover__gradient-background has-background-gradient has-fade-bottom-gradient-background"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/start.jpg' ) ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"className":"c-photo-card__label"} -->
<p class="c-photo-card__label"><?php echo esc_html__( '12 April', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="<?php echo esc_url( home_url( '/events/' ) ); ?>"><?php echo esc_html__( 'Club swimming gala', 'swim-club' ); ?></a></h3>
<!-- /wp:heading --></div></div>
<!-- /wp:cover -->

<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/pool-outdoor.jpg' ) ); ?>","dimRatio":100,"gradient":"fade-bottom","minHeight":280,"isDark":true,"className":"c-photo-card","layout":{"type":"constrained"}} -->
<div class="wp-block-cover c-photo-card" style="min-height:280px"><span aria-hidden="true" class="has-background-dim-100 wp-block-cover__background has-background-dim wp-block-cover__gradient-background has-background-gradient has-fade-bottom-gradient-background"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/pool-outdoor.jpg' ) ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"className":"c-photo-card__label"} -->
<p class="c-photo-card__label"><?php echo esc_html__( 'July – August', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="<?php echo esc_url( home_url( '/programmes/swimming-school/' ) ); ?>"><?php echo esc_html__( 'Summer swimming school', 'swim-club' ); ?></a></h3>
<!-- /wp:heading --></div></div>
<!-- /wp:cover -->

<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/pool-indoor.jpg' ) ); ?>","dimRatio":100,"gradient":"fade-bottom","minHeight":280,"isDark":true,"className":"c-photo-card","layout":{"type":"constrained"}} -->
<div class="wp-block-cover c-photo-card" style="min-height:280px"><span aria-hidden="true" class="has-background-dim-100 wp-block-cover__background has-background-dim wp-block-cover__gradient-background has-background-gradient has-fade-bottom-gradient-background"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/pool-indoor.jpg' ) ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"className":"c-photo-card__label"} -->
<p class="c-photo-card__label"><?php echo esc_html__( 'December', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="<?php echo esc_url( home_url( '/events/' ) ); ?>"><?php echo esc_html__( 'Christmas swim', 'swim-club' ); ?></a></h3>
<!-- /wp:heading --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
