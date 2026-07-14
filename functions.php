<?php
/**
 * StackMar Technologies functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package StackMar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// Define theme directory constant.
define( 'STACKMAR_THEME_DIR', get_template_directory() );
define( 'STACKMAR_THEME_URI', get_template_directory_uri() );

// Theme Setup settings (Theme support, menus, image sizes).
require_once STACKMAR_THEME_DIR . '/inc/setup.php';

// Styles and scripts enqueue setup.
require_once STACKMAR_THEME_DIR . '/inc/enqueue.php';

// SEO functions (meta tags, OG, Twitter Cards, JSON-LD, breadcrumbs).
require_once STACKMAR_THEME_DIR . '/inc/seo.php';
