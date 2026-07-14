<?php
/**
 * Template Name: About Us Page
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
			<?php stackmar_breadcrumbs( 'About Us' ); ?>
			<span class="badge-custom"><i class="bi bi-info-circle-fill"></i> <?php esc_html_e( 'Who We Are', 'stackmar' ); ?></span>
			<h1 class="hero-title text-gradient display-4 mb-3"><?php esc_html_e( 'About StackMar Technologies', 'stackmar' ); ?></h1>
			<p class="hero-subtitle text-muted max-w-600 mx-auto">
				<?php esc_html_e( 'An engineering-first studio dedicated to building high-performance, secure, and scalable web solutions.', 'stackmar' ); ?>
			</p>
		</div>
	</section>

	<!-- Detailed Story Section -->
	<section class="section-bg-light py-5">
		<div class="container py-4">
			<div class="row align-items-center g-5">
				<div class="col-lg-6" data-aos="fade-right" data-aos-duration="1000">
					<span class="badge-custom"><i class="bi bi-rocket-takeoff-fill"></i> <?php esc_html_e( 'Our Mission', 'stackmar' ); ?></span>
					<h2 class="mb-4"><?php esc_html_e( 'Architecting Premium Codebases', 'stackmar' ); ?></h2>
					<p class="text-muted leading-relaxed">
						<?php esc_html_e( 'StackMar Technologies was founded by developers with over 4+ years of professional industry experience. Having worked on various Enterprise SaaS portals, ERP backends, and high-load eCommerce stores, we realized that modern business needs more than just functional code. They need software that responds instantly, defends itself against security exploits, and adapts dynamically under load.', 'stackmar' ); ?>
					</p>
					<p class="text-muted leading-relaxed">
						<?php esc_html_e( 'We do not build simple templates or use heavy, slow plugins. We write clean, semantic PHP, Laravel, and custom WordPress architectures. Every line of code is optimized, documented, and designed to perform.', 'stackmar' ); ?>
					</p>
				</div>
				<div class="col-lg-6" data-aos="fade-left" data-aos-duration="1000" data-aos-delay="200">
					<div class="premium-card bg-white p-4">
						<h3 class="mb-4 text-gradient"><?php esc_html_e( 'Milestones & Credibility', 'stackmar' ); ?></h3>
						<div class="d-flex flex-column gap-4">
							<div class="d-flex gap-3 align-items-start">
								<div class="premium-card-icon m-0" style="flex-shrink: 0;"><i class="bi bi-patch-check-fill"></i></div>
								<div>
									<h5 class="mb-1"><?php esc_html_e( '4+ Years Industry Expertise', 'stackmar' ); ?></h5>
									<p class="text-muted small mb-0"><?php esc_html_e( 'Hands-on experience in backend engineering, speed optimization, and database architecture.', 'stackmar' ); ?></p>
								</div>
							</div>
							<div class="d-flex gap-3 align-items-start">
								<div class="premium-card-icon m-0" style="flex-shrink: 0;"><i class="bi bi-cpu-fill"></i></div>
								<div>
									<h5 class="mb-1"><?php esc_html_e( 'SaaS & ERP Implementations', 'stackmar' ); ?></h5>
									<p class="text-muted small mb-0"><?php esc_html_e( 'Shipped high-load production-ready dashboards with API integration layers.', 'stackmar' ); ?></p>
								</div>
							</div>
							<div class="d-flex gap-3 align-items-start">
								<div class="premium-card-icon m-0" style="flex-shrink: 0;"><i class="bi bi-clock-history"></i></div>
								<div>
									<h5 class="mb-1"><?php esc_html_e( '100% Delivery Integrity', 'stackmar' ); ?></h5>
									<p class="text-muted small mb-0"><?php esc_html_e( 'Consistent delivery cycles backed by strict code linting and testing strategies.', 'stackmar' ); ?></p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Team/Expertise Pillars Section -->
	<section class="py-5">
		<div class="container py-4">
			<div class="text-center mb-5" data-aos="fade-up" data-aos-duration="1000">
				<span class="badge-custom"><i class="bi bi-people-fill"></i> <?php esc_html_e( 'Our Capabilities', 'stackmar' ); ?></span>
				<h2 class="mb-3"><?php esc_html_e( 'Expertise Pillars', 'stackmar' ); ?></h2>
				<p class="text-muted max-w-600 mx-auto"><?php esc_html_e( 'The specific technical domains where we offer world-class development capabilities.', 'stackmar' ); ?></p>
			</div>
			<div class="row g-4">
				<div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="100">
					<div class="premium-card text-center">
						<div class="premium-card-icon mx-auto"><i class="bi bi-braces"></i></div>
						<h4><?php esc_html_e( 'Backend Engineering', 'stackmar' ); ?></h4>
						<p class="text-muted small"><?php esc_html_e( 'Robust APIs, custom Laravel controllers, secure middlewares, and fast database schemas.', 'stackmar' ); ?></p>
					</div>
				</div>
				<div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
					<div class="premium-card text-center">
						<div class="premium-card-icon mx-auto"><i class="bi bi-wordpress"></i></div>
						<h4><?php esc_html_e( 'Clean WP Structures', 'stackmar' ); ?></h4>
						<p class="text-muted small"><?php esc_html_e( 'Strict template hierarchy separation, dynamic widgets, Gutenberg block setups, and custom plugins.', 'stackmar' ); ?></p>
					</div>
				</div>
				<div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300">
					<div class="premium-card text-center">
						<div class="premium-card-icon mx-auto"><i class="bi bi-speedometer"></i></div>
						<h4><?php esc_html_e( 'Speed & Core Vitals', 'stackmar' ); ?></h4>
						<p class="text-muted small"><?php esc_html_e( 'Image compression pipelines, caching policies, CDN deployments, and render blocking cleanups.', 'stackmar' ); ?></p>
					</div>
				</div>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
