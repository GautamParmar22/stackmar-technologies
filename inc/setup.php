<?php
/**
 * Theme basic setup and theme supports.
 *
 * @package StackMar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! function_exists( 'stackmar_setup' ) ) {
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 */
	function stackmar_setup() {
		// Make theme translation ready.
		load_theme_textdomain( 'stackmar', STACKMAR_THEME_DIR . '/languages' );

		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		// Let WordPress manage the document title.
		add_theme_support( 'title-tag' );

		// Enable support for Post Thumbnails on posts and pages.
		add_theme_support( 'post-thumbnails' );

		// Register theme navigation menus.
		register_nav_menus(
			array(
				'primary' => esc_html__( 'Primary Menu', 'stackmar' ),
			)
		);

		// Switch default core markup for search form, comment form, and comments to output valid HTML5.
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
			)
		);

		// Add theme support for selective refresh for widgets.
		add_theme_support( 'customize-selective-refresh-widgets' );

		// Define custom image sizes used in theme.
		add_image_size( 'solution-thumb', 600, 400, true );
		add_image_size( 'blog-thumb', 800, 500, true );
	}
}
add_action( 'after_setup_theme', 'stackmar_setup' );

/**
 * Add CSS classes to menu list items (li) to support Bootstrap structures.
 *
 * @param array    $classes The CSS classes that are applied to the menu item's <li> element.
 * @param WP_Post  $item    The current menu item.
 * @param stdClass $args    An object of wp_nav_menu() arguments.
 * @return array
 */
function stackmar_nav_menu_css_class( $classes, $item, $args ) {
	if ( 'primary' === $args->theme_location ) {
		$classes[] = 'nav-item';
	}
	return $classes;
}
add_filter( 'nav_menu_css_class', 'stackmar_nav_menu_css_class', 10, 3 );

/**
 * Add CSS classes to menu item links (a) to support Bootstrap navigation.
 *
 * @param array    $atts The HTML attributes applied to the menu item's <a> element.
 * @param WP_Post  $item The current menu item.
 * @param stdClass $args An object of wp_nav_menu() arguments.
 * @return array
 */
function stackmar_nav_menu_link_attributes( $atts, $item, $args ) {
	if ( 'primary' === $args->theme_location ) {
		$atts['class'] = isset( $atts['class'] ) ? $atts['class'] . ' nav-link' : 'nav-link';
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'stackmar_nav_menu_link_attributes', 10, 3 );

/**
 * Register Custom Post Type for Case Studies.
 */
function stackmar_register_case_study_cpt() {
	$labels = array(
		'name'               => _x( 'Case Studies', 'post type general name', 'stackmar' ),
		'singular_name'      => _x( 'Case Study', 'post type singular name', 'stackmar' ),
		'menu_name'          => _x( 'Case Studies', 'admin menu', 'stackmar' ),
		'name_admin_bar'     => _x( 'Case Study', 'add new on admin bar', 'stackmar' ),
		'add_new'            => _x( 'Add New', 'case study', 'stackmar' ),
		'add_new_item'       => __( 'Add New Case Study', 'stackmar' ),
		'new_item'           => __( 'New Case Study', 'stackmar' ),
		'edit_item'          => __( 'Edit Case Study', 'stackmar' ),
		'view_item'          => __( 'View Case Study', 'stackmar' ),
		'all_items'          => __( 'All Case Studies', 'stackmar' ),
		'search_items'       => __( 'Search Case Studies', 'stackmar' ),
		'parent_item_colon'  => __( 'Parent Case Studies:', 'stackmar' ),
		'not_found'          => __( 'No case studies found.', 'stackmar' ),
		'not_found_in_trash' => __( 'No case studies found in Trash.', 'stackmar' ),
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => array( 'slug' => 'case-studies' ),
		'capability_type'    => 'post',
		'has_archive'        => true,
		'hierarchical'       => false,
		'menu_position'      => 5,
		'menu_icon'          => 'dashicons-portfolio',
		'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
		'show_in_rest'       => true, // Enables Gutenberg editor support
	);

	register_post_type( 'case-study', $args );
}
add_action( 'init', 'stackmar_register_case_study_cpt' );


