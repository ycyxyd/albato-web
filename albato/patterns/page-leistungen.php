<?php
/**
 * Title: Seite Leistungen
 * Slug: albato/page-leistungen
 * Categories: albato
 * Inserter: false
 *
 * @package Albato
 */

// phpcs:disable WordPress.Security.EscapeOutput -- block markup built from escaped parts.
echo albato_page_hero(
	array(
		'crumbs'  => array( array( 'Leistungen', null ) ),
		'eyebrow' => 'Leistungen',
		'h1'      => 'Leistungen für KI, Automatisierung und Software',
		'intro'   => 'Wir entwickeln KI-Lösungen, die im Alltag Arbeit abnehmen, und die Software und Infrastruktur, auf der sie laufen.',
		'buttons' => array( array( 'Projekt anfragen', '/kontakt/' ), array( 'So arbeiten wir zusammen', '/zusammenarbeit/', 'ghost' ) ),
	)
);

echo albato_section( albato_service_cards(), 'al-section al-section--flush-top' );

$albato_models = '';
foreach ( albato_models() as $albato_m ) {
	$albato_models .= '<li class="al-chip">' . esc_html( $albato_m[0] ) . '</li>';
}
echo albato_section(
	albato_heading( 'Zusammenarbeit', 'Vom einstündigen Gespräch bis zum Großprojekt', 'Sie wählen das Modell, das zu Ihrer Aufgabe passt. Enterprise-Qualität zu fairen Konditionen.' )
	. '<div class="alignwide al-reveal"><ul class="al-chips al-chips--lg">' . $albato_models . '</ul><p class="al-more"><a class="al-link-strong" href="/zusammenarbeit/">Alle Modelle ansehen →</a></p></div>',
	'al-section al-section--alt'
);

echo albato_cta( 'Nicht sicher, welche Leistung passt?', 'Schildern Sie kurz Ihr Vorhaben. Wir sagen Ihnen ehrlich, was KI dabei leisten kann. Ihre Anfrage ist kostenlos und unverbindlich.' );
