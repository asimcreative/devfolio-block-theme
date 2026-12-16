<?php
/**
 * Title: Blog header
 * Slug: devfolio/hidden-blog-header
 * Categories: devfolio
 * Inserter: no
 * Description: Intro heading used above the list of posts on the blog page.
 *
 * @package Devfolio
 * @since 1.0.0
 */

?>
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|20","margin":{"bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"720px","justifyContent":"left"}} -->
<div class="wp-block-group alignwide" style="margin-bottom:var(--wp--preset--spacing--50)"><!-- wp:paragraph {"className":"is-style-devfolio-eyebrow"} -->
<p class="is-style-devfolio-eyebrow"><?php echo esc_html__( 'Writing', 'devfolio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"fontSize":"xx-large"} -->
<h1 class="wp-block-heading has-xx-large-font-size"><?php echo esc_html__( 'Notes on building for the web', 'devfolio' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"contrast-2","fontSize":"large"} -->
<p class="has-contrast-2-color has-text-color has-large-font-size"><?php echo esc_html__( 'Articles, case notes and lessons learned from shipping real projects.', 'devfolio' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
