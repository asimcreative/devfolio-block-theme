<?php
/**
 * Title: Hero: developer intro
 * Slug: devfolio/hero
 * Categories: devfolio, banner
 * Keywords: hero, intro, header, code
 * Viewport width: 1400
 * Description: Large introduction with availability status, headline, call-to-action buttons and a code window showing a developer profile.
 *
 * @package Devfolio
 * @since 1.0.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Hero', 'devfolio' ); ?>"},"tagName":"section","align":"full","className":"is-style-devfolio-grid","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull is-style-devfolio-grid" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"56%","style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:56%"><!-- wp:paragraph {"className":"is-style-devfolio-status"} -->
<p class="is-style-devfolio-status"><?php echo esc_html__( 'Available for new projects', 'devfolio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"style":{"typography":{"lineHeight":"1.04","letterSpacing":"-0.04em"}},"fontSize":"display"} -->
<h1 class="wp-block-heading has-display-font-size" style="letter-spacing:-0.04em;line-height:1.04"><?php
printf(
	/* translators: %s: Highlighted words in the headline. */
	esc_html__( 'I design and build %s software for the web.', 'devfolio' ),
	'<mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color">' . esc_html__( 'fast, reliable', 'devfolio' ) . '</mark>'
);
?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"contrast-2","fontSize":"large"} -->
<p class="has-contrast-2-color has-text-color has-large-font-size"><?php echo esc_html__( 'Full-stack developer helping startups and agencies ship polished websites, web apps and online stores, from the first commit to production and beyond.', 'devfolio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/#work' ) ); ?>"><?php echo esc_html__( 'View selected work', 'devfolio' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php echo esc_html__( 'Get in touch', 'devfolio' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40","margin":{"top":"var:preset|spacing|20"}}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--20)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}},"fontSize":"large","fontFamily":"heading"} -->
<p class="has-large-font-size has-heading-font-family" style="font-weight:700">8+</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"contrast-2","fontSize":"x-small"} -->
<p class="has-contrast-2-color has-text-color has-x-small-font-size"><?php echo esc_html__( 'years building for the web', 'devfolio' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}},"fontSize":"large","fontFamily":"heading"} -->
<p class="has-large-font-size has-heading-font-family" style="font-weight:700">120+</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"contrast-2","fontSize":"x-small"} -->
<p class="has-contrast-2-color has-text-color has-x-small-font-size"><?php echo esc_html__( 'projects shipped', 'devfolio' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"44%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:44%"><!-- wp:group {"className":"is-style-devfolio-window","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-devfolio-window"><!-- wp:code {"textColor":"contrast-2"} -->
<pre class="wp-block-code has-contrast-2-color has-text-color"><code><em><mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-contrast-2-color">// developer.ts</mark></em>
<mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-2-color">const</mark> <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-contrast-color">developer</mark> = {
  name: <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color">"<?php echo esc_html__( 'Your Name', 'devfolio' ); ?>"</mark>,
  role: <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color">"<?php echo esc_html__( 'Full-stack developer', 'devfolio' ); ?>"</mark>,
  stack: &#91;<mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color">"Laravel"</mark>, <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color">"React"</mark>, <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color">"WordPress"</mark>],
  timezone: <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color">"UTC+5"</mark>,
  available: <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-2-color">true</mark>,
};

<mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-contrast-color">developer</mark>.<mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-contrast-color">ship</mark>(<mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color">"<?php echo esc_html__( 'your next big idea', 'devfolio' ); ?>"</mark>);</code></pre>
<!-- /wp:code --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
