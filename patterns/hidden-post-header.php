<?php
/**
 * Title: Post header
 * Slug: swim-club/hidden-post-header
 * Description: Breadcrumb with the category, title and post details.
 * Viewport Width: 1400
 * Inserter: no
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"className":"c-crumb-row","layout":{"type":"flex"}} -->
<div class="wp-block-group c-crumb-row"><!-- wp:paragraph {"className":"c-crumb"} -->
<p class="c-crumb"><a href="<?php echo esc_url( home_url( '/news/' ) ); ?>"><?php echo esc_html__( 'News', 'swim-club' ); ?></a> /</p>
<!-- /wp:paragraph -->

<!-- wp:post-terms {"term":"category","className":"c-crumb"} /--></div>
<!-- /wp:group -->

<!-- wp:post-title {"level":1} /-->

<!-- wp:group {"className":"c-post-meta","layout":{"type":"flex"}} -->
<div class="wp-block-group c-post-meta"><!-- wp:post-date /-->

<!-- wp:post-author-name /-->

<!-- wp:post-time-to-read /--></div>
<!-- /wp:group -->
