<?php
/**
 * The template for displaying all single posts.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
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
		<!-- Post Hero Banner -->
		<section class="hero-section inner-page-hero d-flex align-items-center py-5">
			<div class="container text-center pt-5" data-aos="fade-up" data-aos-duration="1000">
				<?php stackmar_breadcrumbs( get_the_title() ); ?>
				<span class="badge-custom">
					<i class="bi bi-tag-fill"></i>
					<?php
					$categories = get_the_category();
					if ( ! empty( $categories ) ) {
						echo esc_html( $categories[0]->name );
					} else {
						esc_html_e( 'Engineering', 'stackmar' );
					}
					?>
				</span>
				<h1 class="hero-title text-gradient display-4 mb-3"><?php the_title(); ?></h1>
				
				<div class="d-flex justify-content-center align-items-center gap-3 text-muted">
					<span><i class="bi bi-calendar3"></i> <?php echo get_the_date(); ?></span>
					<span>&bull;</span>
					<span><i class="bi bi-person"></i> <?php the_author(); ?></span>
				</div>
			</div>
		</section>

		<!-- Post content grid -->
		<section class="section-bg-light py-5">
			<div class="container py-4">
				<div class="row g-5">
					<!-- Main Content -->
					<div class="col-lg-8" data-aos="fade-right" data-aos-duration="1000">
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'premium-card bg-white p-4 p-md-5 entry-content' ); ?>>
							<?php if ( has_post_thumbnail() ) : ?>
								<div class="mb-4 overflow-hidden rounded shadow-sm">
									<?php the_post_thumbnail( 'large', array( 'class' => 'img-fluid w-100', 'alt' => esc_attr( get_the_title() ) ) ); ?>
								</div>
							<?php endif; ?>

							<div class="post-story">
								<?php
								the_content();

								wp_link_pages(
									array(
										'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'stackmar' ),
										'after'  => '</div>',
									)
								);
								?>
							</div>
							
							<div class="border-top mt-5 pt-4">
								<div class="row align-items-center">
									<div class="col-md-6">
										<span class="text-muted small d-block"><?php esc_html_e( 'Category:', 'stackmar' ); ?></span>
										<?php the_category( ', ' ); ?>
									</div>
									<div class="col-md-6 text-md-end mt-3 mt-md-0">
										<span class="text-muted small d-block"><?php esc_html_e( 'Tags:', 'stackmar' ); ?></span>
										<?php the_tags( '', ', ', '' ); ?>
									</div>
								</div>
							</div>
						</article>
					</div>

					<!-- Post Sidebar -->
					<div class="col-lg-4" data-aos="fade-left" data-aos-duration="1000" data-aos-delay="200">
						<div class="premium-card bg-white p-4 mb-4">
							<h4 class="mb-3 text-gradient"><?php esc_html_e( 'About The Author', 'stackmar' ); ?></h4>
							<div class="d-flex align-items-center gap-3 mb-3">
								<div class="rounded-circle overflow-hidden bg-secondary text-white d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; font-size: 24px;">
									<i class="bi bi-person-fill"></i>
								</div>
								<div>
									<h5 class="mb-0 text-dark"><?php the_author(); ?></h5>
									<span class="text-muted small"><?php esc_html_e( 'Core Developer', 'stackmar' ); ?></span>
								</div>
							</div>
							<p class="text-muted small mb-0"><?php esc_html_e( 'StackMar engineer specialized in backend APIs, WordPress custom templates, and speed optimizations.', 'stackmar' ); ?></p>
						</div>

						<div class="premium-card bg-white p-4 sticky-top" style="top: 100px; z-index: 10;">
							<h4 class="mb-3 text-gradient"><?php esc_html_e( 'Need Development help?', 'stackmar' ); ?></h4>
							<p class="text-muted small"><?php esc_html_e( 'Our developers are available for custom backend frameworks, custom WooCommerce themes, or plugin optimizations.', 'stackmar' ); ?></p>
							<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn-premium btn-premium-primary w-100 justify-content-center">
								<?php esc_html_e( 'Contact Us', 'stackmar' ); ?> <i class="bi bi-chat-left-text-fill"></i>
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
