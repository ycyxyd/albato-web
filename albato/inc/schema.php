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
			'name'        => 'Albato SoftIT',
			'legal_name'  => 'Albato SoftIT, Inh. Dong Yang',
			'founder'     => 'Dong Yang',
			'email'       => '', // info@albato.de once the mailbox exists.
			'telephone'   => '', // Business number once it exists.
			'street'      => 'Hagener Str. 416',
			'postal_code' => '44229',
			'city'        => 'Dortmund',
			'country'     => 'DE',
			'same_as'     => array(
				// 'https://www.linkedin.com/in/...',
				'https://www.freelancermap.de/profil/dong-yang',
				'https://www.freelance.de/Freelancer/163864-Fullstack-Entwickler-IT-Architekter-Senior-Consultant',
			),
			'services'    => array(
				'KI-Agenten & Chatbots',
				'Workflow-Automatisierung',
				'Digitale Menschen & KI-Avatare',
				'KI-Content & Social-Media-Automation',
				'KI-Sichtbarkeit (GEO & SEO)',
				'Software- & Plattformentwicklung',
				'Cloud, DevOps & Private KI',
			),
		)
	);
}

add_action(
	'wp_head',
	function () {
		if ( ! is_front_page() ) {
			return;
		}
		$b    = albato_business_data();
		$home = home_url( '/' );

		$offers = array();
		foreach ( $b['services'] as $service ) {
			$offers[] = array(
				'@type'       => 'Offer',
				'itemOffered' => array(
					'@type' => 'Service',
					'name'  => $service,
				),
			);
		}

		$org = array(
			'@type'          => 'ProfessionalService',
			'@id'            => $home . '#organization',
			'name'           => $b['name'],
			'legalName'      => $b['legal_name'],
			'url'            => $home,
			'image'          => get_template_directory_uri() . '/assets/img/dong-yang.jpg',
			'address'        => array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => $b['street'],
				'postalCode'      => $b['postal_code'],
				'addressLocality' => $b['city'],
				'addressCountry'  => $b['country'],
			),
			'areaServed'     => array( 'DE', 'AT', 'CH' ),
			'founder'        => array( '@id' => $home . '#founder' ),
			'knowsAbout'     => array( 'Künstliche Intelligenz', 'KI-Agenten', 'RAG', 'Workflow-Automatisierung', 'Cloud-Architektur', 'AWS', 'Azure', 'Google Cloud', 'Softwareentwicklung' ),
			'hasOfferCatalog' => array(
				'@type'           => 'OfferCatalog',
				'name'            => 'Leistungen',
				'itemListElement' => $offers,
			),
		);
		if ( $b['email'] ) {
			$org['email'] = $b['email'];
		}
		if ( $b['telephone'] ) {
			$org['telephone'] = $b['telephone'];
		}

		$person = array(
			'@type'    => 'Person',
			'@id'      => $home . '#founder',
			'name'     => $b['founder'],
			'jobTitle' => 'Gründer, IT-Architekt und KI-Berater',
			'worksFor' => array( '@id' => $home . '#organization' ),
			'alumniOf' => 'Technische Universität Dortmund',
			'sameAs'   => $b['same_as'],
		);

		$graph = array(
			'@context' => 'https://schema.org',
			'@graph'   => array( $org, $person ),
		);

		echo '<script type="application/ld+json">' . wp_json_encode( $graph, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
	}
);
