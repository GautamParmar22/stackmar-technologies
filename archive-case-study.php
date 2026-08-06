<?php
/**
 * The template for displaying case study archives.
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
			<?php stackmar_breadcrumbs( 'Case Studies' ); ?>
			<span class="badge-custom"><i class="bi bi-display"></i> <?php esc_html_e( 'Our Showcase', 'stackmar' ); ?></span>
			<h1 class="hero-title text-gradient display-4 mb-3"><?php esc_html_e( 'Case Studies & Blueprints', 'stackmar' ); ?></h1>
			<p class="hero-subtitle text-muted max-w-600 mx-auto">
				<?php esc_html_e( 'Explore the production architectures, custom SaaS applications, and optimizations we have shipped.', 'stackmar' ); ?>
			</p>
		</div>
	</section>

	<!-- Archive List Grid -->
	<section class="section-bg-light py-5">
		<div class="container py-4">
			
			<!-- Filter Pills -->
			<div class="filter-pills" data-aos="fade-up" data-aos-duration="800">
				<button class="filter-pill active" data-filter="all"><?php esc_html_e( 'All Blueprints', 'stackmar' ); ?></button>
				<?php
				$categories = get_terms( array(
					'taxonomy'   => 'category',
					'hide_empty' => true,
				) );
				if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) {
					foreach ( $categories as $category ) {
						// GP - 06-08-2026 print category filter button
						printf(
							'<button class="filter-pill" data-filter="%s">%s</button>',
							esc_attr( $category->slug ),
							esc_html( $category->name )
						);
					}
				}
				?>
			</div>

			<div class="row g-4 position-relative">
				<?php if ( have_posts() ) : ?>
					<?php
					while ( have_posts() ) :
						the_post();
						$cat_slug = 'wordpress';
						$post_categories = get_the_terms( get_the_ID(), 'category' );
						if ( ! empty( $post_categories ) && ! is_wp_error( $post_categories ) ) {
							$cat_slug = $post_categories[0]->slug;
						}
						?>
						<div class="col-lg-4 col-md-6 case-study-card" data-category="<?php echo esc_attr( $cat_slug ); ?>" data-aos="fade-up" data-aos-duration="800">
							<div class="premium-card bg-white h-100 d-flex flex-column justify-content-between">
								<div>
									<div class="d-flex justify-content-between align-items-center mb-3">
										<span class="badge bg-secondary-subtle text-secondary px-3 py-1 rounded-pill">
											<?php
											$categories = get_the_terms( get_the_ID(), 'category' );
											echo ( ! empty( $categories ) && ! is_wp_error( $categories ) ) ? esc_html( $categories[0]->name ) : esc_html__( 'SaaS Blueprint', 'stackmar' );
											?>
										</span>
										<small class="text-muted fw-bold text-uppercase"><?php esc_html_e( 'Blueprint', 'stackmar' ); ?></small>
									</div>
									
									<?php if ( has_post_thumbnail() ) : ?>
										<div class="mb-3 overflow-hidden rounded" style="max-height: 200px;">
											<?php the_post_thumbnail( 'solution-thumb', array( 'class' => 'img-fluid w-100', 'alt' => esc_attr( get_the_title() ) ) ); ?>
										</div>
									<?php endif; ?>

									<h3><?php the_title(); ?></h3>
									<p class="text-muted mb-4"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
								</div>
								
								<a href="<?php the_permalink(); ?>" class="text-decoration-none fw-semibold text-secondary mt-auto">
									<?php esc_html_e( 'View Details', 'stackmar' ); ?> <i class="bi bi-arrow-right"></i>
								</a>
							</div>
						</div>
						<?php
					endwhile;

					the_posts_navigation(
						array(
							'prev_text' => esc_html__( '← Older Blueprints', 'stackmar' ),
							'next_text' => esc_html__( 'Newer Blueprints →', 'stackmar' ),
						)
					);

				else :
					?>
					<div class="col-10 mx-auto text-center py-5">
						<i class="bi bi-folder-x fs-1 text-muted mb-3"></i>
						<h3><?php esc_html_e( 'No Case Studies Found', 'stackmar' ); ?></h3>
						<p class="text-muted"><?php esc_html_e( 'Check back soon as we register and document more custom conceptual blueprints.', 'stackmar' ); ?></p>
					</div>
				<?php endif; ?>
			</div>

			<!-- Filter Script -->
			<script>
				document.addEventListener('DOMContentLoaded', () => {
					const pills = document.querySelectorAll('.filter-pill');
					const cards = document.querySelectorAll('.case-study-card');
					
					pills.forEach(pill => {
						pill.addEventListener('click', () => {
							pills.forEach(p => p.classList.remove('active'));
							pill.classList.add('active');
							
							const filterValue = pill.getAttribute('data-filter');
							
							cards.forEach(card => {
								if (filterValue === 'all' || card.getAttribute('data-category') === filterValue) {
									card.classList.remove('filtered-out');
								} else {
									card.classList.add('filtered-out');
								}
							});
						});
					});
				});
			</script>
		</div>
	</section>
</main>

<?php
get_footer();
