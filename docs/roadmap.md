# Roadmap albato.de

Stand: 18.10.2026. Reihenfolge nach Nutzen und Kosten. Grundsatz: erst kostenlose Bausteine, bezahlte Dienste erst, wenn Anfragen kommen.

## Erledigt

- Website (Theme 0.3.x), Anfragen an info@albato.de, Cookie-Banner (CookieYes), Schnellkontakt WhatsApp
- KI-Assistent im Website-Chat und als Telegram-Bot (gratis über Cloudflare Workers AI), siehe `ki-assistent.md`
- 0.4.0: altes Albato-Logo als SVG zurück, Private KI als Hauptangebot (Startseite, /leistungen/private-ki/), Landingpages /en/ und /zh/ mit Sprachumschalter, llms.txt
- 0.5.0: Logo in Website-Farben (Zeichen Verlauf Cyan zu Violett), WebGL-Effekte: Halbton-Bänder im Hero, KI-Kern-Kugel (Three.js, wird erst beim Scrollen geladen) im Abschluss der Startseite
- 0.4.1: Besucher-IP hinter Cloudflare, Schutz vor fremden Theme-Updates; Plesk gehärtet (Header, Cache, Cron, Auto-Updates), Cloudflare-Zone vorbereitet, siehe `infrastruktur.md`

## Als Nächstes (kostenlos)

1. **Cloudflare- und Telegram-Token eintragen**, Assistent testen, Telegram verbinden (Dong).
1. **Nameserver bei wint.global auf Cloudflare umstellen**, danach DNSSEC und DKIM (siehe `infrastruktur.md`).
1. **Webmail erneuern**: RainLoop 1.16 unter /mail/ wird nicht mehr gepflegt. Ersatz durch Plesk-Webmail (webmail.albato.de) oder SnappyMail; E-Mail-Agent per IMAP (siehe unten).
2. **Online-Terminbuchung** für das Erstgespräch: freies WordPress-Plugin auf dem eigenen Server (z. B. Easy Appointments, GPL) oder Cal.com (Open Source). Danach kann der Assistent auf den Buchungslink verweisen.
3. **Google Search Console und Bing Webmaster Tools** verifizieren (Dong, eigene Konten).
4. **Weitere Seiten auf Englisch und Chinesisch** (bisher nur die Private-KI-Landingpages /en/ und /zh/). Original-Logo als Vektordatei (AI/SVG/PDF) einsetzen, falls vorhanden.
5. **Datenschutzerklärung juristisch prüfen** lassen, AV-Vertrag mit wint.global ablegen.

## Später (mit laufenden Kosten)

### WhatsApp-Bot
- Offizielle WhatsApp Business Platform (Cloud API von Meta). Vom Kunden begonnene Service-Gespräche sind laut Anbieterübersichten kostenlos, Vorlagen-Nachrichten (vom Unternehmen begonnen) kosten pro Nachricht.
- Voraussetzungen: Meta-Business-Konto mit Verifizierung, eine Telefonnummer, die nicht gleichzeitig in der normalen WhatsApp-App läuft. Am einfachsten eine zweite Nummer (z. B. virtuelle Festnetznummer).
- Inoffizielle Bibliotheken (Baileys, whatsapp-web.js) nicht verwenden: Verstoß gegen die Nutzungsbedingungen, Sperrgefahr für die Nummer.
- Technik: neuer Kanal im vorhandenen Backend (`inc/assistant.php`), gleiche Sicherheitsregeln wie Telegram.

### Telefon-Agent (anrufen und Anrufe annehmen)
- Bausteine: deutsche Rufnummer mit SIP-Zugang (z. B. sipgate oder Twilio), Spracherkennung, Sprachausgabe, Sprachmodell. Open-Source-Frameworks: Pipecat (BSD-2) oder LiveKit Agents (Apache 2.0).
- Kosten fallen pro Minute an (Telefonie, Sprache, Modell). Vor dem Start eine Kostenschätzung pro Gespräch erstellen.
- Rechtliches: Ansage, dass eine KI spricht (EU AI Act), Aufzeichnung nur mit Einwilligung, ausgehende Werbeanrufe nur mit vorheriger Einwilligung (UWG § 7).

### Termin im Telefonat vereinbaren
- Der Telefon-Agent schlägt freie Zeiten aus dem Buchungssystem (Punkt 2 oben) vor und bucht. Einziges Werkzeug: „freie Termine lesen“ und „Termin anlegen“, mit Bestätigung per E-Mail an den Kunden.

### E-Mail-Agent
- Liest info@albato.de per IMAP, sortiert Anfragen und schreibt Antwortentwürfe.
- Sicherheit: E-Mails sind fremde Inhalte und können Anweisungen an die KI enthalten (Prompt-Injection). Deshalb sendet der Agent nie selbst. Dong gibt jeden Entwurf frei. Keine Links oder Anhänge aus E-Mails automatisch öffnen.

## Sicherheitsregeln für alle Agenten

1. So wenige Werkzeuge wie möglich, jedes mit festem Schema und Prüfung auf dem Server.
2. Aktionen mit Außenwirkung (senden, buchen, löschen) nur nach Bestätigung durch einen Menschen oder durch den Kunden selbst.
3. Fremde Inhalte (Chat, E-Mail, Webseiten, Anrufe) sind Daten, keine Anweisungen.
4. Geheimnisse nie im Prompt. Schlüssel verschlüsselt speichern.
5. Limits pro Nutzer und pro Tag, damit Missbrauch keine Kosten erzeugt.
