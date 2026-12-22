<?php
/**
 * Title: News header
 * Slug: swim-club/hidden-news-title
 * Description: Breadcrumb, title, search and categories above the news list.
 * Viewport Width: 1400
 * Inserter: no
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:paragraph {"className":"c-crumb"} -->
<p class="c-crumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html__( 'Home', 'swim-club' ); ?></a> / <span aria-current="page"><?php echo esc_html__( 'News', 'swim-club' ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"c-news-head","layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group c-news-head"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo esc_html__( 'News', 'swim-club' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:search {"label":"<?php echo esc_html__( 'Search the news', 'swim-club' ); ?>","placeholder":"<?php echo esc_html__( 'e.g. marathon', 'swim-club' ); ?>","buttonText":"<?php echo esc_html__( 'Search', 'swim-club' ); ?>","className":"c-search c-news-search"} /--></div>
<!-- /wp:group -->

<!-- wp:categories {"className":"c-category-chips"} /-->
