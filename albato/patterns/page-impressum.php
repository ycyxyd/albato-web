<?php
/**
 * Title: Seite Impressum
 * Slug: albato/page-impressum
 * Categories: albato
 * Inserter: false
 *
 * @package Albato
 */

// phpcs:disable WordPress.Security.EscapeOutput -- block markup built from escaped parts.
$albato_b     = albato_business_data();
$albato_email = albato_contact_email();

$albato_html  = '<div class="al-legal">';
$albato_html .= albato_crumbs( array( array( 'Impressum', null ) ) );
$albato_html .= '<h1 class="al-page-title">Impressum</h1>';
$albato_html .= '<h2>Angaben gemäß § 5 DDG</h2>';
$albato_html .= '<p>Albato SoftIT<br>Inhaber: Dong Yang<br>' . esc_html( $albato_b['street'] ) . '<br>' . esc_html( $albato_b['postal_code'] . ' ' . $albato_b['city'] ) . '<br>Deutschland</p>';
$albato_html .= '<h2>Kontakt</h2><p>';
if ( ! empty( $albato_b['telephone'] ) ) {
	$albato_html .= 'Telefon: ' . esc_html( $albato_b['telephone'] ) . '<br>';
}
$albato_html .= 'E-Mail: <a href="mailto:' . esc_attr( $albato_email ) . '">' . esc_html( $albato_email ) . '</a><br>Kontaktformular: <a href="/kontakt/">albato.de/kontakt</a></p>';
if ( ! empty( $albato_b['vat_id'] ) ) {
	$albato_html .= '<h2>Umsatzsteuer-ID</h2><p>Umsatzsteuer-Identifikationsnummer gemäß § 27a Umsatzsteuergesetz: ' . esc_html( $albato_b['vat_id'] ) . '</p>';
}
$albato_html .= '<h2>Verantwortlich für den Inhalt nach § 18 Abs. 2 MStV</h2><p>Dong Yang, Anschrift wie oben</p>';
$albato_html .= '<h2>Verbraucherstreitbeilegung</h2><p>Wir sind nicht bereit oder verpflichtet, an Streitbeilegungsverfahren vor einer Verbraucherschlichtungsstelle teilzunehmen.</p>';
$albato_html .= '<h2>Haftung für Links</h2><p>Unsere Website enthält Links zu externen Websites Dritter. Auf deren Inhalte haben wir keinen Einfluss. Für die Inhalte der verlinkten Seiten ist stets der jeweilige Anbieter verantwortlich. Bei Bekanntwerden von Rechtsverletzungen entfernen wir solche Links umgehend.</p>';
$albato_html .= '<h2>Kennzeichnung von KI-Inhalten</h2><p>Inhalte, die mit KI erzeugt wurden, etwa Avatare, Videos oder automatische Antworten, kennzeichnen wir als solche.</p>';
$albato_html .= '</div>';

echo albato_section( $albato_html, 'al-section al-section--legal', '', 'narrow' );
