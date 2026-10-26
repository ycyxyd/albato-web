<?php
/**
 * Titles, meta descriptions, Open Graph and sitemap tweaks (no SEO plugin needed).
 *
 * @package Albato
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Document title from albato_page_meta().
 */
add_filter(
	'pre_get_document_title',
	function ( $title ) {
		$meta = albato_page_meta();
		$slug = albato_current_slug();
		return isset( $meta[ $slug ] ) ? esc_html( $meta[ $slug ][0] ) : $title;
	}
);

add_filter(
	'document_title_separator',
	function () {
		return '|';
	}
);

/**
 * Meta description and Open Graph.
 */
add_action(
	'wp_head',
	function () {
		$meta  = albato_page_meta();
		$slug  = albato_current_slug();
		$title = isset( $meta[ $slug ] ) ? $meta[ $slug ][0] : wp_get_document_title();
		$desc  = isset( $meta[ $slug ] ) ? $meta[ $slug ][1] : '';
		if ( ! $desc && is_singular( 'post' ) ) {
			$desc = wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 28, '…' );
		}
		$url   = is_front_page() ? home_url( '/' ) : ( is_singular() ? get_permalink() : '' );
		$image = get_template_directory_uri() . '/assets/img/og-image.png?v=' . ALBATO_VERSION;

		if ( $desc ) {
			printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
		}
		printf( '<meta property="og:type" content="%s">' . "\n", is_singular( 'post' ) ? 'article' : 'website' );
		printf( '<meta property="og:site_name" content="%s">' . "\n", 'Albato SoftIT' );
		printf( '<meta property="og:locale" content="%s">' . "\n", esc_attr( albato_languages()[ albato_lang() ]['og'] ) );
		printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
		if ( $desc ) {
			printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $desc ) );
		}
		if ( $url ) {
			printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $url ) );
		}
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image ) );
		echo '<meta property="og:image:width" content="1200">' . "\n" . '<meta property="og:image:height" content="630">' . "\n";
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	},
	1
);

/**
 * Sitemap: no user sitemap (author names), no private post types.
 */
add_filter(
	'wp_sitemaps_add_provider',
	function ( $provider, $name ) {
		return 'users' === $name ? false : $provider;
	},
	10,
	2
);

/**
 * Author archives redirect to the About page (single-author site).
 */
add_action(
	'template_redirect',
	function () {
		if ( is_author() ) {
			wp_safe_redirect( home_url( '/ueber-uns/' ), 301 );
			exit;
		}
	}
);

/**
 * No comments on this site.
 */
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );

/**
 * 301 redirects from the old site's URLs to the new pages (only when the URL is a 404).
 */
add_action(
	'template_redirect',
	function () {
		if ( ! is_404() ) {
			return;
		}
		$uri  = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
		$path = trim( (string) wp_parse_url( $uri, PHP_URL_PATH ), '/' );
		$map  = array(
			'home'        => '/',
			'services'    => '/leistungen/',
			'contact'     => '/kontakt/',
			'about'       => '/ueber-uns/',
			'our-mission' => '/ueber-uns/',
			'faq'         => '/zusammenarbeit/',
			'pricing'     => '/zusammenarbeit/',
			'reviews'     => '/projekte/',
			'blog'        => '/insights/',
			'shop'        => '/',
			'cart'        => '/',
			'checkout'    => '/',
			'my-account'  => '/',
		);
		if ( isset( $map[ $path ] ) ) {
			wp_safe_redirect( home_url( $map[ $path ] ), 301 );
			exit;
		}
	},
	1
);

/**
 * /llms.txt: short site summary for AI search and assistants.
 */
add_action(
	'parse_request',
	function ( $wp ) {
		if ( 'llms.txt' !== $wp->request ) {
			return;
		}
		$home  = untrailingslashit( home_url() );
		$lines = array(
			'# Albato SoftIT',
			'',
			'> IT-Unternehmen von Dong Yang (Diplom-Informatiker, TU Dortmund) in Dortmund. Schwerpunkt Private KI: eine eigene, maßgeschneiderte KI für kleine Unternehmen, Mittelstand und Einrichtungen auf einem dedizierten Server in Deutschland, in der Cloud oder lokal. Dazu KI-Agenten, Automatisierung und Softwareentwicklung. Remote im DACH-Raum, auf Deutsch, Englisch und Chinesisch.',
			'',
			'## Private KI',
			'- [Private KI (Deutsch)](' . $home . '/leistungen/private-ki/)',
			'- [Private AI (English)](' . $home . '/en/)',
			'- [私有 AI（中文）](' . $home . '/zh/)',
			'',
			'## Leistungen',
		);
		foreach ( albato_services() as $slug => $s ) {
			if ( 'private-ki' === $slug ) {
				continue;
			}
			$lines[] = '- [' . wp_specialchars_decode( $s['title'] ) . '](' . $home . '/leistungen/' . $slug . '/): ' . $s['short'];
		}
		$lines = array_merge(
			$lines,
			array(
				'',
				'## Unternehmen',
				'- [Zusammenarbeit](' . $home . '/zusammenarbeit/)',
				'- [Projekte](' . $home . '/projekte/)',
				'- [Über uns](' . $home . '/ueber-uns/)',
				'- [Kontakt](' . $home . '/kontakt/): ' . albato_contact_email(),
			)
		);
		header( 'Content-Type: text/plain; charset=utf-8' );
		header( 'X-Robots-Tag: noindex' );
		echo implode( "\n", $lines ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- plain text.
		exit;
	}
);
