<?php
/**
 * Plugin Name: Hedesh SEO Fixes
 * Description: Adds meta descriptions, Open Graph/Twitter cards, JSON-LD, x-default hreflang; fixes mixed-content asset URLs and trims head bloat. Drop into wp-content/mu-plugins/.
 * Version: 1.0.0
 * Author: Viana
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Per-path SEO copy. Keys are request paths without leading slash, '' = site root.
 * Keep descriptions 120-160 characters.
 */
function hedesh_seo_copy_map() {
	return array(
		'' => array(
			'title' => 'Recycled Plastic Granules Supplier | Hedesh Plast',
			'desc'  => 'Hedesh Plast supplies recycled HDPE, LDPE, PP, ABS and PVC granules in industrial grades for manufacturers worldwide. Request a quote and a sample.',
		),
		'about/' => array(
			'title' => 'About Hedesh Plast | Recycled Plastic Granules Manufacturer',
			'desc'  => 'Learn who we are: a recycler and supplier of high-quality plastic granules, our production process, quality control and export experience.',
		),
		'products/' => array(
			'title' => 'Plastic Granules: HDPE, LDPE, PP, ABS, PVC | Hedesh Plast',
			'desc'  => 'Browse recycled plastic granules by polymer: HDPE, LDPE, PP, ABS and PVC. Compare grades, colours, MFI ranges and applications.',
		),
		'contactus/' => array(
			'title' => 'Contact Hedesh Plast | Request a Quote or Sample',
			'desc'  => 'Contact our sales team for prices, samples or technical data sheets of recycled plastic granules. We reply to international enquiries within one working day.',
		),
		'fa/' => array(
			'title' => 'ØªØ§Ù…ÛŒÙ†â€ŒÚ©Ù†Ù†Ø¯Ù‡ Ú¯Ø±Ø§Ù†ÙˆÙ„ Ø¨Ø§Ø²ÛŒØ§ÙØªÛŒ Ù¾Ù„Ø§Ø³ØªÛŒÚ© | Ù‡Ø¯Ø´ Ù¾Ù„Ø§Ø³Øª',
			'desc'  => 'Ù‡Ø¯Ø´ Ù¾Ù„Ø§Ø³Øª ØªØ§Ù…ÛŒÙ†â€ŒÚ©Ù†Ù†Ø¯Ù‡ Ú¯Ø±Ø§Ù†ÙˆÙ„ Ø¨Ø§Ø²ÛŒØ§ÙØªÛŒ Ø¨Ø§ Ú©ÛŒÙÛŒØª ØµÙ†Ø¹ØªÛŒ Ø§Ø² HDPEØŒ LDPEØŒ PPØŒ ABS Ùˆ PVC Ø¨Ø±Ø§ÛŒ Ú©Ø§Ø±Ø®Ø§Ù†Ù‡â€ŒÙ‡Ø§ Ùˆ ØµÙ†Ø§ÛŒØ¹ Ù…Ø®ØªÙ„Ù Ø§Ø³Øª. Ø§Ø³ØªØ¹Ù„Ø§Ù… Ù‚ÛŒÙ…Øª Ùˆ Ù†Ù…ÙˆÙ†Ù‡ Ø¨Ú¯ÛŒØ±ÛŒØ¯.',
		),
		'fa/Ø¯Ø±Ø¨Ø§Ø±Ù‡/' => array(
			'title' => 'Ø¯Ø±Ø¨Ø§Ø±Ù‡ Ù‡Ø¯Ø´ Ù¾Ù„Ø§Ø³Øª | ØªÙˆÙ„ÛŒØ¯Ú©Ù†Ù†Ø¯Ù‡ Ú¯Ø±Ø§Ù†ÙˆÙ„ Ø¨Ø§Ø²ÛŒØ§ÙØªÛŒ',
			'desc'  => 'Ø¯Ø±Ø¨Ø§Ø±Ù‡ Ù‡Ø¯Ø´ Ù¾Ù„Ø§Ø³ØªØŒ ÙØ±Ø¢ÛŒÙ†Ø¯ ØªÙˆÙ„ÛŒØ¯ Ú¯Ø±Ø§Ù†ÙˆÙ„ Ø¨Ø§Ø²ÛŒØ§ÙØªÛŒØŒ Ú©Ù†ØªØ±Ù„ Ú©ÛŒÙÛŒØªØŒ Ø¢Ø²Ù…Ø§ÛŒØ´Ú¯Ø§Ù‡ Ùˆ Ø³Ø§Ø¨Ù‚Ù‡ ØµØ§Ø¯Ø±Ø§Øª Ù…Ø§ Ø¨ÛŒØ´ØªØ± Ø¨Ø¯Ø§Ù†ÛŒØ¯.',
		),
		'fa/Ù…Ø­ØµÙˆÙ„Ø§Øª/' => array(
			'title' => 'Ú¯Ø±Ø§Ù†ÙˆÙ„ Ø¨Ø§Ø²ÛŒØ§ÙØªÛŒ HDPEØŒ LDPEØŒ PPØŒ ABS | Ù‡Ø¯Ø´ Ù¾Ù„Ø§Ø³Øª',
			'desc'  => 'Ú¯Ø±Ø§Ù†ÙˆÙ„ Ø¨Ø§Ø²ÛŒØ§ÙØªÛŒ Ø±Ø§ Ø¨Ø± Ø§Ø³Ø§Ø³ Ù†ÙˆØ¹ Ù¾Ù„ÛŒÙ…Ø± Ù…Ø±ÙˆØ± Ú©Ù†ÛŒØ¯: HDPEØŒ LDPEØŒ PPØŒ ABS Ùˆ PVC Ù‡Ù…Ø±Ø§Ù‡ Ø¨Ø§ Ú¯Ø±ÛŒØ¯ØŒ Ø±Ù†Ú¯ØŒ Ù…Ø­Ø¯ÙˆØ¯Ù‡ MFI Ùˆ Ú©Ø§Ø±Ø¨Ø±Ø¯ ØµÙ†Ø¹ØªÛŒ Ù‡Ø± Ú©Ø¯Ø§Ù….',
		),
		'fa/contactus-2/' => array(
			'title' => 'ØªÙ…Ø§Ø³ Ø¨Ø§ Ù‡Ø¯Ø´ Ù¾Ù„Ø§Ø³Øª | Ø§Ø³ØªØ¹Ù„Ø§Ù… Ù‚ÛŒÙ…Øª Ùˆ Ø¯Ø±Ø®ÙˆØ§Ø³Øª Ù†Ù…ÙˆÙ†Ù‡',
			'desc'  => 'Ø¨Ø±Ø§ÛŒ Ø¯Ø±ÛŒØ§ÙØª Ù‚ÛŒÙ…ØªØŒ Ù†Ù…ÙˆÙ†Ù‡ ÛŒØ§ Ø¨Ø±Ú¯Ù‡ Ø§Ø·Ù„Ø§Ø¹Ø§Øª ÙÙ†ÛŒ Ú¯Ø±Ø§Ù†ÙˆÙ„ Ø¨Ø§Ø²ÛŒØ§ÙØªÛŒ Ø¨Ø§ Ú©Ø§Ø±Ø´Ù†Ø§Ø³Ø§Ù† ÙØ±ÙˆØ´ Ù…Ø§ ØªÙ…Ø§Ø³ Ø¨Ú¯ÛŒØ±ÛŒØ¯. Ù¾Ø§Ø³Ø® Ø¨Ù‡ Ø§Ø³ØªØ¹Ù„Ø§Ù…â€ŒÙ‡Ø§ Ø­Ø¯Ø§Ú©Ø«Ø± ÛŒÚ© Ø±ÙˆØ² Ú©Ø§Ø±ÛŒ.',
		),
	);
}

