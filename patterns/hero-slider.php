<?php
/**
 * Title: Photo slider
 * Slug: swim-club/hero-slider
 * Categories: swim-club-sections
 * Keywords: hero, slider, carousel, cover
 * Description: Full-width photo slider with four slides. Add, remove or reorder the cover blocks inside it.
 * Viewport Width: 1400
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":"Photo slider"},"align":"full","className":"is-style-slider c-slider","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull is-style-slider c-slider"><!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/start.jpg' ) ); ?>","dimRatio":100,"gradient":"fade-side","minHeight":600,"isDark":true,"className":"c-slide","layout":{"type":"constrained"}} -->
<div class="wp-block-cover c-slide" style="min-height:600px"><span aria-hidden="true" class="has-background-dim-100 wp-block-cover__background has-background-dim wp-block-cover__gradient-background has-background-gradient has-fade-side-gradient-background"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/start.jpg' ) ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"c-slide__content","layout":{"type":"default"}} -->
<div class="wp-block-group c-slide__content"><!-- wp:paragraph {"className":"is-style-pill"} -->
<p class="is-style-pill"><?php echo esc_html__( 'Swimming club', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"c-slide__title"} -->
<h1 class="wp-block-heading c-slide__title"><?php echo esc_html__( 'From the first stroke to the podium.', 'swim-club' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-lead"} -->
<p class="c-lead"><?php echo esc_html__( 'Swimming school, recreation and competition for children, young people and adults, all year round.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/programmes/' ) ); ?>"><?php echo esc_html__( 'Programmes', 'swim-club' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/schedule/' ) ); ?>"><?php echo esc_html__( 'Training schedule', 'swim-club' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/pool-indoor.jpg' ) ); ?>","dimRatio":100,"gradient":"fade-side","minHeight":600,"isDark":true,"className":"c-slide","layout":{"type":"constrained"}} -->
<div class="wp-block-cover c-slide" style="min-height:600px"><span aria-hidden="true" class="has-background-dim-100 wp-block-cover__background has-background-dim wp-block-cover__gradient-background has-background-gradient has-fade-side-gradient-background"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/pool-indoor.jpg' ) ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"c-slide__content","layout":{"type":"default"}} -->
<div class="wp-block-group c-slide__content"><!-- wp:paragraph {"className":"is-style-pill"} -->
<p class="is-style-pill"><?php echo esc_html__( 'Registration', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"c-slide__title"} -->
<h2 class="wp-block-heading c-slide__title"><?php echo esc_html__( 'Registration for the new season is open.', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-lead"} -->
<p class="c-lead"><?php echo esc_html__( 'Choose a group by age and level. A coach will contact you within a few days.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/join/' ) ); ?>"><?php echo esc_html__( 'Join the club', 'swim-club' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/programmes/swimming-school/#price' ) ); ?>"><?php echo esc_html__( 'Fees', 'swim-club' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/backstroke.jpg' ) ); ?>","dimRatio":100,"gradient":"fade-side","minHeight":600,"isDark":true,"className":"c-slide","layout":{"type":"constrained"}} -->
<div class="wp-block-cover c-slide" style="min-height:600px"><span aria-hidden="true" class="has-background-dim-100 wp-block-cover__background has-background-dim wp-block-cover__gradient-background has-background-gradient has-fade-side-gradient-background"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/backstroke.jpg' ) ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"c-slide__content","layout":{"type":"default"}} -->
<div class="wp-block-group c-slide__content"><!-- wp:paragraph {"className":"is-style-pill"} -->
<p class="is-style-pill"><?php echo esc_html__( 'Results', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"c-slide__title"} -->
<h2 class="wp-block-heading c-slide__title"><?php echo esc_html__( 'Our swimmers at the national championships.', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-lead"} -->
<p class="c-lead"><?php echo esc_html__( 'Results, personal bests and club records, updated after every competition.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/results/' ) ); ?>"><?php echo esc_html__( 'Results', 'swim-club' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/open-water.jpg' ) ); ?>","dimRatio":100,"gradient":"fade-side","minHeight":600,"isDark":true,"className":"c-slide","layout":{"type":"constrained"}} -->
<div class="wp-block-cover c-slide" style="min-height:600px"><span aria-hidden="true" class="has-background-dim-100 wp-block-cover__background has-background-dim wp-block-cover__gradient-background has-background-gradient has-fade-side-gradient-background"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/open-water.jpg' ) ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"c-slide__content","layout":{"type":"default"}} -->
<div class="wp-block-group c-slide__content"><!-- wp:paragraph {"className":"is-style-pill"} -->
<p class="is-style-pill"><?php echo esc_html__( 'Event', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"c-slide__title"} -->
<h2 class="wp-block-heading c-slide__title"><?php echo esc_html__( 'Open water swim, this summer.', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-lead"} -->
<p class="c-lead"><?php echo esc_html__( 'A swim for all ages, open to everyone. Join as a swimmer or a volunteer.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/news/' ) ); ?>"><?php echo esc_html__( 'Read more', 'swim-club' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group -->
