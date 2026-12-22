<?php
/**
 * Title: Club records
 * Slug: swim-club/club-records
 * Categories: swim-club-sections
 * Keywords: results, records, table
 * Description: A table of club records by event.
 * Viewport Width: 1400
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":"Club records"},"tagName":"section","align":"full","className":"b-results","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-results"><!-- wp:group {"className":"c-section-head","layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group c-section-head"><!-- wp:group {"className":"c-section-head__text","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group c-section-head__text"><!-- wp:paragraph {"className":"c-eyebrow"} -->
<p class="c-eyebrow"><?php echo esc_html__( 'Results', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Club records', 'swim-club' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:table {"hasFixedLayout":false,"className":"is-style-clean"} -->
<figure class="wp-block-table is-style-clean"><table><thead><tr><th><?php echo esc_html__( 'Event', 'swim-club' ); ?></th><th><?php echo esc_html__( 'Time', 'swim-club' ); ?></th><th><?php echo esc_html__( 'Swimmer', 'swim-club' ); ?></th><th><?php echo esc_html__( 'Year', 'swim-club' ); ?></th></tr></thead><tbody><tr><td><?php echo esc_html__( '50 m freestyle', 'swim-club' ); ?></td><td>0:23.41</td><td><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></td><td>2024</td></tr><tr><td><?php echo esc_html__( '100 m freestyle', 'swim-club' ); ?></td><td>0:51.88</td><td><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></td><td>2023</td></tr><tr><td><?php echo esc_html__( '100 m backstroke', 'swim-club' ); ?></td><td>1:04.82</td><td><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></td><td>2025</td></tr><tr><td><?php echo esc_html__( '100 m breaststroke', 'swim-club' ); ?></td><td>1:07.90</td><td><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></td><td>2022</td></tr><tr><td><?php echo esc_html__( '100 m butterfly', 'swim-club' ); ?></td><td>0:56.12</td><td><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></td><td>2024</td></tr><tr><td><?php echo esc_html__( '200 m individual medley', 'swim-club' ); ?></td><td>2:11.34</td><td><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></td><td>2023</td></tr></tbody></table><figcaption class="wp-element-caption"><?php echo esc_html__( 'Long course (50 m pool).', 'swim-club' ); ?></figcaption></figure>
<!-- /wp:table --></section>
<!-- /wp:group -->