/**
 * Current normalised request path, e.g. "fa/products/" or "".
 */
function hedesh_seo_current_path() {
	$path = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH ) : '';
	$path = rawurldecode( (string) $path );
	$path = trim( $path, '/' );
	return $path;
}

function hedesh_seo_current_copy() {
	$map  = hedesh_seo_copy_map();
	$path = hedesh_seo_current_path();
	if ( isset( $map[ $path ] ) ) {
		return $map[ $path ];
	}
	if ( '' === $path ) {
		return $map[''];
	}
	return array();
}

/**
 * Title tag override for the mapped pages (keeps brand consistent, <= 60 chars).
 */
add_filter( 'pre_get_document_title', function ( $title ) {
	$copy = hedesh_seo_current_copy();
	return ! empty( $copy['title'] ) ? $copy['title'] : $title;
} );

/**
 * Meta description, Open Graph and Twitter tags.
 */
add_action( 'wp_head', function () {
	$copy = hedesh_seo_current_copy();
	$desc = ! empty( $copy['desc'] ) ? $copy['desc'] : '';
	$name = 'Hedesh Plast';
	$url  = home_url( '/' );

	if ( '' !== $desc ) {
		printf( "<meta name=\"description\" content=\"%s\" />\n", esc_attr( $desc ) );
	}

	printf( "<meta property=\"og:site_name\" content=\"%s\" />\n", esc_attr( $name ) );
	printf( "<meta property=\"og:type\" content=\"%s\" />\n", is_singular( 'post' ) ? 'article' : 'website' );
	printf( "<meta property=\"og:locale\" content=\"%s\" />\n", esc_attr( get_locale() ) );
	printf( "<meta property=\"og:title\" content=\"%s\" />\n", esc_attr( wp_get_document_title() ) );
	$current = home_url( '/' . ( '' !== hedesh_seo_current_path() ? hedesh_seo_current_path() . '/' : '' ) );
	printf( "<meta property=\"og:url\" content=\"%s\" />\n", esc_url( $current ) );
	if ( '' !== $desc ) {
		printf( "<meta property=\"og:description\" content=\"%s\" />\n", esc_attr( $desc ) );
	}
	printf( "<meta name=\"twitter:card\" content=\"summary_large_image\" />\n" );
	printf( "<meta name=\"twitter:title\" content=\"%s\" />\n", esc_attr( wp_get_document_title() ) );
	if ( '' !== $desc ) {
		printf( "<meta name=\"twitter:description\" content=\"%s\" />\n", esc_attr( $desc ) );
	}
}, 1 );

