# albato.de

Website von **Albato SoftIT** (Dortmund): WordPress-Block-Theme ohne Page-Builder, serverseitig gerendert für Google und KI-Suche. Hauptangebot Private KI, Landingpages auf Deutsch (/leistungen/private-ki/), Englisch (/en/) und Chinesisch (/zh/); Texte in `albato/inc/private-ki.php`.

| Ordner | Inhalt |
| --- | --- |
| `albato/` | Das Theme (Details in `albato/README.md`) |
| `.github/workflows/ci.yml` | PHP- und JS-Prüfung, Versionsabgleich, Zip-Build als Artefakt; bei Tags `v*` als Release-Datei |
| `docs/ki-assistent.md` | KI-Assistent (Website-Chat und Telegram): Einrichtung, Kosten, Sicherheit |
| `docs/roadmap.md` | Nächste Schritte: Terminbuchung, WhatsApp-Bot, Telefon-Agent, E-Mail-Agent |
| `fx/orb.js` | Quelle des KI-Kerns (Three.js) im Abschluss der Startseite; `npm run build:fx` erzeugt `albato/assets/js/fx-orb.min.js` |
| `docs/infrastruktur.md` | Cloudflare-DNS, Plesk-Einstellungen, Deployment über Plesk Git |

## Deployment

1. Version in `albato/style.css` und `albato/functions.php` erhöhen, committen, pushen.
2. Staging: Zip aus dem CI-Artefakt oder lokal (`zip -r albato-theme-X.Y.Z.zip albato -x "albato/.git*"`), Design > Themes > Hochladen > "Installiertes durch Hochgeladenes ersetzen".
3. Live: Plesk > albato.de > Git > `albato-web.git` > "Jetzt Pull ausführen", dann "Jetzt bereitstellen" (Details in `docs/infrastruktur.md`).
4. Vor größeren Änderungen ein Backup in Plesk (WP Toolkit > Sichern/Wiederherstellen).

## Einstellungen ohne Code

WordPress > Einstellungen > Albato: E-Mail für Anfragen, Telefon, USt-IdNr., SteuerAssist-Link, WhatsApp-Nummer, WeChat-QR-Code, KI-Assistent (Anbieter, Schlüssel, Website-Chat, Telegram-Bot).

## Rechtliches

Kundennamen erscheinen nur mit schriftlicher Freigabe (`albato_projects`-Filter, Feld `kunde`).
