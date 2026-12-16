<?php
/**
 * Title: No results
 * Slug: devfolio/hidden-no-results
 * Categories: devfolio
 * Inserter: no
 * Description: Message and search form shown when a query returns no posts.
 *
 * @package Devfolio
 * @since 1.0.0
 */

?>
<!-- wp:group {"className":"is-style-devfolio-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|40","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"560px"}} -->
<div class="wp-block-group is-style-devfolio-card" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"textAlign":"center","fontSize":"large"} -->
<h2 class="wp-block-heading has-text-align-center has-large-font-size"><?php echo esc_html__( 'Nothing here yet', 'devfolio' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","textColor":"contrast-2"} -->
<p class="has-text-align-center has-contrast-2-color has-text-color"><?php echo esc_html__( 'No posts matched. Try different keywords or browse the latest writing instead.', 'devfolio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php echo esc_attr__( 'Search', 'devfolio' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr__( 'Search the site…', 'devfolio' ); ?>","buttonText":"<?php echo esc_attr__( 'Search', 'devfolio' ); ?>"} /--></div>
<!-- /wp:group -->
