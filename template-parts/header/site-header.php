<?php
/**
 * Site Header component.
 *
 * Displays the main navigation bar.
 *
 * @package StackMar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// Support Customizer-based logo fallback.
$logo_url = get_theme_file_uri( '/assets/images/logo.png' );
if ( has_custom_logo() ) {
	$custom_logo_id = get_theme_mod( 'custom_logo' );
	$logo_data      = wp_get_attachment_image_src( $custom_logo_id, 'full' );
	if ( $logo_data ) {
		$logo_url = $logo_data[0];
	}
}
?>
<header>
	<nav class="navbar navbar-expand-lg navbar-custom">
		<div class="container">
			<a class="navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php bloginfo( 'name' ); ?> Logo" class="logo-img">
			</a>
			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle navigation', 'stackmar' ); ?>">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse" id="navbarContent">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => false,
							'menu_class'     => 'navbar-nav ms-auto mb-2 mb-lg-0 navbar-collapse-premium',
							'fallback_cb'    => '__return_false',
							'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
							'depth'          => 1, // Classic flat navigation as in static index.html
						)
					);
				} else {
					// Fallback navigation menu if not set in wp-admin yet (matching index.html structure).
					?>
					<ul class="navbar-nav ms-auto mb-2 mb-lg-0 navbar-collapse-premium">
						<li class="nav-item"><a class="nav-link" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'stackmar' ); ?></a></li>
						<li class="nav-item"><a class="nav-link" href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About Us', 'stackmar' ); ?></a></li>
						<li class="nav-item"><a class="nav-link" href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'Services', 'stackmar' ); ?></a></li>
						<li class="nav-item"><a class="nav-link" href="<?php echo esc_url( get_post_type_archive_link( 'case-study' ) ); ?>"><?php esc_html_e( 'Case Studies', 'stackmar' ); ?></a></li>
						<li class="nav-item"><a class="nav-link" href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"><?php esc_html_e( 'Blog', 'stackmar' ); ?></a></li>
						<li class="nav-item"><a class="nav-link" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact Us', 'stackmar' ); ?></a></li>
						<li class="nav-item ms-lg-3">
							<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn-premium btn-premium-primary py-2 px-3 fs-6">
								<?php esc_html_e( 'Get Free Consultation', 'stackmar' ); ?> <i class="bi bi-arrow-right"></i>
							</a>
						</li>
					</ul>
					<?php
				}
				?>
				<!-- Standalone Dark Mode Toggle -->
				<div class="ms-lg-3 d-flex align-items-center justify-content-center py-2 py-lg-0">
					<button class="dark-mode-toggle" id="darkModeToggle" aria-label="Toggle dark mode">
						<i class="bi bi-moon-stars-fill"></i>
					</button>
				</div>
				<script>
					document.addEventListener('DOMContentLoaded', () => {
						const toggleBtn = document.getElementById('darkModeToggle');
						if (!toggleBtn) return;
						
						const updateIcon = () => {
							const isDark = document.body.classList.contains('dark-mode');
							toggleBtn.innerHTML = isDark ? '<i class="bi bi-sun-fill"></i>' : '<i class="bi bi-moon-stars-fill"></i>';
						};
						
						updateIcon();
						
						toggleBtn.addEventListener('click', () => {
							const isDark = document.body.classList.toggle('dark-mode');
							document.documentElement.classList.toggle('dark-mode', isDark);
							localStorage.setItem('darkMode', isDark);
							updateIcon();
						});
					});
				</script>
			</div>
		</div>
	</nav>
</header>
