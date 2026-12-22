<?php
/**
 * Title: Text page
 * Slug: swim-club/page-text
 * Categories: swim-club-pages
 * Description: A page that is mostly text, such as the club history or general information, with a side menu.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1400
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cover {"metadata":{"name":"Page header"},"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/backstroke.jpg' ) ); ?>","dimRatio":100,"gradient":"fade-side","minHeight":360,"isDark":true,"align":"full","className":"c-page-header","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull c-page-header" style="min-height:360px"><span aria-hidden="true" class="has-background-dim-100 wp-block-cover__background has-background-dim wp-block-cover__gradient-background has-background-gradient has-fade-side-gradient-background"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/backstroke.jpg' ) ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"c-page-header__content","layout":{"type":"default"}} -->
<div class="wp-block-group c-page-header__content"><!-- wp:paragraph {"className":"c-crumb"} -->
<p class="c-crumb"><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php echo esc_html__( 'About the club', 'swim-club' ); ?></a> / <span aria-current="page"><?php echo esc_html__( 'A short history of the club', 'swim-club' ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo esc_html__( 'A short history of the club', 'swim-club' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-lead"} -->
<p class="c-lead"><?php echo esc_html__( 'From the first lessons in the sea to the national championships.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"metadata":{"name":"Text"},"tagName":"section","align":"full","className":"b-article","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-article"><!-- wp:columns {"className":"c-layout c-layout--article"} -->
<div class="wp-block-columns c-layout c-layout--article"><!-- wp:column {"width":"66.66%","className":"c-layout__main"} -->
<div class="wp-block-column c-layout__main" style="flex-basis:66.66%"><!-- wp:paragraph {"className":"c-lead"} -->
<p class="c-lead"><?php echo esc_html__( 'The introduction goes here: when the club was founded, who founded it and where the swimmers trained in the first years.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'The first years', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'The club writes the text. The theme keeps lines short enough to read easily, spaces the paragraphs and gives headings that are easy to scan.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"16/9","scale":"cover","className":"is-style-rounded-photo"} -->
<figure class="wp-block-image size-large is-style-rounded-photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/start.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Starting blocks at the old pool', 'swim-club' ); ?>" style="aspect-ratio:16/9;object-fit:cover"/><figcaption class="wp-element-caption"><?php echo esc_html__( 'Photo caption and photographer.', 'swim-club' ); ?></figcaption></figure>
<!-- /wp:image -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Great results', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><?php echo esc_html__( '1985 – the first medal at the national championships', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( '1998 – the 50 m pool opens', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( '2010 – the first national team swimmer', 'swim-club' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'The club today', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'A few words about the club today, with a link to the', 'swim-club' ); ?> <a href="<?php echo esc_url( home_url( '/programmes/' ) ); ?>"><?php echo esc_html__( 'programmes', 'swim-club' ); ?></a> <?php echo esc_html__( 'and the', 'swim-club' ); ?> <a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php echo esc_html__( 'coaches', 'swim-club' ); ?></a>.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33.33%","className":"c-layout__side"} -->
<div class="wp-block-column c-layout__side" style="flex-basis:33.33%"><!-- wp:group {"className":"is-style-card c-side-nav","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-side-nav"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'About the club', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-links"} -->
<ul class="wp-block-list is-style-links"><!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/about/history/' ) ); ?>"><?php echo esc_html__( 'A short history of the club', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php echo esc_html__( 'Coaches and board', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/sponsors/' ) ); ?>"><?php echo esc_html__( 'Sponsors and donations', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/documents/' ) ); ?>"><?php echo esc_html__( 'Documents', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php echo esc_html__( 'Contact', 'swim-club' ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
