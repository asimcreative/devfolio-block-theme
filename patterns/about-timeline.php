<?php
/**
 * Title: About with timeline
 * Slug: devfolio/about-timeline
 * Categories: devfolio, about
 * Keywords: about, bio, experience, timeline, resume
 * Viewport width: 1400
 * Description: Short biography with skills badges and buttons, next to a career timeline.
 *
 * @package Devfolio
 * @since 1.0.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'About', 'devfolio' ); ?>"},"anchor":"about","tagName":"section","align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section id="about" class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"45%"} -->
<div class="wp-block-column" style="flex-basis:45%"><!-- wp:paragraph {"className":"is-style-devfolio-eyebrow"} -->
<p class="is-style-devfolio-eyebrow"><?php echo esc_html__( 'About', 'devfolio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"fontSize":"xx-large"} -->
<h2 class="wp-block-heading has-xx-large-font-size"><?php echo esc_html__( 'A developer who sweats the details, so you don’t have to.', 'devfolio' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"contrast-2","fontSize":"large"} -->
<p class="has-contrast-2-color has-text-color has-large-font-size"><?php echo esc_html__( 'I have spent the last eight years building websites and web applications for startups, agencies and established businesses. I care about clean code, fast pages and interfaces people actually enjoy using.', 'devfolio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"contrast-2"} -->
<p class="has-contrast-2-color has-text-color"><?php echo esc_html__( 'Today I run a small studio, partner with agencies on complex builds and still write code every single day.', 'devfolio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10","margin":{"top":"var:preset|spacing|30"}}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--30)"><!-- wp:paragraph {"className":"is-style-devfolio-badge"} -->
<p class="is-style-devfolio-badge">Laravel</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-devfolio-badge"} -->
<p class="is-style-devfolio-badge">React</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-devfolio-badge"} -->
<p class="is-style-devfolio-badge">WordPress</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-devfolio-badge"} -->
<p class="is-style-devfolio-badge">Accessibility</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-devfolio-badge"} -->
<p class="is-style-devfolio-badge">Performance</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|20","margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Download CV', 'devfolio' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'GitHub profile', 'devfolio' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"55%"} -->
<div class="wp-block-column" style="flex-basis:55%"><!-- wp:group {"className":"is-style-devfolio-timeline","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-devfolio-timeline"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10","padding":{"bottom":"var:preset|spacing|40"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:paragraph {"textColor":"accent","fontSize":"x-small","fontFamily":"mono"} -->
<p class="has-accent-color has-text-color has-x-small-font-size has-mono-font-family">2022 — <?php echo esc_html__( 'Present', 'devfolio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Founder and lead developer', 'devfolio' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"contrast","style":{"typography":{"fontWeight":"500"}},"fontSize":"small"} -->
<p class="has-contrast-color has-text-color has-small-font-size" style="font-weight:500"><?php echo esc_html__( 'Your Studio', 'devfolio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"contrast-2","fontSize":"small"} -->
<p class="has-contrast-2-color has-text-color has-small-font-size"><?php echo esc_html__( 'Leading a small remote team building custom web apps, WordPress platforms and e-commerce stores for clients worldwide.', 'devfolio' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10","padding":{"bottom":"var:preset|spacing|40"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:paragraph {"textColor":"accent","fontSize":"x-small","fontFamily":"mono"} -->
<p class="has-accent-color has-text-color has-x-small-font-size has-mono-font-family">2019 — 2022</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Senior full-stack developer', 'devfolio' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"contrast","style":{"typography":{"fontWeight":"500"}},"fontSize":"small"} -->
<p class="has-contrast-color has-text-color has-small-font-size" style="font-weight:500"><?php echo esc_html__( 'Product agency', 'devfolio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"contrast-2","fontSize":"small"} -->
<p class="has-contrast-2-color has-text-color has-small-font-size"><?php echo esc_html__( 'Shipped SaaS products end to end, introduced automated testing and cut deployment time from hours to minutes.', 'devfolio' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10","padding":{"bottom":"var:preset|spacing|40"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:paragraph {"textColor":"accent","fontSize":"x-small","fontFamily":"mono"} -->
<p class="has-accent-color has-text-color has-x-small-font-size has-mono-font-family">2017 — 2019</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'WordPress developer', 'devfolio' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"contrast","style":{"typography":{"fontWeight":"500"}},"fontSize":"small"} -->
<p class="has-contrast-color has-text-color has-small-font-size" style="font-weight:500"><?php echo esc_html__( 'Digital agency', 'devfolio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"contrast-2","fontSize":"small"} -->
<p class="has-contrast-2-color has-text-color has-small-font-size"><?php echo esc_html__( 'Built more than sixty marketing sites and custom themes, and mentored junior developers.', 'devfolio' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10","padding":{"bottom":"var:preset|spacing|40"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:paragraph {"textColor":"accent","fontSize":"x-small","fontFamily":"mono"} -->
<p class="has-accent-color has-text-color has-x-small-font-size has-mono-font-family">2016</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'First line of production code', 'devfolio' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"contrast","style":{"typography":{"fontWeight":"500"}},"fontSize":"small"} -->
<p class="has-contrast-color has-text-color has-small-font-size" style="font-weight:500"><?php echo esc_html__( 'Freelance', 'devfolio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"contrast-2","fontSize":"small"} -->
<p class="has-contrast-2-color has-text-color has-small-font-size"><?php echo esc_html__( 'Started freelancing while studying computer science, and never looked back.', 'devfolio' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
