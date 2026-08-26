<?php
/**
 * SEO functions and helpers for the StackMar theme.
 *
 * Provides dynamic meta descriptions, Open Graph tags, Twitter Card tags,
 * canonical URLs, JSON-LD structured data, and breadcrumbs.
 *
 * @package StackMar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Get the current page's SEO meta description.
 *
 * Uses custom field 'seo_description' if set, otherwise falls back to
 * an auto-generated excerpt from the page content.
 *
 * @return string
 */
function stackmar_get_meta_description() {
	$description = '';

	if ( is_front_page() ) {
		$description = get_bloginfo( 'description' );
	} elseif ( is_singular() ) {
		$description = get_post_meta( get_the_ID(), 'seo_description', true );
		if ( empty( $description ) ) {
			$description = wp_trim_words( get_the_excerpt(), 30, '...' );
		}
	} elseif ( is_home() ) {
		$description = esc_html__( 'Read the latest engineering insights, speed optimization tips, and custom development guides from StackMar Technologies.', 'stackmar' );
	} elseif ( is_post_type_archive( 'case-study' ) ) {
		$description = esc_html__( 'Explore production-grade case studies, custom SaaS blueprints, and eCommerce architectures built by StackMar Technologies.', 'stackmar' );
	} elseif ( is_category() || is_tag() ) {
		$description = sprintf(
			/* translators: %s: taxonomy name */
			esc_html__( 'Browse all posts tagged under %s on the StackMar Technologies blog.', 'stackmar' ),
			single_cat_title( '', false )
		);
	} elseif ( is_search() ) {
		$description = esc_html__( 'Search results on StackMar Technologies.', 'stackmar' );
	} elseif ( is_404() ) {
		$description = esc_html__( 'The page you are looking for could not be found.', 'stackmar' );
	}

	if ( empty( $description ) ) {
		$description = get_bloginfo( 'description' );
	}

	return wp_strip_all_tags( $description );
}

/**
 * Get the current page's SEO meta keywords.
 *
 * @return string
 */
function stackmar_get_meta_keywords() {
	$keywords = '';

	if ( is_singular() ) {
		$keywords = get_post_meta( get_the_ID(), 'seo_keywords', true );
	}

	if ( empty( $keywords ) ) {
		$keywords = 'Laravel, PHP, WordPress, WooCommerce, Shopify, custom web development, SaaS, eCommerce, speed optimization, SEO, software agency';
	}

	return $keywords;
}

/**
 * Get the current page's OG image.
 *
 * Falls back to logo if no featured image is set.
 *
 * @return string Image URL.
 */
function stackmar_get_og_image() {
	$image = '';

	if ( is_singular() && has_post_thumbnail() ) {
		$thumb = wp_get_attachment_image_src( get_the_ID(), 'large' );
		if ( $thumb ) {
			$image = $thumb[0];
		}
	}

	if ( empty( $image ) ) {
		$image = get_theme_file_uri( '/assets/images/logo.png' );
	}

	return $image;
}

/**
 * Get the current page title for SEO.
 *
 * @return string
 */
function stackmar_get_page_title() {
	if ( is_front_page() ) {
		return get_bloginfo( 'name' ) . ' | ' . get_bloginfo( 'description' );
	}

	return wp_get_document_title();
}

/**
 * Output all SEO meta tags in the <head> section.
 *
 * Hooks into 'wp_head' at priority 1 to run before other output.
 */
function stackmar_output_seo_meta() {
	$description = stackmar_get_meta_description();
	$keywords    = stackmar_get_meta_keywords();
	$og_image    = stackmar_get_og_image();
	$canonical   = stackmar_get_canonical_url();
	$site_name   = get_bloginfo( 'name' );
	$site_url    = home_url( '/' );
	?>
	<!-- SEO Meta Tags -->
	<meta name="description" content="<?php echo esc_attr( $description ); ?>">
	<meta name="keywords" content="<?php echo esc_attr( $keywords ); ?>">
	<link rel="canonical" href="<?php echo esc_url( $canonical ); ?>">

	<!-- Open Graph / Facebook -->
	<meta property="og:type" content="<?php echo is_singular( 'post' ) ? 'article' : 'website'; ?>">
	<meta property="og:url" content="<?php echo esc_url( $canonical ); ?>">
	<meta property="og:title" content="<?php echo esc_attr( stackmar_get_page_title() ); ?>">
	<meta property="og:description" content="<?php echo esc_attr( $description ); ?>">
	<meta property="og:image" content="<?php echo esc_url( $og_image ); ?>">
	<meta property="og:site_name" content="<?php echo esc_attr( $site_name ); ?>">
	<meta property="og:locale" content="en_US">

	<!-- Twitter Card -->
	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:url" content="<?php echo esc_url( $canonical ); ?>">
	<meta name="twitter:title" content="<?php echo esc_attr( stackmar_get_page_title() ); ?>">
	<meta name="twitter:description" content="<?php echo esc_attr( $description ); ?>">
	<meta name="twitter:image" content="<?php echo esc_url( $og_image ); ?>">
	<?php
	// Add noindex for non-valuable pages.
	if ( is_search() || is_404() ) {
		echo '<meta name="robots" content="noindex, nofollow">' . "\n";
	}
}
add_action( 'wp_head', 'stackmar_output_seo_meta', 1 );

