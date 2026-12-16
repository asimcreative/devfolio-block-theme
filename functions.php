<?php
/**
 * Devfolio functions and definitions.
 *
 * Devfolio is a block theme: templates, colors and typography live in
 * theme.json, /templates, /parts and /patterns. This file only wires up
 * the few things theme.json cannot do on its own.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Devfolio
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'devfolio_setup' ) ) :
	/**
	 * Loads the theme stylesheet inside the block editors.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	function devfolio_setup() {
		add_editor_style( 'assets/css/theme.css' );
	}
endif;
add_action( 'after_setup_theme', 'devfolio_setup' );

if ( ! function_exists( 'devfolio_enqueue_styles' ) ) :
	/**
	 * Enqueues the theme stylesheet on the front end.
	 *
	 * The file is small, so WordPress is allowed to inline it instead of
	 * making a separate, render-blocking request.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	function devfolio_enqueue_styles() {
		wp_register_style(
			'devfolio-theme',
			get_theme_file_uri( 'assets/css/theme.css' ),
			array(),
			wp_get_theme( get_template() )->get( 'Version' )
		);
		wp_style_add_data( 'devfolio-theme', 'path', get_theme_file_path( 'assets/css/theme.css' ) );
		wp_enqueue_style( 'devfolio-theme' );
	}
endif;
add_action( 'wp_enqueue_scripts', 'devfolio_enqueue_styles' );

if ( ! function_exists( 'devfolio_register_pattern_categories' ) ) :
	/**
	 * Registers the pattern categories used by the files in /patterns.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	function devfolio_register_pattern_categories() {
		register_block_pattern_category(
			'devfolio',
			array(
				'label'       => _x( 'Devfolio', 'Block pattern category', 'devfolio' ),
				'description' => __( 'Sections for developer portfolios and studio sites.', 'devfolio' ),
			)
		);

		register_block_pattern_category(
			'devfolio-pages',
			array(
				'label'       => _x( 'Devfolio pages', 'Block pattern category', 'devfolio' ),
				'description' => __( 'Complete page layouts built from Devfolio sections.', 'devfolio' ),
			)
		);
	}
endif;
add_action( 'init', 'devfolio_register_pattern_categories' );

if ( ! function_exists( 'devfolio_register_block_styles' ) ) :
	/**
	 * Registers block style variations. Their CSS lives in assets/css/theme.css.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	function devfolio_register_block_styles() {
		$block_styles = array(
			'core/group'      => array(
				'devfolio-card'        => _x( 'Card', 'Block style label', 'devfolio' ),
				'devfolio-card-accent' => _x( 'Card (highlighted)', 'Block style label', 'devfolio' ),
				'devfolio-window'      => _x( 'Code window', 'Block style label', 'devfolio' ),
				'devfolio-grid'        => _x( 'Grid backdrop', 'Block style label', 'devfolio' ),
				'devfolio-timeline'    => _x( 'Timeline', 'Block style label', 'devfolio' ),
			),
			'core/paragraph'  => array(
				'devfolio-eyebrow' => _x( 'Eyebrow', 'Block style label', 'devfolio' ),
				'devfolio-badge'   => _x( 'Badge', 'Block style label', 'devfolio' ),
				'devfolio-status'  => _x( 'Status', 'Block style label', 'devfolio' ),
				'devfolio-avatar'  => _x( 'Avatar initials', 'Block style label', 'devfolio' ),
			),
			'core/heading'    => array(
				'devfolio-gradient-text' => _x( 'Gradient text', 'Block style label', 'devfolio' ),
			),
			'core/list'       => array(
				'devfolio-checklist' => _x( 'Checklist', 'Block style label', 'devfolio' ),
			),
			'core/image'      => array(
				'devfolio-framed' => _x( 'Framed', 'Block style label', 'devfolio' ),
			),
			'core/site-title' => array(
				'devfolio-prompt' => _x( 'Prompt', 'Block style label', 'devfolio' ),
			),
		);

		foreach ( $block_styles as $block_name => $styles ) {
			foreach ( $styles as $style_name => $style_label ) {
				register_block_style(
					$block_name,
					array(
						'name'  => $style_name,
						'label' => $style_label,
					)
				);
			}
		}
	}
endif;
add_action( 'init', 'devfolio_register_block_styles' );
