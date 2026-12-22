<?php
/**
 * Title: Page header
 * Slug: swim-club/page-header
 * Categories: swim-club-sections
 * Keywords: header, title, cover
 * Description: A photo header with a label, page title and a short introduction.
 * Viewport Width: 1400
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cover {"metadata":{"name":"Page header"},"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/pool-indoor.jpg' ) ); ?>","dimRatio":100,"gradient":"fade-side","minHeight":360,"isDark":true,"align":"full","className":"c-page-header","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull c-page-header" style="min-height:360px"><span aria-hidden="true" class="has-background-dim-100 wp-block-cover__background has-background-dim wp-block-cover__gradient-background has-background-gradient has-fade-side-gradient-background"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/pool-indoor.jpg' ) ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"c-page-header__content","layout":{"type":"default"}} -->
<div class="wp-block-group c-page-header__content"><!-- wp:paragraph {"className":"is-style-pill"} -->
<p class="is-style-pill"><?php echo esc_html__( 'Club', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo esc_html__( 'Page title', 'swim-club' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-lead"} -->
<p class="c-lead"><?php echo esc_html__( 'A short introduction to the page, one or two sentences.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
