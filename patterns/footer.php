<?php
/**
 * Title: Footer
 * Slug: swim-club/footer
 * Description: Club name, contact, links for the club, swimmers and parents.
 * Block Types: core/template-part/footer
 * Viewport Width: 1400
 * Inserter: no
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":"Footer"},"align":"full","className":"c-footer is-style-dark","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull c-footer is-style-dark"><!-- wp:columns {"className":"c-footer__cols"} -->
<div class="wp-block-columns c-footer__cols"><!-- wp:column {"width":"34%"} -->
<div class="wp-block-column" style="flex-basis:34%"><!-- wp:site-title {"level":0,"className":"c-footer__title"} /-->

<!-- wp:site-tagline /-->

<!-- wp:paragraph {"className":"c-footer__text"} -->
<p class="c-footer__text"><?php echo esc_html__( 'Pool address, street and number', 'swim-club' ); ?><br><?php echo esc_html__( 'Postcode and town', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:social-links {"className":"is-style-logos-only c-social","layout":{"type":"flex"}} -->
<ul class="wp-block-social-links is-style-logos-only c-social"><!-- wp:social-link {"url":"https://www.facebook.com/","service":"facebook","label":"Facebook"} /-->

<!-- wp:social-link {"url":"https://www.instagram.com/","service":"instagram","label":"Instagram"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"className":"c-footer__heading"} -->
<h3 class="wp-block-heading c-footer__heading"><?php echo esc_html__( 'Contact', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-footer__text"} -->
<p class="c-footer__text"><?php echo esc_html__( 'club@example.com', 'swim-club' ); ?><br><?php echo esc_html__( '+00 00 000 0000', 'swim-club' ); ?><br><?php echo esc_html__( 'Office: Mon–Fri, 17:00–19:00', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"className":"c-footer__heading"} -->
<h3 class="wp-block-heading c-footer__heading"><?php echo esc_html__( 'Club', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-links"} -->
<ul class="wp-block-list is-style-links"><!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php echo esc_html__( 'About the club', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/documents/' ) ); ?>"><?php echo esc_html__( 'Documents', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/sponsors/' ) ); ?>"><?php echo esc_html__( 'Sponsors and donations', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/links/' ) ); ?>"><?php echo esc_html__( 'Useful links', 'swim-club' ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"className":"c-footer__heading"} -->
<h3 class="wp-block-heading c-footer__heading"><?php echo esc_html__( 'Swimmers and parents', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-links"} -->
<ul class="wp-block-list is-style-links"><!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/programmes/' ) ); ?>"><?php echo esc_html__( 'Programmes', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/schedule/' ) ); ?>"><?php echo esc_html__( 'Training schedule', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/parents/' ) ); ?>"><?php echo esc_html__( 'For parents', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/join/' ) ); ?>"><?php echo esc_html__( 'Join the club', 'swim-club' ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:separator -->
<hr class="wp-block-separator has-alpha-channel-opacity"/>
<!-- /wp:separator -->

<!-- wp:group {"className":"c-footer__bottom","layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group c-footer__bottom"><!-- wp:paragraph {"className":"c-footer__small"} -->
<p class="c-footer__small">© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-footer__small"} -->
<p class="c-footer__small"><?php printf( /* translators: %s: WordPress */ esc_html__( 'Built with %s', 'swim-club' ), '<a href="' . esc_url( __( 'https://wordpress.org/', 'swim-club' ) ) . '">WordPress</a>' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
