<?php
/**
 * Structured data (JSON-LD) for Google, Bing and AI search.
 * The values must match the visible text on the site.
 *
 * @package Albato
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Business data in one place. Fill the empty values once they exist.
 */
function albato_business_data() {
	return apply_filters(
		'albato_business_data',
		array(
			'name'             => 'Albato SoftIT',
			'legal_name'       => 'Albato SoftIT, Inh. Dong Yang',
			'founder'          => 'Dong Yang',
			'email'            => 'info@albato.de',
			'telephone'        => '', // Business number once it exists.
			'vat_id'           => '', // USt-IdNr. once issued.
			'street'           => 'Hagener Str. 416',
			'postal_code'      => '44229',
			'city'             => 'Dortmund',
			'country'          => 'DE',
			'steuerassist_url' => '', // Link appears on the site once set.
			'same_as'          => array(
				'https://www.freelancermap.de/profil/dong-yang',
				'https://www.freelance.de/Freelancer/163864-Fullstack-Entwickler-IT-Architekter-Senior-Consultant',
			),
		)
	);
}

/**
 * Slug key of the current page ('__front' for the front page).
 */
function albato_current_slug() {
	if ( is_front_page() ) {
		return '__front';
	}
	if ( is_page() ) {
		return (string) get_post_field( 'post_name', get_queried_object_id() );
	}
	return '';
}

