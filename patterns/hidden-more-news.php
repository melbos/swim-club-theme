<?php
/**
 * Title: More news
 * Slug: swim-club/hidden-more-news
 * Description: Three more posts below a post.
 * Viewport Width: 1400
 * Inserter: no
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":"More news"},"tagName":"section","align":"full","className":"b-more-news is-style-white","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-more-news is-style-white"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'More news', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":30,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"className":"is-style-card c-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-card"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/10"} /-->

<!-- wp:group {"className":"c-card__body","layout":{"type":"constrained"}} -->
<div class="wp-block-group c-card__body"><!-- wp:post-date {"className":"c-card__date"} /-->

<!-- wp:post-title {"isLink":true,"level":3,"fontSize":"large"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></section>
<!-- /wp:group -->
