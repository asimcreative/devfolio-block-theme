<?php
/**
 * Title: 404 content
 * Slug: devfolio/hidden-404
 * Categories: devfolio
 * Inserter: no
 * Description: Content for the 404 template: a large status code, a short message, search and a link back home.
 *
 * @package Devfolio
 * @since 1.0.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Not found', 'Name of the 404 content group', 'devfolio' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"620px"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-devfolio-eyebrow"} -->
<p class="is-style-devfolio-eyebrow"><?php echo esc_html__( 'Error 404', 'devfolio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"is-style-devfolio-gradient-text","style":{"typography":{"lineHeight":"1.05","letterSpacing":"-0.05em"}},"fontSize":"display"} -->
<h1 class="wp-block-heading is-style-devfolio-gradient-text has-display-font-size" style="letter-spacing:-0.05em;line-height:1.05"><?php echo esc_html__( 'Page not found.', 'devfolio' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"contrast-2","fontSize":"large"} -->
<p class="has-contrast-2-color has-text-color has-large-font-size"><?php echo esc_html__( 'The page you are looking for has moved, been renamed or never existed. Try a search, or head back to the homepage.', 'devfolio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php echo esc_attr__( 'Search', 'devfolio' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr__( 'Search the site…', 'devfolio' ); ?>","buttonText":"<?php echo esc_attr__( 'Search', 'devfolio' ); ?>","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} /-->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--30)"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html__( '← Back to the homepage', 'devfolio' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
