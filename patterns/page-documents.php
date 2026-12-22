<?php
/**
 * Title: Documents page
 * Slug: swim-club/page-documents
 * Categories: swim-club-pages
 * Description: Club documents in four groups, with a search and a note about online forms.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1400
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cover {"metadata":{"name":"Page header"},"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/start.jpg' ) ); ?>","dimRatio":100,"gradient":"fade-side","minHeight":360,"isDark":true,"align":"full","className":"c-page-header","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull c-page-header" style="min-height:360px"><span aria-hidden="true" class="has-background-dim-100 wp-block-cover__background has-background-dim wp-block-cover__gradient-background has-background-gradient has-fade-side-gradient-background"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/start.jpg' ) ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"c-page-header__content","layout":{"type":"default"}} -->
<div class="wp-block-group c-page-header__content"><!-- wp:paragraph {"className":"c-crumb"} -->
<p class="c-crumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html__( 'Home', 'swim-club' ); ?></a> / <span aria-current="page"><?php echo esc_html__( 'Documents', 'swim-club' ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo esc_html__( 'Documents', 'swim-club' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"c-lead"} -->
<p class="c-lead"><?php echo esc_html__( 'Only the latest version. Older versions stay in the archive, and forms that can be filled in online are no longer PDFs.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php echo esc_html__( 'Search documents', 'swim-club' ); ?>","placeholder":"<?php echo esc_html__( 'e.g. membership fee', 'swim-club' ); ?>","buttonText":"<?php echo esc_html__( 'Search', 'swim-club' ); ?>","className":"c-search c-search--on-dark"} /--></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"metadata":{"name":"Documents"},"tagName":"section","align":"full","className":"b-documents","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-documents"><!-- wp:group {"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":"20rem"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Club', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-links c-docs"} -->
<ul class="wp-block-list is-style-links c-docs"><!-- wp:list-item -->
<li><span class="c-doc-type">PDF</span> <a href="<?php echo esc_url( home_url( '/documents/' ) ); ?>"><?php echo esc_html__( 'Statute of the club', 'swim-club' ); ?></a> <span class="c-muted"><?php echo esc_html__( 'PDF · 2024', 'swim-club' ); ?></span></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><span class="c-doc-type">PDF</span> <a href="<?php echo esc_url( home_url( '/documents/' ) ); ?>"><?php echo esc_html__( 'Membership fee decision', 'swim-club' ); ?></a> <span class="c-muted"><?php echo esc_html__( 'PDF · 1 Sep', 'swim-club' ); ?></span></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><span class="c-doc-type">PDF</span> <a href="<?php echo esc_url( home_url( '/documents/' ) ); ?>"><?php echo esc_html__( 'Annual report', 'swim-club' ); ?></a> <span class="c-muted">PDF</span></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><span class="c-doc-type">PDF</span> <a href="<?php echo esc_url( home_url( '/documents/' ) ); ?>"><?php echo esc_html__( 'Financial report', 'swim-club' ); ?></a> <span class="c-muted">PDF</span></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><span class="c-doc-type">WEB</span> <a href="<?php echo esc_url( get_privacy_policy_url() ? get_privacy_policy_url() : home_url( '/' ) ); ?>"><?php echo esc_html__( 'Privacy policy', 'swim-club' ); ?></a> <span class="c-muted"><?php echo esc_html__( 'page', 'swim-club' ); ?></span></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'For parents', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-links c-docs"} -->
<ul class="wp-block-list is-style-links c-docs"><!-- wp:list-item -->
<li><span class="c-doc-type"><?php echo esc_html__( 'FORM', 'swim-club' ); ?></span> <a href="<?php echo esc_url( home_url( '/join/' ) ); ?>"><?php echo esc_html__( 'Registration form (online)', 'swim-club' ); ?></a> <span class="c-muted"><?php echo esc_html__( 'form', 'swim-club' ); ?></span></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><span class="c-doc-type">PDF</span> <a href="<?php echo esc_url( home_url( '/documents/' ) ); ?>"><?php echo esc_html__( 'Photo consent', 'swim-club' ); ?></a> <span class="c-muted">PDF</span></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><span class="c-doc-type">PDF</span> <a href="<?php echo esc_url( home_url( '/documents/' ) ); ?>"><?php echo esc_html__( 'Medical certificate – instructions', 'swim-club' ); ?></a> <span class="c-muted">PDF</span></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><span class="c-doc-type">PDF</span> <a href="<?php echo esc_url( home_url( '/documents/' ) ); ?>"><?php echo esc_html__( 'Pool rules', 'swim-club' ); ?></a> <span class="c-muted">PDF</span></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Competitions', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-links c-docs"} -->
<ul class="wp-block-list is-style-links c-docs"><!-- wp:list-item -->
<li><span class="c-doc-type">PDF</span> <a href="<?php echo esc_url( home_url( '/documents/' ) ); ?>"><?php echo esc_html__( 'National qualifying times', 'swim-club' ); ?></a> <span class="c-muted"><?php echo esc_html__( 'PDF · federation', 'swim-club' ); ?></span></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><span class="c-doc-type">PDF</span> <a href="<?php echo esc_url( home_url( '/documents/' ) ); ?>"><?php echo esc_html__( 'Competition rules', 'swim-club' ); ?></a> <span class="c-muted">PDF</span></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><span class="c-doc-type">WEB</span> <a href="https://www.worldaquatics.com/"><?php echo esc_html__( 'World Aquatics points', 'swim-club' ); ?></a> <span class="c-muted">↗</span></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><span class="c-doc-type">PDF</span> <a href="<?php echo esc_url( home_url( '/documents/' ) ); ?>"><?php echo esc_html__( 'Support for training camps', 'swim-club' ); ?></a> <span class="c-muted">PDF</span></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Coaches and board', 'swim-club' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-links c-docs"} -->
<ul class="wp-block-list is-style-links c-docs"><!-- wp:list-item -->
<li><span class="c-doc-type">PDF</span> <a href="<?php echo esc_url( home_url( '/documents/' ) ); ?>"><?php echo esc_html__( 'Work plan and programme', 'swim-club' ); ?></a> <span class="c-muted">PDF</span></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><span class="c-doc-type">PDF</span> <a href="<?php echo esc_url( home_url( '/documents/' ) ); ?>"><?php echo esc_html__( 'Assembly minutes', 'swim-club' ); ?></a> <span class="c-muted"><?php echo esc_html__( 'PDF · archive', 'swim-club' ); ?></span></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><span class="c-doc-type">DOCX</span> <a href="<?php echo esc_url( home_url( '/documents/' ) ); ?>"><?php echo esc_html__( 'Volunteer agreement', 'swim-club' ); ?></a> <span class="c-muted">DOCX</span></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card c-note-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-card c-note-card"><!-- wp:group {"className":"c-docs-note","layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group c-docs-note"><!-- wp:paragraph -->
<p><strong><?php echo esc_html__( 'Where are the group lists and the schedule?', 'swim-club' ); ?></strong> <?php echo esc_html__( 'They are no longer PDFs: the', 'swim-club' ); ?> <a href="<?php echo esc_url( home_url( '/schedule/' ) ); ?>"><?php echo esc_html__( 'schedule', 'swim-club' ); ?></a> <?php echo esc_html__( 'and the group lists are on the website and always up to date.', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/schedule/' ) ); ?>"><?php echo esc_html__( 'Schedule', 'swim-club' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
