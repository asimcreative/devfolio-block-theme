<?php
/**
 * Title: FAQ
 * Slug: devfolio/faq
 * Categories: devfolio, text
 * Keywords: faq, questions, answers, accordion, details
 * Viewport width: 1400
 * Description: Frequently asked questions using the Details block, next to a short intro and contact button.
 *
 * @package Devfolio
 * @since 1.0.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'FAQ', 'devfolio' ); ?>"},"anchor":"faq","tagName":"section","align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section id="faq" class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"38%"} -->
<div class="wp-block-column" style="flex-basis:38%"><!-- wp:paragraph {"className":"is-style-devfolio-eyebrow"} -->
<p class="is-style-devfolio-eyebrow"><?php echo esc_html__( 'FAQ', 'devfolio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"fontSize":"xx-large"} -->
<h2 class="wp-block-heading has-xx-large-font-size"><?php echo esc_html__( 'Questions, answered', 'devfolio' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"contrast-2","fontSize":"large"} -->
<p class="has-contrast-2-color has-text-color has-large-font-size"><?php echo esc_html__( 'Can’t find what you are looking for? Send a quick message and you will get a straight answer.', 'devfolio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--30)"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="mailto:hello@example.com"><?php echo esc_html__( 'Ask a question', 'devfolio' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"62%"} -->
<div class="wp-block-column" style="flex-basis:62%"><!-- wp:details -->
<details class="wp-block-details"><summary><?php echo esc_html__( 'How soon can you start?', 'devfolio' ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Most projects can start within two to three weeks. Small fixes and audits can often begin the same week.', 'devfolio' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php echo esc_html__( 'Do you work with agencies?', 'devfolio' ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Yes. I regularly partner with design and marketing agencies, including white-label work under your brand.', 'devfolio' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php echo esc_html__( 'What does a typical project cost?', 'devfolio' ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Marketing sites usually start around $1,500 and custom builds from $4,500. You get a fixed quote before any work begins.', 'devfolio' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php echo esc_html__( 'Do you offer support after launch?', 'devfolio' ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Every project includes a support window, and monthly care plans are available for updates, monitoring and improvements.', 'devfolio' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php echo esc_html__( 'Which time zones do you work in?', 'devfolio' ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html__( 'I work remotely with clients worldwide and keep a few hours of overlap with Europe and North America every day.', 'devfolio' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
