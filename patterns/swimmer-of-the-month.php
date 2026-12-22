<?php
/**
 * Title: Swimmer of the month
 * Slug: swim-club/swimmer-of-the-month
 * Categories: swim-club-sections
 * Keywords: athlete, feature, spotlight
 * Description: A photo, a short story and three key results.
 * Viewport Width: 1400
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":"Swimmer of the month"},"tagName":"section","align":"full","className":"b-swimmer is-style-tint","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-swimmer is-style-tint"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"1/1","scale":"cover"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/backstroke.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'A swimmer swimming backstroke', 'swim-club' ); ?>" style="aspect-ratio:1/1;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"c-eyebrow"} -->
<p class="c-eyebrow"><?php echo esc_html__( 'Swimmer of the month', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Name Surname', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-lead"} -->
<p class="c-lead"><?php echo esc_html__( 'Three personal bests at the regional championships and a new club record in the 100 m backstroke.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"8rem"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"c-fact","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group c-fact"><!-- wp:paragraph {"className":"is-style-fact"} -->
<p class="is-style-fact">1:04.82</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo esc_html__( '100 m backstroke', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-fact","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group c-fact"><!-- wp:paragraph {"className":"is-style-fact"} -->
<p class="is-style-fact">3</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo esc_html__( 'personal bests', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-fact","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group c-fact"><!-- wp:paragraph {"className":"is-style-fact"} -->
<p class="is-style-fact">2</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo esc_html__( 'medals', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"c-more"} -->
<p class="c-more"><a href="<?php echo esc_url( home_url( '/news/' ) ); ?>"><?php echo esc_html__( 'Read the story', 'swim-club' ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
