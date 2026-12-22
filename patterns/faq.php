<?php
/**
 * Title: Frequently asked questions
 * Slug: swim-club/faq
 * Categories: swim-club-sections
 * Keywords: faq, accordion, details, questions
 * Description: Questions and answers that open on click.
 * Viewport Width: 1400
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":"FAQ"},"tagName":"section","align":"full","className":"b-faq","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull b-faq"><!-- wp:group {"className":"c-section-head","layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group c-section-head"><!-- wp:group {"className":"c-section-head__text","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group c-section-head__text"><!-- wp:paragraph {"className":"c-eyebrow"} -->
<p class="c-eyebrow"><?php echo esc_html__( 'Questions', 'swim-club' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Frequently asked questions', 'swim-club' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:details {"className":"is-style-faq"} -->
<details class="wp-block-details is-style-faq"><summary><?php echo esc_html__( 'From what age can a child start?', 'swim-club' ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html__( 'From the age of five, in the swimming school. Children should be able to follow simple instructions in a group.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"is-style-faq"} -->
<details class="wp-block-details is-style-faq"><summary><?php echo esc_html__( 'What does my child need for training?', 'swim-club' ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Swimsuit, cap, goggles, towel, flip-flops and a bottle of water. Competitive swimmers also need fins and a kickboard.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"is-style-faq"} -->
<details class="wp-block-details is-style-faq"><summary><?php echo esc_html__( 'How do I pay the membership fee?', 'swim-club' ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Monthly, by bank transfer. You will find the payment slip for each month in your parent account.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"is-style-faq"} -->
<details class="wp-block-details is-style-faq"><summary><?php echo esc_html__( 'Can my child try a training session first?', 'swim-club' ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Yes. After you register, the coach will invite you to a free first session and suggest the right group.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"is-style-faq"} -->
<details class="wp-block-details is-style-faq"><summary><?php echo esc_html__( 'What happens during school holidays?', 'swim-club' ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Training continues in a shorter schedule. Changes are announced in the news and sent to parents by email.', 'swim-club' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></section>
<!-- /wp:group -->
