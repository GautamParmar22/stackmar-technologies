<?php
/**
 * The template for displaying a single case study post.
 *
 * @package StackMar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header();
?>

<main id="main-content">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<!-- Case Study Hero Header -->
		<section class="hero-section inner-page-hero d-flex align-items-center py-5">
			<div class="container text-center pt-5" data-aos="fade-up" data-aos-duration="1000">
				<?php stackmar_breadcrumbs( get_the_title() ); ?>
				<span class="badge-custom">
					<i class="bi bi-display"></i>
					<?php
					$categories = get_the_terms( get_the_ID(), 'category' );
					echo ( ! empty( $categories ) && ! is_wp_error( $categories ) ) ? esc_html( $categories[0]->name ) : esc_html__( 'SaaS Blueprint', 'stackmar' );
					?>
				</span>
				<h1 class="hero-title text-gradient display-4 mb-3"><?php the_title(); ?></h1>
				<p class="hero-subtitle text-muted max-w-600 mx-auto">
					<?php echo esc_html( get_the_excerpt() ); ?>
				</p>
			</div>
		</section>

		<!-- Case Study Details Content -->
		<section class="section-bg-light py-5">
			<div class="container py-4">
				<div class="row g-5">
					<!-- Case study details main container -->
					<div class="col-lg-8" data-aos="fade-right" data-aos-duration="1000">
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'premium-card bg-white p-4 p-md-5 entry-content' ); ?>>
							<?php if ( has_post_thumbnail() ) : ?>
								<div class="mb-4 overflow-hidden rounded shadow-sm">
									<?php the_post_thumbnail( 'large', array( 'class' => 'img-fluid w-100', 'alt' => esc_attr( get_the_title() ) ) ); ?>
								</div>
							<?php endif; ?>

							<div class="case-study-story">
								<?php the_content(); ?>
							</div>
						</article>
					</div>

					<!-- Case study meta sidebar -->
					<div class="col-lg-4" data-aos="fade-left" data-aos-duration="1000" data-aos-delay="200">
						<div class="premium-card bg-white p-4 sticky-top" style="top: 100px; z-index: 10;">
							<h3 class="mb-4 text-gradient"><?php esc_html_e( 'Project Summary', 'stackmar' ); ?></h3>
							
							<div class="d-flex flex-column gap-3 mb-4">
								<div class="border-bottom pb-2">
									<span class="text-muted small d-block"><?php esc_html_e( 'Client / Industry', 'stackmar' ); ?></span>
									<strong class="text-dark"><?php echo esc_html( get_post_meta( get_the_ID(), 'client_industry', true ) ?: __( 'Enterprise Tech', 'stackmar' ) ); ?></strong>
								</div>
								
								<div class="border-bottom pb-2">
									<span class="text-muted small d-block"><?php esc_html_e( 'Scope Target', 'stackmar' ); ?></span>
									<strong class="text-dark"><?php echo esc_html( get_post_meta( get_the_ID(), 'project_scope', true ) ?: __( 'SaaS Portal & API synchronization', 'stackmar' ) ); ?></strong>
								</div>

								<div class="border-bottom pb-2">
									<span class="text-muted small d-block"><?php esc_html_e( 'Tech Stack', 'stackmar' ); ?></span>
									<strong class="text-dark"><?php echo esc_html( get_post_meta( get_the_ID(), 'tech_used', true ) ?: __( 'Laravel, PHP, MySQL, Redis', 'stackmar' ) ); ?></strong>
								</div>
							</div>

							<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn-premium btn-premium-primary w-100 justify-content-center">
								<?php esc_html_e( 'Replicate This Blueprint', 'stackmar' ); ?> <i class="bi bi-chat-left-dots-fill"></i>
							</a>
						</div>
					</div>
				</div>
			</div>
		</section>
		<?php
	endwhile;
	?>
</main>

<?php
get_footer();
