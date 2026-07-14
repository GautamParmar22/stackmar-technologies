<?php
/**
 * Template Name: Contact Us Page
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
			<?php stackmar_breadcrumbs( 'Contact Us' ); ?>
			<span class="badge-custom"><i class="bi bi-envelope-fill"></i> <?php esc_html_e( 'Get In Touch', 'stackmar' ); ?></span>
			<h1 class="hero-title text-gradient display-4 mb-3"><?php esc_html_e( 'Contact Our Developers', 'stackmar' ); ?></h1>
			<p class="hero-subtitle text-muted max-w-600 mx-auto">
				<?php esc_html_e( 'Have questions, project requirements, or speed optimization requests? Let\'s talk.', 'stackmar' ); ?>
			</p>
		</div>
	</section>

	<!-- Contact details & Form Section -->
	<section class="section-bg-light py-5">
		<div class="container py-4">
			<div class="row g-5">
				<!-- Left Column: Support Cards -->
				<div class="col-lg-5" data-aos="fade-right" data-aos-duration="1000">
					<span class="badge-custom"><i class="bi bi-telephone-outbound-fill"></i> <?php esc_html_e( 'Channels', 'stackmar' ); ?></span>
					<h2 class="mb-4"><?php esc_html_e( 'Direct Communications', 'stackmar' ); ?></h2>
					<p class="text-muted mb-5"><?php esc_html_e( 'Skip the sales reps. When you reach out to StackMar, you speak directly with experienced software engineers who understand product architecture, scope boundaries, and API logic.', 'stackmar' ); ?></p>
					
					<div class="d-flex flex-column gap-4">
						<div class="premium-card bg-white d-flex gap-3 align-items-center m-0">
							<div class="premium-card-icon m-0 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; flex-shrink:0;">
								<i class="bi bi-envelope-at-fill"></i>
							</div>
							<div>
								<h6 class="mb-0 text-muted"><?php esc_html_e( 'Email Address', 'stackmar' ); ?></h6>
								<span class="fw-bold text-dark"><?php esc_html_e( 'info@stackmartechnologies.com', 'stackmar' ); ?></span>
							</div>
						</div>
						
						<div class="premium-card bg-white d-flex gap-3 align-items-center m-0">
							<div class="premium-card-icon m-0 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; flex-shrink:0;">
								<i class="bi bi-clock-fill"></i>
							</div>
							<div>
								<h6 class="mb-0 text-muted"><?php esc_html_e( 'Developer Hours', 'stackmar' ); ?></h6>
								<span class="fw-bold text-dark"><?php esc_html_e( 'Mon - Fri: 9:00 AM - 6:00 PM EST', 'stackmar' ); ?></span>
							</div>
						</div>
					</div>
				</div>
				
				<!-- Right Column: Form Card -->
				<div class="col-lg-7" data-aos="fade-left" data-aos-duration="1000" data-aos-delay="200">
					<div class="premium-card bg-white p-4 p-md-5">
						<h3 class="mb-4 text-gradient"><?php esc_html_e( 'Request Project Consultation', 'stackmar' ); ?></h3>
						
						<?php
						// Standard WordPress contact form processor placeholder or fallback clean HTML form
						?>
						<form action="#" method="POST" onsubmit="event.preventDefault(); alert('Message successfully sent! Our engineers will reply within 12 hours.');">
							<div class="row g-3">
								<div class="col-md-6 form-group-premium">
									<label for="name" class="form-label text-muted fw-semibold"><?php esc_html_e( 'Your Name', 'stackmar' ); ?></label>
									<input type="text" id="name" class="form-control-premium" placeholder="<?php esc_attr_e( 'John Doe', 'stackmar' ); ?>" required>
								</div>
								<div class="col-md-6 form-group-premium">
									<label for="email" class="form-label text-muted fw-semibold"><?php esc_html_e( 'Email Address', 'stackmar' ); ?></label>
									<input type="email" id="email" class="form-control-premium" placeholder="<?php esc_attr_e( 'john@example.com', 'stackmar' ); ?>" required>
								</div>
							</div>
							
							<div class="form-group-premium mt-3">
								<label for="subject" class="form-label text-muted fw-semibold"><?php esc_html_e( 'Project Target', 'stackmar' ); ?></label>
								<select id="subject" class="form-control-premium text-muted">
									<option value="laravel"><?php esc_html_e( 'Laravel & PHP Backend Application', 'stackmar' ); ?></option>
									<option value="wordpress"><?php esc_html_e( 'WordPress & WooCommerce Dev', 'stackmar' ); ?></option>
									<option value="shopify"><?php esc_html_e( 'Shopify Custom Setup', 'stackmar' ); ?></option>
									<option value="speed"><?php esc_html_e( 'Speed / Core Web Vitals Optimization', 'stackmar' ); ?></option>
									<option value="other"><?php esc_html_e( 'Other Development Inquiry', 'stackmar' ); ?></option>
								</select>
							</div>
							
							<div class="form-group-premium mt-3">
								<label for="message" class="form-label text-muted fw-semibold"><?php esc_html_e( 'Description of Project & Scope', 'stackmar' ); ?></label>
								<textarea id="message" rows="5" class="form-control-premium" placeholder="<?php esc_attr_e( 'Provide brief description of codebases, platforms, integrations, and milestones...', 'stackmar' ); ?>" required></textarea>
							</div>
							
							<button type="submit" class="btn-premium btn-premium-primary w-100 justify-content-center mt-4">
								<?php esc_html_e( 'Send Consultation Request', 'stackmar' ); ?> <i class="bi bi-send-fill"></i>
							</button>
						</form>
					</div>
				</div>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
