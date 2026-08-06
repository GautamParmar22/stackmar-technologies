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

	<!-- Platform Selector Section -->
	<section class="py-5" id="platform-selector-section">
		<div class="container py-4">
			<div class="text-center mb-5" data-aos="fade-up" data-aos-duration="1000">
				<span class="badge-custom"><i class="bi bi-compass"></i> <?php esc_html_e( 'Interactive Guide', 'stackmar' ); ?></span>
				<h2 class="mb-3"><?php esc_html_e( 'Find Your Ideal Technology Stack', 'stackmar' ); ?></h2>
				<p class="text-muted max-w-600 mx-auto"><?php esc_html_e( 'Answer 3 simple questions to determine the best platform for your launch.', 'stackmar' ); ?></p>
			</div>
			
			<div class="selector-card" data-aos="fade-up" data-aos-duration="1000">
				<!-- Question Step 1 -->
				<div class="selector-step" data-step="1">
					<div class="selector-question"><?php esc_html_e( '1. What is your primary business goal?', 'stackmar' ); ?></div>
					<div class="selector-options">
						<button class="selector-option-btn" data-val="ecommerce">
							<span><?php esc_html_e( 'Sell products online (eCommerce)', 'stackmar' ); ?></span>
							<i class="bi bi-arrow-right-short"></i>
						</button>
						<button class="selector-option-btn" data-val="services">
							<span><?php esc_html_e( 'Promote services & capture leads', 'stackmar' ); ?></span>
							<i class="bi bi-arrow-right-short"></i>
						</button>
						<button class="selector-option-btn" data-val="custom">
							<span><?php esc_html_e( 'Build a custom software / SaaS product', 'stackmar' ); ?></span>
							<i class="bi bi-arrow-right-short"></i>
						</button>
					</div>
				</div>
				
				<!-- Question Step 2 -->
				<div class="selector-step d-none" data-step="2">
					<div class="selector-question"><?php esc_html_e( '2. What is your expected monthly traffic scale?', 'stackmar' ); ?></div>
					<div class="selector-options">
						<button class="selector-option-btn" data-val="small">
							<span><?php esc_html_e( 'Under 5,000 visitors (Early Stage)', 'stackmar' ); ?></span>
							<i class="bi bi-arrow-right-short"></i>
						</button>
						<button class="selector-option-btn" data-val="medium">
							<span><?php esc_html_e( '5,000 to 50,000 visitors (Growth Stage)', 'stackmar' ); ?></span>
							<i class="bi bi-arrow-right-short"></i>
						</button>
						<button class="selector-option-btn" data-val="large">
							<span><?php esc_html_e( '50,000+ visitors (Enterprise Scale)', 'stackmar' ); ?></span>
							<i class="bi bi-arrow-right-short"></i>
						</button>
					</div>
				</div>
				
				<!-- Question Step 3 -->
				<div class="selector-step d-none" data-step="3">
					<div class="selector-question"><?php esc_html_e( '3. What is your dashboard management preference?', 'stackmar' ); ?></div>
					<div class="selector-options">
						<button class="selector-option-btn" data-val="managed">
							<span><?php esc_html_e( 'Fully managed host / Code-free maintenance', 'stackmar' ); ?></span>
							<i class="bi bi-arrow-right-short"></i>
						</button>
						<button class="selector-option-btn" data-val="custom">
							<span><?php esc_html_e( 'Bespoke custom controls & database ownership', 'stackmar' ); ?></span>
							<i class="bi bi-arrow-right-short"></i>
						</button>
					</div>
				</div>
				
				<!-- Recommendation Step -->
				<div class="selector-recommendation" id="recommendationBlock">
					<div class="recommendation-badge" id="recommendationTitle">Laravel</div>
					<h4 class="mb-3 text-dark" id="recommendationHeadline"><?php esc_html_e( 'Custom Enterprise Architecture', 'stackmar' ); ?></h4>
					<p class="text-muted mb-4" id="recommendationDesc"><?php esc_html_e( 'Best for complex web portals, custom SaaS frameworks, and highly bespoke databases.', 'stackmar' ); ?></p>
					<div class="d-flex justify-content-center gap-3">
						<button class="btn-premium btn-premium-secondary" id="restartSelectorBtn"><?php esc_html_e( 'Start Over', 'stackmar' ); ?> <i class="bi bi-arrow-counterclockwise"></i></button>
						<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn-premium btn-premium-primary"><?php esc_html_e( 'Talk to Architect', 'stackmar' ); ?> <i class="bi bi-chat-square-text"></i></a>
					</div>
				</div>
			</div>
		</div>
	</section>
	
	<!-- Platform Selector Script -->
	<script>
		document.addEventListener('DOMContentLoaded', () => {
			const steps = document.querySelectorAll('.selector-step');
			const recBlock = document.getElementById('recommendationBlock');
			const recTitle = document.getElementById('recommendationTitle');
			const recHeadline = document.getElementById('recommendationHeadline');
			const recDesc = document.getElementById('recommendationDesc');
			const restartBtn = document.getElementById('restartSelectorBtn');
			
			let answers = { goal: '', scale: '', preference: '' };
			let currentStep = 1;
			
			const showStep = (stepNum) => {
				steps.forEach(s => s.classList.add('d-none'));
				recBlock.classList.remove('active');
				
				if (stepNum <= steps.length) {
					document.querySelector(`.selector-step[data-step="${stepNum}"]`).classList.remove('d-none');
				} else {
					evaluateRecommendation();
				}
			};
			
			// Add event listeners to options buttons
			steps.forEach(step => {
				const stepNum = parseInt(step.getAttribute('data-step'));
				const buttons = step.querySelectorAll('.selector-option-btn');
				
				buttons.forEach(btn => {
					btn.addEventListener('click', () => {
						const val = btn.getAttribute('data-val');
						if (stepNum === 1) answers.goal = val;
						if (stepNum === 2) answers.scale = val;
						if (stepNum === 3) answers.preference = val;
						
						currentStep++;
						showStep(currentStep);
					});
				});
			});
			
			const evaluateRecommendation = () => {
				recBlock.classList.add('active');
				
				if (answers.goal === 'custom') {
					recTitle.textContent = 'Laravel';
					recHeadline.textContent = 'Bespoke Software Architecture';
					recDesc.textContent = 'Our custom Laravel setup provides complete databases control, custom logic engines, and absolute scaling freedom for SaaS applications.';
				} else if (answers.goal === 'ecommerce') {
					if (answers.scale === 'large' || answers.preference === 'custom') {
						recTitle.textContent = 'WooCommerce';
						recHeadline.textContent = 'High-Growth Custom Shop';
						recDesc.textContent = 'WooCommerce gives you complete control over transaction structures, custom plugins, and zero platform listing fees.';
					} else {
						recTitle.textContent = 'Shopify';
						recHeadline.textContent = 'Smooth & Managed Launch';
						recDesc.textContent = 'Shopify is ideal for fast retail storefront rollouts, offering standard checkouts, automated taxes, and zero server maintenance.';
					}
				} else {
					recTitle.textContent = 'WordPress';
					recHeadline.textContent = 'Dynamic Brand Showcase';
					recDesc.textContent = 'Perfect for lead generation, content management, and localized SEO setups—built using custom Gutenberg performance templates.';
				}
			};
			
			restartBtn.addEventListener('click', () => {
				answers = { goal: '', scale: '', preference: '' };
				currentStep = 1;
				showStep(currentStep);
			});
		});
	</script>
</main>

<?php
get_footer();
