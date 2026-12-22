<?php
/**
 * Title: Swimmer page (Swim Club Manager)
 * Slug: swim-club/scm-page-swimmer
 * Categories: swim-club-pages
 * Description: One competitor from Swim Club Manager: figures, personal bests with World Aquatics points and the gap to the norms, progress and recent competitions.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1400
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":"Page header"},"tagName":"section","align":"full","className":"b-plain-header b-profile-header b-profile-header--scm","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-plain-header b-profile-header b-profile-header--scm"><!-- wp:paragraph {"className":"c-crumb"} -->
<p class="c-crumb"><a href="<?php echo esc_url( home_url( '/competitions/' ) ); ?>"><?php echo esc_html__( 'Competitions', 'swim-club' ); ?></a> / <a href="<?php echo esc_url( home_url( '/competitors/' ) ); ?>"><?php echo esc_html__( 'Our competitors', 'swim-club' ); ?></a></p>
<!-- /wp:paragraph --></section>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Swimmer"},"tagName":"section","align":"full","className":"b-profile b-profile--scm","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-profile b-profile--scm"><!-- wp:shortcode -->
[swimclma_swimmer_profile]
<!-- /wp:shortcode --></section>
<!-- /wp:group -->
