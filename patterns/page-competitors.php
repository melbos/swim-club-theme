<?php
/**
 * Title: Competitors page
 * Slug: swim-club/page-competitors
 * Categories: swim-club-pages
 * Description: Swimmers of the competitive groups by age category, with a filter and search.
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
<p class="c-crumb"><a href="<?php echo esc_url( home_url( '/competitions/' ) ); ?>"><?php echo esc_html__( 'Competitions', 'swim-club' ); ?></a> / <span aria-current="page"><?php echo esc_html__( 'Our competitors', 'swim-club' ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo esc_html__( 'Our competitors', 'swim-club' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-lead"} -->
<p class="c-lead"><?php echo esc_html__( 'Swimmers of the competitive groups by category. Personal bests come from the national federation\'s database.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"metadata":{"name":"Competitors"},"tagName":"section","align":"full","className":"b-competitors","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-competitors"><!-- wp:group {"className":"c-filter","layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group c-filter"><!-- wp:list {"className":"is-style-chips"} -->
<ul class="wp-block-list is-style-chips"><!-- wp:list-item {"className":"is-current"} -->
<li class="is-current"><a href="#seniors"><?php echo esc_html__( 'All', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#seniors"><?php echo esc_html__( 'Seniors and juniors', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#cadets"><?php echo esc_html__( 'Cadets', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#younger"><?php echo esc_html__( 'Younger cadets', 'swim-club' ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:search {"label":"<?php echo esc_html__( 'Find a swimmer', 'swim-club' ); ?>","showLabel":false,"placeholder":"<?php echo esc_html__( 'name or surname', 'swim-club' ); ?>","buttonText":"<?php echo esc_html__( 'Search', 'swim-club' ); ?>","className":"c-search"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"anchor":"seniors","className":"c-squad","layout":{"type":"default"}} -->
<div id="seniors" class="wp-block-group c-squad"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Seniors and juniors', 'swim-club' ); ?> <span class="c-muted">· <?php echo esc_html__( '6 swimmers', 'swim-club' ); ?></span></h2>
<!-- /wp:heading -->

<!-- wp:group {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"15rem"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"is-style-card c-person-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-person-card"><!-- wp:group {"className":"c-avatar c-avatar--silhouette","layout":{"type":"default"}} -->
<div class="wp-block-group c-avatar c-avatar--silhouette"></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-person-card__text","layout":{"type":"default"}} -->
<div class="wp-block-group c-person-card__text"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/competitors/swimmer/' ) ); ?>"><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted">2007 · <?php echo esc_html__( 'backstroke, freestyle', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-person-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-person-card"><!-- wp:group {"className":"c-avatar c-avatar--silhouette","layout":{"type":"default"}} -->
<div class="wp-block-group c-avatar c-avatar--silhouette"></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-person-card__text","layout":{"type":"default"}} -->
<div class="wp-block-group c-person-card__text"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/competitors/swimmer/' ) ); ?>"><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted">2007 · <?php echo esc_html__( 'breaststroke', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-person-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-person-card"><!-- wp:group {"className":"c-avatar c-avatar--silhouette","layout":{"type":"default"}} -->
<div class="wp-block-group c-avatar c-avatar--silhouette"></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-person-card__text","layout":{"type":"default"}} -->
<div class="wp-block-group c-person-card__text"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/competitors/swimmer/' ) ); ?>"><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted">2007 · <?php echo esc_html__( 'medley', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-person-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-person-card"><!-- wp:group {"className":"c-avatar c-avatar--silhouette","layout":{"type":"default"}} -->
<div class="wp-block-group c-avatar c-avatar--silhouette"></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-person-card__text","layout":{"type":"default"}} -->
<div class="wp-block-group c-person-card__text"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/competitors/swimmer/' ) ); ?>"><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted">2007 · <?php echo esc_html__( 'butterfly', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-person-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-person-card"><!-- wp:group {"className":"c-avatar c-avatar--silhouette","layout":{"type":"default"}} -->
<div class="wp-block-group c-avatar c-avatar--silhouette"></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-person-card__text","layout":{"type":"default"}} -->
<div class="wp-block-group c-person-card__text"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/competitors/swimmer/' ) ); ?>"><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted">2007 · <?php echo esc_html__( 'freestyle', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-person-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-person-card"><!-- wp:group {"className":"c-avatar c-avatar--silhouette","layout":{"type":"default"}} -->
<div class="wp-block-group c-avatar c-avatar--silhouette"></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-person-card__text","layout":{"type":"default"}} -->
<div class="wp-block-group c-person-card__text"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/competitors/swimmer/' ) ); ?>"><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted">2007 · <?php echo esc_html__( 'backstroke', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"anchor":"cadets","className":"c-squad","layout":{"type":"default"}} -->
<div id="cadets" class="wp-block-group c-squad"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Cadets', 'swim-club' ); ?> <span class="c-muted">· <?php echo esc_html__( '6 swimmers', 'swim-club' ); ?></span></h2>
<!-- /wp:heading -->

<!-- wp:group {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"15rem"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"is-style-card c-person-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-person-card"><!-- wp:group {"className":"c-avatar c-avatar--silhouette","layout":{"type":"default"}} -->
<div class="wp-block-group c-avatar c-avatar--silhouette"></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-person-card__text","layout":{"type":"default"}} -->
<div class="wp-block-group c-person-card__text"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/competitors/swimmer/' ) ); ?>"><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted">2010 · <?php echo esc_html__( 'backstroke, freestyle', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-person-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-person-card"><!-- wp:group {"className":"c-avatar c-avatar--silhouette","layout":{"type":"default"}} -->
<div class="wp-block-group c-avatar c-avatar--silhouette"></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-person-card__text","layout":{"type":"default"}} -->
<div class="wp-block-group c-person-card__text"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/competitors/swimmer/' ) ); ?>"><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted">2010 · <?php echo esc_html__( 'breaststroke', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-person-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-person-card"><!-- wp:group {"className":"c-avatar c-avatar--silhouette","layout":{"type":"default"}} -->
<div class="wp-block-group c-avatar c-avatar--silhouette"></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-person-card__text","layout":{"type":"default"}} -->
<div class="wp-block-group c-person-card__text"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/competitors/swimmer/' ) ); ?>"><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted">2010 · <?php echo esc_html__( 'medley', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-person-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-person-card"><!-- wp:group {"className":"c-avatar c-avatar--silhouette","layout":{"type":"default"}} -->
<div class="wp-block-group c-avatar c-avatar--silhouette"></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-person-card__text","layout":{"type":"default"}} -->
<div class="wp-block-group c-person-card__text"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/competitors/swimmer/' ) ); ?>"><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted">2010 · <?php echo esc_html__( 'butterfly', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-person-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-person-card"><!-- wp:group {"className":"c-avatar c-avatar--silhouette","layout":{"type":"default"}} -->
<div class="wp-block-group c-avatar c-avatar--silhouette"></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-person-card__text","layout":{"type":"default"}} -->
<div class="wp-block-group c-person-card__text"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/competitors/swimmer/' ) ); ?>"><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted">2010 · <?php echo esc_html__( 'freestyle', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-person-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-person-card"><!-- wp:group {"className":"c-avatar c-avatar--silhouette","layout":{"type":"default"}} -->
<div class="wp-block-group c-avatar c-avatar--silhouette"></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-person-card__text","layout":{"type":"default"}} -->
<div class="wp-block-group c-person-card__text"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/competitors/swimmer/' ) ); ?>"><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted">2010 · <?php echo esc_html__( 'breaststroke, medley', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"anchor":"younger","className":"c-squad","layout":{"type":"default"}} -->
<div id="younger" class="wp-block-group c-squad"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Younger cadets', 'swim-club' ); ?> <span class="c-muted">· <?php echo esc_html__( '6 swimmers', 'swim-club' ); ?></span></h2>
<!-- /wp:heading -->

<!-- wp:group {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"15rem"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"is-style-card c-person-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-person-card"><!-- wp:group {"className":"c-avatar c-avatar--silhouette","layout":{"type":"default"}} -->
<div class="wp-block-group c-avatar c-avatar--silhouette"></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-person-card__text","layout":{"type":"default"}} -->
<div class="wp-block-group c-person-card__text"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/competitors/swimmer/' ) ); ?>"><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted">2012 · <?php echo esc_html__( 'backstroke, freestyle', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-person-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-person-card"><!-- wp:group {"className":"c-avatar c-avatar--silhouette","layout":{"type":"default"}} -->
<div class="wp-block-group c-avatar c-avatar--silhouette"></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-person-card__text","layout":{"type":"default"}} -->
<div class="wp-block-group c-person-card__text"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/competitors/swimmer/' ) ); ?>"><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted">2012 · <?php echo esc_html__( 'breaststroke', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-person-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-person-card"><!-- wp:group {"className":"c-avatar c-avatar--silhouette","layout":{"type":"default"}} -->
<div class="wp-block-group c-avatar c-avatar--silhouette"></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-person-card__text","layout":{"type":"default"}} -->
<div class="wp-block-group c-person-card__text"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/competitors/swimmer/' ) ); ?>"><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted">2012 · <?php echo esc_html__( 'medley', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-person-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-person-card"><!-- wp:group {"className":"c-avatar c-avatar--silhouette","layout":{"type":"default"}} -->
<div class="wp-block-group c-avatar c-avatar--silhouette"></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-person-card__text","layout":{"type":"default"}} -->
<div class="wp-block-group c-person-card__text"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/competitors/swimmer/' ) ); ?>"><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted">2012 · <?php echo esc_html__( 'butterfly', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-person-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-person-card"><!-- wp:group {"className":"c-avatar c-avatar--silhouette","layout":{"type":"default"}} -->
<div class="wp-block-group c-avatar c-avatar--silhouette"></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-person-card__text","layout":{"type":"default"}} -->
<div class="wp-block-group c-person-card__text"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/competitors/swimmer/' ) ); ?>"><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted">2012 · <?php echo esc_html__( 'freestyle', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-person-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-person-card"><!-- wp:group {"className":"c-avatar c-avatar--silhouette","layout":{"type":"default"}} -->
<div class="wp-block-group c-avatar c-avatar--silhouette"></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-person-card__text","layout":{"type":"default"}} -->
<div class="wp-block-group c-person-card__text"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/competitors/swimmer/' ) ); ?>"><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted">2012 · <?php echo esc_html__( 'backstroke', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'Only swimmers whose family has agreed are shown. A photo is shown only with separate consent; without it the page shows an outline.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></section>
<!-- /wp:group -->
