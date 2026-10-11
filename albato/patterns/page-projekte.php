<?php
/**
 * Title: Seite Projekte
 * Slug: albato/page-projekte
 * Categories: albato
 * Inserter: false
 *
 * @package Albato
 */

// phpcs:disable WordPress.Security.EscapeOutput -- block markup built from escaped parts.
echo albato_page_hero(
	array(
		'crumbs'  => array( array( 'Projekte', null ) ),
		'eyebrow' => 'Projekte & Referenzen',
		'h1'      => 'Erfahrung aus mehr als 20 Projekten',
		'intro'   => 'Versicherungen, Banken, Bundesbehörden, Gesundheitswesen, Handel und eigene KI-Produkte. Hier finden Sie alle Projekte seit 2007, von der Anforderung bis zum Go-live.',
		'buttons' => array( array( 'Zur Projekthistorie', '#projekthistorie' ), array( 'Projekt anfragen', '/kontakt/', 'ghost' ) ),
	)
);


echo albato_section(
	albato_heading( 'Projekthistorie', 'Alle Projekte seit 2007', 'Klicken Sie auf ein Projekt für Aufgaben, Rolle und Technologien. Kundennamen nennen wir nur mit Freigabe, im persönlichen Gespräch erzählen wir gern mehr.' ) . albato_projects_accordion(),
	'al-section al-section--flush-top',
	'projekthistorie'
);

echo albato_section( albato_product_block(), 'al-section al-section--tight' );

$albato_wall = '<ul class="alignwide al-logo-wall">';
foreach ( albato_industries() as $albato_ind ) {
	if ( ! empty( $albato_ind[2] ) ) {
		$albato_wall .= '<li class="al-logo-wall__item al-reveal"><img src="' . esc_url( $albato_ind[2] ) . '" alt="' . esc_attr( $albato_ind[1] ) . '" loading="lazy"></li>';
	} else {
		$albato_wall .= '<li class="al-logo-wall__item al-reveal">' . albato_icon( $albato_ind[0], 30 ) . '<span>' . esc_html( $albato_ind[1] ) . '</span></li>';
	}
}
$albato_wall .= '</ul>';
echo albato_section( albato_heading( 'Branchen', 'Für diese Branchen haben wir gearbeitet' ) . $albato_wall, 'al-section al-section--alt' );

echo albato_cta( 'Erzählen Sie uns von Ihrem Vorhaben.' );
