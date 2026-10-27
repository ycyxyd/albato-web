# Infrastruktur albato.de

Stand: 27.10.2026.

## Überblick

| Teil | Anbieter | Hinweis |
| --- | --- | --- |
| Domain (Registrar) | wint.global | Nameserver-Wechsel nur dort |
| DNS | Cloudflare, Free-Plan, Zone aktiv seit 27.10.2026 (Nameserver bowen/nena.ns.cloudflare.com) | vorher: ns1/ns2.org-ns.com |
| Webserver, Mail, Datenbank | Plesk bei wint.global, IP 62.108.32.124 | nginx vor Apache, PHP 8.3 |
| Code | GitHub `ycyxyd/albato-web` (privat) | Theme im Ordner `albato/` |

## DNS-Einträge in Cloudflare

Gleiche Ziele wie bisher bei wint.global. Mail, FTP und alle übrigen Subdomains laufen nie über den Cloudflare-Proxy.

| Typ | Name | Inhalt | Proxy |
| --- | --- | --- | --- |
| A | albato.de | 62.108.32.124 | aus (erst nach Test auf staging einschalten) |
| A | www | 62.108.32.124 | aus |
| A | staging | 62.108.32.124 | an (Testseite für den Proxy) |
| A | * | 62.108.32.124 | aus (erp, eshop, intern, dy ...) |
| A | mail, webmail, autodiscover, ftp | 62.108.32.124 | aus |
| MX | albato.de | mail.albato.de (10) | |
| TXT | albato.de | `v=spf1 ip4:62.108.32.124 mx include:spf-a.org-dns.com ~all` | |
| TXT | _dmarc | `v=DMARC1; p=none;` | |

Zonen-Einstellungen: SSL/TLS „Full (strict)“, Always Use HTTPS, mindestens TLS 1.2, TLS 1.3, HTTP/3, Brotli, 0-RTT aus, Browser-Cache „Respect Existing Headers“.

### Nameserver-Wechsel bei der DENIC

- 18.10.2026: Wechsel im Kundenbereich von wint.global gespeichert. Die DENIC hat ihn abgelehnt (Fehler 6045, „DNS-01-IPv4 No SOA record(s) on server found“).
- Ursache: Die Zone stand in Cloudflare noch auf „Initializing (Finish setup)“, es war kein Plan gewählt. In diesem Status antworten die Cloudflare-Nameserver nicht für albato.de. Die DENIC prüft vor jedem Wechsel, ob die neuen Nameserver antworten (NAST, nast.denic.de).
- 27.10.2026: Free-Plan gewählt, Einrichtung abgeschlossen, NAST erfolgreich. wint.global hat den Wechsel erneut ausgelöst, DENIC übernommen um 10:58 Uhr. Zone in Cloudflare aktiv.
- Zonen, die nicht innerhalb von 28 Tagen aktiv werden, löscht Cloudflare automatisch.

### DNSSEC

- 27.10.2026 in Cloudflare eingeschaltet. NAST mit DNSKEY erfolgreich. Status „Pending“, bis wint.global den Schlüssel bei der DENIC einträgt.
- KSK: Flags 257, Protokoll 3, Algorithmus 13 (ECDSA P-256 SHA-256), Key Tag 2371.
- Public Key: `mdsswUyr3DPW132mOi8V9xESWE8jTo0dxCjjnopKl+GqJxpVXckHAeF+KkxLbxILfDLUT0rAK9iUzy1L53eKGQ==`
- DS: `albato.de. 3600 IN DS 2371 13 2 21C822FF8F3A6AFC7EDD1A108C35935539038F5631564ACBBC78D95CC8ED3790`
- Den Eintrag bei der DENIC setzt wint.global auf Anfrage. Er wird bei jeder Nameserver-Änderung entfernt und muss danach neu eingerichtet werden. Vor einem späteren Nameserver-Wechsel DNSSEC in Cloudflare erst ausschalten.

### Nach dem Nameserver-Wechsel

1. Erledigt 27.10.2026: DNS über Google und Cloudflare geprüft (A, MX, SPF, DMARC), Website 200, staging läuft über den Proxy (Server „cloudflare“, 200). Mail senden und empfangen noch testen.
2. Erledigt 27.10.2026: DNSSEC eingeschaltet, Schlüssel per Ticket an wint.global (siehe oben).
3. DKIM in Plesk einschalten (E-Mail > Einstellungen) und den angezeigten TXT-Eintrag `default._domainkey` in Cloudflare anlegen.
4. Proxy für albato.de und www erst einschalten, wenn staging hinter dem Proxy stabil läuft. Das Theme liest ab 0.4.1 die Besucher-IP aus `CF-Connecting-IP`, aber nur wenn die Anfrage aus einem Cloudflare-Netz kommt (`albato/inc/net.php`).
5. Risiko beim Proxy: fail2ban auf dem Plesk-Server sieht nur Cloudflare-Adressen. Vorher bei wint.global fragen, ob die Cloudflare-Netze auf der Whitelist stehen oder nginx `real_ip` für Cloudflare gesetzt ist.

## Plesk-Einstellungen (albato.de)

- WP Toolkit: alle Sicherheitsmaßnahmen angewendet, `wp-cron.php` durch Plesk-Aufgabe ersetzt, automatische Sicherheitsupdates für WordPress, Plugins und Themes.
- Apache & nginx: nginx-Cache 10 Minuten für anonyme Besucher, ausgenommen `/wp-admin`, `/wp-login.php`, `/wp-json`, `/wp-cron.php`, `/xmlrpc.php`. Ablauf-Header 30 Tage für statische Dateien.
- Zusätzliche Header: `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy` (Kamera, Mikrofon, Standort, Zahlung, USB aus), `Content-Security-Policy: frame-ancestors 'self'`. HSTS kommt aus der Plesk-SSL-Einstellung.
- SSL: Let's-Encrypt-Zertifikat für albato.de, www, webmail und mail.albato.de, auch für IMAP, POP und SMTP zugewiesen (neu ausgestellt am 18.10.2026).
- Alte Shop-Software Zen Cart (2020) aus `httpdocs/zencart` nach `private/zencart` verschoben (nicht mehr öffentlich, kann gelöscht werden).
- Backups: WP Toolkit legt Sicherungen in `~/wordpress-backups/` ab. Die geplanten Plesk-Backups des Hosters enthalten nur die Konfiguration, nicht Dateien und Datenbank.

## Deployment über Plesk Git

1. Änderungen committen und nach GitHub pushen. CI prüft PHP und JavaScript.
2. Plesk > albato.de > Git > `albato-web.git` > „Jetzt Pull ausführen“ und „Jetzt bereitstellen“.
3. Plesk legt den Stand in `/private/albato-web` ab (nicht öffentlich) und kopiert danach `albato/` nach `httpdocs/wp-content/themes/albato/`.
4. Vor größeren Änderungen zuerst staging (Theme-Zip hochladen) und ein Backup im WP Toolkit.

Das Theme hat `Update URI: false`, damit WordPress es nie durch ein gleichnamiges Theme aus dem offiziellen Verzeichnis ersetzt.
