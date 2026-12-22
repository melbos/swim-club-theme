<?php
/**
 * Title: Results page
 * Slug: swim-club/page-results
 * Categories: swim-club-pages
 * Description: Competitions of the season with medals, season figures, a swimmer search and club records.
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
<p class="c-crumb"><a href="<?php echo esc_url( home_url( '/competitions/' ) ); ?>"><?php echo esc_html__( 'Competitions', 'swim-club' ); ?></a> / <span aria-current="page"><?php echo esc_html__( 'Results', 'swim-club' ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo esc_html__( 'Results', 'swim-club' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-lead"} -->
<p class="c-lead"><?php echo esc_html__( 'All club results by season and competition, and the club records. They come from the national federation\'s database, so nobody types them in twice.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"metadata":{"name":"Competitions"},"tagName":"section","align":"full","className":"b-results","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-results"><!-- wp:columns {"className":"c-layout"} -->
<div class="wp-block-columns c-layout"><!-- wp:column {"width":"66.66%","className":"c-layout__main"} -->
<div class="wp-block-column c-layout__main" style="flex-basis:66.66%"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Competitions', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"c-results","layout":{"type":"default"}} -->
<div class="wp-block-group c-results"><!-- wp:group {"className":"c-result","layout":{"type":"default"}} -->
<div class="wp-block-group c-result"><!-- wp:paragraph {"className":"c-result__date"} -->
<p class="c-result__date"><?php echo esc_html__( '3–4 May', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"c-result__title","layout":{"type":"default"}} -->
<div class="wp-block-group c-result__title"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/news/' ) ); ?>"><?php echo esc_html__( 'Regional age group championships', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted"><?php echo esc_html__( 'Regional pool · 50 m', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"c-result__stats"} -->
<p class="c-result__stats"><?php echo esc_html__( '14 swimmers · 9 medals', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-result","layout":{"type":"default"}} -->
<div class="wp-block-group c-result"><!-- wp:paragraph {"className":"c-result__date"} -->
<p class="c-result__date"><?php echo esc_html__( '21–23 March', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"c-result__title","layout":{"type":"default"}} -->
<div class="wp-block-group c-result__title"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/news/' ) ); ?>"><?php echo esc_html__( 'National championships for cadets', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted"><?php echo esc_html__( 'National pool · 50 m', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"c-result__stats"} -->
<p class="c-result__stats"><?php echo esc_html__( '8 swimmers · 3 medals', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-result","layout":{"type":"default"}} -->
<div class="wp-block-group c-result"><!-- wp:paragraph {"className":"c-result__date"} -->
<p class="c-result__date"><?php echo esc_html__( '15 February', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"c-result__title","layout":{"type":"default"}} -->
<div class="wp-block-group c-result__title"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/news/' ) ); ?>"><?php echo esc_html__( 'Records gala', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted"><?php echo esc_html__( 'City pool · 25 m', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"c-result__stats"} -->
<p class="c-result__stats"><?php echo esc_html__( '22 swimmers · 12 medals', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-result","layout":{"type":"default"}} -->
<div class="wp-block-group c-result"><!-- wp:paragraph {"className":"c-result__date"} -->
<p class="c-result__date"><?php echo esc_html__( '25 January', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"c-result__title","layout":{"type":"default"}} -->
<div class="wp-block-group c-result__title"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/news/' ) ); ?>"><?php echo esc_html__( 'Winter cup', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted"><?php echo esc_html__( 'Town pool · 25 m', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"c-result__stats"} -->
<p class="c-result__stats"><?php echo esc_html__( '18 swimmers · 7 medals', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-result","layout":{"type":"default"}} -->
<div class="wp-block-group c-result"><!-- wp:paragraph {"className":"c-result__date"} -->
<p class="c-result__date"><?php echo esc_html__( '14 December', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"c-result__title","layout":{"type":"default"}} -->
<div class="wp-block-group c-result__title"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/news/' ) ); ?>"><?php echo esc_html__( 'Club gala', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted"><?php echo esc_html__( 'Home pool · 25 m', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"c-result__stats"} -->
<p class="c-result__stats"><?php echo esc_html__( '40 swimmers · 26 medals', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33.33%","className":"c-layout__side"} -->
<div class="wp-block-column c-layout__side" style="flex-basis:33.33%"><!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'This season', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:group {"className":"c-tiles c-tiles--2","layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"7rem"}} -->
<div class="wp-block-group c-tiles c-tiles--2"><!-- wp:group {"className":"c-tile","layout":{"type":"default"}} -->
<div class="wp-block-group c-tile"><!-- wp:paragraph {"className":"c-tile__label"} -->
<p class="c-tile__label"><?php echo esc_html__( 'Competitions', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-tile__value"} -->
<p class="c-tile__value">12</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-tile","layout":{"type":"default"}} -->
<div class="wp-block-group c-tile"><!-- wp:paragraph {"className":"c-tile__label"} -->
<p class="c-tile__label"><?php echo esc_html__( 'Medals', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-tile__value"} -->
<p class="c-tile__value">57</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-tile","layout":{"type":"default"}} -->
<div class="wp-block-group c-tile"><!-- wp:paragraph {"className":"c-tile__label"} -->
<p class="c-tile__label"><?php echo esc_html__( 'Personal bests', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-tile__value"} -->
<p class="c-tile__value">140</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-tile","layout":{"type":"default"}} -->
<div class="wp-block-group c-tile"><!-- wp:paragraph {"className":"c-tile__label"} -->
<p class="c-tile__label"><?php echo esc_html__( 'National qualifying times', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-tile__value"} -->
<p class="c-tile__value">9</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Find a swimmer', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:search {"label":"<?php echo esc_html__( 'Name or surname', 'swim-club' ); ?>","buttonText":"<?php echo esc_html__( 'Search', 'swim-club' ); ?>","className":"c-search"} /-->

<!-- wp:paragraph {"className":"c-more"} -->
<p class="c-more"><a href="<?php echo esc_url( home_url( '/competitors/' ) ); ?>"><?php echo esc_html__( 'Our competitors', 'swim-club' ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Club records"},"tagName":"section","align":"full","className":"b-records is-style-white","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-records is-style-white"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Club records', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-chips"} -->
<ul class="wp-block-list is-style-chips"><!-- wp:list-item {"className":"is-current"} -->
<li class="is-current"><a href="#records"><?php echo esc_html__( '50 m pool', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#records"><?php echo esc_html__( '25 m pool', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#records"><?php echo esc_html__( 'Open', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#records"><?php echo esc_html__( 'Cadets', 'swim-club' ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:table {"hasFixedLayout":false,"className":"is-style-clean"} -->
<figure class="wp-block-table is-style-clean"><table><thead><tr><th><?php echo esc_html__( 'Event', 'swim-club' ); ?></th><th></th><th><?php echo esc_html__( 'Time', 'swim-club' ); ?></th><th><?php echo esc_html__( 'Swimmer', 'swim-club' ); ?></th><th><?php echo esc_html__( 'Year', 'swim-club' ); ?></th></tr></thead><tbody><tr><td><?php echo esc_html__( '50 m freestyle', 'swim-club' ); ?></td><td><?php echo esc_html__( 'M', 'swim-club' ); ?></td><td>0:24.12</td><td><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></td><td>2024</td></tr><tr><td><?php echo esc_html__( '100 m backstroke', 'swim-club' ); ?></td><td><?php echo esc_html__( 'W', 'swim-club' ); ?></td><td>1:04.90</td><td><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></td><td>2025</td></tr><tr><td><?php echo esc_html__( '200 m breaststroke', 'swim-club' ); ?></td><td><?php echo esc_html__( 'M', 'swim-club' ); ?></td><td>2:28.33</td><td><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></td><td>2023</td></tr><tr><td><?php echo esc_html__( '100 m butterfly', 'swim-club' ); ?></td><td><?php echo esc_html__( 'W', 'swim-club' ); ?></td><td>1:05.47</td><td><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></td><td>2024</td></tr><tr><td><?php echo esc_html__( '400 m individual medley', 'swim-club' ); ?></td><td><?php echo esc_html__( 'M', 'swim-club' ); ?></td><td>4:49.02</td><td><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></td><td>2022</td></tr></tbody></table></figure>
<!-- /wp:table --></section>
<!-- /wp:group -->
