<?php
/**
 * Title: Programmes
 * Slug: swim-club/programmes
 * Categories: swim-club-sections
 * Keywords: groups, cards, classes
 * Description: Programme cards with a photo, age label and a short description.
 * Viewport Width: 1400
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":"Programmes"},"tagName":"section","align":"full","className":"b-programmes","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-programmes"><!-- wp:group {"className":"c-section-head","layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group c-section-head"><!-- wp:group {"className":"c-section-head__text","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group c-section-head__text"><!-- wp:paragraph {"className":"c-eyebrow"} -->
<p class="c-eyebrow"><?php echo esc_html__( 'Programmes', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'A group for every age and level.', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-lead"} -->
<p class="c-lead"><?php echo esc_html__( 'Pick a programme by age and experience. Not sure? Ask the coach for a free assessment.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"c-more"} -->
<p class="c-more"><a href="<?php echo esc_url( home_url( '/programmes/' ) ); ?>"><?php echo esc_html__( 'All programmes', 'swim-club' ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"13rem"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"is-style-card c-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-card"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"4/3","scale":"cover"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/pool-outdoor.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'An outdoor pool with lanes', 'swim-club' ); ?>" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"c-card__body","layout":{"type":"constrained"}} -->
<div class="wp-block-group c-card__body"><!-- wp:paragraph {"className":"is-style-pill"} -->
<p class="is-style-pill"><?php echo esc_html__( 'Ages 5–7', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="<?php echo esc_url( home_url( '/programmes/swimming-school/' ) ); ?>"><?php echo esc_html__( 'Swimming school', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo esc_html__( 'First contact with the water through play. Small groups and a coach in the water.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-more"} -->
<p class="c-more"><a href="<?php echo esc_url( home_url( '/programmes/swimming-school/' ) ); ?>"><?php echo esc_html__( 'Details', 'swim-club' ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-card"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"4/3","scale":"cover"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/backstroke.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'A swimmer swimming backstroke', 'swim-club' ); ?>" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"c-card__body","layout":{"type":"constrained"}} -->
<div class="wp-block-group c-card__body"><!-- wp:paragraph {"className":"is-style-pill"} -->
<p class="is-style-pill"><?php echo esc_html__( 'Ages 7–12', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="<?php echo esc_url( home_url( '/programmes/advanced-school/' ) ); ?>"><?php echo esc_html__( 'Advanced school', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo esc_html__( 'All four strokes, turns and starts. The step towards the competitive squad.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-more"} -->
<p class="c-more"><a href="<?php echo esc_url( home_url( '/programmes/advanced-school/' ) ); ?>"><?php echo esc_html__( 'Details', 'swim-club' ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-card"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"4/3","scale":"cover"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/start.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Swimmers diving in at the start of a race', 'swim-club' ); ?>" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"c-card__body","layout":{"type":"constrained"}} -->
<div class="wp-block-group c-card__body"><!-- wp:paragraph {"className":"is-style-pill"} -->
<p class="is-style-pill"><?php echo esc_html__( 'Ages 10 and up', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="<?php echo esc_url( home_url( '/programmes/competitive/' ) ); ?>"><?php echo esc_html__( 'Competitive squad', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo esc_html__( 'Daily training, competitions and camps, guided by licensed coaches.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-more"} -->
<p class="c-more"><a href="<?php echo esc_url( home_url( '/programmes/competitive/' ) ); ?>"><?php echo esc_html__( 'Details', 'swim-club' ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-card"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"4/3","scale":"cover"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/open-water.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Swimmers in open water', 'swim-club' ); ?>" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"c-card__body","layout":{"type":"constrained"}} -->
<div class="wp-block-group c-card__body"><!-- wp:paragraph {"className":"is-style-pill"} -->
<p class="is-style-pill"><?php echo esc_html__( 'Adults', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="<?php echo esc_url( home_url( '/programmes/adults/' ) ); ?>"><?php echo esc_html__( 'Recreation and masters', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo esc_html__( 'Technique, fitness and open water swimming for adults of any level.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-more"} -->
<p class="c-more"><a href="<?php echo esc_url( home_url( '/programmes/adults/' ) ); ?>"><?php echo esc_html__( 'Details', 'swim-club' ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