/**
 * Get the canonical URL for the current page.
 *
 * @return string
 */
function stackmar_get_canonical_url() {
	if ( is_singular() ) {
		return get_permalink( get_the_ID() );
	}

	if ( is_front_page() ) {
		return home_url( '/' );
	}

	return home_url( add_query_arg( array(), wp_parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ) ) );
}

/**
 * Output JSON-LD Organization schema on every page.
 */
function stackmar_output_organization_schema() {
	$site_url  = home_url( '/' );
	$logo_url  = get_theme_file_uri( '/assets/images/logo.png' );
	?>
	<script type="application/ld+json">
	{
		"@context": "https://schema.org",
		"@type": "Organization",
		"name": "<?php echo esc_js( get_bloginfo( 'name' ) ); ?>",
		"url": "<?php echo esc_js( $site_url ); ?>",
		"logo": "<?php echo esc_js( $logo_url ); ?>",
		"description": "<?php echo esc_js( get_bloginfo( 'description' ) ); ?>",
		"slogan": "<?php echo esc_js( 'Premium Software Development & eCommerce Solutions' ); ?>",
		"contactPoint": {
			"@type": "ContactPoint",
			"telephone": "+91-9909814116",
			"email": "info@stackmartechnologies.com",
			"contactType": "customer service"
		}
	}
	</script>
	<?php
}
add_action( 'wp_head', 'stackmar_output_organization_schema', 5 );

/**
 * Output JSON-LD BreadcrumbList schema.
 */
function stackmar_output_breadcrumb_schema() {
	if ( is_front_page() ) {
		return;
	}

	$items = array();

	// Home breadcrumb.
	$items[] = array(
		'@type'    => 'ListItem',
		'position' => 1,
		'name'     => 'Home',
		'item'     => home_url( '/' ),
	);

	$position = 2;

	if ( is_singular() ) {
		$items[] = array(
			'@type'    => 'ListItem',
			'position' => $position,
			'name'     => get_the_title(),
			'item'     => get_permalink(),
		);
	} elseif ( is_post_type_archive( 'case-study' ) ) {
		$items[] = array(
			'@type'    => 'ListItem',
			'position' => $position,
			'name'     => 'Case Studies',
		);
	} elseif ( is_home() ) {
		$items[] = array(
			'@type'    => 'ListItem',
			'position' => $position,
			'name'     => 'Blog',
		);
	} elseif ( is_page() ) {
		$items[] = array(
			'@type'    => 'ListItem',
			'position' => $position,
			'name'     => get_the_title(),
		);
	}

	if ( empty( $items ) || count( $items ) < 2 ) {
		return;
	}

	?>
	<script type="application/ld+json">
	{
		"@context": "https://schema.org",
		"@type": "BreadcrumbList",
		"itemListElement": <?php echo wp_json_encode( $items, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ); ?>
	}
	</script>
	<?php
}
add_action( 'wp_head', 'stackmar_output_breadcrumb_schema', 6 );

/**
 * Output JSON-LD WebSite schema with SearchAction on the front page.
 */
function stackmar_output_website_schema() {
	if ( ! is_front_page() ) {
		return;
	}
	?>
	<script type="application/ld+json">
	{
		"@context": "https://schema.org",
		"@type": "WebSite",
		"name": "<?php echo esc_js( get_bloginfo( 'name' ) ); ?>",
		"url": "<?php echo esc_js( home_url( '/' ) ); ?>",
		"potentialAction": {
			"@type": "SearchAction",
			"target": {
				"@type": "EntryPoint",
				"urlTemplate": "<?php echo esc_js( home_url( '/?s={search_term_string}' ) ); ?>"
			},
			"query-input": "required name=search_term_string"
		}
	}
	</script>
	<?php
}
add_action( 'wp_head', 'stackmar_output_website_schema', 5 );

/**
 * Output FAQ JSON-LD schema on the front page.
 */
function stackmar_output_faq_schema() {
	if ( ! is_front_page() ) {
		return;
	}

	$faqs = array(
		array(
			'question' => 'What technologies do you specialize in?',
			'answer'   => 'We specialize in backend systems built with Laravel and PHP, eCommerce solutions using WordPress, WooCommerce, and Shopify, and modern custom web applications.',
		),
		array(
			'question' => 'Are your founders experienced?',
			'answer'   => 'Yes, StackMar Technologies is founded by developers with 4+ years of professional industry experience in Laravel, PHP, WordPress, and WooCommerce.',
		),
		array(
			'question' => 'Do you offer custom integrations?',
			'answer'   => 'Yes, we build secure, high-performance REST APIs and custom integrations with third-party software, CRMs, ERPs, and external platforms.',
		),
	);

	$json_faqs = array();
	foreach ( $faqs as $faq ) {
		$json_faqs[] = array(
			'@type'          => 'Question',
			'name'           => $faq['question'],
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $faq['answer'],
			),
		);
	}
	?>
	<script type="application/ld+json">
	{
		"@context": "https://schema.org",
		"@type": "FAQPage",
		"mainEntity": <?php echo wp_json_encode( $json_faqs, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ); ?>
	}
	</script>
	<?php
}
add_action( 'wp_head', 'stackmar_output_faq_schema', 7 );

