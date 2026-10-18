# albato.de

Website von **Albato SoftIT** (Dortmund): WordPress-Block-Theme ohne Page-Builder, serverseitig gerendert für Google und KI-Suche. Hauptangebot Private KI, Landingpages auf Deutsch (/leistungen/private-ki/), Englisch (/en/) und Chinesisch (/zh/); Texte in `albato/inc/private-ki.php`.

| Ordner | Inhalt |
| --- | --- |
| `albato/` | Das Theme (Details in `albato/README.md`) |
| `.github/workflows/ci.yml` | PHP- und JS-Prüfung, Versionsabgleich, Zip-Build als Artefakt; bei Tags `v*` als Release-Datei |
| `docs/ki-assistent.md` | KI-Assistent (Website-Chat und Telegram): Einrichtung, Kosten, Sicherheit |
| `docs/roadmap.md` | Nächste Schritte: Terminbuchung, WhatsApp-Bot, Telefon-Agent, E-Mail-Agent |

## Deployment

1. Version in `albato/style.css` und `albato/functions.php` erhöhen, committen, pushen.
2. Zip aus dem CI-Artefakt oder lokal: `zip -r albato-theme-X.Y.Z.zip albato -x "albato/.git*"`.
3. Zuerst `staging.albato.de`, dann `albato.de`: Design > Themes > Hochladen > "Installiertes durch Hochgeladenes ersetzen".
4. Vor größeren Änderungen ein Backup in Plesk (WP Toolkit > Sichern/Wiederherstellen).

## Einstellungen ohne Code

WordPress > Einstellungen > Albato: E-Mail für Anfragen, Telefon, USt-IdNr., SteuerAssist-Link, WhatsApp-Nummer, WeChat-QR-Code, KI-Assistent (Anbieter, Schlüssel, Website-Chat, Telegram-Bot).

## Rechtliches

Kundennamen erscheinen nur mit schriftlicher Freigabe (`albato_projects`-Filter, Feld `kunde`).
