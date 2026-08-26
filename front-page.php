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
						<div class="d-flex justify-content-between align-items-center mb-3">
							<div class="d-flex gap-2">
								<span style="width:12px;height:12px;background:#ef4444;border-radius:50%;display:inline-block;"></span>
								<span style="width:12px;height:12px;background:#f59e0b;border-radius:50%;display:inline-block;"></span>
								<span style="width:12px;height:12px;background:#10b981;border-radius:50%;display:inline-block;"></span>
							</div>
							<span class="badge bg-dark-subtle text-dark px-3 rounded-pill text-uppercase fs-6" id="visualizerBadge"><?php esc_html_e( 'Speed', 'stackmar' ); ?></span>
						</div>
						
						<!-- Visualizer Tabs -->
						<div class="visualizer-tabs d-flex justify-content-center gap-2 mb-3">
							<button class="visualizer-tab-btn active" data-tab="perf"><?php esc_html_e( 'Speed', 'stackmar' ); ?></button>
							<button class="visualizer-tab-btn" data-tab="sec"><?php esc_html_e( 'Security', 'stackmar' ); ?></button>
							<button class="visualizer-tab-btn" data-tab="seo"><?php esc_html_e( 'SEO', 'stackmar' ); ?></button>
						</div>
						
						<!-- Visualizer Main Dial -->
						<div class="visualizer-dial-container text-center py-2">
							<div class="visualizer-dial">
								<svg viewBox="0 0 100 100" class="visualizer-svg" style="width: 140px; height: 140px;">
									<!-- Background Circle -->
									<circle cx="50" cy="50" r="45" class="dial-bg"></circle>
									<!-- Foreground Circle -->
									<circle cx="50" cy="50" r="45" class="dial-fg" id="dialCircle" stroke-dasharray="283" stroke-dashoffset="283"></circle>
								</svg>
								<div class="dial-score" id="dialScoreVal">0</div>
							</div>
						</div>
						
						<!-- Visualizer Details -->
						<div class="visualizer-details text-center mt-3">
							<div class="tab-detail" id="detailPerf">
								<div class="text-success fw-bold mb-1"><i class="bi bi-arrow-up-short"></i> <?php esc_html_e( '+24.8% INP Optimization', 'stackmar' ); ?></div>
								<small class="text-muted"><?php esc_html_e( 'TTFB: 0.18s | LCP: 1.2s | FID: 12ms', 'stackmar' ); ?></small>
							</div>
							<div class="tab-detail d-none" id="detailSec">
								<div class="text-primary fw-bold mb-1"><i class="bi bi-shield-check"></i> <?php esc_html_e( 'Clean Exploit Hardening', 'stackmar' ); ?></div>
								<small class="text-muted"><?php esc_html_e( 'CSP Header: Active | SQL Filter: Safe', 'stackmar' ); ?></small>
							</div>
							<div class="tab-detail d-none" id="detailSeo">
								<div class="text-warning fw-bold mb-1"><i class="bi bi-graph-up-arrow"></i> <?php esc_html_e( 'JSON-LD Structured Cards', 'stackmar' ); ?></div>
								<small class="text-muted"><?php esc_html_e( 'Indexing Rank: +42% | Keywords Setup', 'stackmar' ); ?></small>
							</div>
						</div>
						
						<script>
							document.addEventListener('DOMContentLoaded', () => {
								const tabs = document.querySelectorAll('.visualizer-tab-btn');
								const badge = document.getElementById('visualizerBadge');
								const dial = document.getElementById('dialCircle');
								const scoreVal = document.getElementById('dialScoreVal');
								
								const details = {
									perf: document.getElementById('detailPerf'),
									sec: document.getElementById('detailSec'),
									seo: document.getElementById('detailSeo')
								};
								
								const scores = {
									perf: 100,
									sec: 98,
									seo: 95
								};
								
								const circumference = 2 * Math.PI * 45; // ~282.7
								
								function animateDial(score) {
									let current = 0;
									const step = score / 50;
									scoreVal.textContent = "0";
									dial.style.strokeDashoffset = circumference;
									
									const interval = setInterval(() => {
										current += step;
										if (current >= score) {
											current = score;
											clearInterval(interval);
										}
										
										// Update number
										scoreVal.textContent = Math.round(current);
										
										// Update stroke offset
										const pct = ((100 - current) / 100) * circumference;
										dial.style.strokeDashoffset = pct;
									}, 15);
								}
								
								// Trigger default animation
								animateDial(scores.perf);
								
								tabs.forEach(tab => {
									tab.addEventListener('click', () => {
										tabs.forEach(t => t.classList.remove('active'));
										tab.classList.add('active');
										
										const activeTab = tab.getAttribute('data-tab');
										
										// Swap details
										Object.keys(details).forEach(k => {
											details[k].classList.add('d-none');
										});
										details[activeTab].classList.remove('d-none');
										
										// Update badge
										badge.textContent = tab.textContent;
										
										// Animate
										animateDial(scores[activeTab]);
									});
								});
							});
						</script>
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
						<svg role="img" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><title>Laravel</title><path d="M23.642 5.43a.364.364 0 01.014.1v5.149c0 .135-.073.26-.189.326l-4.323 2.49v4.934a.378.378 0 01-.188.326L9.93 23.949a.316.316 0 01-.066.027c-.008.002-.016.008-.024.01a.348.348 0 01-.192 0c-.011-.002-.02-.008-.03-.012-.02-.008-.042-.014-.062-.025L.533 18.755a.376.376 0 01-.189-.326V2.974c0-.033.005-.066.014-.098.003-.012.01-.02.014-.032a.369.369 0 01.023-.058c.004-.013.015-.022.023-.033l.033-.045c.012-.01.025-.018.037-.027.014-.012.027-.024.041-.034H.53L5.043.05a.375.375 0 01.375 0L9.93 2.647h.002c.015.01.027.021.04.033l.038.027c.013.014.02.03.033.045.008.011.02.021.025.033.01.02.017.038.024.058.003.011.01.021.013.032.01.031.014.064.014.098v9.652l3.76-2.164V5.527c0-.033.004-.066.013-.098.003-.01.01-.02.013-.032a.487.487 0 01.024-.059c.007-.012.018-.02.025-.033.012-.015.021-.03.033-.043.012-.012.025-.02.037-.028.014-.01.026-.023.041-.032h.001l4.513-2.598a.375.375 0 01.375 0l4.513 2.598c.016.01.027.021.042.031.012.01.025.018.036.028.013.014.022.03.034.044.008.012.019.021.024.033.011.02.018.04.024.06.006.01.012.021.015.032zm-.74 5.032V6.179l-1.578.908-2.182 1.256v4.283zm-4.51 7.75v-4.287l-2.147 1.225-6.126 3.498v4.325zM1.093 3.624v14.588l8.273 4.761v-4.325l-4.322-2.445-.002-.003H5.04c-.014-.01-.025-.021-.04-.031-.011-.01-.024-.018-.035-.027l-.001-.002c-.013-.012-.021-.025-.031-.04-.01-.011-.021-.022-.028-.036h-.002c-.008-.014-.013-.031-.02-.047-.006-.016-.014-.027-.018-.043a.49.49 0 01-.008-.057c-.002-.014-.006-.027-.006-.041V5.789l-2.18-1.257zM5.23.81L1.47 2.974l3.76 2.164 3.758-2.164zm1.956 13.505l2.182-1.256V3.624l-1.58.91-2.182 1.255v9.435zm11.581-10.95l-3.76 2.163 3.76 2.163 3.759-2.164zm-.376 4.978L16.21 7.087 14.63 6.18v4.283l2.182 1.256 1.58.908zm-8.65 9.654l5.514-3.148 2.756-1.572-3.757-2.163-4.323 2.489-3.941 2.27z"/></svg>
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
						<svg role="img" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><title>WooCommerce</title><path d="M.754 9.58a.754.754 0 00-.754.758v2.525c0 .42.339.758.758.758h3.135l1.431.799-.326-.799h2.373a.757.757 0 00.758-.758v-2.525a.757.757 0 00-.758-.758H.754zm2.709.445h.03c.065.001.124.023.179.067a.26.26 0 01.103.19.29.29 0 01-.033.16c-.13.239-.236.64-.322 1.199-.083.541-.114.965-.094 1.267a.392.392 0 01-.039.219.213.213 0 01-.176.12c-.086.006-.177-.034-.263-.124-.31-.316-.555-.788-.735-1.416-.216.425-.375.744-.478.957-.196.376-.363.568-.502.578-.09.007-.166-.069-.233-.228-.17-.436-.352-1.277-.548-2.524a.297.297 0 01.054-.222c.047-.064.116-.095.21-.102.169-.013.265.065.288.238.103.695.217 1.284.336 1.766l.727-1.387c.066-.126.15-.192.25-.199.146-.01.237.083.273.28.083.441.188.817.315 1.136.086-.844.233-1.453.44-1.828a.255.255 0 01.218-.147zm1.293.36c.056 0 .116.006.18.02.232.05.411.177.53.386.107.18.161.395.161.654 0 .343-.087.654-.26.94-.2.332-.459.5-.781.5a.88.88 0 01-.18-.022.763.763 0 01-.531-.384 1.287 1.287 0 01-.158-.659c0-.342.085-.655.258-.937.202-.333.462-.498.78-.498zm2.084 0c.056 0 .116.006.18.02.236.05.411.177.53.386.107.18.16.395.16.654 0 .343-.086.654-.259.94-.2.332-.459.5-.781.5a.88.88 0 01-.18-.022.763.763 0 01-.531-.384 1.287 1.287 0 01-.16-.659c0-.342.087-.655.26-.937.202-.333.462-.498.78-.498zm4.437.047c-.305 0-.546.102-.718.304-.173.203-.256.49-.256.856 0 .395.086.697.256.906.17.21.418.316.744.316.315 0 .559-.107.728-.316.17-.21.256-.504.256-.883s-.087-.673-.26-.879c-.176-.202-.424-.304-.75-.304zm-1.466.002a1.13 1.13 0 00-.84.326c-.223.22-.332.499-.332.838 0 .362.108.658.328.88.22.223.505.336.861.336.103 0 .22-.016.346-.052v-.54c-.117.034-.216.051-.303.051a.545.545 0 01-.422-.177c-.106-.12-.16-.278-.16-.48 0-.19.053-.348.156-.468a.498.498 0 01.397-.181c.103 0 .212.015.332.049v-.537a1.394 1.394 0 00-.363-.045zm12.414 0a1.135 1.135 0 00-.84.326c-.223.22-.332.499-.332.838 0 .362.108.658.328.88.22.223.506.336.861.336.103 0 .22-.016.346-.052v-.54c-.116.034-.216.051-.303.051a.545.545 0 01-.422-.177c-.106-.12-.16-.278-.16-.48 0-.19.053-.348.156-.468a.498.498 0 01.397-.181c.103 0 .212.015.332.049v-.537a1.394 1.394 0 00-.363-.045zm-9.598.06l-.29 2.264h.579l.156-1.559.395 1.559h.412l.379-1.555.164 1.555h.603l-.304-2.264h-.791l-.12.508c-.03.13-.06.264-.087.4l-.067.352a29.97 29.97 0 00-.258-1.26h-.771zm2.768 0l-.29 2.264h.579l.156-1.559.396 1.559h.412l.375-1.555.165 1.555h.603l-.305-2.264h-.789l-.119.508c-.03.13-.06.264-.086.4l-.066.352c-.063-.352-.15-.771-.26-1.26h-.771zm3.988 0v2.264h.611v-1.031h.012l.494 1.03h.645l-.489-1.019a.61.61 0 00.37-.552.598.598 0 00-.25-.506c-.167-.123-.394-.186-.68-.186h-.713zm3.377 0v2.264H24v-.483h-.63v-.414h.54v-.468h-.54v-.416h.626v-.483H22.76zm-4.793.004v2.264h1.24v-.483h-.627v-.416h.541v-.468h-.54v-.415h.622v-.482h-1.236zm2.025.432c.146.003.25.025.313.072.063.046.091.12.091.227 0 .156-.135.236-.404.24v-.54zm-15.22.011c-.104 0-.205.069-.301.211a1.078 1.078 0 00-.2.639c0 .096.02.2.06.303.049.13.117.198.196.215.083.016.173-.02.27-.106.123-.11.205-.273.252-.492.016-.077.023-.16.023-.246 0-.097-.02-.2-.06-.303-.05-.13-.116-.198-.196-.215a.246.246 0 00-.045-.006zm2.083 0c-.103 0-.204.069-.3.211a1.078 1.078 0 00-.2.639c0 .096.02.2.06.303.049.13.117.198.196.215.083.016.173-.02.27-.106.123-.11.205-.273.252-.492.013-.077.023-.16.023-.246 0-.097-.02-.2-.06-.303-.05-.13-.116-.198-.196-.215a.246.246 0 00-.045-.006zm4.428.006c.233 0 .354.218.354.66-.004.273-.038.46-.098.553a.293.293 0 01-.262.139.266.266 0 01-.242-.139c-.056-.093-.084-.28-.084-.562 0-.436.11-.65.332-.65Z"/></svg>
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
					<div class="faq-search-wrapper mb-4">
						<i class="bi bi-search faq-search-icon"></i>
						<input type="text" class="faq-search-input" id="faqSearchInput" placeholder="<?php esc_attr_e( 'Search questions or keywords...', 'stackmar' ); ?>">
					</div>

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
					<script>
						document.addEventListener('DOMContentLoaded', () => {
							const searchInput = document.getElementById('faqSearchInput');
							const faqItems = document.querySelectorAll('.accordion-premium-item');
							
							if (!searchInput) return;
							
							searchInput.addEventListener('input', () => {
								const filter = searchInput.value.toLowerCase().trim();
								
								faqItems.forEach(item => {
									const header = item.querySelector('.accordion-premium-header').textContent.toLowerCase();
									const body = item.querySelector('.accordion-premium-content').textContent.toLowerCase();
									
									if (header.includes(filter) || body.includes(filter)) {
										item.classList.remove('d-none');
									} else {
										item.classList.add('d-none');
									}
								});
							});
						});
					</script>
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
								<span class="fw-bold text-dark"><?php esc_html_e( 'stackmartechnologies.com', 'stackmar' ); ?></span>
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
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
