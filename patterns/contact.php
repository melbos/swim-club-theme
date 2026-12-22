<?php
/**
 * Title: Contact
 * Slug: swim-club/contact
 * Categories: swim-club-sections
 * Keywords: address, map, location
 * Description: Address, office hours, email and phone next to a photo.
 * Viewport Width: 1400
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":"Contact"},"tagName":"section","align":"full","className":"b-contact","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-contact"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"c-eyebrow"} -->
<p class="c-eyebrow"><?php echo esc_html__( 'Contact', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Where to find us', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><strong><?php echo esc_html__( 'Club office', 'swim-club' ); ?></strong><br><?php echo esc_html__( 'Pool address, street and number', 'swim-club' ); ?><br><?php echo esc_html__( 'Postcode and town', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><strong><?php echo esc_html__( 'Office hours', 'swim-club' ); ?></strong><br><?php echo esc_html__( 'Monday to Friday, 17:00–19:00', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Email', 'swim-club' ); ?>: <a href="mailto:club@example.com">club@example.com</a><br><?php echo esc_html__( 'Phone', 'swim-club' ); ?>: +00 00 000 0000</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"4/3","scale":"cover"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/pool-outdoor.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'The outdoor pool where the club trains', 'swim-club' ); ?>" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
