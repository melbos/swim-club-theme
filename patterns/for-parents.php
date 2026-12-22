<?php
/**
 * Title: For parents
 * Slug: swim-club/for-parents
 * Categories: swim-club-sections
 * Keywords: parents, account, links
 * Description: A photo and a list of the most useful links for parents.
 * Viewport Width: 1400
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":"For parents"},"tagName":"section","align":"full","className":"b-parents is-style-tint","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-parents is-style-tint"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"width":"45%"} -->
<div class="wp-block-column" style="flex-basis:45%"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"4/3","scale":"cover"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/pool-indoor.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'An indoor pool with lane ropes', 'swim-club' ); ?>" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"c-eyebrow"} -->
<p class="c-eyebrow"><?php echo esc_html__( 'For parents', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Everything in one place.', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Fees, attendance, payment slips and competition entries for your child are in your parent account.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-links"} -->
<ul class="wp-block-list is-style-links"><!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/parents/#first-day' ) ); ?>"><?php echo esc_html__( 'What to bring to training', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/account/' ) ); ?>"><?php echo esc_html__( 'Fees and payment', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/competitions/' ) ); ?>"><?php echo esc_html__( 'Competitions and travel', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/parents/#faq' ) ); ?>"><?php echo esc_html__( 'Frequently asked questions', 'swim-club' ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/account/' ) ); ?>"><?php echo esc_html__( 'Parent account', 'swim-club' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/parents/' ) ); ?>"><?php echo esc_html__( 'For parents', 'swim-club' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
