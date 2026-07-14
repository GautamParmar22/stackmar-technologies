<?php
/**
 * The front-page template file.
 *
 * @package StackMar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header();
?>

<main id="main-content">
	<!-- Hero Section -->
	<section id="hero" class="hero-section d-flex align-items-center">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-6" data-aos="fade-right" data-aos-duration="1000">
					<span class="badge-custom">
						<i class="bi bi-rocket-takeoff-fill"></i> <?php esc_html_e( 'eCommerce & Website Launch Agency', 'stackmar' ); ?>
					</span>
					<h1 class="hero-title text-gradient"><?php esc_html_e( 'Launch Your Online Store & Website', 'stackmar' ); ?></h1>
					<p class="hero-subtitle text-muted">
						<?php esc_html_e( 'No website yet? We design, build, and launch your first custom business website, WooCommerce platform, or Shopify store. Take your business online with premium, high-converting digital storefronts.', 'stackmar' ); ?>
					</p>
					<div class="hero-buttons d-flex gap-3 mt-4">
						<a href="#contact" class="btn-premium btn-premium-primary">
							<?php esc_html_e( 'Launch Your Store', 'stackmar' ); ?> <i class="bi bi-chat-square-text"></i>
						</a>
						<a href="#services" class="btn-premium btn-premium-secondary">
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
							<span class="badge bg-dark-subtle text-dark px-3 rounded-pill text-uppercase fs-6"><?php esc_html_e( 'Store Launch', 'stackmar' ); ?></span>
						</div>
						<div class="mb-3">
							<h4 class="mb-1 text-dark"><?php esc_html_e( 'New eCommerce Website', 'stackmar' ); ?></h4>
							<p class="text-muted mb-0"><?php esc_html_e( 'Fully designed, configured, and launched online. Optimized to convert visitors into customers.', 'stackmar' ); ?></p>
						</div>
						<div class="d-flex justify-content-between align-items-center mt-4">
							<div class="d-flex align-items-center gap-2">
								<i class="bi bi-lightning-charge-fill text-warning"></i>
								<span class="fw-bold text-dark"><?php esc_html_e( 'Lighthouse Score: 100', 'stackmar' ); ?></span>
							</div>
							<div class="text-success fw-bold"><i class="bi bi-arrow-up-short"></i> +24.8% INP</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- About Section -->
	<section id="about" class="section-bg-light">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-6" data-aos="fade-up" data-aos-duration="1000">
					<span class="badge-custom"><i class="bi bi-info-circle-fill"></i> <?php esc_html_e( 'Who We Are', 'stackmar' ); ?></span>
					<h2 class="mb-4"><?php esc_html_e( 'Transition From Offline to Online Success', 'stackmar' ); ?></h2>
					<p class="mb-4 text-muted">
						<?php esc_html_e( 'If you do not have a website or an eCommerce store yet, getting online can seem overwhelming. StackMar Technologies guides you through every step—from selecting the right platform to launching a brand-new, ultra-fast custom site.', 'stackmar' ); ?>
					</p>
					<p class="mb-4 text-muted">
						<?php esc_html_e( 'Founded by developers with 4+ years of professional experience, we specialize in taking businesses online with custom WordPress sites and premium Shopify setups that drive revenue from day one.', 'stackmar' ); ?>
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
									<h5 class="mb-1"><?php esc_html_e( 'Zero Bloat Setup', 'stackmar' ); ?></h5>
									<p class="text-muted mb-0"><?php esc_html_e( 'We build fast pages without slow, unnecessary plugins, keeping load times lightning-fast.', 'stackmar' ); ?></p>
								</div>
							</li>
							<li class="d-flex gap-3 align-items-start">
								<i class="bi bi-speedometer2 text-secondary fs-4"></i>
								<div>
									<h5 class="mb-1"><?php esc_html_e( 'Speed Optimization', 'stackmar' ); ?></h5>
									<p class="text-muted mb-0"><?php esc_html_e( 'Speed equals customer sales. We target 95+ Core Web Vitals targets for premium performance.', 'stackmar' ); ?></p>
								</div>
							</li>
							<li class="d-flex gap-3 align-items-start">
								<i class="bi bi-bezier2 text-secondary fs-4"></i>
								<div>
									<h5 class="mb-1"><?php esc_html_e( 'Ready to Grow', 'stackmar' ); ?></h5>
									<p class="text-muted mb-0"><?php esc_html_e( 'Our architectures make it easy to scale catalog counts and process hundreds of concurrent orders.', 'stackmar' ); ?></p>
								</div>
							</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Services Section -->
	<section id="services">
		<div class="container">
			<div class="text-center mb-5" data-aos="fade-up" data-aos-duration="1000">
				<span class="badge-custom"><i class="bi bi-gear-fill"></i> <?php esc_html_e( 'Our Services', 'stackmar' ); ?></span>
				<h2 class="mb-3"><?php esc_html_e( 'Solutions Built for Launching & Scaling', 'stackmar' ); ?></h2>
				<p class="text-muted max-w-600 mx-auto"><?php esc_html_e( 'We provide end-to-end development to establish your first digital presence.', 'stackmar' ); ?></p>
			</div>
			<div class="row g-4">
				<!-- Service 1 -->
				<div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="100">
					<div class="premium-card">
						<div class="premium-card-icon">
							<i class="bi bi-braces"></i>
						</div>
						<h3><?php esc_html_e( 'Custom Web Dev', 'stackmar' ); ?></h3>
						<p class="text-muted mb-4"><?php esc_html_e( 'Fully personalized business website design tailored uniquely to represent your brand online.', 'stackmar' ); ?></p>
						<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="text-decoration-none fw-semibold text-secondary">
							<?php esc_html_e( 'Learn More', 'stackmar' ); ?> <i class="bi bi-arrow-right"></i>
						</a>
					</div>
				</div>
				<!-- Service 2 -->
				<div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
					<div class="premium-card">
						<div class="premium-card-icon">
							<i class="bi bi-wordpress"></i>
						</div>
						<h3><?php esc_html_e( 'First WordPress & Woo Shop', 'stackmar' ); ?></h3>
						<p class="text-muted mb-4"><?php esc_html_e( 'Build your first self-hosted WordPress site or WooCommerce checkout store to list items and take payments.', 'stackmar' ); ?></p>
						<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="text-decoration-none fw-semibold text-secondary">
							<?php esc_html_e( 'Learn More', 'stackmar' ); ?> <i class="bi bi-arrow-right"></i>
						</a>
					</div>
				</div>
				<!-- Service 3 -->
				<div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300">
					<div class="premium-card">
						<div class="premium-card-icon">
							<i class="bi bi-shop"></i>
						</div>
						<h3><?php esc_html_e( 'Shopify Store Launch', 'stackmar' ); ?></h3>
						<p class="text-muted mb-4"><?php esc_html_e( 'Bespoke storefront setup on Shopify, customized payment systems, and inventory uploads.', 'stackmar' ); ?></p>
						<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="text-decoration-none fw-semibold text-secondary">
							<?php esc_html_e( 'Learn More', 'stackmar' ); ?> <i class="bi bi-arrow-right"></i>
						</a>
					</div>
				</div>
				<!-- Service 4 -->
				<div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="400">
					<div class="premium-card">
						<div class="premium-card-icon">
							<i class="bi bi-laptop"></i>
						</div>
						<h3><?php esc_html_e( 'Custom Web Apps', 'stackmar' ); ?></h3>
						<p class="text-muted mb-4"><?php esc_html_e( 'Enterprise-grade dashboards, booking portals, and scalable SaaS solutions built to perform.', 'stackmar' ); ?></p>
						<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="text-decoration-none fw-semibold text-secondary">
							<?php esc_html_e( 'Learn More', 'stackmar' ); ?> <i class="bi bi-arrow-right"></i>
						</a>
					</div>
				</div>
				<!-- Service 5 -->
				<div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="500">
					<div class="premium-card">
						<div class="premium-card-icon">
							<i class="bi bi-database-fill-gear"></i>
						</div>
						<h3><?php esc_html_e( 'APIs & Integrations', 'stackmar' ); ?></h3>
						<p class="text-muted mb-4"><?php esc_html_e( 'High performance REST APIs, webhooks, and third-party CRM or ERP synchronization.', 'stackmar' ); ?></p>
						<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="text-decoration-none fw-semibold text-secondary">
							<?php esc_html_e( 'Learn More', 'stackmar' ); ?> <i class="bi bi-arrow-right"></i>
						</a>
					</div>
				</div>
				<!-- Service 6 -->
				<div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="600">
					<div class="premium-card">
						<div class="premium-card-icon">
							<i class="bi bi-lightning-charge"></i>
						</div>
						<h3><?php esc_html_e( 'Performance & SEO', 'stackmar' ); ?></h3>
						<p class="text-muted mb-4"><?php esc_html_e( 'Speed optimization, semantic clean ups, and high visibility search engine positioning.', 'stackmar' ); ?></p>
						<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="text-decoration-none fw-semibold text-secondary">
							<?php esc_html_e( 'Learn More', 'stackmar' ); ?> <i class="bi bi-arrow-right"></i>
						</a>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Technology Stack Section -->
	<section id="tech-stack" class="section-bg-dark text-white">
		<div class="container">
			<div class="text-center mb-5" data-aos="fade-up" data-aos-duration="1000">
				<span class="badge-custom"><i class="bi bi-cpu"></i> <?php esc_html_e( 'Architecture Stack', 'stackmar' ); ?></span>
				<h2 class="mb-3"><?php esc_html_e( 'Modern & Solid Infrastructure', 'stackmar' ); ?></h2>
				<p class="text-white-50"><?php esc_html_e( 'Our curated technologies are chosen for reliability, fast load speeds, and enterprise scale readiness.', 'stackmar' ); ?></p>
			</div>
			<div class="row g-4 row-cols-2 row-cols-md-4 justify-content-center">
				<div class="col" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="100">
					<div class="tech-logo-wrapper">
						<i class="bi bi-filetype-php"></i>
						<span class="fw-bold text-dark"><?php esc_html_e( 'PHP', 'stackmar' ); ?></span>
					</div>
				</div>
				<div class="col" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
					<div class="tech-logo-wrapper">
						<i class="bi bi-bootstrap"></i>
						<span class="fw-bold text-dark"><?php esc_html_e( 'Laravel', 'stackmar' ); ?></span>
					</div>
				</div>
				<div class="col" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300">
					<div class="tech-logo-wrapper">
						<i class="bi bi-wordpress"></i>
						<span class="fw-bold text-dark"><?php esc_html_e( 'WordPress', 'stackmar' ); ?></span>
					</div>
				</div>
				<div class="col" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="400">
					<div class="tech-logo-wrapper">
						<i class="bi bi-bag-heart"></i>
						<span class="fw-bold text-dark"><?php esc_html_e( 'WooCommerce', 'stackmar' ); ?></span>
					</div>
				</div>
				<div class="col" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="500">
					<div class="tech-logo-wrapper">
						<i class="bi bi-shop-window"></i>
						<span class="fw-bold text-dark"><?php esc_html_e( 'Shopify', 'stackmar' ); ?></span>
					</div>
				</div>
				<div class="col" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="600">
					<div class="tech-logo-wrapper">
						<i class="bi bi-database"></i>
						<span class="fw-bold text-dark"><?php esc_html_e( 'MySQL', 'stackmar' ); ?></span>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Development Process Section -->
	<section id="process">
		<div class="container">
			<div class="text-center mb-5" data-aos="fade-up" data-aos-duration="1000">
				<span class="badge-custom"><i class="bi bi-bezier"></i> <?php esc_html_e( 'Process', 'stackmar' ); ?></span>
				<h2 class="mb-3"><?php esc_html_e( 'Our Core Development Flow', 'stackmar' ); ?></h2>
				<p class="text-muted"><?php esc_html_e( 'How we transform your requirements into production-ready software.', 'stackmar' ); ?></p>
			</div>
			<div class="row g-4">
				<div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="100">
					<div class="premium-card">
						<h4 class="text-gradient mb-3"><?php esc_html_e( '01. Discovery', 'stackmar' ); ?></h4>
						<p class="text-muted mb-0"><?php esc_html_e( 'We analyze technical architecture constraints and establish scope maps.', 'stackmar' ); ?></p>
					</div>
				</div>
				<div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
					<div class="premium-card">
						<h4 class="text-gradient mb-3"><?php esc_html_e( '02. Design', 'stackmar' ); ?></h4>
						<p class="text-muted mb-0"><?php esc_html_e( 'Interactive wireframing and user experience layouts styled for premium quality.', 'stackmar' ); ?></p>
					</div>
				</div>
				<div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300">
					<div class="premium-card">
						<h4 class="text-gradient mb-3"><?php esc_html_e( '03. Build', 'stackmar' ); ?></h4>
						<p class="text-muted mb-0"><?php esc_html_e( 'Clean coding, robust backend setup, and responsive UI implementations.', 'stackmar' ); ?></p>
					</div>
				</div>
				<div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="400">
					<div class="premium-card">
						<h4 class="text-gradient mb-3"><?php esc_html_e( '04. Launch', 'stackmar' ); ?></h4>
						<p class="text-muted mb-0"><?php esc_html_e( 'Continuous integration, automated sanity tests, and speed optimizations.', 'stackmar' ); ?></p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Solution Showcase Section -->
	<section id="solutions" class="section-bg-light">
		<div class="container">
			<div class="text-center mb-5" data-aos="fade-up" data-aos-duration="1000">
				<span class="badge-custom"><i class="bi bi-display"></i> <?php esc_html_e( 'Showcase', 'stackmar' ); ?></span>
				<h2 class="mb-3"><?php esc_html_e( 'Concept Solutions Blueprint', 'stackmar' ); ?></h2>
				<p class="text-muted"><?php esc_html_e( 'A representation of what we architect and build for different business applications.', 'stackmar' ); ?></p>
			</div>
			<div class="row g-4">
				<?php
				// Fetch latest case studies dynamically
				$case_studies = new WP_Query( array(
					'post_type'      => 'case-study',
					'posts_per_page' => 3,
				) );

				if ( $case_studies->have_posts() ) :
					while ( $case_studies->have_posts() ) : $case_studies->the_post();
						?>
						<div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1000">
							<div class="premium-card h-100 d-flex flex-column justify-content-between">
								<div>
									<div class="d-flex justify-content-between align-items-center mb-3">
										<span class="badge bg-secondary-subtle text-secondary px-3 py-1 rounded-pill">
											<?php
											$categories = get_the_terms( get_the_ID(), 'category' );
											echo ( ! empty( $categories ) && ! is_wp_error( $categories ) ) ? esc_html( $categories[0]->name ) : esc_html__( 'SaaS Portal', 'stackmar' );
											?>
										</span>
										<small class="text-muted fw-bold text-uppercase"><?php esc_html_e( 'Blueprint', 'stackmar' ); ?></small>
									</div>
									<h3><?php the_title(); ?></h3>
									<p class="text-muted mb-4"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 15 ) ); ?></p>
								</div>
								<a href="<?php the_permalink(); ?>" class="text-decoration-none fw-semibold text-secondary mt-auto">
									<?php esc_html_e( 'View Blueprint', 'stackmar' ); ?> <i class="bi bi-arrow-right"></i>
								</a>
							</div>
						</div>
						<?php
					endwhile;
					wp_reset_postdata();
				else :
					// Fallback layout matching index.html
					?>
					<!-- Concept 1 -->
					<div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="100">
						<div class="premium-card">
							<div class="d-flex justify-content-between align-items-center mb-3">
								<span class="badge bg-secondary-subtle text-secondary px-3 py-1 rounded-pill"><?php esc_html_e( 'SaaS Portal', 'stackmar' ); ?></span>
								<small class="text-muted fw-bold text-uppercase"><?php esc_html_e( 'Concept Solution', 'stackmar' ); ?></small>
							</div>
							<h3><?php esc_html_e( 'CRM Platform', 'stackmar' ); ?></h3>
							<p class="text-muted mb-4"><?php esc_html_e( 'Complete lead scoring dashboard, fast search indices, and REST API sync layers.', 'stackmar' ); ?></p>
							<a href="<?php echo esc_url( get_post_type_archive_link( 'case-study' ) ); ?>" class="text-decoration-none fw-semibold text-secondary">
								<?php esc_html_e( 'View Blueprint', 'stackmar' ); ?> <i class="bi bi-arrow-right"></i>
							</a>
						</div>
					</div>
					<!-- Concept 2 -->
					<div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
						<div class="premium-card">
							<div class="d-flex justify-content-between align-items-center mb-3">
								<span class="badge bg-secondary-subtle text-secondary px-3 py-1 rounded-pill"><?php esc_html_e( 'ERP Core', 'stackmar' ); ?></span>
								<small class="text-muted fw-bold text-uppercase"><?php esc_html_e( 'Concept Solution', 'stackmar' ); ?></small>
							</div>
							<h3><?php esc_html_e( 'Inventory ERP', 'stackmar' ); ?></h3>
							<p class="text-muted mb-4"><?php esc_html_e( 'Multi-warehouse stock calculations, real-time dispatch webhooks, and secure audit trails.', 'stackmar' ); ?></p>
							<a href="<?php echo esc_url( get_post_type_archive_link( 'case-study' ) ); ?>" class="text-decoration-none fw-semibold text-secondary">
								<?php esc_html_e( 'View Blueprint', 'stackmar' ); ?> <i class="bi bi-arrow-right"></i>
							</a>
						</div>
					</div>
					<!-- Concept 3 -->
					<div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300">
						<div class="premium-card">
							<div class="d-flex justify-content-between align-items-center mb-3">
								<span class="badge bg-secondary-subtle text-secondary px-3 py-1 rounded-pill"><?php esc_html_e( 'eCommerce', 'stackmar' ); ?></span>
								<small class="text-muted fw-bold text-uppercase"><?php esc_html_e( 'Concept Solution', 'stackmar' ); ?></small>
							</div>
							<h3><?php esc_html_e( 'WooCommerce Checkout', 'stackmar' ); ?></h3>
							<p class="text-muted mb-4"><?php esc_html_e( 'Optimized store templates with speed optimizations for cart performance and checkouts.', 'stackmar' ); ?></p>
							<a href="<?php echo esc_url( get_post_type_archive_link( 'case-study' ) ); ?>" class="text-decoration-none fw-semibold text-secondary">
								<?php esc_html_e( 'View Blueprint', 'stackmar' ); ?> <i class="bi bi-arrow-right"></i>
							</a>
						</div>
					</div>
				<?php endif; ?>
			</div>
			<div class="text-center mt-5">
				<a href="<?php echo esc_url( get_post_type_archive_link( 'case-study' ) ); ?>" class="btn-premium btn-premium-primary">
					<?php esc_html_e( 'View All Showcases', 'stackmar' ); ?> <i class="bi bi-grid-3x3-gap-fill"></i>
				</a>
			</div>
		</div>
	</section>

	<!-- FAQ Section -->
	<section id="faq">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-5" data-aos="fade-up" data-aos-duration="1000">
					<span class="badge-custom"><i class="bi bi-question-circle"></i> <?php esc_html_e( 'Support FAQ', 'stackmar' ); ?></span>
					<h2 class="mb-4"><?php esc_html_e( 'Common Questions', 'stackmar' ); ?></h2>
					<p class="text-muted mb-4"><?php esc_html_e( 'Get quick answers regarding our service architectures, development frameworks, and integration workflows.', 'stackmar' ); ?></p>
					<a href="#contact" class="btn-premium btn-premium-secondary">
						<?php esc_html_e( 'Book Discovery Call', 'stackmar' ); ?>
					</a>
				</div>
				<div class="col-lg-7" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
					<div class="accordion-premium">
						<div class="accordion-premium-item">
							<button class="accordion-premium-header">
								<?php esc_html_e( 'What technologies do you specialize in?', 'stackmar' ); ?>
								<i class="bi bi-chevron-down accordion-premium-icon"></i>
							</button>
							<div class="accordion-premium-body">
								<div class="accordion-premium-content">
									<?php esc_html_e( 'We specialize in backend systems built with Laravel and PHP, eCommerce solutions using WordPress, WooCommerce, and Shopify, and modern custom web applications.', 'stackmar' ); ?>
								</div>
							</div>
						</div>
						<div class="accordion-premium-item">
							<button class="accordion-premium-header">
								<?php esc_html_e( 'Are your founders experienced?', 'stackmar' ); ?>
								<i class="bi bi-chevron-down accordion-premium-icon"></i>
							</button>
							<div class="accordion-premium-body">
								<div class="accordion-premium-content">
									<?php esc_html_e( 'Yes, StackMar Technologies is founded by developers with 4+ years of professional industry experience in Laravel, PHP, WordPress, and WooCommerce.', 'stackmar' ); ?>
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
									<?php esc_html_e( 'Yes, we build secure, high-performance REST APIs and custom integrations with third-party software, CRMs, ERPs, and external platforms.', 'stackmar' ); ?>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- CTA & Contact Section -->
	<section id="contact" class="section-bg-light">
		<div class="container">
			<div class="row g-5">
				<div class="col-lg-6" data-aos="fade-up" data-aos-duration="1000">
					<span class="badge-custom"><i class="bi bi-envelope"></i> <?php esc_html_e( 'Contact Us', 'stackmar' ); ?></span>
					<h2 class="mb-4"><?php esc_html_e( 'Let\'s Build Something Exceptional', 'stackmar' ); ?></h2>
					<p class="text-muted mb-5"><?php esc_html_e( 'Have a project, feature, or optimization request? Reach out to schedule a consultation with our experienced development team.', 'stackmar' ); ?></p>
					
					<div class="d-flex flex-column gap-4">
						<div class="d-flex gap-3 align-items-center">
							<div class="premium-card-icon m-0 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
								<i class="bi bi-envelope-at-fill"></i>
							</div>
							<div>
								<h6 class="mb-0 text-muted"><?php esc_html_e( 'Email Support', 'stackmar' ); ?></h6>
								<span class="fw-bold text-dark"><?php esc_html_e( 'info@stackmartechnologies.com', 'stackmar' ); ?></span>
							</div>
						</div>
						<div class="d-flex gap-3 align-items-center">
							<div class="premium-card-icon m-0 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
								<i class="bi bi-globe"></i>
							</div>
							<div>
								<h6 class="mb-0 text-muted"><?php esc_html_e( 'Website', 'stackmar' ); ?></h6>
								<span class="fw-bold text-dark"><?php esc_html_e( 'stackmartechnologies.com', 'stackmar' ); ?></span>
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
					<div class="premium-card bg-white p-4 p-md-5">
						<h3 class="mb-4"><?php esc_html_e( 'Request a Quote', 'stackmar' ); ?></h3>
						<form action="#" method="POST" onsubmit="event.preventDefault(); alert('Consultation request sent!');">
							<div class="form-group-premium">
								<label for="name" class="form-label text-muted fw-semibold"><?php esc_html_e( 'Name', 'stackmar' ); ?></label>
								<input type="text" id="name" class="form-control-premium" placeholder="<?php esc_attr_e( 'John Doe', 'stackmar' ); ?>" required>
							</div>
							<div class="form-group-premium">
								<label for="email" class="form-label text-muted fw-semibold"><?php esc_html_e( 'Email Address', 'stackmar' ); ?></label>
								<input type="email" id="email" class="form-control-premium" placeholder="<?php esc_attr_e( 'john@example.com', 'stackmar' ); ?>" required>
							</div>
							<div class="form-group-premium">
								<label for="message" class="form-label text-muted fw-semibold"><?php esc_html_e( 'Project Details', 'stackmar' ); ?></label>
								<textarea id="message" rows="4" class="form-control-premium" placeholder="<?php esc_attr_e( 'Describe your development needs...', 'stackmar' ); ?>" required></textarea>
							</div>
							<button type="submit" class="btn-premium btn-premium-primary w-100 justify-content-center mt-3">
								<?php esc_html_e( 'Send Message', 'stackmar' ); ?> <i class="bi bi-send-fill"></i>
							</button>
						</form>
					</div>
				</div>
			</div>
		</div>
	</section>
</main>

<script>
	// Simple homepage interactive script (counter values animation)
	document.addEventListener('DOMContentLoaded', function() {
		const counters = document.querySelectorAll('.counter-value');
		const speed = 200;

		const startCounter = (counter) => {
			const target = +counter.getAttribute('data-target');
			const suffix = counter.getAttribute('data-suffix') || '';
			let count = 0;
			const increment = target / speed;

			const updateCount = () => {
				count += increment;
				if (count < target) {
					counter.innerText = Math.ceil(count) + suffix;
					setTimeout(updateCount, 1);
				} else {
					counter.innerText = target + suffix;
				}
			};
			updateCount();
		};

		// Run counter animation when about section comes in view
		const observer = new IntersectionObserver((entries) => {
			entries.forEach(entry => {
				if (entry.isIntersecting) {
					counters.forEach(startCounter);
					observer.unobserve(entry.target);
				}
			});
		}, { threshold: 0.5 });

		const aboutSection = document.querySelector('#about');
		if (aboutSection) {
			observer.observe(aboutSection);
		}
	});
</script>

<?php
get_footer();
