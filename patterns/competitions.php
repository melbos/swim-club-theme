<?php
/**
 * Title: Competitions
 * Slug: swim-club/competitions
 * Categories: swim-club-sections
 * Keywords: calendar, meets, table
 * Description: A season calendar of competitions with place and groups.
 * Viewport Width: 1400
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":"Competitions"},"tagName":"section","align":"full","className":"b-competitions","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-competitions"><!-- wp:group {"className":"c-section-head","layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group c-section-head"><!-- wp:group {"className":"c-section-head__text","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group c-section-head__text"><!-- wp:paragraph {"className":"c-eyebrow"} -->
<p class="c-eyebrow"><?php echo esc_html__( 'Competitions', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Season calendar', 'swim-club' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"c-more"} -->
<p class="c-more"><a href="<?php echo esc_url( home_url( '/results/' ) ); ?>"><?php echo esc_html__( 'All results', 'swim-club' ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:table {"hasFixedLayout":false,"className":"is-style-clean"} -->
<figure class="wp-block-table is-style-clean"><table><thead><tr><th><?php echo esc_html__( 'Date', 'swim-club' ); ?></th><th><?php echo esc_html__( 'Competition', 'swim-club' ); ?></th><th><?php echo esc_html__( 'Place', 'swim-club' ); ?></th><th><?php echo esc_html__( 'Groups', 'swim-club' ); ?></th></tr></thead><tbody><tr><td><?php echo esc_html__( '12 April', 'swim-club' ); ?></td><td><?php echo esc_html__( 'Spring club meet', 'swim-club' ); ?></td><td><?php echo esc_html__( 'Home pool', 'swim-club' ); ?></td><td><?php echo esc_html__( 'All groups', 'swim-club' ); ?></td></tr><tr><td><?php echo esc_html__( '3–4 May', 'swim-club' ); ?></td><td><?php echo esc_html__( 'Regional championships', 'swim-club' ); ?></td><td><?php echo esc_html__( 'Regional pool', 'swim-club' ); ?></td><td><?php echo esc_html__( 'Junior, competitive', 'swim-club' ); ?></td></tr><tr><td><?php echo esc_html__( '21–23 June', 'swim-club' ); ?></td><td><?php echo esc_html__( 'National championships', 'swim-club' ); ?></td><td><?php echo esc_html__( 'National pool', 'swim-club' ); ?></td><td><?php echo esc_html__( 'Competitive', 'swim-club' ); ?></td></tr><tr><td><?php echo esc_html__( '20 July', 'swim-club' ); ?></td><td><?php echo esc_html__( 'Open water swim', 'swim-club' ); ?></td><td><?php echo esc_html__( 'Town beach', 'swim-club' ); ?></td><td><?php echo esc_html__( 'All ages', 'swim-club' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --></section>
<!-- /wp:group -->
