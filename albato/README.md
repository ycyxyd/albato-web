# Albato Block-Theme

WordPress-Block-Theme für albato.de. Version 0.1.0, erster Stand nach dem Design-Entwurf vom 11.10.2026.

## Aufbau

| Pfad | Inhalt |
| --- | --- |
| `theme.json` | Farben, Schriften, Abstände, Button-Stile (Design-Tokens) |
| `style.css` | Theme-Kopf für WordPress |
| `functions.php` | Lädt CSS und JS, registriert die Pattern-Kategorie |
| `inc/schema.php` | JSON-LD für Google und KI-Suche (ProfessionalService und Person) |
| `inc/robots.php` | robots.txt-Regeln für KI-Such-Crawler |
| `templates/` | Seitenvorlagen: Startseite, Seite, Beitrag, Übersicht, 404 |
| `parts/` | Header und Footer |
| `patterns/` | Abschnitte der Startseite, im Editor einzeln einsetzbar |
| `assets/css/theme.css` | Komponenten-Styles |
| `assets/js/main.js` | Lenis, GSAP-Animationen, Partikel-Netz, Tabs |
| `assets/vendor/` | GSAP 3.13.0 und Lenis 1.3.4, lokal (keine CDN, DSGVO) |
| `assets/fonts/` | Sora, IBM Plex Sans, IBM Plex Mono als woff2, lokal |

## Regeln

- Jeder Text steht im HTML. JavaScript fügt nur Bewegung hinzu. Grund: KI-Crawler von OpenAI, Anthropic und Perplexity führen kein JavaScript aus.
- Keine externen Skripte oder Schriften. Alles liegt im Theme.
- `prefers-reduced-motion` schaltet alle Animationen ab.
- Unternehmensdaten nur in `inc/schema.php` pflegen, und nur Werte, die auch sichtbar auf der Seite stehen.

## Arbeitsablauf

1. Lokal entwickeln mit `wp-env` (Docker) oder LocalWP, Theme-Ordner als `wp-content/themes/albato`.
2. Änderungen in Git committen und nach GitHub pushen.
3. In Plesk die Git-Erweiterung mit dem Repository verbinden und auf `staging.albato.de` deployen.
4. Auf Staging prüfen: Lighthouse, Darstellung auf dem Handy, Tastaturbedienung.
5. Erst dann mit WP Toolkit "Daten kopieren" nach albato.de übernehmen.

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