/**
 * JSON-LD: Organization + WebSite on the front page, BreadcrumbList elsewhere.
 */
add_action( 'wp_head', function () {
	$front = is_front_page();
	$graph = array();

	$graph[] = array(
		'@type' => 'Organization',
		'@id'   => home_url( '/#organization' ),
		'name'  => 'Hedesh Plast',
		'url'   => home_url( '/' ),
		'logo'  => 'https://hedeshplast.com/wp-content/uploads/2022/06/cropped-Logo-192x192.png',
	);

	$graph[] = array(
		'@type'     => 'WebSite',
		'@id'       => home_url( '/#website' ),
		'url'       => home_url( '/' ),
		'name'      => 'Hedesh Plast',
		'publisher' => array( '@id' => home_url( '/#organization' ) ),
		'inLanguage'=> get_bloginfo( 'language' ),
	);

	if ( ! $front ) {
		$is_fa  = ( 0 === strpos( get_locale(), 'fa' ) );
		$crumbs = array(
			array(
				'@type'    => 'ListItem',
				'position' => 1,
				'name'     => $is_fa ? 'Ø®Ø§Ù†Ù‡' : 'Home',
				'item'     => home_url( $is_fa ? '/fa/' : '/' ),
			),
		);
		$crumb_url = home_url( '/' . hedesh_seo_current_path() . '/' );
		$crumbs[]  = array(
			'@type'    => 'ListItem',
			'position' => 2,
			'name'     => wp_get_document_title(),
			'item'     => $crumb_url,
		);
		$graph[]   = array(
			'@type'           => 'BreadcrumbList',
			'itemListElement' => $crumbs,
		);
	}

	$payload = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}, 5 );

/**
 * x-default hreflang so search engines have a fallback between en and fa.
 */
add_action( 'wp_head', function () {
	printf( "<link rel=\"alternate\" hreflang=\"x-default\" href=\"%s\" />\n", esc_url( home_url( '/' ) ) );
}, 2 );

/**
 * Fix mixed-content asset URLs left in Elementor CSS (http:// -> https://).
 */
add_filter( 'style_loader_src', 'hedesh_seo_force_https_asset' );
add_filter( 'script_loader_src', 'hedesh_seo_force_https_asset' );
function hedesh_seo_force_https_asset( $src ) {
	if ( is_string( $src ) && 0 === strpos( $src, 'http://hedeshplast.com/' ) ) {
		$src = 'https://' . substr( $src, strlen( 'http://' ) );
	}
	return $src;
}

/**
 * Trim head bloat: emoji script/styles, wp-embed, RSD/wlwmanifest, generator.
 */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_generator' );

/**
 * Preconnect to Google Fonts (fonts are loaded render-blocking today).
 */
add_action( 'wp_head', function () {
	echo '<link rel="preconnect" href="https://fonts.googleapis.com" />' . "\n";
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />' . "\n";
}, 0 );
