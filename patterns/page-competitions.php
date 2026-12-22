<?php
/**
 * Title: Competitions page
 * Slug: swim-club/page-competitions
 * Categories: swim-club-pages
 * Description: Season figures, the competition calendar with entry status, the competitors' corner, latest results and competition reports.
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
<p class="c-crumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html__( 'Home', 'swim-club' ); ?></a> / <span aria-current="page"><?php echo esc_html__( 'Competitions', 'swim-club' ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo esc_html__( 'Competitions', 'swim-club' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-lead"} -->
<p class="c-lead"><?php echo esc_html__( 'The season calendar, entries and results. Parents enter their child in the parent account, and results come from the federation\'s database.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"c-tiles c-tiles--on-dark","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"10rem"}} -->
<div class="wp-block-group c-tiles c-tiles--on-dark"><!-- wp:group {"className":"c-tile","layout":{"type":"default"}} -->
<div class="wp-block-group c-tile"><!-- wp:paragraph {"className":"c-tile__label"} -->
<p class="c-tile__label"><?php echo esc_html__( 'Competitions this season', 'swim-club' ); ?></p>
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
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"metadata":{"name":"Calendar"},"tagName":"section","align":"full","className":"b-calendar","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-calendar"><!-- wp:columns {"className":"c-layout"} -->
<div class="wp-block-columns c-layout"><!-- wp:column {"width":"66.66%","className":"c-layout__main"} -->
<div class="wp-block-column c-layout__main" style="flex-basis:66.66%"><!-- wp:group {"className":"c-cal-head","layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group c-cal-head"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Calendar', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-chips"} -->
<ul class="wp-block-list is-style-chips"><!-- wp:list-item {"className":"is-current"} -->
<li class="is-current"><a href="<?php echo esc_url( home_url( '/competitions/' ) ); ?>"><?php echo esc_html__( 'All', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/calendar/' ) ); ?>"><?php echo esc_html__( 'Entries open', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/calendar/' ) ); ?>">25 m</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/calendar/' ) ); ?>">50 m</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-cal-list","layout":{"type":"default"}} -->
<div class="wp-block-group c-cal-list"><!-- wp:group {"className":"c-cal","layout":{"type":"default"}} -->
<div class="wp-block-group c-cal"><!-- wp:group {"className":"c-date","layout":{"type":"default"}} -->
<div class="wp-block-group c-date"><!-- wp:paragraph {"className":"c-date__day"} -->
<p class="c-date__day">14</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-date__month"} -->
<p class="c-date__month"><?php echo esc_html__( 'Dec', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-cal__title","layout":{"type":"default"}} -->
<div class="wp-block-group c-cal__title"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/calendar/' ) ); ?>"><?php echo esc_html__( 'Records gala', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'City pool · 25 m · younger cadets to seniors', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( '18 entered', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-pill c-status c-status--ok"} -->
<p class="is-style-pill c-status c-status--ok"><?php echo esc_html__( 'Entries until 7 Dec', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-cal","layout":{"type":"default"}} -->
<div class="wp-block-group c-cal"><!-- wp:group {"className":"c-date","layout":{"type":"default"}} -->
<div class="wp-block-group c-date"><!-- wp:paragraph {"className":"c-date__day"} -->
<p class="c-date__day">21</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-date__month"} -->
<p class="c-date__month"><?php echo esc_html__( 'Dec', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-cal__title","layout":{"type":"default"}} -->
<div class="wp-block-group c-cal__title"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/calendar/' ) ); ?>"><?php echo esc_html__( 'Regional age group championships', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'Regional pool · 50 m', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( '12 entered', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-pill c-status c-status--ok"} -->
<p class="is-style-pill c-status c-status--ok"><?php echo esc_html__( 'Entries until 10 Dec', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-cal","layout":{"type":"default"}} -->
<div class="wp-block-group c-cal"><!-- wp:group {"className":"c-date","layout":{"type":"default"}} -->
<div class="wp-block-group c-date"><!-- wp:paragraph {"className":"c-date__day"} -->
<p class="c-date__day">11</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-date__month"} -->
<p class="c-date__month"><?php echo esc_html__( 'Jan', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-cal__title","layout":{"type":"default"}} -->
<div class="wp-block-group c-cal__title"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/calendar/' ) ); ?>"><?php echo esc_html__( 'National winter championships', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'National pool · 25 m · qualifying times', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'qualifying times', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-pill c-status c-status--info"} -->
<p class="is-style-pill c-status c-status--info"><?php echo esc_html__( 'Soon', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-cal","layout":{"type":"default"}} -->
<div class="wp-block-group c-cal"><!-- wp:group {"className":"c-date","layout":{"type":"default"}} -->
<div class="wp-block-group c-date"><!-- wp:paragraph {"className":"c-date__day"} -->
<p class="c-date__day">25</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-date__month"} -->
<p class="c-date__month"><?php echo esc_html__( 'Jan', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-cal__title","layout":{"type":"default"}} -->
<div class="wp-block-group c-cal__title"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/calendar/' ) ); ?>"><?php echo esc_html__( 'Club gala', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'Home pool · all ages', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'host', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-pill c-status c-status--info"} -->
<p class="is-style-pill c-status c-status--info"><?php echo esc_html__( 'Soon', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-cal","layout":{"type":"default"}} -->
<div class="wp-block-group c-cal"><!-- wp:group {"className":"c-date","layout":{"type":"default"}} -->
<div class="wp-block-group c-date"><!-- wp:paragraph {"className":"c-date__day"} -->
<p class="c-date__day">08</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-date__month"} -->
<p class="c-date__month"><?php echo esc_html__( 'Feb', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-cal__title","layout":{"type":"default"}} -->
<div class="wp-block-group c-cal__title"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/calendar/' ) ); ?>"><?php echo esc_html__( 'Winter cup', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'Town pool · 25 m · younger cadets', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( '–', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-pill c-status c-status--info"} -->
<p class="is-style-pill c-status c-status--info"><?php echo esc_html__( 'Soon', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"c-more"} -->
<p class="c-more"><a href="<?php echo esc_url( home_url( '/calendar/' ) ); ?>"><?php echo esc_html__( 'Add the calendar to your phone (iCal)', 'swim-club' ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33.33%","className":"c-layout__side"} -->
<div class="wp-block-column c-layout__side" style="flex-basis:33.33%"><!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Entering a competition', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'The parent confirms in the parent account by the deadline. The coach sees the list and sends the entry to the federation.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/account/' ) ); ?>"><?php echo esc_html__( 'Open the account', 'swim-club' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Competitors\' corner', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-links"} -->
<ul class="wp-block-list is-style-links"><!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/documents/' ) ); ?>"><?php echo esc_html__( 'National qualifying times', 'swim-club' ); ?></a> <span class="c-muted">PDF</span></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="https://www.worldaquatics.com/"><?php echo esc_html__( 'World Aquatics points', 'swim-club' ); ?></a> <span class="c-muted">↗</span></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/documents/' ) ); ?>"><?php echo esc_html__( 'Competition rules', 'swim-club' ); ?></a> <span class="c-muted">PDF</span></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/documents/' ) ); ?>"><?php echo esc_html__( 'Support for training camps', 'swim-club' ); ?></a> <span class="c-muted">PDF</span></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Latest results"},"tagName":"section","align":"full","className":"b-latest-results is-style-white","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-latest-results is-style-white"><!-- wp:group {"className":"c-results-head","layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group c-results-head"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Latest results', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'Regional championships · 3 May · from the federation\'s database', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:table {"hasFixedLayout":false,"className":"is-style-clean c-results-table"} -->
<figure class="wp-block-table is-style-clean c-results-table"><table><thead><tr><th><?php echo esc_html__( 'Swimmer', 'swim-club' ); ?></th><th><?php echo esc_html__( 'Born', 'swim-club' ); ?></th><th><?php echo esc_html__( 'Event', 'swim-club' ); ?></th><th><?php echo esc_html__( 'Time', 'swim-club' ); ?></th><th><?php echo esc_html__( 'Place', 'swim-club' ); ?></th></tr></thead><tbody><tr><td><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></td><td>2013</td><td><?php echo esc_html__( '100 m backstroke', 'swim-club' ); ?></td><td>1:12.45 <span class="c-badge c-badge--ok"><?php echo esc_html__( 'personal best', 'swim-club' ); ?></span></td><td>1.</td></tr><tr><td><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></td><td>2012</td><td><?php echo esc_html__( '200 m individual medley', 'swim-club' ); ?></td><td>2:38.10</td><td>2.</td></tr><tr><td><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></td><td>2014</td><td><?php echo esc_html__( '50 m butterfly', 'swim-club' ); ?></td><td>0:33.02 <span class="c-badge c-badge--ok"><?php echo esc_html__( 'personal best', 'swim-club' ); ?></span></td><td>3.</td></tr><tr><td><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></td><td>2011</td><td><?php echo esc_html__( '400 m freestyle', 'swim-club' ); ?></td><td>4:41.77</td><td>4.</td></tr><tr><td><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></td><td>2013</td><td><?php echo esc_html__( '100 m breaststroke', 'swim-club' ); ?></td><td>1:24.90</td><td>2.</td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/results/' ) ); ?>"><?php echo esc_html__( 'All results of the season', 'swim-club' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/results/#records' ) ); ?>"><?php echo esc_html__( 'Club records', 'swim-club' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></section>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Competition reports"},"tagName":"section","align":"full","className":"b-reports","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-reports"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Competition reports', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":20,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"className":"is-style-card c-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-card"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/10"} /-->

<!-- wp:group {"className":"c-card__body","layout":{"type":"constrained"}} -->
<div class="wp-block-group c-card__body"><!-- wp:post-date {"className":"c-card__date"} /-->

<!-- wp:post-title {"isLink":true,"level":3,"fontSize":"large"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results /--></div>
<!-- /wp:query --></section>
<!-- /wp:group -->
