<?php
/**
 * Title: Seite Kontakt
 * Slug: albato/page-kontakt
 * Categories: albato
 * Inserter: false
 *
 * @package Albato
 */

// phpcs:disable WordPress.Security.EscapeOutput -- block markup built from escaped parts.
$albato_b     = albato_business_data();
$albato_email = albato_contact_email();

$albato_html  = '<div class="alignwide al-contact">';
$albato_html .= '<div class="al-contact__info">';
$albato_html .= albato_crumbs( array( array( 'Kontakt', null ) ) );
$albato_html .= '<p class="al-mono al-eyebrow">Kontakt</p><h1 class="al-page-title">Haben Sie Interesse?</h1>';
$albato_html .= '<p class="al-lead">Dann melden Sie sich bei uns. Ihre Anfrage ist kostenlos und unverbindlich.</p>';
$albato_html .= '<ol class="al-contact__steps">';
$albato_html .= '<li><span class="al-step__num">1</span><div><strong>Anfrage senden</strong><p>Per Formular, Anfrage-Assistent oder E-Mail.</p></div></li>';
$albato_html .= '<li><span class="al-step__num">2</span><div><strong>Eckdaten klären</strong><p>Worum geht es, welche Leistung passt, welcher Zeitraum.</p></div></li>';
$albato_html .= '<li><span class="al-step__num al-step__num--last">3</span><div><strong>Telefonische Beratung</strong><p>Wir vereinbaren einen Termin und besprechen Ihr Vorhaben.</p></div></li>';
$albato_html .= '</ol>';
$albato_html .= '<ul class="al-contact__list">';
$albato_html .= '<li>' . albato_icon( 'mail', 22 ) . '<div><span class="al-mono">E-Mail</span><a href="mailto:' . esc_attr( $albato_email ) . '">' . esc_html( $albato_email ) . '</a></div></li>';
if ( ! empty( $albato_b['telephone'] ) ) {
	$albato_html .= '<li>' . albato_icon( 'phone', 22 ) . '<div><span class="al-mono">Telefon</span><a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $albato_b['telephone'] ) ) . '">' . esc_html( $albato_b['telephone'] ) . '</a></div></li>';
}
$albato_html .= '<li>' . albato_icon( 'pin', 22 ) . '<div><span class="al-mono">Standort</span><span>Dortmund · ausschließlich remote im DACH-Raum</span></div></li>';
$albato_html .= '</ul></div>';
$albato_html .= '<div class="al-contact__form">' . albato_inquiry_form() . '</div>';
$albato_html .= '</div>';

echo albato_section( $albato_html, 'al-page-hero al-page-hero--contact' );
