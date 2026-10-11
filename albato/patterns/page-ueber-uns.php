<?php
/**
 * Title: Seite Über uns
 * Slug: albato/page-ueber-uns
 * Categories: albato
 * Inserter: false
 *
 * @package Albato
 */

// phpcs:disable WordPress.Security.EscapeOutput -- block markup built from escaped parts.
$albato_img = esc_url( get_template_directory_uri() . '/assets/img/dong-yang.jpg' );

$albato_intro  = '<div class="alignwide al-about">';
$albato_intro .= '<figure class="al-portrait al-reveal"><img src="' . $albato_img . '" width="563" height="563" alt="Dong Yang, Gründer von Albato SoftIT"><figcaption class="al-mono">Dong Yang · Gründer</figcaption></figure>';
$albato_intro .= '<div class="al-about__text">';
$albato_intro .= albato_crumbs( array( array( 'Über uns', null ) ) );
$albato_intro .= '<p class="al-mono al-eyebrow">Über Albato</p><h1 class="al-page-title">Hinter Albato SoftIT</h1>';
$albato_intro .= '<p class="al-lead">Albato SoftIT ist das IT-Unternehmen von Dong Yang, Diplom-Informatiker der TU Dortmund. Seit 2007 entwickelt er Software, seit 2014 für Versicherungen, Banken, Bundesbehörden und Handelsketten.</p>';
$albato_intro .= '<p>Als Architekt, Entwickler, Scrum Master und Projektleiter hat er mehr als 20 Projekte von der Anforderung bis zum Go-live begleitet. Mit SteuerAssist hat er eine eigene KI-Plattform für deutsche Steuerprozesse gebaut. Albato SoftIT verbindet diese Erfahrung mit den neuesten KI-Werkzeugen, damit Projekte schneller und wirtschaftlicher fertig werden.</p>';
$albato_intro .= '<div class="al-team-note"><span class="al-mono">Team</span><p>Für größere Vorhaben arbeiten wir mit erfahrenen Entwicklerinnen und Entwicklern aus Deutschland und China zusammen.</p></div>';
$albato_intro .= '</div></div>';
echo albato_section( $albato_intro, 'al-page-hero al-page-hero--about' );

$albato_values = array(
	array( 'Ehrliche Einschätzung', 'Wir sagen früh, was KI leisten kann und was nicht.' ),
	array( 'Sicherheit von Anfang an', 'Datenschutz, OWASP und regulatorische Anforderungen gehören in die Architektur.' ),
	array( 'Messbare Ergebnisse', 'Jedes Projekt hat ein Ziel, an dem wir uns messen lassen.' ),
	array( 'Ein Ansprechpartner', 'Von der Analyse bis zum Betrieb sprechen Sie mit derselben Person.' ),
);
echo albato_section( albato_heading( 'Werte', 'Worauf Sie sich verlassen können' ) . albato_feature_grid( $albato_values ), 'al-section al-section--alt' );

$albato_tl = array(
	array( '2005 bis 2013', 'Informatik-Studium an der TU Dortmund, Diplom' ),
	array( '2007 bis 2013', 'Webentwickler und Mediengestalter (Werkstudent)' ),
	array( '2014 bis 2018', 'Berater und Entwickler bei IT-Beratungen, Schwerpunkt E-Commerce und SAP' ),
	array( '2018 bis 2023', 'Freiberufler für Versicherungen, Banken, Handel und eine Bundesbehörde' ),
	array( 'seit 2024', 'KI-Architektur, Cloud-Plattformen und eigene KI-Produkte' ),
	array( '2026', 'Gründung von Albato SoftIT' ),
);
$albato_timeline = '<ol class="al-timeline">';
foreach ( $albato_tl as $albato_row ) {
	$albato_timeline .= '<li class="al-timeline__item al-reveal"><span class="al-mono al-timeline__year">' . esc_html( $albato_row[0] ) . '</span><p>' . esc_html( $albato_row[1] ) . '</p></li>';
}
$albato_timeline .= '</ol>';
echo albato_section( albato_heading( 'Werdegang', 'Von der TU Dortmund zur eigenen KI-Plattform' ) . '<div class="alignwide">' . $albato_timeline . '</div>', 'al-section' );

echo albato_section( albato_product_block(), 'al-section al-section--tight' );
echo albato_cta( 'Lernen wir uns kennen.', 'Schildern Sie kurz Ihr Vorhaben. Nach den Eckdaten beraten wir Sie telefonisch, kostenlos und unverbindlich.' );
