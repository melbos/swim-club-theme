<?php
/**
 * Title: Programmes page
 * Slug: swim-club/page-programmes
 * Categories: swim-club-pages
 * Description: All programmes as photo cards with age, price and free places, the swimmer's path and a free assessment.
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
<p class="c-crumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html__( 'Home', 'swim-club' ); ?></a> / <span aria-current="page"><?php echo esc_html__( 'Programmes', 'swim-club' ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo esc_html__( 'Programmes', 'swim-club' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-lead"} -->
<p class="c-lead"><?php echo esc_html__( 'From the first meeting with the water to competitions, and evening sessions for adults. Every programme has its own page with groups, schedule, price and registration.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"metadata":{"name":"Programmes"},"tagName":"section","align":"full","className":"b-programme-list","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-programme-list"><!-- wp:list {"className":"is-style-chips"} -->
<ul class="wp-block-list is-style-chips"><!-- wp:list-item {"className":"is-current"} -->
<li class="is-current"><a href="<?php echo esc_url( home_url( '/programmes/' ) ); ?>"><?php echo esc_html__( 'All', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/programmes/beginners/' ) ); ?>"><?php echo esc_html__( 'Children 4–6', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/programmes/swimming-school/' ) ); ?>"><?php echo esc_html__( 'Children 6–14', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/programmes/competitive/' ) ); ?>"><?php echo esc_html__( 'Competitors', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/programmes/adults/' ) ); ?>"><?php echo esc_html__( 'Adults', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/programmes/summer-school/' ) ); ?>"><?php echo esc_html__( 'Summer', 'swim-club' ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:group {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"18rem"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"is-style-card c-card c-prog-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-card c-prog-card"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"16/10","scale":"cover"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/pool-indoor.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'An indoor pool with lane ropes', 'swim-club' ); ?>" style="aspect-ratio:16/10;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"c-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group c-card__body"><!-- wp:paragraph {"className":"c-label"} -->
<p class="c-label"><?php echo esc_html__( '4–6 years', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"x-large"} -->
<h3 class="wp-block-heading has-x-large-font-size"><a href="<?php echo esc_url( home_url( '/programmes/beginners/' ) ); ?>"><?php echo esc_html__( 'Beginners', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted"><?php echo esc_html__( 'A two-week course in the shallow pool: getting used to water, floating, the first strokes.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"c-prog-card__foot","layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group c-prog-card__foot"><!-- wp:paragraph -->
<p><strong><?php echo esc_html__( '€60 / course', 'swim-club' ); ?></strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'Next course 1 October', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-card c-prog-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-card c-prog-card"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"16/10","scale":"cover"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/backstroke.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'A swimmer swimming backstroke', 'swim-club' ); ?>" style="aspect-ratio:16/10;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"c-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group c-card__body"><!-- wp:paragraph {"className":"c-label"} -->
<p class="c-label"><?php echo esc_html__( '6–10 years', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"x-large"} -->
<h3 class="wp-block-heading has-x-large-font-size"><a href="<?php echo esc_url( home_url( '/programmes/swimming-school/' ) ); ?>"><?php echo esc_html__( 'Swimming school', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted"><?php echo esc_html__( 'Four strokes over the season in small groups, two to three sessions a week.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"c-prog-card__foot","layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group c-prog-card__foot"><!-- wp:paragraph -->
<p><strong><?php echo esc_html__( '€40 / month', 'swim-club' ); ?></strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( '4 places free', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-card c-prog-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-card c-prog-card"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"16/10","scale":"cover"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/pool-outdoor.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'The outdoor pool where the club trains', 'swim-club' ); ?>" style="aspect-ratio:16/10;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"c-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group c-card__body"><!-- wp:paragraph {"className":"c-label"} -->
<p class="c-label"><?php echo esc_html__( '8–14 years', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"x-large"} -->
<h3 class="wp-block-heading has-x-large-font-size"><a href="<?php echo esc_url( home_url( '/programmes/advanced-school/' ) ); ?>"><?php echo esc_html__( 'Advanced school', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted"><?php echo esc_html__( 'For children who can swim and want more, with no need to compete.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"c-prog-card__foot","layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group c-prog-card__foot"><!-- wp:paragraph -->
<p><strong><?php echo esc_html__( '€45 / month', 'swim-club' ); ?></strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( '2 places free', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-card c-prog-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-card c-prog-card"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"16/10","scale":"cover"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/start.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Swimmers diving in at a race start', 'swim-club' ); ?>" style="aspect-ratio:16/10;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"c-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group c-card__body"><!-- wp:paragraph {"className":"c-label"} -->
<p class="c-label"><?php echo esc_html__( 'by the coach\'s invitation', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"x-large"} -->
<h3 class="wp-block-heading has-x-large-font-size"><a href="<?php echo esc_url( home_url( '/programmes/competitive/' ) ); ?>"><?php echo esc_html__( 'Competitors', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted"><?php echo esc_html__( 'Training towards national qualifying times, competitions and training camps.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"c-prog-card__foot","layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group c-prog-card__foot"><!-- wp:paragraph -->
<p><strong><?php echo esc_html__( '€55 / month', 'swim-club' ); ?></strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'Trial session by arrangement', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-card c-prog-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-card c-prog-card"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"16/10","scale":"cover"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/pool-indoor.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Lanes of the indoor pool', 'swim-club' ); ?>" style="aspect-ratio:16/10;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"c-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group c-card__body"><!-- wp:paragraph {"className":"c-label"} -->
<p class="c-label"><?php echo esc_html__( 'adults', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"x-large"} -->
<h3 class="wp-block-heading has-x-large-font-size"><a href="<?php echo esc_url( home_url( '/programmes/adults/' ) ); ?>"><?php echo esc_html__( 'Swimming for adults', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted"><?php echo esc_html__( 'Evening sessions for beginners and recreational swimmers, technique coaching.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"c-prog-card__foot","layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group c-prog-card__foot"><!-- wp:paragraph -->
<p><strong><?php echo esc_html__( '€35 / month', 'swim-club' ); ?></strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'Join any time of the year', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-card c-prog-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-card c-prog-card"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"16/10","scale":"cover"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/open-water.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Swimmers in open water near boats', 'swim-club' ); ?>" style="aspect-ratio:16/10;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"c-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group c-card__body"><!-- wp:paragraph {"className":"c-label"} -->
<p class="c-label"><?php echo esc_html__( '5–12 years', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"x-large"} -->
<h3 class="wp-block-heading has-x-large-font-size"><a href="<?php echo esc_url( home_url( '/programmes/summer-school/' ) ); ?>"><?php echo esc_html__( 'Summer school', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted"><?php echo esc_html__( 'Courses in shifts in July and August, in the sea and in the pool.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"c-prog-card__foot","layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group c-prog-card__foot"><!-- wp:paragraph -->
<p><strong><?php echo esc_html__( '€80 / shift', 'swim-club' ); ?></strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'Entries from 1 June', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"swim-club/swimmers-path"} /-->

<!-- wp:group {"metadata":{"name":"Free assessment"},"tagName":"section","align":"full","className":"b-assessment","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-assessment"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"width":"66.66%"} -->
<div class="wp-block-column" style="flex-basis:66.66%"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Not sure which programme?', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-lead"} -->
<p class="c-lead"><?php echo esc_html__( 'Come to a free assessment: the coach watches your child in the water and suggests a group. Every Saturday at 9:00.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/join/' ) ); ?>"><?php echo esc_html__( 'Book an assessment', 'swim-club' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php echo esc_html__( 'Ask us', 'swim-club' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"4/3","scale":"cover","className":"is-style-rounded-photo"} -->
<figure class="wp-block-image size-large is-style-rounded-photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/backstroke.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'A swimmer swimming backstroke', 'swim-club' ); ?>" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
