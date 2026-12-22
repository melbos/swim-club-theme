<?php
/**
 * Title: Latest news
 * Slug: swim-club/latest-news
 * Categories: swim-club-sections
 * Keywords: posts, blog, query
 * Description: The three latest posts as cards with a photo.
 * Viewport Width: 1400
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":"Latest news"},"tagName":"section","align":"full","className":"b-news","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-news"><!-- wp:group {"className":"c-section-head","layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group c-section-head"><!-- wp:group {"className":"c-section-head__text","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group c-section-head__text"><!-- wp:paragraph {"className":"c-eyebrow"} -->
<p class="c-eyebrow"><?php echo esc_html__( 'News', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Latest from the club', 'swim-club' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"c-more"} -->
<p class="c-more"><a href="<?php echo esc_url( home_url( '/news/' ) ); ?>"><?php echo esc_html__( 'All news', 'swim-club' ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:query {"metadata":{"name":"Latest news"},"queryId":10,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"className":"is-style-card c-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-card"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/10"} /-->

<!-- wp:group {"className":"c-card__body","layout":{"type":"constrained"}} -->
<div class="wp-block-group c-card__body"><!-- wp:post-date {"className":"c-card__date"} /-->

<!-- wp:post-title {"isLink":true,"level":3,"fontSize":"large"} /-->

<!-- wp:post-excerpt {"excerptLength":18,"fontSize":"small"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results /--></div>
<!-- /wp:query -->

<!-- wp:group {"className":"c-follow","layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
<div class="wp-block-group c-follow"><!-- wp:paragraph {"className":"c-follow__text"} -->
<p class="c-follow__text"><?php echo esc_html__( 'News, photos from competitions and notices are also on our social networks.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:social-links {"className":"is-style-logos-only c-social c-social--light","layout":{"type":"flex"}} -->
<ul class="wp-block-social-links is-style-logos-only c-social c-social--light"><!-- wp:social-link {"url":"https://www.facebook.com/","service":"facebook","label":"Facebook"} /-->

<!-- wp:social-link {"url":"https://www.instagram.com/","service":"instagram","label":"Instagram"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