add_action(
	'wp_head',
	function () {
		$b     = albato_business_data();
		$home  = home_url( '/' );
		$slug  = albato_current_slug();
		$url   = is_front_page() ? $home : ( is_singular() ? get_permalink() : '' );
		$svc   = albato_services();
		$graph = array();

		$offers = array();
		foreach ( $svc as $s_slug => $s ) {
			$offers[] = array(
				'@type'       => 'Offer',
				'itemOffered' => array(
					'@type' => 'Service',
					'@id'   => home_url( '/leistungen/' . $s_slug . '/' ) . '#service',
					'name'  => $s['title'],
				),
			);
		}

		$org = array(
			'@type'           => 'ProfessionalService',
			'@id'             => $home . '#organization',
			'name'            => $b['name'],
			'legalName'       => $b['legal_name'],
			'url'             => $home,
			'logo'            => get_template_directory_uri() . '/assets/img/favicon-512.png',
			'image'           => get_template_directory_uri() . '/assets/img/og-image.png',
			'email'           => $b['email'],
			'address'         => array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => $b['street'],
				'postalCode'      => $b['postal_code'],
				'addressLocality' => $b['city'],
				'addressCountry'  => $b['country'],
			),
			'areaServed'      => array( 'DE', 'AT', 'CH' ),
			'founder'         => array( '@id' => $home . '#founder' ),
			'knowsAbout'      => array( 'Künstliche Intelligenz', 'KI-Agenten', 'RAG', 'Workflow-Automatisierung', 'Generative Engine Optimization', 'Cloud-Architektur', 'AWS', 'Azure', 'Google Cloud', 'Softwareentwicklung' ),
			'hasOfferCatalog' => array(
				'@type'           => 'OfferCatalog',
				'name'            => 'Leistungen',
				'itemListElement' => $offers,
			),
		);
		if ( $b['telephone'] ) {
			$org['telephone'] = $b['telephone'];
		}
		$graph[] = $org;

		$graph[] = array(
			'@type'     => 'Person',
			'@id'       => $home . '#founder',
			'name'      => $b['founder'],
			'jobTitle'  => 'Gründer, IT-Architekt und KI-Berater',
			'worksFor'  => array( '@id' => $home . '#organization' ),
			'alumniOf'  => 'Technische Universität Dortmund',
			'image'     => get_template_directory_uri() . '/assets/img/dong-yang.jpg',
			'sameAs'    => $b['same_as'],
			'knowsLanguage' => array( 'de', 'en', 'zh' ),
		);

		$graph[] = array(
			'@type'      => 'WebSite',
			'@id'        => $home . '#website',
			'url'        => $home,
			'name'       => $b['name'],
			'inLanguage' => 'de-DE',
			'publisher'  => array( '@id' => $home . '#organization' ),
		);

		if ( $url ) {
			$meta    = albato_page_meta();
			$graph[] = array(
				'@type'      => 'WebPage',
				'@id'        => $url . '#webpage',
				'url'        => $url,
				'name'       => isset( $meta[ $slug ] ) ? $meta[ $slug ][0] : wp_get_document_title(),
				'isPartOf'   => array( '@id' => $home . '#website' ),
				'about'      => array( '@id' => $home . '#organization' ),
				'inLanguage' => albato_languages()[ albato_lang() ]['html'],
			);
		}

		// Breadcrumbs.
		if ( $url && ! is_front_page() && is_page() ) {
			$items   = array( array( array( 'de' => 'Startseite', 'en' => 'Home', 'zh' => '首页' )[ albato_lang() ], $home ) );
			$post_id = get_queried_object_id();
			foreach ( array_reverse( get_post_ancestors( $post_id ) ) as $anc ) {
				$items[] = array( get_the_title( $anc ), get_permalink( $anc ) );
			}
			$items[] = array( get_the_title( $post_id ), $url );
			$list    = array();
			foreach ( $items as $i => $it ) {
				$list[] = array(
					'@type'    => 'ListItem',
					'position' => $i + 1,
					'name'     => wp_strip_all_tags( $it[0] ),
					'item'     => $it[1],
				);
			}
			$graph[] = array(
				'@type'           => 'BreadcrumbList',
				'@id'             => $url . '#breadcrumb',
				'itemListElement' => $list,
			);
		}

		// Service page: Service + FAQPage. Private KI uses its own texts (also for /en/ and /zh/).
		if ( 'en' === $slug || 'zh' === $slug ) {
			$pk      = albato_pk_text( $slug );
			$graph[] = array(
				'@type'       => 'Service',
				'@id'         => $url . '#service',
				'name'        => 'en' === $slug ? 'Private AI' : '私有 AI',
				'description' => $pk['lead'],
				'serviceType' => 'Private AI',
				'provider'    => array( '@id' => $home . '#organization' ),
				'areaServed'  => array( 'DE', 'AT', 'CH' ),
				'url'         => $url,
			);
			$faq     = $pk['faq'];
		} elseif ( isset( $svc[ $slug ] ) ) {
			$s       = $svc[ $slug ];
			$graph[] = array(
				'@type'       => 'Service',
				'@id'         => $url . '#service',
				'name'        => $s['title'],
				'description' => $s['intro'],
				'serviceType' => $s['title'],
				'provider'    => array( '@id' => $home . '#organization' ),
				'areaServed'  => array( 'DE', 'AT', 'CH' ),
				'url'         => $url,
			);
			$faq = 'private-ki' === $slug ? albato_pk_text( 'de' )['faq'] : $s['faq'];
		} elseif ( 'zusammenarbeit' === $slug ) {
			$faq = albato_collab_faq();
		}
		if ( ! empty( $faq ) ) {
			$q = array();
			foreach ( $faq as $qa ) {
				$q[] = array(
					'@type'          => 'Question',
					'name'           => $qa[0],
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => $qa[1],
					),
				);
			}
			$graph[] = array(
				'@type'      => 'FAQPage',
				'@id'        => $url . '#faq',
				'mainEntity' => $q,
			);
		}

		echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
	},
	5
);

/**
 * FAQ of the Zusammenarbeit page (also used for the visible accordion).
 */
function albato_collab_faq() {
	return array(
		array( 'Was ist der Unterschied zwischen Werkvertrag und Dienstvertrag?', 'Beim Werkvertrag schulden wir ein fertiges Ergebnis mit Abnahme. Beim Dienstvertrag unterstützen wir Ihr Team mit unserer Arbeitszeit und Expertise.' ),
		array( 'Was kostet ein Projekt?', 'Das hängt vom Umfang ab. Schildern Sie kurz Ihr Vorhaben, Sie erhalten ein unverbindliches Angebot.' ),
		array( 'Arbeiten Sie remote oder vor Ort?', 'Wir arbeiten ausschließlich remote, für Kunden im gesamten DACH-Raum.' ),
		array( 'Wie schnell können Sie starten?', 'Kurzberatungen meist innerhalb weniger Tage, Projekte nach Absprache.' ),
		array( 'Unterzeichnen Sie eine Vertraulichkeitsvereinbarung?', 'Ja, gerne vor dem ersten inhaltlichen Gespräch.' ),
	);
}
