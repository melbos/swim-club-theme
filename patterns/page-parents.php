<?php
/**
 * Title: For parents page
 * Slug: swim-club/page-parents
 * Categories: swim-club-pages
 * Description: Quick links for parents, the first day at the pool, the parent account and frequently asked questions.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1400
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cover {"metadata":{"name":"Page header"},"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/pool-outdoor.jpg' ) ); ?>","dimRatio":100,"gradient":"fade-side","minHeight":360,"isDark":true,"align":"full","className":"c-page-header","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull c-page-header" style="min-height:360px"><span aria-hidden="true" class="has-background-dim-100 wp-block-cover__background has-background-dim wp-block-cover__gradient-background has-background-gradient has-fade-side-gradient-background"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/pool-outdoor.jpg' ) ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"c-page-header__content","layout":{"type":"default"}} -->
<div class="wp-block-group c-page-header__content"><!-- wp:paragraph {"className":"c-crumb"} -->
<p class="c-crumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html__( 'Home', 'swim-club' ); ?></a> / <span aria-current="page"><?php echo esc_html__( 'For parents', 'swim-club' ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo esc_html__( 'For parents', 'swim-club' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-lead"} -->
<p class="c-lead"><?php echo esc_html__( 'Everything in one place: when training is, how to pay the fee, what to bring and how to enter your child for a competition.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"metadata":{"name":"Quick links"},"tagName":"section","align":"full","className":"b-quick-links","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-quick-links"><!-- wp:group {"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"13rem"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"is-style-card c-quick","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-quick"><!-- wp:paragraph {"className":"c-quick__icon c-icon--clock"} -->
<p class="c-quick__icon c-icon--clock"></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/schedule/' ) ); ?>"><?php echo esc_html__( 'When is training?', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'The schedule of all groups', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-quick","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-quick"><!-- wp:paragraph {"className":"c-quick__icon c-icon--pen"} -->
<p class="c-quick__icon c-icon--pen"></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/join/' ) ); ?>"><?php echo esc_html__( 'Registering your child', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'Programmes by age', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-quick","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-quick"><!-- wp:paragraph {"className":"c-quick__icon c-icon--euro"} -->
<p class="c-quick__icon c-icon--euro"></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/account/' ) ); ?>"><?php echo esc_html__( 'Fees and payment slip', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'Pay with a barcode', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-quick","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-quick"><!-- wp:paragraph {"className":"c-quick__icon c-icon--medal"} -->
<p class="c-quick__icon c-icon--medal"></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/competitions/' ) ); ?>"><?php echo esc_html__( 'Competitions', 'swim-club' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'Calendar and entries', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"The first day"},"tagName":"section","align":"full","anchor":"first-day","className":"b-first-day is-style-white","layout":{"type":"constrained"}} -->
<section id="first-day" class="wp-block-group alignfull b-first-day is-style-white"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'The first day at the pool', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"13rem"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"is-style-card c-step-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-step-card"><!-- wp:paragraph {"className":"c-step-card__n"} -->
<p class="c-step-card__n">1</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Come 15 minutes early', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'The club entrance is on the south side, changing rooms on the left.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-step-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-step-card"><!-- wp:paragraph {"className":"c-step-card__n"} -->
<p class="c-step-card__n">2</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'The coach meets your child', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'At the pool side, with the group list on a tablet.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-step-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-step-card"><!-- wp:paragraph {"className":"c-step-card__n"} -->
<p class="c-step-card__n">3</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Parents on the stand', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'The session lasts 45 minutes; the stand is open.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-step-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-step-card"><!-- wp:paragraph {"className":"c-step-card__n"} -->
<p class="c-step-card__n">4</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'After the session', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted","fontSize":"small"} -->
<p class="c-muted has-small-font-size"><?php echo esc_html__( 'A shower and dry hair before going out, especially in winter.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Parent account"},"tagName":"section","align":"full","anchor":"account","className":"b-parent-account","layout":{"type":"constrained"}} -->
<section id="account" class="wp-block-group alignfull b-parent-account"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"width":"58%"} -->
<div class="wp-block-column" style="flex-basis:58%"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Parent account', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-lead"} -->
<p class="c-lead"><?php echo esc_html__( 'Fees and payment slips, attendance, competition entries, equipment orders and consent. You get access by email after registration.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/login/' ) ); ?>"><?php echo esc_html__( 'Sign in to the account', 'swim-club' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php echo esc_html__( 'No access yet', 'swim-club' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"42%"} -->
<div class="wp-block-column" style="flex-basis:42%"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"4/3","scale":"cover","className":"is-style-rounded-photo"} -->
<figure class="wp-block-image size-large is-style-rounded-photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/backstroke.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'A swimmer swimming backstroke', 'swim-club' ); ?>" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"FAQ"},"tagName":"section","align":"full","anchor":"faq","className":"b-faq is-style-white","layout":{"type":"constrained"}} -->
<section id="faq" class="wp-block-group alignfull b-faq is-style-white"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Frequently asked questions', 'swim-club' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-muted"} -->
<p class="c-muted"><?php echo esc_html__( 'Can\'t find the answer? Write to club@example.com.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:details {"className":"is-style-faq"} -->
<details class="wp-block-details is-style-faq"><summary><?php echo esc_html__( 'What does my child need to bring?', 'swim-club' ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Swimsuit, cap, goggles, towel, flip-flops and a bottle of water.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"is-style-faq"} -->
<details class="wp-block-details is-style-faq"><summary><?php echo esc_html__( 'How do I get the payment slip?', 'swim-club' ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html__( 'At the start of each month by email and in the parent account, with a barcode for mobile banking.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"is-style-faq"} -->
<details class="wp-block-details is-style-faq"><summary><?php echo esc_html__( 'Is there a discount for a second child?', 'swim-club' ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Yes, as set in the membership fee decision for the season.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"is-style-faq"} -->
<details class="wp-block-details is-style-faq"><summary><?php echo esc_html__( 'What if my child misses a session?', 'swim-club' ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Tell the coach; the session can be made up in another group of the same programme if there is room.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"is-style-faq"} -->
<details class="wp-block-details is-style-faq"><summary><?php echo esc_html__( 'Is a medical certificate needed?', 'swim-club' ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html__( 'For competitors yes, once a year. For the swimming school a statement from the parent at registration is enough.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"is-style-faq"} -->
<details class="wp-block-details is-style-faq"><summary><?php echo esc_html__( 'Can I watch the session?', 'swim-club' ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html__( 'From the stand, yes; only children and coaches go into the changing rooms and to the pool side.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></section>
<!-- /wp:group -->
