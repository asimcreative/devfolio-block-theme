<?php
/**
 * Title: Featured projects
 * Slug: devfolio/featured-projects
 * Categories: devfolio, portfolio
 * Keywords: projects, work, case study, portfolio
 * Viewport width: 1400
 * Description: A highlighted case study with results, followed by two project cards. Uses illustrated placeholders you can replace with screenshots.
 *
 * @package Devfolio
 * @since 1.0.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Featured projects', 'devfolio' ); ?>"},"anchor":"work","tagName":"section","align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}},"border":{"top":{"color":"var:preset|color|border","width":"1px","style":"solid"},"bottom":{"color":"var:preset|color|border","width":"1px","style":"solid"}}},"backgroundColor":"base-2","layout":{"type":"constrained"}} -->
<section id="work" class="wp-block-group alignfull has-base-2-background-color has-background" style="border-top-color:var(--wp--preset--color--border);border-top-style:solid;border-top-width:1px;border-bottom-color:var(--wp--preset--color--border);border-bottom-style:solid;border-bottom-width:1px;margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|20","margin":{"bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"640px","justifyContent":"left"}} -->
<div class="wp-block-group alignwide" style="margin-bottom:var(--wp--preset--spacing--50)"><!-- wp:paragraph {"className":"is-style-devfolio-eyebrow"} -->
<p class="is-style-devfolio-eyebrow"><?php echo esc_html__( 'Selected work', 'devfolio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"fontSize":"xx-large"} -->
<h2 class="wp-block-heading has-xx-large-font-size"><?php echo esc_html__( 'Case studies with real, measurable outcomes', 'devfolio' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"contrast-2","fontSize":"large"} -->
<p class="has-contrast-2-color has-text-color has-large-font-size"><?php echo esc_html__( 'A few recent projects. Each one started with a business problem and ended with numbers worth sharing.', 'devfolio' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"is-style-devfolio-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","right":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30"}}},"backgroundColor":"base","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide is-style-devfolio-card has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"58%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:58%"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"is-style-devfolio-framed"} -->
<figure class="wp-block-image is-style-devfolio-framed size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/project-dashboard.svg' ) ); ?>" alt="<?php echo esc_attr__( 'Illustration of an analytics dashboard with charts and key metrics', 'devfolio' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"42%","style":{"spacing":{"padding":{"right":"var:preset|spacing|20"}}}} -->
<div class="wp-block-column is-vertically-aligned-center" style="padding-right:var(--wp--preset--spacing--20);flex-basis:42%"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-devfolio-badge"} -->
<p class="is-style-devfolio-badge">Laravel</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-devfolio-badge"} -->
<p class="is-style-devfolio-badge">Vue</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-devfolio-badge"} -->
<p class="is-style-devfolio-badge">PostgreSQL</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading {"level":3,"fontSize":"x-large","style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
<h3 class="wp-block-heading has-x-large-font-size" style="margin-top:var(--wp--preset--spacing--30)"><?php echo esc_html__( 'Ledgerly: real-time finance dashboard', 'devfolio' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"contrast-2","fontSize":"medium"} -->
<p class="has-contrast-2-color has-text-color has-medium-font-size"><?php echo esc_html__( 'Rebuilt a slow reporting tool as a live dashboard for 12,000 small businesses, with background jobs, caching and a cleaner data model.', 'devfolio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40","margin":{"top":"var:preset|spacing|30"}}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--30)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"textColor":"accent","style":{"typography":{"fontWeight":"700"}},"fontSize":"x-large","fontFamily":"heading"} -->
<p class="has-accent-color has-text-color has-x-large-font-size has-heading-font-family" style="font-weight:700">-82%</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"contrast-2","fontSize":"x-small"} -->
<p class="has-contrast-2-color has-text-color has-x-small-font-size"><?php echo esc_html__( 'page load time', 'devfolio' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"textColor":"accent","style":{"typography":{"fontWeight":"700"}},"fontSize":"x-large","fontFamily":"heading"} -->
<p class="has-accent-color has-text-color has-x-large-font-size has-heading-font-family" style="font-weight:700">3x</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"contrast-2","fontSize":"x-small"} -->
<p class="has-contrast-2-color has-text-color has-x-small-font-size"><?php echo esc_html__( 'daily active users', 'devfolio' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"fontSize":"small"} -->
<p class="has-small-font-size" style="font-weight:600"><a href="#"><?php echo esc_html__( 'Read the case study', 'devfolio' ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|30"},"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|30"}}}} -->
<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--30)"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-devfolio-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","right":"var:preset|spacing|30","bottom":"var:preset|spacing|40","left":"var:preset|spacing|30"},"blockGap":"var:preset|spacing|20"}},"backgroundColor":"base","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-devfolio-card has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--30)"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"is-style-devfolio-framed"} -->
<figure class="wp-block-image is-style-devfolio-framed size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/project-storefront.svg' ) ); ?>" alt="<?php echo esc_attr__( 'Illustration of an online storefront with a product grid', 'devfolio' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-devfolio-badge"} -->
<p class="is-style-devfolio-badge">WooCommerce</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-devfolio-badge"} -->
<p class="is-style-devfolio-badge">Next.js</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-devfolio-badge"} -->
<p class="is-style-devfolio-badge">Stripe</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading {"level":3,"fontSize":"x-large","style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
<h3 class="wp-block-heading has-x-large-font-size" style="margin-top:var(--wp--preset--spacing--30)"><?php echo esc_html__( 'Northwind Supply: headless storefront', 'devfolio' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"contrast-2","fontSize":"medium"} -->
<p class="has-contrast-2-color has-text-color has-medium-font-size"><?php echo esc_html__( 'Moved a 4,000-product catalogue to a headless storefront with instant search and a one-page checkout.', 'devfolio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"fontSize":"small"} -->
<p class="has-small-font-size" style="font-weight:600"><a href="#"><?php echo esc_html__( 'Read the case study', 'devfolio' ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-devfolio-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","right":"var:preset|spacing|30","bottom":"var:preset|spacing|40","left":"var:preset|spacing|30"},"blockGap":"var:preset|spacing|20"}},"backgroundColor":"base","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-devfolio-card has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--30)"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"is-style-devfolio-framed"} -->
<figure class="wp-block-image is-style-devfolio-framed size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/project-mobile.svg' ) ); ?>" alt="<?php echo esc_attr__( 'Illustration of a mobile app showing a job schedule', 'devfolio' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-devfolio-badge"} -->
<p class="is-style-devfolio-badge">React Native</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-devfolio-badge"} -->
<p class="is-style-devfolio-badge">Node.js</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-devfolio-badge"} -->
<p class="is-style-devfolio-badge">AWS</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading {"level":3,"fontSize":"x-large","style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
<h3 class="wp-block-heading has-x-large-font-size" style="margin-top:var(--wp--preset--spacing--30)"><?php echo esc_html__( 'Pulse: field service app', 'devfolio' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"contrast-2","fontSize":"medium"} -->
<p class="has-contrast-2-color has-text-color has-medium-font-size"><?php echo esc_html__( 'An offline-first scheduling app that helps 300 technicians plan routes, log jobs and get paid faster.', 'devfolio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"fontSize":"small"} -->
<p class="has-small-font-size" style="font-weight:600"><a href="#"><?php echo esc_html__( 'Read the case study', 'devfolio' ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
