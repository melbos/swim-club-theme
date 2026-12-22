<?php
/**
 * Title: No results
 * Slug: swim-club/hidden-no-results
 * Description: Shown when a search or archive is empty.
 * Viewport Width: 1400
 * Inserter: no
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"c-lead"} -->
<p class="c-lead"><?php echo esc_html__( 'Nothing found. Try other words or browse the latest news.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php echo esc_html__( 'Search', 'swim-club' ); ?>","showLabel":false,"buttonText":"<?php echo esc_html__( 'Search', 'swim-club' ); ?>"} /--></div>
<!-- /wp:group -->
