<?php
/**
 * Title: Parent account page (Swim Club Manager)
 * Slug: swim-club/scm-page-account
 * Categories: swim-club-pages
 * Description: The parent account from Swim Club Manager: fees and payment slips, training, attendance, competition answers and consents.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1400
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":"Page header"},"tagName":"section","align":"full","className":"b-plain-header b-account-header b-account-header--scm","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-plain-header b-account-header b-account-header--scm"><!-- wp:paragraph {"className":"c-crumb"} -->
<p class="c-crumb"><span aria-current="page"><?php echo esc_html__( 'Parent account', 'swim-club' ); ?></span></p>
<!-- /wp:paragraph --></section>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Parent account"},"tagName":"section","align":"full","className":"b-account b-account--scm","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-account b-account--scm"><!-- wp:shortcode -->
[swimclma_parent_account heading="h1"]
<!-- /wp:shortcode --></section>
<!-- /wp:group -->
