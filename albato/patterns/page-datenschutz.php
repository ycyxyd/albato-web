<?php
/**
 * Title: Seite Datenschutz
 * Slug: albato/page-datenschutz
 * Categories: albato
 * Inserter: false
 *
 * @package Albato
 */

// phpcs:disable WordPress.Security.EscapeOutput -- block markup built from escaped parts.
$albato_b     = albato_business_data();
$albato_email = esc_html( albato_contact_email() );

$albato_html = '<div class="al-legal">' . albato_crumbs( array( array( 'Datenschutz', null ) ) ) . '<h1 class="al-page-title">Datenschutzerklärung</h1>';

$albato_sections = array(
	array( '1. Verantwortlicher', '<p>Albato SoftIT, Inhaber Dong Yang<br>' . esc_html( $albato_b['street'] . ', ' . $albato_b['postal_code'] . ' ' . $albato_b['city'] ) . '<br>E-Mail: <a href="mailto:' . $albato_email . '">' . $albato_email . '</a></p>' ),
	array( '2. Das Wichtigste in Kürze', '<p>Wir verarbeiten personenbezogene Daten nur, soweit das für eine funktionierende Website und für die Bearbeitung Ihrer Anfragen nötig ist. Wir setzen keine Analyse- oder Werbedienste ein und laden keine Schriften oder Skripte von fremden Servern. Gespeichert wird nur Ihre Cookie-Auswahl.</p>' ),
	array( '3. Hosting', '<p>Die Website wird bei der wint.global GmbH, In der Steele 35, 40599 Düsseldorf, betrieben. Der Hoster verarbeitet die Daten, die beim Besuch der Website anfallen, in unserem Auftrag (Art. 28 DSGVO).</p>' ),
	array( '4. Server-Logfiles', '<p>Beim Aufruf der Website speichert der Server automatisch Informationen, die Ihr Browser übermittelt: IP-Adresse, Datum und Uhrzeit, aufgerufene Seite, Referrer-URL, Browser und Betriebssystem sowie den HTTP-Statuscode. Diese Daten brauchen wir, um die Website sicher und stabil zu betreiben und Angriffe zu erkennen. Rechtsgrundlage ist unser berechtigtes Interesse nach Art. 6 Abs. 1 lit. f DSGVO. Die Logfiles werden nach kurzer Zeit automatisch gelöscht.</p>' ),
	array( '5. Cookies und Einwilligung', '<p>Für die Verwaltung Ihrer Einwilligung nutzen wir das WordPress-Plugin CookieYes. Es läuft auf unserem Server und speichert Ihre Auswahl in einem technisch notwendigen Cookie (cookieyes-consent, Laufzeit ein Jahr). Rechtsgrundlage ist § 25 Abs. 2 TDDDG in Verbindung mit Art. 6 Abs. 1 lit. c DSGVO. Analyse- oder Werbe-Cookies verwenden wir nicht. Ihre Auswahl können Sie jederzeit über den Link „Cookie-Einstellungen“ im Fußbereich ändern.</p><p>Wer sich im Verwaltungsbereich von WordPress anmeldet, erhält zusätzlich technisch notwendige Cookies für die Anmeldung.</p>' ),
	array( '6. Kontaktformular und Anfrage-Assistent', '<p>Wenn Sie uns über das Kontaktformular oder den Anfrage-Assistenten schreiben, verarbeiten wir Ihre Angaben: Name, E-Mail-Adresse, Ihre Nachricht sowie freiwillig Firma, Telefonnummer, gewünschte Leistung und Zeitraum. Die Anfrage wird in unserer WordPress-Datenbank gespeichert und per E-Mail an uns weitergeleitet.</p><p>Rechtsgrundlage ist Art. 6 Abs. 1 lit. b DSGVO, weil die Anfrage der Anbahnung eines Vertrags dient, sowie Ihre Einwilligung nach Art. 6 Abs. 1 lit. a DSGVO. Sie können die Einwilligung jederzeit mit Wirkung für die Zukunft per E-Mail widerrufen.</p><p>Zum Schutz vor Missbrauch verwenden wir ein unsichtbares Prüffeld und einen Zeitstempel. Zur Begrenzung von Anfragen speichern wir für eine Stunde einen verschlüsselten Wert (Hash) Ihrer IP-Adresse. Der Anfrage-Assistent ist ein festgelegter Dialog ohne KI. Ihre Angaben werden nicht an KI-Dienste übermittelt.</p><p>Wir löschen Ihre Angaben, sobald die Anfrage erledigt ist und keine gesetzlichen Aufbewahrungspflichten entgegenstehen. Kommt ein Auftrag zustande, gelten die handels- und steuerrechtlichen Aufbewahrungsfristen.</p>' ),
	array( '7. Kontakt per E-Mail oder Telefon', '<p>Wenn Sie uns per E-Mail oder telefonisch kontaktieren, verarbeiten wir Ihre Angaben zur Bearbeitung der Anfrage. Rechtsgrundlage ist Art. 6 Abs. 1 lit. b DSGVO, bei allgemeinen Anfragen Art. 6 Abs. 1 lit. f DSGVO. Für die Löschung gilt dasselbe wie beim Kontaktformular.</p>' ),
	array( '8. Schriftarten und Skripte', '<p>Alle Schriftarten (Sora, IBM Plex Sans, IBM Plex Mono) und Skripte sind lokal auf unserem Server gespeichert. Beim Besuch der Website wird keine Verbindung zu Google oder anderen Anbietern aufgebaut.</p>' ),
	array( '9. Verschlüsselung', '<p>Die Website nutzt aus Sicherheitsgründen eine SSL- bzw. TLS-Verschlüsselung. Eine verschlüsselte Verbindung erkennen Sie an „https://“ in der Adresszeile Ihres Browsers.</p>' ),
	array( '10. Ihre Rechte', '<p>Sie haben das Recht auf Auskunft (Art. 15 DSGVO), Berichtigung (Art. 16), Löschung (Art. 17), Einschränkung der Verarbeitung (Art. 18), Datenübertragbarkeit (Art. 20) und Widerspruch gegen die Verarbeitung (Art. 21). Eine erteilte Einwilligung können Sie jederzeit widerrufen (Art. 7 Abs. 3). Schreiben Sie dazu einfach an <a href="mailto:' . $albato_email . '">' . $albato_email . '</a>.</p><p>Außerdem können Sie sich bei einer Datenschutz-Aufsichtsbehörde beschweren. Für uns zuständig ist die Landesbeauftragte für Datenschutz und Informationsfreiheit Nordrhein-Westfalen, Kavalleriestraße 2-4, 40213 Düsseldorf.</p>' ),
	array( '11. Automatisierte Entscheidungen', '<p>Wir treffen keine automatisierten Entscheidungen und erstellen keine Profile im Sinne von Art. 22 DSGVO.</p>' ),
);
$albato_extra = array();
if ( function_exists( 'albato_quick_contact_data' ) && albato_quick_contact_active() ) {
	$albato_q     = albato_quick_contact_data();
	$albato_names = array();
	if ( $albato_q['wa_url'] ) {
		$albato_names[] = 'WhatsApp (WhatsApp Ireland Limited, Dublin, Irland)';
	}
	if ( $albato_q['tg_url'] ) {
		$albato_names[] = 'Telegram (Telegram FZ-LLC, Dubai, Vereinigte Arabische Emirate)';
	}
	if ( $albato_q['wechat_qr'] ) {
		$albato_names[] = 'WeChat (Tencent International Service Pte. Ltd., Singapur)';
	}
	$albato_list    = count( $albato_names ) > 1 ? implode( ', ', array_slice( $albato_names, 0, -1 ) ) . ' und ' . end( $albato_names ) : $albato_names[0];
	$albato_extra[] = array( '7a. Kontakt über Messenger', '<p>Am rechten Bildschirmrand bieten wir die Kontaktaufnahme über ' . esc_html( $albato_list ) . ' an. Die QR-Codes werden lokal erzeugt. Beim bloßen Besuch der Website werden keine Daten an diese Anbieter übertragen. Erst wenn Sie einen Code scannen oder einen Chat öffnen, verarbeiten die Anbieter Ihre Daten nach ihren eigenen Datenschutzbestimmungen, auch in Drittländern. Rechtsgrundlage ist Art. 6 Abs. 1 lit. a und b DSGVO. Alternativ erreichen Sie uns jederzeit per E-Mail oder über das Kontaktformular.</p>' );
}
if ( function_exists( 'albato_ai_config' ) && ( albato_ai_web_active() || albato_telegram_active() ) ) {
	$albato_c     = albato_ai_config();
	$albato_org   = '' !== $albato_c['org'] ? $albato_c['org'] : 'unseren KI-Anbieter';
	$albato_where = array();
	if ( albato_ai_web_active() ) {
		$albato_where[] = 'im Chatfenster der Website (Schaltfläche unten rechts, Auswahl „Frage stellen“)';
	}
	if ( albato_telegram_active() ) {
		$albato_where[] = 'als Telegram-Bot';
	}
	if ( 'deepseek' === $albato_c['preset'] ) {
		$albato_transfer = 'Die Daten werden in China verarbeitet. Für China gibt es keinen Angemessenheitsbeschluss der EU-Kommission, und ein Vertrag zur Auftragsverarbeitung besteht nicht. Die Übermittlung erfolgt nur auf Grundlage Ihrer ausdrücklichen Einwilligung nach Art. 49 Abs. 1 lit. a DSGVO.';
	} elseif ( 'cloudflare' === $albato_c['preset'] ) {
		$albato_transfer = 'Cloudflare verarbeitet die Daten in unserem Auftrag (Art. 28 DSGVO). Dabei kann eine Übermittlung in die USA stattfinden. Cloudflare ist nach dem EU-US Data Privacy Framework zertifiziert, zusätzlich gelten die EU-Standardvertragsklauseln.';
	} else {
		$albato_transfer = 'Der Anbieter verarbeitet die Daten in unserem Auftrag (Art. 28 DSGVO).';
	}
	$albato_extra[] = array( '7b. KI-Assistent', '<p>Wir bieten einen KI-Assistenten an, der Fragen zu unseren Leistungen beantwortet, ' . esc_html( implode( ' und ', $albato_where ) ) . '. Er wird erst aktiv, wenn Sie eine Nachricht senden. Vorher werden keine Daten übertragen, und der Assistent setzt keine Cookies.</p><p>Ihre Nachricht und die vorherigen Nachrichten desselben Gesprächs werden zur Erzeugung der Antwort über unseren Server an ' . esc_html( $albato_org ) . ' übermittelt. ' . esc_html( $albato_transfer ) . ' Bei Telegram läuft die Nachricht zusätzlich über die Server von Telegram.</p><p>Der Gesprächsverlauf wird auf unserem Server höchstens eine Stunde gespeichert und danach automatisch gelöscht. Zur Begrenzung der Anfragen speichern wir für eine Stunde einen Hash-Wert Ihrer IP-Adresse bzw. Ihrer Telegram-Chat-ID. Eingaben, die wie Bankdaten oder Passwörter aussehen, werden nicht weitergegeben.</p><p>Rechtsgrundlage ist Ihre Einwilligung nach Art. 6 Abs. 1 lit. a DSGVO, die Sie durch das Senden der Nachricht nach dem Hinweis im Chat erteilen. Sie können sie jederzeit mit Wirkung für die Zukunft widerrufen, etwa per E-Mail. Bitte geben Sie im Chat keine sensiblen Daten ein. Die Antworten werden von einer KI erzeugt und sind nicht verbindlich.</p>' );
}
if ( $albato_extra ) {
	array_splice( $albato_sections, 7, 0, $albato_extra );
}
foreach ( $albato_sections as $albato_s ) {
	$albato_html .= '<h2>' . esc_html( $albato_s[0] ) . '</h2>' . $albato_s[1];
}
$albato_html .= '<p class="al-legal__date">Stand: Oktober 2026</p></div>';

echo albato_section( $albato_html, 'al-section al-section--legal', '', 'narrow' );
