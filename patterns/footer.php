<?php
/**
 * Title: Footer
 * Slug: devfolio/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Viewport width: 1400
 * Description: Footer with a short bio, social links, three link columns and the theme credit.
 *
 * @package Devfolio
 * @since 1.0.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Footer', 'Name of the footer group', 'devfolio' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|40"},"margin":{"top":"0"}},"border":{"top":{"color":"var:preset|color|border","width":"1px","style":"solid"}}},"backgroundColor":"base-2","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-2-background-color has-background" style="border-top-color:var(--wp--preset--color--border);border-top-style:solid;border-top-width:1px;margin-top:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:site-title {"level":0,"className":"is-style-devfolio-prompt"} /-->

<!-- wp:paragraph {"textColor":"contrast-2","fontSize":"small"} -->
<p class="has-contrast-2-color has-text-color has-small-font-size"><?php echo esc_html__( 'Independent developer building fast, accessible websites and web apps for startups, agencies and growing businesses.', 'devfolio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:social-links {"className":"is-style-logos-only","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|30"}}}} -->
<ul class="wp-block-social-links is-style-logos-only"><!-- wp:social-link {"url":"#","service":"github"} /-->

<!-- wp:social-link {"url":"#","service":"linkedin"} /-->

<!-- wp:social-link {"url":"#","service":"x"} /-->

<!-- wp:social-link {"url":"#","service":"dribbble"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"is-style-devfolio-eyebrow"} -->
<p class="is-style-devfolio-eyebrow"><?php echo esc_html__( 'Explore', 'devfolio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"devfolio-link-list","fontSize":"small"} -->
<ul class="wp-block-list devfolio-link-list has-small-font-size"><!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/#work' ) ); ?>"><?php echo esc_html__( 'Selected work', 'devfolio' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/#services' ) ); ?>"><?php echo esc_html__( 'Services', 'devfolio' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/#about' ) ); ?>"><?php echo esc_html__( 'About', 'devfolio' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/#writing' ) ); ?>"><?php echo esc_html__( 'Writing', 'devfolio' ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"is-style-devfolio-eyebrow"} -->
<p class="is-style-devfolio-eyebrow"><?php echo esc_html__( 'Services', 'devfolio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"devfolio-link-list","fontSize":"small"} -->
<ul class="wp-block-list devfolio-link-list has-small-font-size"><!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/#services' ) ); ?>"><?php echo esc_html__( 'Web applications', 'devfolio' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/#services' ) ); ?>"><?php echo esc_html__( 'WordPress development', 'devfolio' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/#services' ) ); ?>"><?php echo esc_html__( 'E-commerce', 'devfolio' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/#services' ) ); ?>"><?php echo esc_html__( 'Performance audits', 'devfolio' ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"is-style-devfolio-eyebrow"} -->
<p class="is-style-devfolio-eyebrow"><?php echo esc_html__( 'Contact', 'devfolio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"devfolio-link-list","fontSize":"small"} -->
<ul class="wp-block-list devfolio-link-list has-small-font-size"><!-- wp:list-item -->
<li><a href="mailto:hello@example.com">hello@example.com</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php echo esc_html__( 'Start a project', 'devfolio' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( 'Remote, worldwide', 'devfolio' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"},"padding":{"top":"var:preset|spacing|30"}},"border":{"top":{"color":"var:preset|color|border","width":"1px","style":"solid"}}},"textColor":"contrast-2","fontSize":"x-small","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide has-contrast-2-color has-text-color has-x-small-font-size" style="border-top-color:var(--wp--preset--color--border);border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--60);padding-top:var(--wp--preset--spacing--30)"><!-- wp:paragraph -->
<p>
<?php
printf(
	/* translators: %s: Current year. */
	esc_html__( '© %s. All rights reserved.', 'devfolio' ),
	esc_html( gmdate( 'Y' ) )
);
?>
</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>
<?php
printf(
	/* translators: %s: Link to the theme author's website. */
	esc_html__( 'Theme by %s', 'devfolio' ),
	'<a href="' . esc_url( 'https://www.asimsaleem.dev' ) . '">Asim Saleem</a>'
);
?>
</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
