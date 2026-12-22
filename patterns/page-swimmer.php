<?php
/**
 * Title: Swimmer profile page
 * Slug: swim-club/page-swimmer
 * Categories: swim-club-pages
 * Description: One competitor: key figures, personal bests, progress over the seasons and recent competitions.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1400
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":"Page header"},"tagName":"section","align":"full","className":"b-plain-header b-profile-header","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-plain-header b-profile-header"><!-- wp:paragraph {"className":"c-crumb"} -->
<p class="c-crumb"><a href="<?php echo esc_url( home_url( '/competitions/' ) ); ?>"><?php echo esc_html__( 'Competitions', 'swim-club' ); ?></a> / <a href="<?php echo esc_url( home_url( '/competitors/' ) ); ?>"><?php echo esc_html__( 'Our competitors', 'swim-club' ); ?></a> / <span aria-current="page"><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:group {"className":"c-profile-meta","layout":{"type":"flex"}} -->
<div class="wp-block-group c-profile-meta"><!-- wp:group {"className":"c-avatar c-avatar--silhouette","layout":{"type":"default"}} -->
<div class="wp-block-group c-avatar c-avatar--silhouette"></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted"><?php echo esc_html__( 'Cadet · born 2010 · in the club since 2018 · coach Name Surname', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-tiles","layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"11rem"}} -->
<div class="wp-block-group c-tiles"><!-- wp:group {"className":"c-tile","layout":{"type":"default"}} -->
<div class="wp-block-group c-tile"><!-- wp:paragraph {"className":"c-tile__label"} -->
<p class="c-tile__label"><?php echo esc_html__( 'Competitions this season', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-tile__value"} -->
<p class="c-tile__value">9</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-tile","layout":{"type":"default"}} -->
<div class="wp-block-group c-tile"><!-- wp:paragraph {"className":"c-tile__label"} -->
<p class="c-tile__label"><?php echo esc_html__( 'Medals', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-tile__value"} -->
<p class="c-tile__value">6</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-tile","layout":{"type":"default"}} -->
<div class="wp-block-group c-tile"><!-- wp:paragraph {"className":"c-tile__label"} -->
<p class="c-tile__label"><?php echo esc_html__( 'Best event', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-tile__value"} -->
<p class="c-tile__value"><?php echo esc_html__( '100 m backstroke', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-tile","layout":{"type":"default"}} -->
<div class="wp-block-group c-tile"><!-- wp:paragraph {"className":"c-tile__label"} -->
<p class="c-tile__label"><?php echo esc_html__( 'World Aquatics points', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-tile__value"} -->
<p class="c-tile__value">512</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Personal bests"},"tagName":"section","align":"full","className":"b-profile","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-profile"><!-- wp:columns {"className":"c-layout"} -->
<div class="wp-block-columns c-layout"><!-- wp:column {"width":"66.66%","className":"c-layout__main"} -->
<div class="wp-block-column c-layout__main" style="flex-basis:66.66%"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Personal bests', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:table {"hasFixedLayout":false,"className":"is-style-clean"} -->
<figure class="wp-block-table is-style-clean"><table><thead><tr><th><?php echo esc_html__( 'Event', 'swim-club' ); ?></th><th><?php echo esc_html__( 'Time', 'swim-club' ); ?></th><th><?php echo esc_html__( 'Pool', 'swim-club' ); ?></th><th><?php echo esc_html__( 'Date', 'swim-club' ); ?></th></tr></thead><tbody><tr><td><?php echo esc_html__( '50 m backstroke', 'swim-club' ); ?></td><td>0:31.84</td><td>25 m</td><td><?php echo esc_html__( '15 Feb', 'swim-club' ); ?></td></tr><tr><td><?php echo esc_html__( '100 m backstroke', 'swim-club' ); ?></td><td>1:09.82</td><td>50 m</td><td><?php echo esc_html__( '22 Mar', 'swim-club' ); ?></td></tr><tr><td><?php echo esc_html__( '200 m backstroke', 'swim-club' ); ?></td><td>2:31.40</td><td>50 m</td><td><?php echo esc_html__( '4 May', 'swim-club' ); ?></td></tr><tr><td><?php echo esc_html__( '50 m freestyle', 'swim-club' ); ?></td><td>0:28.15</td><td>25 m</td><td><?php echo esc_html__( '25 Jan', 'swim-club' ); ?></td></tr><tr><td><?php echo esc_html__( '100 m freestyle', 'swim-club' ); ?></td><td>1:01.77</td><td>50 m</td><td><?php echo esc_html__( '3 May', 'swim-club' ); ?></td></tr><tr><td><?php echo esc_html__( '200 m individual medley', 'swim-club' ); ?></td><td>2:38.10</td><td>25 m</td><td><?php echo esc_html__( '14 Dec', 'swim-club' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Progress · 100 m backstroke', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:html -->
<div class="c-bars"><div class="c-bar-row"><span class="c-bar-row__label">2023/24</span><span class="c-bar" role="img" aria-label="1:21.40"><i style="width:62%"></i></span><b class="c-bar-row__value">1:21.40</b></div><div class="c-bar-row"><span class="c-bar-row__label">2024/25</span><span class="c-bar" role="img" aria-label="1:14.02"><i style="width:78%"></i></span><b class="c-bar-row__value">1:14.02</b></div><div class="c-bar-row"><span class="c-bar-row__label">2025/26</span><span class="c-bar" role="img" aria-label="1:11.10"><i style="width:86%"></i></span><b class="c-bar-row__value">1:11.10</b></div><div class="c-bar-row"><span class="c-bar-row__label">2026/27</span><span class="c-bar" role="img" aria-label="1:09.82"><i style="width:92%"></i></span><b class="c-bar-row__value">1:09.82</b></div></div>
<!-- /wp:html -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'A longer bar means a faster time.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33.33%","className":"c-layout__side"} -->
<div class="wp-block-column c-layout__side" style="flex-basis:33.33%"><!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Recent competitions', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-links"} -->
<ul class="wp-block-list is-style-links"><!-- wp:list-item -->
<li><strong><?php echo esc_html__( 'National championships for cadets', 'swim-club' ); ?></strong><br><span class="c-muted"><?php echo esc_html__( '22 March · 1st place, 100 m backstroke', 'swim-club' ); ?></span></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php echo esc_html__( 'Regional championships', 'swim-club' ); ?></strong><br><span class="c-muted"><?php echo esc_html__( '3 May · 2nd place, 200 m backstroke', 'swim-club' ); ?></span></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php echo esc_html__( 'Records gala', 'swim-club' ); ?></strong><br><span class="c-muted"><?php echo esc_html__( '15 February · 4th place, 50 m freestyle', 'swim-club' ); ?></span></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph {"className":"c-more"} -->
<p class="c-more"><a href="<?php echo esc_url( home_url( '/results/' ) ); ?>"><?php echo esc_html__( 'All results', 'swim-club' ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-note-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-note-card"><!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'The profile is public only with the family\'s consent. The club does not type in the results: they come from the federation\'s database through Swim Club Manager.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