/**
 * Output JSON-LD Article schema for single posts and case studies.
 */
function stackmar_output_article_schema() {
	if ( ! is_singular( array( 'post', 'case-study' ) ) ) {
		return;
	}

	$author_name = get_the_author();
	$publish_date = get_the_date( 'c' );
	$modified_date = get_the_modified_date( 'c' );
	$image = '';

	if ( has_post_thumbnail() ) {
		$thumb = wp_get_attachment_image_url( get_the_ID(), 'large' );
		if ( $thumb ) {
			$image = $thumb;
		}
	}
	?>
	<script type="application/ld+json">
	{
		"@context": "https://schema.org",
		"@type": "<?php echo is_singular( 'case-study' ) ? 'CreativeWork' : 'Article'; ?>",
		"headline": "<?php echo esc_js( get_the_title() ); ?>",
		"description": "<?php echo esc_js( stackmar_get_meta_description() ); ?>",
		"datePublished": "<?php echo esc_js( $publish_date ); ?>",
		"dateModified": "<?php echo esc_js( $modified_date ); ?>",
		"author": {
			"@type": "Person",
			"name": "<?php echo esc_js( $author_name ); ?>"
		},
		"publisher": {
			"@type": "Organization",
			"name": "<?php echo esc_js( get_bloginfo( 'name' ) ); ?>",
			"logo": {
				"@type": "ImageObject",
				"url": "<?php echo esc_js( get_theme_file_uri( '/assets/images/logo.png' ) ); ?>"
			}
		},
		"mainEntityOfPage": {
			"@type": "WebPage",
			"@id": "<?php echo esc_js( get_permalink() ); ?>"
		}
		<?php if ( ! empty( $image ) ) : ?>
		,"image": "<?php echo esc_js( $image ); ?>"
		<?php endif; ?>
	}
	</script>
	<?php
}
add_action( 'wp_head', 'stackmar_output_article_schema', 7 );

/**
 * Output breadcrumb navigation HTML in templates.
 *
 * @param string $current_page Title of the current page.
 */
function stackmar_breadcrumbs( $current_page = '' ) {
	if ( is_front_page() ) {
		return;
	}

	$home_label = esc_html__( 'Home', 'stackmar' );
	$home_url   = home_url( '/' );

	echo '<nav aria-label="breadcrumb" class="mb-4">';
	echo '<ol class="breadcrumb justify-content-center justify-content-md-start mb-0">';
	echo '<li class="breadcrumb-item"><a href="' . esc_url( $home_url ) . '">' . $home_label . '</a></li>';

	if ( is_singular( 'post' ) ) {
		echo '<li class="breadcrumb-item"><a href="' . esc_url( home_url( '/blog/' ) ) . '">' . esc_html__( 'Blog', 'stackmar' ) . '</a></li>';
		echo '<li class="breadcrumb-item active" aria-current="page">' . esc_html( get_the_title() ) . '</li>';
	} elseif ( is_singular( 'case-study' ) ) {
		echo '<li class="breadcrumb-item"><a href="' . esc_url( get_post_type_archive_link( 'case-study' ) ) . '">' . esc_html__( 'Case Studies', 'stackmar' ) . '</a></li>';
		echo '<li class="breadcrumb-item active" aria-current="page">' . esc_html( get_the_title() ) . '</li>';
	} elseif ( is_post_type_archive( 'case-study' ) ) {
		echo '<li class="breadcrumb-item active" aria-current="page">' . esc_html__( 'Case Studies', 'stackmar' ) . '</li>';
	} elseif ( is_home() ) {
		echo '<li class="breadcrumb-item active" aria-current="page">' . esc_html__( 'Blog', 'stackmar' ) . '</li>';
	} elseif ( is_page() ) {
		echo '<li class="breadcrumb-item active" aria-current="page">' . esc_html( get_the_title() ) . '</li>';
	} elseif ( ! empty( $current_page ) ) {
		echo '<li class="breadcrumb-item active" aria-current="page">' . esc_html( $current_page ) . '</li>';
	}

	echo '</ol>';
	echo '</nav>';
}

/**
 * Add SEO-related theme supports.
 */
function stackmar_seo_theme_supports() {
	// Add support for schema markup output.
	add_theme_support( 'stackmar-seo' );
}
add_action( 'after_setup_theme', 'stackmar_seo_theme_supports' );

/**
 * Remove unnecessary WordPress head elements to clean up the <head> section.
 */
function stackmar_clean_head() {
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'wp_head', 'rest_output_link_wp_head' );
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
}
add_action( 'init', 'stackmar_clean_head' );
