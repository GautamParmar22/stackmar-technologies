<?php
/**
 * Site Footer component.
 *
 * Displays the footer section of the theme.
 *
 * @package StackMar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// Support Customizer-based logo fallback.
$logo_url = get_theme_file_uri( '/assets/images/logo.png' );
if ( has_custom_logo() ) {
	$custom_logo_id = get_theme_mod( 'custom_logo' );
	$logo_data      = wp_get_attachment_image_src( $custom_logo_id, 'full' );
	if ( $logo_data ) {
		$logo_url = $logo_data[0];
	}
}
?>
<!-- Footer -->
<footer class="footer-premium">
	<div class="container">
		<div class="row g-4 mb-5">
			<div class="col-lg-4">
				<a class="navbar-brand text-white mb-3" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php bloginfo( 'name' ); ?> Logo" class="logo-img">
				</a>
				<p class="text-white-50 mt-3"><?php esc_html_e( 'Premium software engineering agency specializing in custom Laravel backends, WordPress design, and eCommerce storefront optimizations.', 'stackmar' ); ?></p>
			</div>
			<div class="col-6 col-md-3 col-lg-2">
				<h5><?php esc_html_e( 'Navigation', 'stackmar' ); ?></h5>
				<ul class="list-unstyled">
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer-link"><?php esc_html_e( 'Home', 'stackmar' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="footer-link"><?php esc_html_e( 'About Us', 'stackmar' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="footer-link"><?php esc_html_e( 'Services', 'stackmar' ); ?></a></li>
					<li><a href="<?php echo esc_url( get_post_type_archive_link( 'case-study' ) ); ?>" class="footer-link"><?php esc_html_e( 'Case Studies', 'stackmar' ); ?></a></li>
				</ul>
			</div>
			<div class="col-6 col-md-3 col-lg-2">
				<h5><?php esc_html_e( 'Services', 'stackmar' ); ?></h5>
				<ul class="list-unstyled">
					<li><a href="<?php echo esc_url( home_url( '/services' ) ); ?>" class="footer-link"><?php esc_html_e( 'Laravel Dev', 'stackmar' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/services' ) ); ?>" class="footer-link"><?php esc_html_e( 'WordPress Setup', 'stackmar' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/services' ) ); ?>" class="footer-link"><?php esc_html_e( 'WooCommerce', 'stackmar' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/services' ) ); ?>" class="footer-link"><?php esc_html_e( 'Shopify Setup', 'stackmar' ); ?></a></li>
				</ul>
			</div>
			<div class="col-lg-4">
				<h5><?php esc_html_e( 'Newsletter', 'stackmar' ); ?></h5>
				<p class="text-white-50 small mb-3"><?php esc_html_e( 'Subscribe to our newsletter to receive the latest updates, engineering tips, and speed optimization guides.', 'stackmar' ); ?></p>
				<div class="input-group">
					<input type="email" class="form-control-premium py-2 px-3 border-0 bg-secondary-subtle" placeholder="<?php esc_attr_e( 'Your Email', 'stackmar' ); ?>" aria-label="<?php esc_attr_e( 'Your Email', 'stackmar' ); ?>" style="border-radius: var(--radius-md) 0 0 var(--radius-md);">
					<button class="btn-premium btn-premium-accent py-2 px-3" type="button" style="border-radius: 0 var(--radius-md) var(--radius-md) 0;">
						<?php esc_html_e( 'Join', 'stackmar' ); ?>
					</button>
				</div>
			</div>
		</div>
		<div class="row align-items-center pt-4 border-top border-secondary">
			<div class="col-md-6 text-center text-md-start">
				<p class="mb-0 text-white-50 small">&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved. Founded by developers with 4+ years of professional experience.', 'stackmar' ); ?></p>
			</div>
			<div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
				<div class="d-flex justify-content-center justify-content-md-end gap-3">
					<a href="#" aria-label="<?php esc_attr_e( 'Twitter link', 'stackmar' ); ?>" class="text-white-50 hover-text-white"><i class="bi bi-twitter"></i></a>
					<a href="#" aria-label="<?php esc_attr_e( 'LinkedIn link', 'stackmar' ); ?>" class="text-white-50 hover-text-white"><i class="bi bi-linkedin"></i></a>
					<a href="#" aria-label="<?php esc_attr_e( 'GitHub link', 'stackmar' ); ?>" class="text-white-50 hover-text-white"><i class="bi bi-github"></i></a>
				</div>
			</div>
		</div>
	</div>
</footer>
