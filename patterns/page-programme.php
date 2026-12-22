<?php
/**
 * Title: Programme page
 * Slug: swim-club/page-programme
 * Categories: swim-club-pages
 * Description: One programme: key facts, what children learn, groups, price, how to join and photos.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1400
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cover {"metadata":{"name":"Page header"},"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/pool-indoor.jpg' ) ); ?>","dimRatio":100,"gradient":"fade-side","minHeight":360,"isDark":true,"align":"full","className":"c-page-header","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull c-page-header" style="min-height:360px"><span aria-hidden="true" class="has-background-dim-100 wp-block-cover__background has-background-dim wp-block-cover__gradient-background has-background-gradient has-fade-side-gradient-background"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/pool-indoor.jpg' ) ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"c-page-header__content","layout":{"type":"default"}} -->
<div class="wp-block-group c-page-header__content"><!-- wp:paragraph {"className":"c-crumb"} -->
<p class="c-crumb"><a href="<?php echo esc_url( home_url( '/programmes/' ) ); ?>"><?php echo esc_html__( 'Programmes', 'swim-club' ); ?></a> / <span aria-current="page"><?php echo esc_html__( 'Swimming school', 'swim-club' ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo esc_html__( 'Swimming school', 'swim-club' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-lead"} -->
<p class="c-lead"><?php echo esc_html__( 'For children aged 6 to 10 who have finished the beginners\' course or can already stay afloat. Over the season they learn front crawl, backstroke, breaststroke and the basics of butterfly.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"c-tiles c-tiles--on-dark","layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"9rem"}} -->
<div class="wp-block-group c-tiles c-tiles--on-dark"><!-- wp:group {"className":"c-tile","layout":{"type":"default"}} -->
<div class="wp-block-group c-tile"><!-- wp:paragraph {"className":"c-tile__label"} -->
<p class="c-tile__label"><?php echo esc_html__( 'Age', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-tile__value"} -->
<p class="c-tile__value"><?php echo esc_html__( '6–10 years', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-tile","layout":{"type":"default"}} -->
<div class="wp-block-group c-tile"><!-- wp:paragraph {"className":"c-tile__label"} -->
<p class="c-tile__label"><?php echo esc_html__( 'Sessions a week', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-tile__value"} -->
<p class="c-tile__value">2–3</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-tile","layout":{"type":"default"}} -->
<div class="wp-block-group c-tile"><!-- wp:paragraph {"className":"c-tile__label"} -->
<p class="c-tile__label"><?php echo esc_html__( 'Membership fee', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-tile__value"} -->
<p class="c-tile__value"><?php echo esc_html__( '€40 a month', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c-tile","layout":{"type":"default"}} -->
<div class="wp-block-group c-tile"><!-- wp:paragraph {"className":"c-tile__label"} -->
<p class="c-tile__label"><?php echo esc_html__( 'Season', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-tile__value"} -->
<p class="c-tile__value"><?php echo esc_html__( 'Sep – Jun', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"metadata":{"name":"On this page"},"tagName":"section","align":"full","className":"b-chips","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-chips"><!-- wp:list {"className":"is-style-chips"} -->
<ul class="wp-block-list is-style-chips"><!-- wp:list-item {"className":"is-current"} -->
<li class="is-current"><a href="#about"><?php echo esc_html__( 'About the programme', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#groups"><?php echo esc_html__( 'Groups and schedule', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#price"><?php echo esc_html__( 'Price', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#join"><?php echo esc_html__( 'How to join', 'swim-club' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#gallery"><?php echo esc_html__( 'Gallery', 'swim-club' ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></section>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"About the programme"},"tagName":"section","align":"full","anchor":"about","className":"b-programme-about","layout":{"type":"constrained"}} -->
<section id="about" class="wp-block-group alignfull b-programme-about"><!-- wp:columns {"className":"c-layout"} -->
<div class="wp-block-columns c-layout"><!-- wp:column {"width":"66.66%","className":"c-layout__main"} -->
<div class="wp-block-column c-layout__main" style="flex-basis:66.66%"><!-- wp:heading {"className":"c-anchor"} -->
<h2 class="wp-block-heading c-anchor"><?php echo esc_html__( 'What your child learns', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":"14rem"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"16/9","scale":"cover"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/start.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Swimmers diving in at a race start', 'swim-club' ); ?>" style="aspect-ratio:16/9;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"c-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group c-card__body"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Autumn', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted"><?php echo esc_html__( 'Front crawl and breathing to the side, jumping in feet first.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"16/9","scale":"cover"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/backstroke.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'A swimmer swimming backstroke', 'swim-club' ); ?>" style="aspect-ratio:16/9;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"c-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group c-card__body"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Winter', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted"><?php echo esc_html__( 'Backstroke, turns, diving for objects.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"16/9","scale":"cover"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/pool-indoor.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'An indoor pool with lane ropes', 'swim-club' ); ?>" style="aspect-ratio:16/9;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"c-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group c-card__body"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Spring', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted"><?php echo esc_html__( 'Breaststroke and the start from the block.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"16/9","scale":"cover"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/open-water.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Swimmers in open water near boats', 'swim-club' ); ?>" style="aspect-ratio:16/9;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"c-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group c-card__body"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'June', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted"><?php echo esc_html__( 'Butterfly basics and a club gala for parents.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33.33%","className":"c-layout__side"} -->
<div class="wp-block-column c-layout__side" style="flex-basis:33.33%"><!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'What to bring', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><?php echo esc_html__( 'Swimsuit and cap', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( 'Swimming goggles', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( 'Towel and flip-flops', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( 'A bottle of water', 'swim-club' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'The club cap and T-shirt are in the', 'swim-club' ); ?> <a href="<?php echo esc_url( home_url( '/equipment/' ) ); ?>"><?php echo esc_html__( 'equipment catalogue', 'swim-club' ); ?></a>.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Groups and schedule"},"tagName":"section","align":"full","anchor":"groups","className":"b-groups is-style-white","layout":{"type":"constrained"}} -->
<section id="groups" class="wp-block-group alignfull b-groups is-style-white"><!-- wp:group {"className":"c-section-head","layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group c-section-head"><!-- wp:group {"className":"c-section-head__text","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group c-section-head__text"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Groups and schedule', 'swim-club' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"c-more"} -->
<p class="c-more"><a href="<?php echo esc_url( home_url( '/schedule/' ) ); ?>"><?php echo esc_html__( 'Full training schedule', 'swim-club' ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"15rem"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"is-style-card c-group-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-group-card"><!-- wp:group {"className":"c-group-card__head","layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group c-group-card__head"><!-- wp:heading {"level":3,"fontSize":"x-large"} -->
<h3 class="wp-block-heading has-x-large-font-size"><?php echo esc_html__( 'SS 1', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-pill c-status c-status--ok"} -->
<p class="is-style-pill c-status c-status--ok"><?php echo esc_html__( 'Places free', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted"><?php echo esc_html__( 'Mon, Wed, Fri · 17:00–17:45', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted"><?php echo esc_html__( 'Small pool · coach Name Surname', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:details {"className":"is-style-faq c-group-card__list"} -->
<details class="wp-block-details is-style-faq c-group-card__list"><summary><?php echo esc_html__( 'Swimmer list', 'swim-club' ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Name, surname and year of birth. A family can keep the child off the public list.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-group-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-group-card"><!-- wp:group {"className":"c-group-card__head","layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group c-group-card__head"><!-- wp:heading {"level":3,"fontSize":"x-large"} -->
<h3 class="wp-block-heading has-x-large-font-size"><?php echo esc_html__( 'SS 2', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-pill c-status c-status--warn"} -->
<p class="is-style-pill c-status c-status--warn"><?php echo esc_html__( 'Full', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted"><?php echo esc_html__( 'Tue, Thu · 17:45–18:30', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted"><?php echo esc_html__( 'Small pool · coach Name Surname', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:details {"className":"is-style-faq c-group-card__list"} -->
<details class="wp-block-details is-style-faq c-group-card__list"><summary><?php echo esc_html__( 'Swimmer list', 'swim-club' ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Name, surname and year of birth. A family can keep the child off the public list.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-group-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-group-card"><!-- wp:group {"className":"c-group-card__head","layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group c-group-card__head"><!-- wp:heading {"level":3,"fontSize":"x-large"} -->
<h3 class="wp-block-heading has-x-large-font-size"><?php echo esc_html__( 'SS 3', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-pill c-status c-status--ok"} -->
<p class="is-style-pill c-status c-status--ok"><?php echo esc_html__( 'Places free', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted"><?php echo esc_html__( 'Mon, Wed · 18:00–18:45', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted"><?php echo esc_html__( 'Small pool · coach Name Surname', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:details {"className":"is-style-faq c-group-card__list"} -->
<details class="wp-block-details is-style-faq c-group-card__list"><summary><?php echo esc_html__( 'Swimmer list', 'swim-club' ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Name, surname and year of birth. A family can keep the child off the public list.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-group-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-group-card"><!-- wp:group {"className":"c-group-card__head","layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group c-group-card__head"><!-- wp:heading {"level":3,"fontSize":"x-large"} -->
<h3 class="wp-block-heading has-x-large-font-size"><?php echo esc_html__( 'SS weekend', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-pill c-status c-status--ok"} -->
<p class="is-style-pill c-status c-status--ok"><?php echo esc_html__( 'Places free', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted"><?php echo esc_html__( 'Sat · 09:00–10:00', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted"><?php echo esc_html__( 'Small pool · coach Name Surname', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:details {"className":"is-style-faq c-group-card__list"} -->
<details class="wp-block-details is-style-faq c-group-card__list"><summary><?php echo esc_html__( 'Swimmer list', 'swim-club' ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Name, surname and year of birth. A family can keep the child off the public list.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Price and joining"},"tagName":"section","align":"full","anchor":"price","className":"b-price-join","layout":{"type":"constrained"}} -->
<section id="price" class="wp-block-group alignfull b-price-join"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"className":"c-price-col"} -->
<div class="wp-block-column c-price-col"><!-- wp:group {"className":"is-style-card c-anchor-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-anchor-card"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Price', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:table {"hasFixedLayout":false,"className":"is-style-clean c-price-table"} -->
<figure class="wp-block-table is-style-clean c-price-table"><table><tbody><tr><td><?php echo esc_html__( 'Registration fee', 'swim-club' ); ?></td><td><?php echo esc_html__( '€30', 'swim-club' ); ?></td></tr><tr><td><?php echo esc_html__( 'Monthly membership', 'swim-club' ); ?></td><td><?php echo esc_html__( '€40', 'swim-club' ); ?></td></tr><tr><td><?php echo esc_html__( 'Second child', 'swim-club' ); ?></td><td><?php echo esc_html__( '€32', 'swim-club' ); ?></td></tr><tr><td><?php echo esc_html__( 'Third child', 'swim-club' ); ?></td><td><?php echo esc_html__( '€25', 'swim-club' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'The payment slip arrives by email at the start of each month.', 'swim-club' ); ?> <a href="<?php echo esc_url( home_url( '/documents/' ) ); ?>"><?php echo esc_html__( 'Membership fee decision', 'swim-club' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"c-join-col"} -->
<div class="wp-block-column c-join-col"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'How to join', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list {"ordered":true,"className":"is-style-steps c-steps--stacked"} -->
<ol class="wp-block-list is-style-steps c-steps--stacked"><!-- wp:list-item -->
<li><?php echo esc_html__( 'Fill in the form on the website (2 minutes).', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( 'The coach calls you and suggests a group.', 'swim-club' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( 'You get access to the parent account and the first payment slip.', 'swim-club' ); ?></li>
<!-- /wp:list-item --></ol>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/join/' ) ); ?>"><?php echo esc_html__( 'Apply for the swimming school', 'swim-club' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Gallery"},"tagName":"section","align":"full","anchor":"gallery","className":"b-photos is-style-white","layout":{"type":"constrained"}} -->
<section id="gallery" class="wp-block-group alignfull b-photos is-style-white"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Gallery', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:gallery {"linkTo":"none","columns":5} -->
<figure class="wp-block-gallery has-nested-images columns-5 is-cropped"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","lightbox":{"enabled":true}} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/backstroke.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Backstroke', 'swim-club' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"large","linkDestination":"none","lightbox":{"enabled":true}} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/start.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'A race start', 'swim-club' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"large","linkDestination":"none","lightbox":{"enabled":true}} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/open-water.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Open water', 'swim-club' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"large","linkDestination":"none","lightbox":{"enabled":true}} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/pool-indoor.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'The indoor pool', 'swim-club' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"large","linkDestination":"none","lightbox":{"enabled":true}} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/pool-outdoor.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'The outdoor pool', 'swim-club' ); ?>"/></figure>
<!-- /wp:image --></figure>
<!-- /wp:gallery --></section>
<!-- /wp:group -->
