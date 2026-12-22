<?php
/**
 * Title: Training schedule
 * Slug: swim-club/schedule
 * Categories: swim-club-sections
 * Keywords: timetable, table, groups
 * Description: A table of groups, days, times and pools. With Swim Club Manager, use the schedule from the plugin instead.
 * Viewport Width: 1400
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":"Training schedule"},"tagName":"section","align":"full","className":"b-schedule","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-schedule"><!-- wp:group {"className":"c-section-head","layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group c-section-head"><!-- wp:group {"className":"c-section-head__text","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group c-section-head__text"><!-- wp:paragraph {"className":"c-eyebrow"} -->
<p class="c-eyebrow"><?php echo esc_html__( 'This week', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Training schedule', 'swim-club' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"c-more"} -->
<p class="c-more"><a href="<?php echo esc_url( home_url( '/schedule/' ) ); ?>"><?php echo esc_html__( 'Full schedule', 'swim-club' ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:table {"hasFixedLayout":false,"className":"is-style-clean"} -->
<figure class="wp-block-table is-style-clean"><table><thead><tr><th><?php echo esc_html__( 'Group', 'swim-club' ); ?></th><th><?php echo esc_html__( 'Days', 'swim-club' ); ?></th><th><?php echo esc_html__( 'Time', 'swim-club' ); ?></th><th><?php echo esc_html__( 'Pool', 'swim-club' ); ?></th></tr></thead><tbody><tr><td><?php echo esc_html__( 'Swimming school A', 'swim-club' ); ?></td><td><?php echo esc_html__( 'Mon, Wed', 'swim-club' ); ?></td><td>17:00–17:45</td><td><?php echo esc_html__( 'Small pool', 'swim-club' ); ?></td></tr><tr><td><?php echo esc_html__( 'Swimming school B', 'swim-club' ); ?></td><td><?php echo esc_html__( 'Tue, Thu', 'swim-club' ); ?></td><td>17:00–17:45</td><td><?php echo esc_html__( 'Small pool', 'swim-club' ); ?></td></tr><tr><td><?php echo esc_html__( 'Advanced school', 'swim-club' ); ?></td><td><?php echo esc_html__( 'Mon, Wed, Fri', 'swim-club' ); ?></td><td>18:00–19:00</td><td><?php echo esc_html__( 'Lanes 1–3', 'swim-club' ); ?></td></tr><tr><td><?php echo esc_html__( 'Competitive squad', 'swim-club' ); ?></td><td><?php echo esc_html__( 'Mon–Sat', 'swim-club' ); ?></td><td>06:30–08:00, 19:00–21:00</td><td><?php echo esc_html__( 'Lanes 4–8', 'swim-club' ); ?></td></tr><tr><td><?php echo esc_html__( 'Masters', 'swim-club' ); ?></td><td><?php echo esc_html__( 'Tue, Thu', 'swim-club' ); ?></td><td>20:30–21:30</td><td><?php echo esc_html__( 'Lanes 1–2', 'swim-club' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:paragraph {"className":"c-note","fontSize":"small"} -->
<p class="c-note has-small-font-size"><?php echo esc_html__( 'Changes for holidays and competitions are announced in the news.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></section>
<!-- /wp:group -->
