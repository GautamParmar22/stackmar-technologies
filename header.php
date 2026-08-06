<?php
/**
 * The header template for our theme.
 *
 * This is the template that displays all of the <head> section and everything up until <main>
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package StackMar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<script>
		(function() {
			const savedMode = localStorage.getItem('darkMode');
			if (savedMode === 'true' || (!savedMode && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
				document.documentElement.classList.add('dark-mode');
				document.addEventListener('DOMContentLoaded', () => {
					document.body.classList.add('dark-mode');
				});
			}
		})();
	</script>
	<?php
	// SEO meta tags (description, keywords, canonical, OG, Twitter Cards) are output via inc/seo.php.
	// JSON-LD structured data (Organization, BreadcrumbList, FAQ, Article) is also output via inc/seo.php.
	wp_head();
	?>
</head>
<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>

	<!-- Skip to main content link for accessibility -->
	<a class="skip-link screen-reader-text" href="#main-content"><?php esc_html_e( 'Skip to main content', 'stackmar' ); ?></a>

	<!-- Scroll Progress Bar -->
	<div id="scroll-progress" aria-hidden="true"></div>

	<?php
	// Load the site header component.
	get_template_part( 'template-parts/header/site-header' );
	?>
