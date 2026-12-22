<?php
/**
 * Title: Training schedule page
 * Slug: swim-club/page-schedule
 * Categories: swim-club-pages
 * Description: The weekly schedule by day, the list of groups with free places, and the pools.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1400
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cover {"metadata":{"name":"Page header"},"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/pool-indoor.jpg' ) ); ?>","dimRatio":100,"gradient":"fade-side","minHeight":360,"isDark":true,"align":"full","className":"c-page-header","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull c-page-header" style="min-height:360px"><span aria-hidden="true" class="has-background-dim-100 wp-block-cover__background has-background-dim wp-block-cover__gradient-background has-background-gradient has-fade-side-gradient-background"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/pool-indoor.jpg' ) ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"c-page-header__content","layout":{"type":"default"}} -->
<div class="wp-block-group c-page-header__content"><!-- wp:paragraph {"className":"c-crumb"} -->
<p class="c-crumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html__( 'Home', 'swim-club' ); ?></a> / <span aria-current="page"><?php echo esc_html__( 'Schedule', 'swim-club' ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo esc_html__( 'Training schedule', 'swim-club' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-lead"} -->
<p class="c-lead"><?php echo esc_html__( 'All training sessions this season. When a coach changes a time in Swim Club Manager, the change shows here at once, with no new PDF.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"metadata":{"name":"Weekly schedule"},"tagName":"section","align":"full","className":"b-week","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-week"><!-- wp:list {"className":"is-style-chips"} -->
<ul class="wp-block-list is-style-chips"><!-- wp:list-item {"className":"is-current"} -->
<li class="is-current"><a href="#week"><?php echo esc_html__( 'All programmes', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#groups"><?php echo esc_html__( 'Swimming school', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#groups"><?php echo esc_html__( 'Advanced school', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#groups"><?php echo esc_html__( 'Competitors', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#groups"><?php echo esc_html__( 'Adults', 'swim-club' ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:group {"anchor":"week","className":"is-style-card c-week","layout":{"type":"constrained"}} -->
<div id="week" class="wp-block-group is-style-card c-week"><!-- wp:group {"className":"c-week__head","layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group c-week__head"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Weekly schedule', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-pill c-status c-status--ok"} -->
<p class="is-style-pill c-status c-status--ok"><?php echo esc_html__( 'Updated from Swim Club Manager', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"grid","columnCount":6,"minimumColumnWidth":"10rem"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"c-day","layout":{"type":"default"}} -->
<div class="wp-block-group c-day"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Monday', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"c-day__list"} -->
<ul class="wp-block-list c-day__list"><!-- wp:list-item -->
<li><strong>06:30</strong> <?php echo esc_html__( 'Cadets', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>17:00</strong> <?php echo esc_html__( 'SS 1', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>18:00</strong> <?php echo esc_html__( 'SS 3', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>18:30</strong> <?php echo esc_html__( 'Advanced A', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>19:30</strong> <?php echo esc_html__( 'Juniors', 'swim-club' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-day","layout":{"type":"default"}} -->
<div class="wp-block-group c-day"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Tuesday', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"c-day__list"} -->
<ul class="wp-block-list c-day__list"><!-- wp:list-item -->
<li><strong>06:30</strong> <?php echo esc_html__( 'Cadets', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>17:45</strong> <?php echo esc_html__( 'SS 2', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>18:30</strong> <?php echo esc_html__( 'Advanced B', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>20:00</strong> <?php echo esc_html__( 'Adults', 'swim-club' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-day","layout":{"type":"default"}} -->
<div class="wp-block-group c-day"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Wednesday', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"c-day__list"} -->
<ul class="wp-block-list c-day__list"><!-- wp:list-item -->
<li><strong>06:30</strong> <?php echo esc_html__( 'Cadets', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>17:00</strong> <?php echo esc_html__( 'SS 1', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>18:00</strong> <?php echo esc_html__( 'SS 3', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>18:30</strong> <?php echo esc_html__( 'Advanced A', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>19:30</strong> <?php echo esc_html__( 'Juniors', 'swim-club' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-day","layout":{"type":"default"}} -->
<div class="wp-block-group c-day"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Thursday', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"c-day__list"} -->
<ul class="wp-block-list c-day__list"><!-- wp:list-item -->
<li><strong>06:30</strong> <?php echo esc_html__( 'Cadets', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>17:45</strong> <?php echo esc_html__( 'SS 2', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>18:30</strong> <?php echo esc_html__( 'Advanced B', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>20:00</strong> <?php echo esc_html__( 'Adults', 'swim-club' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-day","layout":{"type":"default"}} -->
<div class="wp-block-group c-day"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Friday', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"c-day__list"} -->
<ul class="wp-block-list c-day__list"><!-- wp:list-item -->
<li><strong>06:30</strong> <?php echo esc_html__( 'Cadets', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>17:00</strong> <?php echo esc_html__( 'SS 1', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>19:30</strong> <?php echo esc_html__( 'Juniors', 'swim-club' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-day","layout":{"type":"default"}} -->
<div class="wp-block-group c-day"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Saturday', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"c-day__list"} -->
<ul class="wp-block-list c-day__list"><!-- wp:list-item -->
<li><strong>08:00</strong> <?php echo esc_html__( 'Cadets', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>09:00</strong> <?php echo esc_html__( 'SS weekend', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>10:00</strong> <?php echo esc_html__( 'Assessment (free)', 'swim-club' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Groups"},"tagName":"section","align":"full","anchor":"groups","className":"b-groups-table is-style-white","layout":{"type":"constrained"}} -->
<section id="groups" class="wp-block-group alignfull b-groups-table is-style-white"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Groups', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted"><?php echo esc_html__( 'The swimmer list opens next to each group. A family can keep the child off the public list in the parent account.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:table {"hasFixedLayout":false,"className":"is-style-clean"} -->
<figure class="wp-block-table is-style-clean"><table><thead><tr><th><?php echo esc_html__( 'Group', 'swim-club' ); ?></th><th><?php echo esc_html__( 'Programme', 'swim-club' ); ?></th><th><?php echo esc_html__( 'Days', 'swim-club' ); ?></th><th><?php echo esc_html__( 'Time', 'swim-club' ); ?></th><th><?php echo esc_html__( 'Pool', 'swim-club' ); ?></th><th><?php echo esc_html__( 'Coach', 'swim-club' ); ?></th><th><?php echo esc_html__( 'Places', 'swim-club' ); ?></th></tr></thead><tbody><tr><td><?php echo esc_html__( 'SS 1', 'swim-club' ); ?></td><td><?php echo esc_html__( 'Swimming school', 'swim-club' ); ?></td><td><?php echo esc_html__( 'Mon, Wed, Fri', 'swim-club' ); ?></td><td>17:00–17:45</td><td><?php echo esc_html__( 'Small pool', 'swim-club' ); ?></td><td><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></td><td><span class="c-badge c-badge--ok">8 / 12</span></td></tr><tr><td><?php echo esc_html__( 'SS 2', 'swim-club' ); ?></td><td><?php echo esc_html__( 'Swimming school', 'swim-club' ); ?></td><td><?php echo esc_html__( 'Tue, Thu', 'swim-club' ); ?></td><td>17:45–18:30</td><td><?php echo esc_html__( 'Small pool', 'swim-club' ); ?></td><td><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></td><td><span class="c-badge c-badge--warn"><?php echo esc_html__( 'full', 'swim-club' ); ?></span></td></tr><tr><td><?php echo esc_html__( 'SS 3', 'swim-club' ); ?></td><td><?php echo esc_html__( 'Swimming school', 'swim-club' ); ?></td><td><?php echo esc_html__( 'Mon, Wed', 'swim-club' ); ?></td><td>18:00–18:45</td><td><?php echo esc_html__( 'Small pool', 'swim-club' ); ?></td><td><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></td><td><span class="c-badge c-badge--ok">10 / 12</span></td></tr><tr><td><?php echo esc_html__( 'Advanced A', 'swim-club' ); ?></td><td><?php echo esc_html__( 'Advanced school', 'swim-club' ); ?></td><td><?php echo esc_html__( 'Mon, Wed', 'swim-club' ); ?></td><td>18:30–19:30</td><td><?php echo esc_html__( '50 m pool', 'swim-club' ); ?></td><td><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></td><td><span class="c-badge c-badge--ok">14 / 16</span></td></tr><tr><td><?php echo esc_html__( 'Cadets', 'swim-club' ); ?></td><td><?php echo esc_html__( 'Competitors', 'swim-club' ); ?></td><td><?php echo esc_html__( 'Mon–Fri', 'swim-club' ); ?></td><td>06:30–08:00</td><td><?php echo esc_html__( '50 m pool', 'swim-club' ); ?></td><td><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></td><td><span class="c-badge c-badge--info"><?php echo esc_html__( 'by invitation', 'swim-club' ); ?></span></td></tr><tr><td><?php echo esc_html__( 'Adults', 'swim-club' ); ?></td><td><?php echo esc_html__( 'Adults', 'swim-club' ); ?></td><td><?php echo esc_html__( 'Tue, Thu', 'swim-club' ); ?></td><td>20:00–21:00</td><td><?php echo esc_html__( '50 m pool', 'swim-club' ); ?></td><td><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></td><td><span class="c-badge c-badge--ok">9 / 14</span></td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:group {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"15rem"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Small pool', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted"><?php echo esc_html__( 'Pool address · 25 m, 0.9–1.2 m deep', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( '50 m pool', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted"><?php echo esc_html__( 'Pool address · 8 lanes, entrance on the south side', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-note-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-note-card"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'A change of time?', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted"><?php echo esc_html__( 'Everyone in the group gets an email, and the change shows here too.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
