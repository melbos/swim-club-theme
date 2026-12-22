<?php
/**
 * Title: Swimmer's path
 * Slug: swim-club/swimmers-path
 * Categories: swim-club-sections
 * Keywords: steps, levels, pathway, timeline
 * Description: Numbered steps from the swimming school to the competitive squad.
 * Viewport Width: 1400
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":"Swimmer's path"},"tagName":"section","align":"full","className":"b-pathway","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-pathway"><!-- wp:group {"className":"c-section-head","layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group c-section-head"><!-- wp:group {"className":"c-section-head__text","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group c-section-head__text"><!-- wp:paragraph {"className":"c-eyebrow"} -->
<p class="c-eyebrow"><?php echo esc_html__( 'The swimmer\'s path', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Step by step, at your own pace.', 'swim-club' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:list {"ordered":true,"className":"is-style-steps"} -->
<ol class="wp-block-list is-style-steps"><!-- wp:list-item -->
<li><strong><?php echo esc_html__( 'Swimming school', 'swim-club' ); ?></strong> <?php echo esc_html__( 'Ages 5–7. Getting used to the water, floating and gliding.', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php echo esc_html__( 'Advanced school', 'swim-club' ); ?></strong> <?php echo esc_html__( 'Ages 7–12. All four strokes, starts and turns.', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php echo esc_html__( 'Junior squad', 'swim-club' ); ?></strong> <?php echo esc_html__( 'First competitions and regular training four times a week.', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php echo esc_html__( 'Competitive squad', 'swim-club' ); ?></strong> <?php echo esc_html__( 'National competitions, camps and personal coaching.', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php echo esc_html__( 'Masters', 'swim-club' ); ?></strong> <?php echo esc_html__( 'Adults who swim for fitness, fun or competition.', 'swim-club' ); ?></li>
<!-- /wp:list-item --></ol>
<!-- /wp:list --></section>
<!-- /wp:group -->
