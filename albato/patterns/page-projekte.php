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
		'intro'   => 'Versicherungen, Banken, Bundesbehörden, Gesundheitswesen und Handel. Eine Auswahl der Vorhaben, die wir von der Anforderung bis zum Go-live begleitet haben.',
		'buttons' => array( array( 'Projekt anfragen', '/kontakt/' ) ),
	)
);

echo albato_section( albato_product_block(), 'al-section al-section--flush-top' );

list( $albato_cols, $albato_span ) = albato_grid_layout( count( albato_cases() ) );
$albato_cases = '<div class="alignwide al-grid al-case-grid" style="--al-cols:' . (int) $albato_cols . '">';
foreach ( albato_cases() as $albato_ci => $albato_c ) {
	$albato_wide   = ( 0 === $albato_ci && $albato_span > 1 ) ? ' al-span" style="--al-span:' . (int) $albato_span : '';
	$albato_cases .= '<article class="al-card al-case al-reveal' . $albato_wide . '">';
	$albato_cases .= '<p class="al-mono al-case__meta"><span>' . esc_html( $albato_c['branche'] ) . '</span><span>' . esc_html( $albato_c['jahr'] ) . '</span></p>';
	$albato_cases .= '<h3>' . esc_html( $albato_c['title'] ) . '</h3><p>' . esc_html( $albato_c['text'] ) . '</p>';
	$albato_cases .= '<p class="al-case__role"><span class="al-mono">Rolle</span> ' . esc_html( $albato_c['rolle'] ) . '</p><ul class="al-chips">';
	foreach ( $albato_c['tags'] as $albato_t ) {
		$albato_cases .= '<li class="al-chip">' . esc_html( $albato_t ) . '</li>';
	}
	$albato_cases .= '</ul></article>';
}
$albato_cases .= '</div>';
echo albato_section( albato_heading( 'Ausgewählte Projekte', 'Was wir gebaut haben', 'Kundennamen nennen wir nur mit Freigabe. Im persönlichen Gespräch erzählen wir gern mehr.' ) . $albato_cases, 'al-section' );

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
