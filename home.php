<?php
/**
 * The blog list template file.
 *
 * @package StackMar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header();
?>

<main id="main-content">
	<!-- Blog Page Header / Hero Banner -->
	<section class="hero-section inner-page-hero d-flex align-items-center py-5">
		<div class="container text-center pt-5" data-aos="fade-up" data-aos-duration="1000">
			<?php stackmar_breadcrumbs( 'Blog' ); ?>
			<span class="badge-custom"><i class="bi bi-journal-text"></i> <?php esc_html_e( 'Our Blog', 'stackmar' ); ?></span>
			<h1 class="hero-title text-gradient display-4 mb-3"><?php esc_html_e( 'Engineering Insights', 'stackmar' ); ?></h1>
			<p class="hero-subtitle text-muted max-w-600 mx-auto">
				<?php esc_html_e( 'Speed optimization tips, custom Laravel structures, and high-performance WordPress strategies.', 'stackmar' ); ?>
			</p>
		</div>
	</section>

	<!-- Blog Archive List -->
	<section class="section-bg-light py-5">
		<div class="container py-4">
			<div class="row g-4">
				<?php if ( have_posts() ) : ?>
					<?php
					while ( have_posts() ) :
						the_post();
						?>
						<div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="800">
							<article id="post-<?php the_ID(); ?>" <?php post_class( 'premium-card bg-white h-100 d-flex flex-column justify-content-between' ); ?>>
								<div>
									<?php if ( has_post_thumbnail() ) : ?>
										<div class="mb-3 overflow-hidden rounded" style="max-height: 220px;">
											<?php the_post_thumbnail( 'blog-thumb', array( 'class' => 'img-fluid w-100', 'alt' => esc_attr( get_the_title() ) ) ); ?>
										</div>
									<?php endif; ?>
									
									<div class="d-flex align-items-center gap-2 mb-2 text-muted small">
										<span><i class="bi bi-calendar3"></i> <?php echo get_the_date(); ?></span>
										<span>&bull;</span>
										<span><i class="bi bi-person"></i> <?php the_author(); ?></span>
									</div>

									<h3><a href="<?php the_permalink(); ?>" class="text-decoration-none text-dark hover-text-primary"><?php the_title(); ?></a></h3>
									<p class="text-muted mb-4"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
								</div>
								
								<a href="<?php the_permalink(); ?>" class="text-decoration-none fw-semibold text-secondary mt-auto">
									<?php esc_html_e( 'Read Article', 'stackmar' ); ?> <i class="bi bi-arrow-right"></i>
								</a>
							</article>
						</div>
						<?php
					endwhile;

					// Pagination wrapper
					?>
					<div class="col-12 mt-5 d-flex justify-content-center">
						<?php
						the_posts_pagination(
							array(
								'prev_text'          => '<i class="bi bi-chevron-left"></i>',
								'next_text'          => '<i class="bi bi-chevron-right"></i>',
								'before_page_number' => '<span class="screen-reader-text">' . __( 'Page', 'stackmar' ) . ' </span>',
							)
						);
						?>
					</div>
					<?php

				else :
					?>
					<div class="col-10 mx-auto text-center py-5">
						<i class="bi bi-journal-x fs-1 text-muted mb-3"></i>
						<h3><?php esc_html_e( 'No Articles Found', 'stackmar' ); ?></h3>
						<p class="text-muted"><?php esc_html_e( 'Check back soon as we publish engineering updates and optimizations.', 'stackmar' ); ?></p>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
