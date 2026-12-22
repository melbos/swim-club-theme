<?php
/**
 * Title: Header
 * Slug: swim-club/header
 * Description: Logo, club name, menu and a call to join.
 * Block Types: core/template-part/header
 * Viewport Width: 1400
 * Inserter: no
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":"Header"},"align":"full","className":"c-header","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull c-header"><!-- wp:group {"className":"c-header__inner","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group c-header__inner"><!-- wp:group {"className":"c-header__brand","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group c-header__brand"><!-- wp:site-logo {"width":44,"shouldSyncIcon":false} /-->

<!-- wp:site-title {"level":0} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-header__end","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
<div class="wp-block-group c-header__end"><!-- wp:navigation {"overlayMenu":"mobile","layout":{"type":"flex","justifyContent":"right"},"className":"c-header__nav"} /-->

<!-- wp:buttons {"className":"c-header__cta"} -->
<div class="wp-block-buttons c-header__cta"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/join/' ) ); ?>"><?php echo esc_html__( 'Join the club', 'swim-club' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
