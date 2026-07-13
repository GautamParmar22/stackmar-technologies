<?php
/**
 * The template for displaying all pages.
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package StackMar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header();
?>

<main>
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<!-- Inner Hero Header -->
		<section class="hero-section inner-page-hero d-flex align-items-center py-5">
			<div class="container text-center pt-5" data-aos="fade-up" data-aos-duration="800">
				<h1 class="hero-title text-gradient display-4 mb-3"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="hero-subtitle text-muted max-w-600 mx-auto"><?php echo get_the_excerpt(); ?></p>
				<?php endif; ?>
			</div>
		</section>

		<!-- Content Area -->
		<section class="section-bg-light py-5">
			<div class="container py-4">
				<div class="row">
					<div class="col-lg-8 mx-auto" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'premium-card bg-white p-4 p-md-5 entry-content' ); ?>>
							<?php
							the_content();

							wp_link_pages(
								array(
									'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'stackmar' ),
									'after'  => '</div>',
								)
							);
							?>
						</article>
					</div>
				</div>
			</div>
		</section>
		<?php
	endwhile; // End of the loop.
	?>
</main>

<?php
get_footer();
