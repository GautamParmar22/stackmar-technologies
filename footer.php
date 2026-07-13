<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the main content area and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package StackMar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// Load the site footer component.
get_template_part( 'template-parts/footer/site-footer' );
?>

<script>
	// Initialize Scroll Animations (AOS library configuration)
	if (typeof AOS !== 'undefined') {
		AOS.init({
			once: true,
			duration: 800,
			easing: 'ease-out-cubic'
		});
	}
</script>

<?php wp_footer(); ?>
</body>
</html>
