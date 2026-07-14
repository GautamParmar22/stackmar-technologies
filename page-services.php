<?php
/**
 * Template Name: Services Page
 *
 * @package StackMar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header();
?>

<main id="main-content">
	<!-- Page Header / Hero Banner -->
	<section class="hero-section inner-page-hero d-flex align-items-center py-5">
		<div class="container text-center pt-5" data-aos="fade-up" data-aos-duration="1000">
			<?php stackmar_breadcrumbs( 'Services' ); ?>
			<span class="badge-custom"><i class="bi bi-gear-wide-connected"></i> <?php esc_html_e( 'Our Capabilities', 'stackmar' ); ?></span>
			<h1 class="hero-title text-gradient display-4 mb-3"><?php esc_html_e( 'Solutions Built for Performance', 'stackmar' ); ?></h1>
			<p class="hero-subtitle text-muted max-w-600 mx-auto">
				<?php esc_html_e( 'From raw custom backend PHP architectures to modern optimized eCommerce systems.', 'stackmar' ); ?>
			</p>
		</div>
	</section>

	<!-- Services Grid Section -->
	<section class="section-bg-light py-5">
		<div class="container py-4">
			<div class="row g-4">
				<!-- Service Card 1 -->
				<div class="col-lg-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="100">
					<div class="premium-card bg-white h-100 p-4 p-md-5">
						<div class="premium-card-icon mb-4"><i class="bi bi-braces"></i></div>
						<h3><?php esc_html_e( 'Laravel & PHP Custom Development', 'stackmar' ); ?></h3>
						<p class="text-muted mb-4"><?php esc_html_e( 'We build secure, custom backend ecosystems, CRM dashboards, and API services using Laravel. We use strict routing configurations, customized database query structures, and premium cache systems to achieve instant loads.', 'stackmar' ); ?></p>
						<ul class="list-unstyled mb-0 d-flex flex-column gap-2 text-muted">
							<li><i class="bi bi-check-circle-fill text-secondary me-2"></i> <?php esc_html_e( 'RESTful API integration layers', 'stackmar' ); ?></li>
							<li><i class="bi bi-check-circle-fill text-secondary me-2"></i> <?php esc_html_e( 'Database indexes optimization', 'stackmar' ); ?></li>
							<li><i class="bi bi-check-circle-fill text-secondary me-2"></i> <?php esc_html_e( 'Robust security filters', 'stackmar' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- Service Card 2 -->
				<div class="col-lg-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
					<div class="premium-card bg-white h-100 p-4 p-md-5">
						<div class="premium-card-icon mb-4"><i class="bi bi-wordpress"></i></div>
						<h3><?php esc_html_e( 'WordPress & WooCommerce Engineering', 'stackmar' ); ?></h3>
						<p class="text-muted mb-4"><?php esc_html_e( 'WordPress is a powerful CMS when developed correctly. We avoid heavy bloated templates, constructing premium, fast custom themes, bespoke Gutenberg blocks, and secure WooCommerce checkouts.', 'stackmar' ); ?></p>
						<ul class="list-unstyled mb-0 d-flex flex-column gap-2 text-muted">
							<li><i class="bi bi-check-circle-fill text-secondary me-2"></i> <?php esc_html_e( 'Custom blocks and child theme setup', 'stackmar' ); ?></li>
							<li><i class="bi bi-check-circle-fill text-secondary me-2"></i> <?php esc_html_e( 'Fast WooCommerce checkout architectures', 'stackmar' ); ?></li>
							<li><i class="bi bi-check-circle-fill text-secondary me-2"></i> <?php esc_html_e( 'Security hardening & audit protection', 'stackmar' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- Service Card 3 -->
				<div class="col-lg-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300">
					<div class="premium-card bg-white h-100 p-4 p-md-5">
						<div class="premium-card-icon mb-4"><i class="bi bi-shop"></i></div>
						<h3><?php esc_html_e( 'Shopify Solutions & Custom Stores', 'stackmar' ); ?></h3>
						<p class="text-muted mb-4"><?php esc_html_e( 'Create converting shopping frameworks on Shopify. We configure bespoke Liquid layouts, cart performance optimization hooks, and clean third-party app installations.', 'stackmar' ); ?></p>
						<ul class="list-unstyled mb-0 d-flex flex-column gap-2 text-muted">
							<li><i class="bi bi-check-circle-fill text-secondary me-2"></i> <?php esc_html_e( 'Liquid templates and theme updates', 'stackmar' ); ?></li>
							<li><i class="bi bi-check-circle-fill text-secondary me-2"></i> <?php esc_html_e( 'Cart and checkout conversions checkups', 'stackmar' ); ?></li>
							<li><i class="bi bi-check-circle-fill text-secondary me-2"></i> <?php esc_html_e( 'Integrations with CRM/ERP tools', 'stackmar' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- Service Card 4 -->
				<div class="col-lg-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="400">
					<div class="premium-card bg-white h-100 p-4 p-md-5">
						<div class="premium-card-icon mb-4"><i class="bi bi-lightning-charge"></i></div>
						<h3><?php esc_html_e( 'Performance Audit & SEO Hardening', 'stackmar' ); ?></h3>
						<p class="text-muted mb-4"><?php esc_html_e( 'Every millisecond of delay equals drops in transactions. We audit query runtimes, resolve server response delays, clear render-blocking resources, and set proper schema structured data.', 'stackmar' ); ?></p>
						<ul class="list-unstyled mb-0 d-flex flex-column gap-2 text-muted">
							<li><i class="bi bi-check-circle-fill text-secondary me-2"></i> <?php esc_html_e( 'Lighthouse / Web Vitals assessment', 'stackmar' ); ?></li>
							<li><i class="bi bi-check-circle-fill text-secondary me-2"></i> <?php esc_html_e( 'Asset minimization and defer routing', 'stackmar' ); ?></li>
							<li><i class="bi bi-check-circle-fill text-secondary me-2"></i> <?php esc_html_e( 'JSON-LD schema structured records', 'stackmar' ); ?></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
