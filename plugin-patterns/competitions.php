<?php
/**
 * Competition calendar (Swim Club Manager): The competition calendar from Swim Club Manager.
 * Registered by app/PluginSupport.php only when Swim Club Manager is active.
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":"Competition calendar (Swim Club Manager)"},"tagName":"section","align":"full","className":"b-scm b-scm--competitions","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-scm b-scm--competitions"><!-- wp:group {"className":"c-section-head","layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group c-section-head"><!-- wp:group {"className":"c-section-head__text","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group c-section-head__text"><!-- wp:paragraph {"className":"c-eyebrow"} -->
<p class="c-eyebrow"><?php echo esc_html__( 'Swim Club Manager', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Competition calendar', 'swim-club' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:shortcode -->
[swimclma_competition_calendar layout="list" filters="1" ical="1"]
<!-- /wp:shortcode --></section>
<!-- /wp:group -->
