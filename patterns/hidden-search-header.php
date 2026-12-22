<?php
/**
 * Title: Search header
 * Slug: swim-club/hidden-search-header
 * Description: Title, search field and number of results.
 * Viewport Width: 1400
 * Inserter: no
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":"Search header"},"tagName":"section","align":"full","className":"b-plain-header","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-plain-header"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo esc_html__( 'Search results', 'swim-club' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:search {"label":"<?php echo esc_html__( 'Search the site', 'swim-club' ); ?>","buttonText":"<?php echo esc_html__( 'Search', 'swim-club' ); ?>","className":"c-search"} /-->

<!-- wp:query-title {"type":"search","level":2,"className":"c-search-count"} /--></section>
<!-- /wp:group -->
