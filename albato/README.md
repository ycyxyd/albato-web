# Albato Block-Theme

WordPress-Block-Theme für albato.de. Version 0.2.0 vom 11.10.2026: alle Seiten, Kontaktformular, Anfrage-Assistent, SEO und strukturierte Daten.

## Aufbau

| Pfad | Inhalt |
| --- | --- |
| `theme.json` | Farben, Schriften, Abstände, Button-Stile (Design-Tokens) |
| `style.css` | Theme-Kopf für WordPress |
| `functions.php` | Lädt CSS und JS, registriert die Pattern-Kategorie |
| `inc/content.php` | Alle Texte als Daten: 7 Leistungen, Projekte, Branchen, Modelle, SEO-Titel und Beschreibungen, Icons |
| `inc/render.php` | Bausteine für die Seiten (Hero, Karten, FAQ, CTA, Formular) |
| `inc/schema.php` | Firmendaten und JSON-LD (ProfessionalService, Person, WebSite, WebPage, Service, FAQPage, BreadcrumbList) |
| `inc/seo.php` | Seitentitel, Meta-Beschreibung, Open Graph, Sitemap ohne Autoren |
| `inc/inquiry.php` | Anfragen: REST-Endpunkt, Fallback ohne JS, Speicherung als "Anfragen" im Backend, E-Mail an die Admin-Adresse |
| `inc/setup.php` | Legt beim Aktivieren alle Seiten an (und per `POST /wp-json/albato/v1/setup` erneut) |
| `inc/robots.php` | robots.txt-Regeln für KI-Such-Crawler |
| `templates/` | Startseite, je eine Vorlage pro Seite (`page-{slug}.html`), Beitrag, Übersicht, 404 |
| `parts/` | Header (Navigation fest im Theme) und Footer mit Anfrage-Button |
| `patterns/` | Abschnitte der Startseite und die Unterseiten (`page-*.php`) |
| `assets/css/theme.css` | Komponenten-Styles |
| `assets/js/main.js` | Lenis, GSAP-Animationen, Partikel-Netz, Tabs |
| `assets/vendor/` | GSAP 3.13.0 und Lenis 1.3.4, lokal (keine CDN, DSGVO) |
| `assets/fonts/` | Sora, IBM Plex Sans, IBM Plex Mono als woff2, lokal |

## Regeln

- Jeder Text steht im HTML. JavaScript fügt nur Bewegung hinzu. Grund: KI-Crawler von OpenAI, Anthropic und Perplexity führen kein JavaScript aus.
- Keine externen Skripte oder Schriften. Alles liegt im Theme.
- `prefers-reduced-motion` schaltet alle Animationen ab.
- Unternehmensdaten nur in `inc/schema.php` pflegen, und nur Werte, die auch sichtbar auf der Seite stehen.
- Telefonnummer, USt-IdNr. und SteuerAssist-URL in `albato_business_data()` eintragen: sie erscheinen dann automatisch in Impressum, Kontakt und Schema.
- Texte ändern: `inc/content.php` (Leistungen, Projekte) oder das jeweilige Pattern in `patterns/page-*.php`.

## Arbeitsablauf

1. Lokal entwickeln (WordPress Playground, wp-env oder LocalWP), Theme-Ordner als `wp-content/themes/albato`.
2. Änderungen in Git committen und nach GitHub pushen, Version in `style.css` und `functions.php` erhöhen.
3. Zip bauen: `zip -r albato-theme-X.Y.Z.zip albato -x "albato/.git*"`.
4. Auf `staging.albato.de` unter Design > Themes > Hochladen installieren ("Ersetzen" bestätigen) und prüfen.
5. Vor dem Live-Gang ein Backup mit WP Toolkit, dann dasselbe Zip auf albato.de hochladen.

## Lokal starten (wp-env)

```bash
npm install -g @wordpress/env
wp-env start
```

`.wp-env.json` im übergeordneten Ordner bindet dieses Theme ein. WordPress läuft dann unter http://localhost:8888.

## Nächste Schritte

- Unterseiten-Patterns: Leistungsseite, Zusammenarbeit, Über uns, Kontakt
- KI-Assistent als Block mit eigenem REST-Endpunkt
- Polylang für die englische Fassung
- Logo final, Favicon
