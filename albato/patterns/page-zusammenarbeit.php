<?php
/**
 * Title: Seite Zusammenarbeit
 * Slug: albato/page-zusammenarbeit
 * Categories: albato
 * Inserter: false
 *
 * @package Albato
 */

// phpcs:disable WordPress.Security.EscapeOutput -- block markup built from escaped parts.
echo albato_page_hero(
	array(
		'crumbs'  => array( array( 'Zusammenarbeit', null ) ),
		'eyebrow' => 'Zusammenarbeit',
		'h1'      => 'So arbeiten wir zusammen',
		'intro'   => 'Vom einstündigen Gespräch bis zum Großprojekt. Sie wählen das Modell, das zu Ihrer Aufgabe passt.',
		'buttons' => array( array( 'Unverbindlich anfragen', '/kontakt/' ) ),
	)
);

$albato_cards = '<div class="alignwide al-model-grid">';
foreach ( albato_models() as $albato_i => $albato_m ) {
	$albato_cards .= '<div class="al-card al-model al-reveal"><span class="al-mono al-feature__num">' . str_pad( (string) ( $albato_i + 1 ), 2, '0', STR_PAD_LEFT ) . '</span><h3>' . esc_html( $albato_m[0] ) . '</h3><p>' . esc_html( $albato_m[1] ) . '</p></div>';
}
$albato_cards .= '</div>';
echo albato_section( $albato_cards, 'al-section al-section--flush-top' );

$albato_price  = '<div class="alignwide al-price al-reveal">';
$albato_price .= '<div class="al-price__main"><p class="al-mono al-eyebrow">Konditionen</p><h2>Faire Preise, klar kalkuliert.</h2><p>Wir sind schlank aufgestellt und setzen KI in der eigenen Entwicklung ein. Das senkt den Aufwand und damit Ihre Kosten. Jedes Angebot ist transparent aufgeschlüsselt, ohne versteckte Posten.</p><div class="al-actions">' . albato_button( 'Unverbindlich anfragen', '/kontakt/' ) . '</div></div>';
$albato_price .= '<ul class="al-price__points">';
foreach ( array(
	'Festpreis für klar definierte Projekte. Keine Überraschungen auf der Rechnung.',
	'Starten Sie mit einem Proof of Concept in wenigen Wochen und entscheiden Sie dann über den nächsten Schritt.',
	'Stundenweise Kurzberatung, wenn Sie nur eine schnelle Expertenmeinung brauchen.',
	'Ihre Anfrage ist kostenlos und unverbindlich.',
) as $albato_p ) {
	$albato_price .= '<li>' . esc_html( $albato_p ) . '</li>';
}
$albato_price .= '</ul></div>';
echo albato_section( $albato_price, 'al-section al-section--alt' );

echo albato_section( albato_heading( 'Ablauf', 'In fünf Schritten zum Ergebnis' ) . albato_steps_html( albato_steps() ), 'al-section' );
echo albato_section( albato_heading( 'FAQ', 'Häufige Fragen zur Zusammenarbeit' ) . albato_faq( albato_collab_faq() ), 'al-section al-section--alt' );
echo albato_cta( 'Welches Modell passt zu Ihrem Vorhaben?' );
