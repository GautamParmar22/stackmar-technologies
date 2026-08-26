<?php
/**
 * Template Name: Demo Page
 *
 * @package StackMar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header();
?>

<main id="main-content">
	<!-- Demo Hero -->
	<section id="demo-home" class="hero-section d-flex align-items-center">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-6" data-aos="fade-right" data-aos-duration="1000">
					<span class="badge-custom"><i class="bi bi-rocket-takeoff-fill"></i> <?php esc_html_e( 'Launch-Ready Software Agency', 'stackmar' ); ?></span>
					<h1 class="hero-title text-gradient"><?php esc_html_e( 'Build faster. Launch smoother.', 'stackmar' ); ?></h1>
					<p class="hero-subtitle text-muted">
						<?php esc_html_e( 'Demo page showing the complete StackMar Technologies layout: hero, sections, cards, FAQ, and contact.', 'stackmar' ); ?>
					</p>
					<div class="hero-buttons d-flex gap-3 mt-4 flex-wrap">
						<a href="#demo-contact" class="btn-premium btn-premium-primary">
							<?php esc_html_e( 'Start Your Project', 'stackmar' ); ?> <i class="bi bi-chat-square-text"></i>
						</a>
						<a href="#demo-services" class="btn-premium btn-premium-secondary">
							<?php esc_html_e( 'Explore Services', 'stackmar' ); ?>
						</a>
					</div>
				</div>
				<div class="col-lg-6 hero-illustration" data-aos="fade-left" data-aos-duration="1000">
					<div class="hero-blob"></div>
					<div class="hero-card-mockup p-4">
						<div class="d-flex justify-content-between align-items-center mb-4">
							<div class="d-flex gap-2">
								<span style="width:12px;height:12px;background:#ef4444;border-radius:50%;display:inline-block;"></span>
								<span style="width:12px;height:12px;background:#f59e0b;border-radius:50%;display:inline-block;"></span>
								<span style="width:12px;height:12px;background:#10b981;border-radius:50%;display:inline-block;"></span>
							</div>
							<span class="badge bg-dark-subtle text-dark px-3 rounded-pill text-uppercase fs-6"><?php esc_html_e( 'Performance', 'stackmar' ); ?></span>
						</div>
						<div class="mb-3">
							<h4 class="mb-1 text-dark"><?php esc_html_e( 'Lighthouse-focused builds', 'stackmar' ); ?></h4>
							<p class="text-muted mb-0"><?php esc_html_e( 'Fast pages, clean structure, and conversion-ready UX patterns.', 'stackmar' ); ?></p>
						</div>
						<div class="d-flex justify-content-between align-items-center mt-4">
							<div class="d-flex align-items-center gap-2">
								<i class="bi bi-lightning-charge-fill text-warning"></i>
								<span class="fw-bold text-dark"><?php esc_html_e( 'Lighthouse Score: 100', 'stackmar' ); ?></span>
							</div>
							<div class="text-success fw-bold"><i class="bi bi-arrow-up-short"></i> <?php esc_html_e( '+24.8% INP', 'stackmar' ); ?></div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- About -->
	<section id="demo-about" class="section-bg-light">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-6" data-aos="fade-up" data-aos-duration="1000">
					<span class="badge-custom"><i class="bi bi-info-circle-fill"></i> <?php esc_html_e( 'Who We Are', 'stackmar' ); ?></span>
					<h2 class="mb-4"><?php esc_html_e( 'Engineered for real growth', 'stackmar' ); ?></h2>
					<p class="mb-4 text-muted">
						<?php esc_html_e( 'We help businesses launch and scale with Laravel, WordPress, WooCommerce, and Shopify—built for speed and stability.', 'stackmar' ); ?>
					</p>
					<div class="row g-4 mt-2">
						<div class="col-6">
							<div class="counter-value" data-target="4" data-suffix="+">0</div>
							<p class="text-muted fw-bold"><?php esc_html_e( 'Years Experience', 'stackmar' ); ?></p>
						</div>
						<div class="col-6">
							<div class="counter-value" data-target="100" data-suffix="%">0</div>
							<p class="text-muted fw-bold"><?php esc_html_e( 'Delivery Integrity', 'stackmar' ); ?></p>
						</div>
					</div>
				</div>
				<div class="col-lg-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
					<div class="premium-card bg-white">
						<h3 class="mb-4"><?php esc_html_e( 'Core Principles', 'stackmar' ); ?></h3>
						<ul class="list-unstyled mb-0 d-flex flex-column gap-3">
							<li class="d-flex gap-3 align-items-start">
								<i class="bi bi-shield-check text-secondary fs-4"></i>
								<div>
									<h5 class="mb-1"><?php esc_html_e( 'Security-first architecture', 'stackmar' ); ?></h5>
									<p class="text-muted mb-0"><?php esc_html_e( 'Robust patterns to keep your platform safe over time.', 'stackmar' ); ?></p>
								</div>
							</li>
							<li class="d-flex gap-3 align-items-start">
								<i class="bi bi-speedometer2 text-secondary fs-4"></i>
								<div>
									<h5 class="mb-1"><?php esc_html_e( 'Speed optimization', 'stackmar' ); ?></h5>
									<p class="text-muted mb-0"><?php esc_html_e( 'Performance tuned for real devices and real users.', 'stackmar' ); ?></p>
								</div>
							</li>
							<li class="d-flex gap-3 align-items-start">
								<i class="bi bi-bezier2 text-secondary fs-4"></i>
								<div>
									<h5 class="mb-1"><?php esc_html_e( 'Scale readiness', 'stackmar' ); ?></h5>
									<p class="text-muted mb-0"><?php esc_html_e( 'Designed to handle growth without fragile workarounds.', 'stackmar' ); ?></p>
								</div>
							</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Services -->
	<section id="demo-services">
		<div class="container">
			<div class="text-center mb-5" data-aos="fade-up" data-aos-duration="1000">
				<span class="badge-custom"><i class="bi bi-gear-fill"></i> <?php esc_html_e( 'Our Services', 'stackmar' ); ?></span>
				<h2 class="mb-3"><?php esc_html_e( 'Launch + scale solutions', 'stackmar' ); ?></h2>
				<p class="text-muted max-w-600 mx-auto"><?php esc_html_e( 'Clean code, fast pages, and reliable deployments—end to end.', 'stackmar' ); ?></p>
			</div>
			<div class="row g-4">
				<div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="100">
					<div class="premium-card">
						<div class="premium-card-icon"><i class="bi bi-braces"></i></div>
						<h3><?php esc_html_e( 'Laravel & PHP Dev', 'stackmar' ); ?></h3>
						<p class="text-muted mb-4"><?php esc_html_e( 'Modular backends and APIs built for maintainability.', 'stackmar' ); ?></p>
						<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="text-decoration-none fw-semibold text-secondary"><?php esc_html_e( 'Learn More', 'stackmar' ); ?> <i class="bi bi-arrow-right"></i></a>
					</div>
				</div>
				<div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
					<div class="premium-card">
						<div class="premium-card-icon"><i class="bi bi-wordpress"></i></div>
						<h3><?php esc_html_e( 'WordPress & Woo', 'stackmar' ); ?></h3>
						<p class="text-muted mb-4"><?php esc_html_e( 'Fast themes, secure plugins, and conversion-ready storefronts.', 'stackmar' ); ?></p>
						<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="text-decoration-none fw-semibold text-secondary"><?php esc_html_e( 'Learn More', 'stackmar' ); ?> <i class="bi bi-arrow-right"></i></a>
					</div>
				</div>
				<div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300">
					<div class="premium-card">
						<div class="premium-card-icon"><i class="bi bi-shop"></i></div>
						<h3><?php esc_html_e( 'Shopify Launch', 'stackmar' ); ?></h3>
						<p class="text-muted mb-4"><?php esc_html_e( 'Custom storefront setups with optimized checkout flows.', 'stackmar' ); ?></p>
						<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="text-decoration-none fw-semibold text-secondary"><?php esc_html_e( 'Learn More', 'stackmar' ); ?> <i class="bi bi-arrow-right"></i></a>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Showcase -->
	<section id="demo-showcase" class="section-bg-light">
		<div class="container">
			<div class="text-center mb-5" data-aos="fade-up" data-aos-duration="1000">
				<span class="badge-custom"><i class="bi bi-display"></i> <?php esc_html_e( 'Showcase', 'stackmar' ); ?></span>
				<h2 class="mb-3"><?php esc_html_e( 'Blueprints that convert', 'stackmar' ); ?></h2>
				<p class="text-muted"><?php esc_html_e( 'Example concepts inspired by real client outcomes.', 'stackmar' ); ?></p>
			</div>
			<div class="row g-4">
				<div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="100">
					<div class="premium-card h-100">
						<div class="d-flex justify-content-between align-items-center mb-3">
							<span class="badge bg-secondary-subtle text-secondary px-3 py-1 rounded-pill"><?php esc_html_e( 'eCommerce', 'stackmar' ); ?></span>
							<small class="text-muted fw-bold text-uppercase"><?php esc_html_e( 'Blueprint', 'stackmar' ); ?></small>
						</div>
						<h3><?php esc_html_e( 'WooCommerce Storefront', 'stackmar' ); ?></h3>
						<p class="text-muted mb-4"><?php esc_html_e( 'Payment systems, cart UX, and local shipping filters.', 'stackmar' ); ?></p>
						<a href="<?php echo esc_url( get_post_type_archive_link( 'case-study' ) ); ?>" class="text-decoration-none fw-semibold text-secondary"><?php esc_html_e( 'View Blueprint', 'stackmar' ); ?> <i class="bi bi-arrow-right"></i></a>
					</div>
				</div>
				<div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
					<div class="premium-card h-100">
						<div class="d-flex justify-content-between align-items-center mb-3">
							<span class="badge bg-secondary-subtle text-secondary px-3 py-1 rounded-pill"><?php esc_html_e( 'SaaS', 'stackmar' ); ?></span>
							<small class="text-muted fw-bold text-uppercase"><?php esc_html_e( 'Blueprint', 'stackmar' ); ?></small>
						</div>
						<h3><?php esc_html_e( 'CRM Dashboard', 'stackmar' ); ?></h3>
						<p class="text-muted mb-4"><?php esc_html_e( 'Lead scoring + fast search indices + REST sync.', 'stackmar' ); ?></p>
						<a href="<?php echo esc_url( get_post_type_archive_link( 'case-study' ) ); ?>" class="text-decoration-none fw-semibold text-secondary"><?php esc_html_e( 'View Blueprint', 'stackmar' ); ?> <i class="bi bi-arrow-right"></i></a>
					</div>
				</div>
				<div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300">
					<div class="premium-card h-100">
						<div class="d-flex justify-content-between align-items-center mb-3">
							<span class="badge bg-secondary-subtle text-secondary px-3 py-1 rounded-pill"><?php esc_html_e( 'Web', 'stackmar' ); ?></span>
							<small class="text-muted fw-bold text-uppercase"><?php esc_html_e( 'Blueprint', 'stackmar' ); ?></small>
						</div>
						<h3><?php esc_html_e( 'Business Website', 'stackmar' ); ?></h3>
						<p class="text-muted mb-4"><?php esc_html_e( 'High-speed pages + booking capture + clean UX.', 'stackmar' ); ?></p>
						<a href="<?php echo esc_url( get_post_type_archive_link( 'case-study' ) ); ?>" class="text-decoration-none fw-semibold text-secondary"><?php esc_html_e( 'View Blueprint', 'stackmar' ); ?> <i class="bi bi-arrow-right"></i></a>
					</div>
				</div>
			</div>
			<div class="text-center mt-5">
				<a href="<?php echo esc_url( get_post_type_archive_link( 'case-study' ) ); ?>" class="btn-premium btn-premium-primary"><?php esc_html_e( 'View All Showcases', 'stackmar' ); ?> <i class="bi bi-grid-3x3-gap-fill"></i></a>
			</div>
		</div>
	</section>

	<!-- Blog Preview -->
	<section id="demo-blog">
		<div class="container">
			<div class="text-center mb-5" data-aos="fade-up" data-aos-duration="1000">
				<span class="badge-custom"><i class="bi bi-pencil-square"></i> <?php esc_html_e( 'Blog', 'stackmar' ); ?></span>
				<h2 class="mb-3"><?php esc_html_e( 'Practical engineering notes', 'stackmar' ); ?></h2>
				<p class="text-muted max-w-600 mx-auto"><?php esc_html_e( 'A preview of what you’ll find in the blog.', 'stackmar' ); ?></p>
			</div>
			<div class="row g-4">
				<div class="col-lg-4" data-aos="fade-up" data-aos-duration="1000">
					<div class="premium-card h-100">
						<div class="premium-card-icon"><i class="bi bi-lightning-fill"></i></div>
						<h3 class="mt-2"><?php esc_html_e( 'Speed checklist for Woo pages', 'stackmar' ); ?></h3>
						<p class="text-muted mb-4"><?php esc_html_e( 'INP improvements and render-blocking fixes.', 'stackmar' ); ?></p>
						<a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="text-decoration-none fw-semibold text-secondary"><?php esc_html_e( 'Read more', 'stackmar' ); ?> <i class="bi bi-arrow-right"></i></a>
					</div>
				</div>
				<div class="col-lg-4" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="100">
					<div class="premium-card h-100">
						<div class="premium-card-icon"><i class="bi bi-shield-check"></i></div>
						<h3 class="mt-2"><?php esc_html_e( 'Secure WordPress without bloat', 'stackmar' ); ?></h3>
						<p class="text-muted mb-4"><?php esc_html_e( 'Minimal plugins, clean update flows.', 'stackmar' ); ?></p>
						<a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="text-decoration-none fw-semibold text-secondary"><?php esc_html_e( 'Read more', 'stackmar' ); ?> <i class="bi bi-arrow-right"></i></a>
					</div>
				</div>
				<div class="col-lg-4" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
					<div class="premium-card h-100">
						<div class="premium-card-icon"><i class="bi bi-diagram-3"></i></div>
						<h3 class="mt-2"><?php esc_html_e( 'API-first eCommerce architecture', 'stackmar' ); ?></h3>
						<p class="text-muted mb-4"><?php esc_html_e( 'Checkout + inventory + event flows.', 'stackmar' ); ?></p>
						<a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="text-decoration-none fw-semibold text-secondary"><?php esc_html_e( 'Read more', 'stackmar' ); ?> <i class="bi bi-arrow-right"></i></a>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- FAQ + Contact -->
	<section id="demo-faq" class="section-bg-dark text-white">
		<div class="container">
			<div class="row align-items-center g-4">
				<div class="col-lg-5" data-aos="fade-up" data-aos-duration="1000">
					<span class="badge-custom"><i class="bi bi-question-circle"></i> <?php esc_html_e( 'Support FAQ', 'stackmar' ); ?></span>
					<h2 class="mb-4 text-white"><?php esc_html_e( 'Common Questions', 'stackmar' ); ?></h2>
					<p class="text-white-50 mb-4"><?php esc_html_e( 'Quick answers about frameworks, architecture, and integrations.', 'stackmar' ); ?></p>
					<a href="#demo-contact" class="btn-premium btn-premium-secondary"><?php esc_html_e( 'Book Discovery Call', 'stackmar' ); ?></a>
				</div>
				<div class="col-lg-7" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="150">
					<div class="accordion-premium">
						<div class="accordion-premium-item">
							<button class="accordion-premium-header">
								<?php esc_html_e( 'What technologies do you specialize in?', 'stackmar' ); ?>
								<i class="bi bi-chevron-down accordion-premium-icon"></i>
							</button>
							<div class="accordion-premium-body">
								<div class="accordion-premium-content">
									<?php esc_html_e( 'We specialize in Laravel/PHP, WordPress/WooCommerce, and Shopify—plus custom web apps and integrations.', 'stackmar' ); ?>
								</div>
							</div>
						</div>
						<div class="accordion-premium-item">
							<button class="accordion-premium-header">
								<?php esc_html_e( 'Do you offer custom integrations?', 'stackmar' ); ?>
								<i class="bi bi-chevron-down accordion-premium-icon"></i>
							</button>
							<div class="accordion-premium-body">
								<div class="accordion-premium-content">
									<?php esc_html_e( 'Yes—secure REST APIs, webhooks, and high-performance third-party sync for CRMs and ERPs.', 'stackmar' ); ?>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section id="demo-contact" class="section-bg-light">
		<div class="container">
			<div class="row g-5 align-items-start">
				<div class="col-lg-6" data-aos="fade-up" data-aos-duration="1000">
					<span class="badge-custom"><i class="bi bi-envelope"></i> <?php esc_html_e( 'Contact Us', 'stackmar' ); ?></span>
					<h2 class="mb-4"><?php esc_html_e( 'Let’s build something exceptional', 'stackmar' ); ?></h2>
					<p class="text-muted mb-5"><?php esc_html_e( 'Share your goals and we’ll recommend the fastest, cleanest approach for launch and growth.', 'stackmar' ); ?></p>

					<div class="d-flex flex-column gap-4">
						<div class="d-flex gap-3 align-items-center">
							<div class="premium-card-icon m-0 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
								<i class="bi bi-envelope-at-fill"></i>
							</div>
							<div>
								<h6 class="mb-0 text-muted"><?php esc_html_e( 'Email Support', 'stackmar' ); ?></h6>
								<span class="fw-bold text-dark">info@stackmartechnologies.com</span>
							</div>
						</div>
						<!-- GP - 26-08-2026 Mobile / WhatsApp contact details -->
						<div class="d-flex gap-3 align-items-center">
							<div class="premium-card-icon m-0 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
								<i class="bi bi-whatsapp"></i>
							</div>
							<div>
								<h6 class="mb-0 text-muted"><?php esc_html_e( 'Mobile / WhatsApp', 'stackmar' ); ?></h6>
								<div class="d-flex align-items-center gap-2">
									<a href="tel:+919909814116" class="fw-bold text-dark text-decoration-none">+91 9909814116</a>
									<a href="https://wa.me/919909814116" target="_blank" rel="noopener noreferrer" class="badge bg-success text-white text-decoration-none"><i class="bi bi-whatsapp me-1"></i><?php esc_html_e( 'Chat', 'stackmar' ); ?></a>
								</div>
							</div>
						</div>
						<div class="d-flex gap-3 align-items-center">
							<div class="premium-card-icon m-0 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
								<i class="bi bi-globe"></i>
							</div>
							<div>
								<h6 class="mb-0 text-muted"><?php esc_html_e( 'Website', 'stackmar' ); ?></h6>
								<span class="fw-bold text-dark">stackmartechnologies.com</span>
							</div>
						</div>
					</div>
				</div>

				<div class="col-lg-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="150">
					<div class="calculator-wizard">
						<h3 class="mb-4 text-center"><?php esc_html_e( 'Interactive Project Planner', 'stackmar' ); ?></h3>
						
						<!-- Progress Bar -->
						<div class="wizard-progress">
							<div class="wizard-progress-bar" id="calcProgressBar" style="width: 0%;"></div>
							<div class="progress-dot active" data-step="1">1</div>
							<div class="progress-dot" data-step="2">2</div>
							<div class="progress-dot" data-step="3">3</div>
							<div class="progress-dot" data-step="4">4</div>
						</div>
						
						<!-- Form Wizard -->
						<form id="projectPlannerForm" onsubmit="event.preventDefault(); alert('Your custom project plan and estimate has been submitted!');">
							
							<!-- Step 1: Choose Platform -->
							<div class="wizard-step active" data-step="1">
								<h4 class="mb-3 text-center"><?php esc_html_e( 'Select Your Platform', 'stackmar' ); ?></h4>
								<div class="platform-grid">
									<div class="platform-option selected" data-platform="laravel" data-price="2500" data-pageprice="150">
										<svg role="img" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" style="width: 2.2rem; height: 2.2rem; fill: var(--color-primary); margin: 0 auto 0.5rem auto; display: block;"><title>Laravel</title><path d="M23.642 5.43a.364.364 0 01.014.1v5.149c0 .135-.073.26-.189.326l-4.323 2.49v4.934a.378.378 0 01-.188.326L9.93 23.949a.316.316 0 01-.066.027c-.008.002-.016.008-.024.01a.348.348 0 01-.192 0c-.011-.002-.02-.008-.03-.012-.02-.008-.042-.014-.062-.025L.533 18.755a.376.376 0 01-.189-.326V2.974c0-.033.005-.066.014-.098.003-.012.01-.02.014-.032a.369.369 0 01.023-.058c.004-.013.015-.022.023-.033l.033-.045c.012-.01.025-.018.037-.027.014-.012.027-.024.041-.034H.53L5.043.05a.375.375 0 01.375 0L9.93 2.647h.002c.015.01.027.021.04.033l.038.027c.013.014.02.03.033.045.008.011.02.021.025.033.01.02.017.038.024.058.003.011.01.021.013.032.01.031.014.064.014.098v9.652l3.76-2.164V5.527c0-.033.004-.066.013-.098.003-.01.01-.02.013-.032a.487.487 0 01.024-.059c.007-.012.018-.02.025-.033.012-.015.021-.03.033-.043.012-.012.025-.02.037-.028.014-.01.026-.023.041-.032h.001l4.513-2.598a.375.375 0 01.375 0l4.513 2.598c.016.01.027.021.042.031.012.01.025.018.036.028.013.014.022.03.034.044.008.012.019.021.024.033.011.02.018.04.024.06.006.01.012.021.015.032zm-.74 5.032V6.179l-1.578.908-2.182 1.256v4.283zm-4.51 7.75v-4.287l-2.147 1.225-6.126 3.498v4.325zM1.093 3.624v14.588l8.273 4.761v-4.325l-4.322-2.445-.002-.003H5.04c-.014-.01-.025-.021-.04-.031-.011-.01-.024-.018-.035-.027l-.001-.002c-.013-.012-.021-.025-.031-.04-.01-.011-.021-.022-.028-.036h-.002c-.008-.014-.013-.031-.02-.047-.006-.016-.014-.027-.018-.043a.49.49 0 01-.008-.057c-.002-.014-.006-.027-.006-.041V5.789l-2.18-1.257zM5.23.81L1.47 2.974l3.76 2.164 3.758-2.164zm1.956 13.505l2.182-1.256V3.624l-1.58.91-2.182 1.255v9.435zm11.581-10.95l-3.76 2.163 3.76 2.163 3.759-2.164zm-.376 4.978L16.21 7.087 14.63 6.18v4.283l2.182 1.256 1.58.908zm-8.65 9.654l5.514-3.148 2.756-1.572-3.757-2.163-4.323 2.489-3.941 2.27z"/></svg>
										<h6 class="mt-1 mb-0"><?php esc_html_e( 'Laravel', 'stackmar' ); ?></h6>
									</div>
									<div class="platform-option" data-platform="woocommerce" data-price="1500" data-pageprice="100">
										<svg role="img" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" style="width: 2.2rem; height: 2.2rem; fill: var(--color-primary); margin: 0 auto 0.5rem auto; display: block;"><title>WooCommerce</title><path d="M.754 9.58a.754.754 0 00-.754.758v2.525c0 .42.339.758.758.758h3.135l1.431.799-.326-.799h2.373a.757.757 0 00.758-.758v-2.525a.757.757 0 00-.758-.758H.754zm2.709.445h.03c.065.001.124.023.179.067a.26.26 0 01.103.19.29.29 0 01-.033.16c-.13.239-.236.64-.322 1.199-.083.541-.114.965-.094 1.267a.392.392 0 01-.039.219.213.213 0 01-.176.12c-.086.006-.177-.034-.263-.124-.31-.316-.555-.788-.735-1.416-.216.425-.375.744-.478.957-.196.376-.363.568-.502.578-.09.007-.166-.069-.233-.228-.17-.436-.352-1.277-.548-2.524a.297.297 0 01.054-.222c.047-.064.116-.095.21-.102.169-.013.265.065.288.238.103.695.217 1.284.336 1.766l.727-1.387c.066-.126.15-.192.25-.199.146-.01.237.083.273.28.083.441.188.817.315 1.136.086-.844.233-1.453.44-1.828a.255.255 0 01.218-.147zm1.293.36c.056 0 .116.006.18.02.232.05.411.177.53.386.107.18.161.395.161.654 0 .343-.087.654-.26.94-.2.332-.459.5-.781.5a.88.88 0 01-.18-.022.763.763 0 01-.531-.384 1.287 1.287 0 01-.158-.659c0-.342.085-.655.258-.937.202-.333.462-.498.78-.498zm2.084 0c.056 0 .116.006.18.02.236.05.411.177.53.386.107.18.16.395.16.654 0 .343-.086.654-.259.94-.2.332-.459.5-.781.5a.88.88 0 01-.18-.022.763.763 0 01-.531-.384 1.287 1.287 0 01-.16-.659c0-.342.087-.655.26-.937.202-.333.462-.498.78-.498zm4.437.047c-.305 0-.546.102-.718.304-.173.203-.256.49-.256.856 0 .395.086.697.256.906.17.21.418.316.744.316.315 0 .559-.107.728-.316.17-.21.256-.504.256-.883s-.087-.673-.26-.879c-.176-.202-.424-.304-.75-.304zm-1.466.002a1.13 1.13 0 00-.84.326c-.223.22-.332.499-.332.838 0 .362.108.658.328.88.22.223.505.336.861.336.103 0 .22-.016.346-.052v-.54c-.117.034-.216.051-.303.051a.545.545 0 01-.422-.177c-.106-.12-.16-.278-.16-.48 0-.19.053-.348.156-.468a.498.498 0 01.397-.181c.103 0 .212.015.332.049v-.537a1.394 1.394 0 00-.363-.045zm12.414 0a1.135 1.135 0 00-.84.326c-.223.22-.332.499-.332.838 0 .362.108.658.328.88.22.223.506.336.861.336.103 0 .22-.016.346-.052v-.54c-.116.034-.216.051-.303.051a.545.545 0 01-.422-.177c-.106-.12-.16-.278-.16-.48 0-.19.053-.348.156-.468a.498.498 0 01.397-.181c.103 0 .212.015.332.049v-.537a1.394 1.394 0 00-.363-.045zm-9.598.06l-.29 2.264h.579l.156-1.559.395 1.559h.412l.379-1.555.164 1.555h.603l-.304-2.264h-.791l-.12.508c-.03.13-.06.264-.087.4l-.067.352a29.97 29.97 0 00-.258-1.26h-.771zm2.768 0l-.29 2.264h.579l.156-1.559.396 1.559h.412l.375-1.555.165 1.555h.603l-.305-2.264h-.789l-.119.508c-.03.13-.06.264-.086.4l-.066.352c-.063-.352-.15-.771-.26-1.26h-.771zm3.988 0v2.264h.611v-1.031h.012l.494 1.03h.645l-.489-1.019a.61.61 0 00.37-.552.598.598 0 00-.25-.506c-.167-.123-.394-.186-.68-.186h-.713zm3.377 0v2.264H24v-.483h-.63v-.414h.54v-.468h-.54v-.416h.626v-.483H22.76zm-4.793.004v2.264h1.24v-.483h-.627v-.416h.541v-.468h-.54v-.415h.622v-.482h-1.236zm2.025.432c.146.003.25.025.313.072.063.046.091.12.091.227 0 .156-.135.236-.404.24v-.54zm-15.22.011c-.104 0-.205.069-.301.211a1.078 1.078 0 00-.2.639c0 .096.02.2.06.303.049.13.117.198.196.215.083.016.173-.02.27-.106.123-.11.205-.273.252-.492.016-.077.023-.16.023-.246 0-.097-.02-.2-.06-.303-.05-.13-.116-.198-.196-.215a.246.246 0 00-.045-.006zm2.083 0c-.103 0-.204.069-.3.211a1.078 1.078 0 00-.2.639c0 .096.02.2.06.303.049.13.117.198.196.215.083.016.173-.02.27-.106.123-.11.205-.273.252-.492.013-.077.023-.16.023-.246 0-.097-.02-.2-.06-.303-.05-.13-.116-.198-.196-.215a.246.246 0 00-.045-.006zm4.428.006c.233 0 .354.218.354.66-.004.273-.038.46-.098.553a.293.293 0 01-.262.139.266.266 0 01-.242-.139c-.056-.093-.084-.28-.084-.562 0-.436.11-.65.332-.65Z"/></svg>
										<h6 class="mt-1 mb-0"><?php esc_html_e( 'WooCommerce', 'stackmar' ); ?></h6>
									</div>
									<div class="platform-option" data-platform="shopify" data-price="1200" data-pageprice="80">
										<i class="bi bi-shop-window"></i>
										<h6 class="mt-1 mb-0"><?php esc_html_e( 'Shopify', 'stackmar' ); ?></h6>
									</div>
									<div class="platform-option" data-platform="wordpress" data-price="1000" data-pageprice="75">
										<i class="bi bi-wordpress"></i>
										<h6 class="mt-1 mb-0"><?php esc_html_e( 'WordPress', 'stackmar' ); ?></h6>
									</div>
								</div>
								<div class="d-flex justify-content-end mt-4">
									<button type="button" class="btn-premium btn-premium-primary next-step"><?php esc_html_e( 'Next Step', 'stackmar' ); ?> <i class="bi bi-arrow-right"></i></button>
								</div>
							</div>
							
							<!-- Step 2: Custom Pages -->
							<div class="wizard-step" data-step="2">
								<h4 class="mb-3 text-center"><?php esc_html_e( 'Project Scale & Size', 'stackmar' ); ?></h4>
								<p class="text-muted text-center"><?php esc_html_e( 'Adjust the slider to specify the number of custom pages or post layouts required.', 'stackmar' ); ?></p>
								<div class="calc-slider-container">
									<div class="d-flex justify-content-between mb-2">
										<span class="fw-bold text-dark"><?php esc_html_e( 'Required Layouts:', 'stackmar' ); ?></span>
										<span class="fw-bold text-secondary fs-5" id="pageCountValue"><?php esc_html_e( '10 Pages', 'stackmar' ); ?></span>
									</div>
									<input type="range" min="1" max="30" value="10" class="calc-slider" id="pageRangeInput">
								</div>
								<div class="d-flex justify-content-between mt-4">
									<button type="button" class="btn-premium btn-premium-secondary prev-step"><i class="bi bi-arrow-left"></i> <?php esc_html_e( 'Previous', 'stackmar' ); ?></button>
									<button type="button" class="btn-premium btn-premium-primary next-step"><?php esc_html_e( 'Next Step', 'stackmar' ); ?> <i class="bi bi-arrow-right"></i></button>
								</div>
							</div>
							
							<!-- Step 3: Custom Add-ons -->
							<div class="wizard-step" data-step="3">
								<h4 class="mb-3 text-center"><?php esc_html_e( 'Additional Capabilities', 'stackmar' ); ?></h4>
								<div class="selector-options">
									<div class="checkbox-option" data-addon="api" data-price="800">
										<input type="checkbox" id="addon-api">
										<div>
											<h6 class="mb-0 text-dark"><?php esc_html_e( 'Third-party API / Custom Integrations', 'stackmar' ); ?></h6>
											<small class="text-muted"><?php esc_html_e( 'Sync inventory, events, webhooks, or CRM pipelines.', 'stackmar' ); ?></small>
										</div>
									</div>
									<div class="checkbox-option" data-addon="seo" data-price="500">
										<input type="checkbox" id="addon-seo">
										<div>
											<h6 class="mb-0 text-dark"><?php esc_html_e( 'Advanced Event-driven Analytics & SEO', 'stackmar' ); ?></h6>
											<small class="text-muted"><?php esc_html_e( 'Schema markup, custom meta controllers, and page-by-page mapping.', 'stackmar' ); ?></small>
										</div>
									</div>
									<div class="checkbox-option" data-addon="security" data-price="600">
										<input type="checkbox" id="addon-security">
										<div>
											<h6 class="mb-0 text-dark"><?php esc_html_e( 'High-performance CDN & Security Caching', 'stackmar' ); ?></h6>
											<small class="text-muted"><?php esc_html_e( 'Cloudflare firewalls, page acceleration, and INP reduction checklist.', 'stackmar' ); ?></small>
										</div>
									</div>
								</div>
								<div class="d-flex justify-content-between mt-4">
									<button type="button" class="btn-premium btn-premium-secondary prev-step"><i class="bi bi-arrow-left"></i> <?php esc_html_e( 'Previous', 'stackmar' ); ?></button>
									<button type="button" class="btn-premium btn-premium-primary next-step"><?php esc_html_e( 'Next Step', 'stackmar' ); ?> <i class="bi bi-arrow-right"></i></button>
								</div>
							</div>
							
							<!-- Step 4: Final Summary & Quote -->
							<div class="wizard-step" data-step="4">
								<h4 class="mb-3 text-center"><?php esc_html_e( 'Your Custom Quote', 'stackmar' ); ?></h4>
								
								<div class="calc-price-display">
									<div class="small text-uppercase tracking-wider opacity-75"><?php esc_html_e( 'Estimated Investment', 'stackmar' ); ?></div>
									<div class="calc-price-amount" id="calcPriceAmount">$0</div>
								</div>
								
								<div class="form-group-premium">
									<label for="planner-name" class="form-label text-muted fw-semibold"><?php esc_html_e( 'Name', 'stackmar' ); ?></label>
									<input type="text" id="planner-name" class="form-control-premium" placeholder="John Doe" required>
								</div>
								<div class="form-group-premium">
									<label for="planner-email" class="form-label text-muted fw-semibold"><?php esc_html_e( 'Email Address', 'stackmar' ); ?></label>
									<input type="email" id="planner-email" class="form-control-premium" placeholder="john@example.com" required>
								</div>
								
								<div class="d-flex justify-content-between align-items-center mt-4">
									<button type="button" class="btn-premium btn-premium-secondary prev-step"><i class="bi bi-arrow-left"></i> <?php esc_html_e( 'Previous', 'stackmar' ); ?></button>
									<button type="submit" class="btn-premium btn-premium-primary"><?php esc_html_e( 'Submit Plan', 'stackmar' ); ?> <i class="bi bi-send-fill"></i></button>
								</div>
							</div>
							
						</form>
						
						<!-- Calculator JavaScript -->
						<script>
							document.addEventListener('DOMContentLoaded', () => {
								const form = document.getElementById('projectPlannerForm');
								if (!form) return;
								
								const steps = form.querySelectorAll('.wizard-step');
								const dots = document.querySelectorAll('.progress-dot');
								const progressBar = document.getElementById('calcProgressBar');
								const pageRange = document.getElementById('pageRangeInput');
								const pageValue = document.getElementById('pageCountValue');
								const priceAmount = document.getElementById('calcPriceAmount');
								
								let currentStep = 1;
								
								// Handle Platform Selection
								const platforms = form.querySelectorAll('.platform-option');
								platforms.forEach(opt => {
									opt.addEventListener('click', () => {
										platforms.forEach(p => p.classList.remove('selected'));
										opt.classList.add('selected');
										calculateTotal();
									});
								});
								
								// Handle Slider input
								pageRange.addEventListener('input', () => {
									pageValue.textContent = `${pageRange.value} ${pageRange.value == 1 ? 'Page' : 'Pages'}`;
									calculateTotal();
								});
								
								// Handle Add-ons Checkboxes
								const checkBoxes = form.querySelectorAll('.checkbox-option');
								checkBoxes.forEach(box => {
									const input = box.querySelector('input[type="checkbox"]');
									box.addEventListener('click', (e) => {
										if (e.target !== input) {
											input.checked = !input.checked;
										}
										box.classList.toggle('selected', input.checked);
										calculateTotal();
									});
								});
								
								// Calculation Logic
								function calculateTotal() {
									const selectedPlatform = form.querySelector('.platform-option.selected');
									if (!selectedPlatform) return;
									
									const basePrice = parseInt(selectedPlatform.getAttribute('data-price'));
									const pagePrice = parseInt(selectedPlatform.getAttribute('data-pageprice'));
									const pagesCount = parseInt(pageRange.value);
									
									let total = basePrice + (pagesCount * pagePrice);
									
									checkBoxes.forEach(box => {
										const input = box.querySelector('input[type="checkbox"]');
										if (input.checked) {
											total += parseInt(box.getAttribute('data-price'));
										}
									});
									
									priceAmount.textContent = `$${total.toLocaleString()}`;
								}
								
								calculateTotal();
								
								// Step Navigation Logic
								const updateWizard = () => {
									// Update step visibility
									steps.forEach(s => s.classList.remove('active'));
									form.querySelector(`.wizard-step[data-step="${currentStep}"]`).classList.add('active');
									
									// Update progress dots
									dots.forEach((dot, index) => {
										const dotStep = index + 1;
										dot.classList.toggle('active', dotStep === currentStep);
										dot.classList.toggle('complete', dotStep < currentStep);
									});
									
									// Update progress line width
									const pct = ((currentStep - 1) / (steps.length - 1)) * 100;
									progressBar.style.width = `${pct}%`;
								};
								
								form.querySelectorAll('.next-step').forEach(btn => {
									btn.addEventListener('click', () => {
										if (currentStep < steps.length) {
											currentStep++;
											updateWizard();
										}
									});
								});
								
								form.querySelectorAll('.prev-step').forEach(btn => {
									btn.addEventListener('click', () => {
										if (currentStep > 1) {
											currentStep--;
											updateWizard();
										}
									});
								});
							});
						</script>
					</div>
				</div>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
