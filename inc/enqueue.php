<?php
/**
 * Styles and scripts enqueuing handler.
 *
 * @package StackMar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! function_exists( 'stackmar_enqueue_assets' ) ) {
	/**
	 * Enqueue theme styles and scripts.
	 */
	function stackmar_enqueue_assets() {
		// 1. Enqueue CSS styles.
		// Bootstrap 5 CSS via CDN (matches static build, leverages browser caching, keeps theme lightweight).
		wp_enqueue_style(
			'bootstrap',
			'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css',
			array(),
			'5.3.0'
		);

		// Bootstrap Icons via CDN.
		wp_enqueue_style(
			'bootstrap-icons',
			'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css',
			array(),
			'1.10.0'
		);

		// AOS Animation Library CSS.
		wp_enqueue_style(
			'aos',
			'https://unpkg.com/aos@2.3.1/dist/aos.css',
			array(),
			'2.3.1'
		);

		// Main Theme Style (style.css at theme root, which imports assets/css/style.css).
		wp_enqueue_style(
			'stackmar-style',
			get_stylesheet_uri(),
			array( 'bootstrap', 'bootstrap-icons', 'aos' ),
			filemtime( STACKMAR_THEME_DIR . '/style.css' )
		);

		// Responsive CSS modifications.
		wp_enqueue_style(
			'stackmar-responsive',
			get_theme_file_uri( '/assets/css/responsive.css' ),
			array( 'stackmar-style' ),
			filemtime( STACKMAR_THEME_DIR . '/assets/css/responsive.css' )
		);

		// 2. Enqueue JavaScript scripts.
		// Bootstrap Bundle JS (includes Popper) via CDN.
		wp_enqueue_script(
			'bootstrap-bundle',
			'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js',
			array(),
			'5.3.0',
			true
		);

		// AOS JS via CDN.
		wp_enqueue_script(
			'aos-js',
			'https://unpkg.com/aos@2.3.1/dist/aos.js',
			array(),
			'2.3.1',
			true
		);

		// Custom theme scripts (loaded with defer strategy).
		wp_enqueue_script(
			'stackmar-main',
			get_theme_file_uri( '/assets/js/main.js' ),
			array( 'bootstrap-bundle', 'aos-js' ),
			filemtime( STACKMAR_THEME_DIR . '/assets/js/main.js' ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'stackmar_enqueue_assets' );

/**
 * Filter script tag to ensure defer is added to stackmar-main script for older WP compatibility (if any).
 * WP 6.3+ respects the 'strategy' argument, but this filter guarantees defer.
 */
add_filter(
	'script_loader_tag',
	function( $tag, $handle ) {
		if ( 'stackmar-main' !== $handle ) {
			return $tag;
		}
		if ( false === strpos( $tag, 'defer' ) ) {
			return str_replace( ' src', ' defer src', $tag );
		}
		return $tag;
	},
	10,
	2
);
