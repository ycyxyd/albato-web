<?php
/**
 * Site content as data: services, page meta, industries, cases.
 * Texts follow the copy document "albato.de Website-Texte (DE)".
 *
 * @package Albato
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Line icons (24px grid, stroke = currentColor).
 *
 * @param string $name Icon key.
 * @param int    $size Pixel size.
 * @return string SVG markup.
 */
function albato_icon( $name, $size = 28 ) {
	$paths = array(
		'agent'      => '<rect x="3.5" y="6" width="17" height="12" rx="4"/><circle cx="9.5" cy="12" r="1.3" fill="currentColor" stroke="none"/><circle cx="14.5" cy="12" r="1.3" fill="currentColor" stroke="none"/><path d="M12 6V3M10 21h4"/>',
		'workflow'   => '<circle cx="5.5" cy="6" r="2.3"/><circle cx="18.5" cy="6" r="2.3"/><circle cx="12" cy="18" r="2.3"/><path d="M7.8 6h8.4M6.6 8.1l4.2 7.7M17.4 8.1l-4.2 7.7"/>',
		'avatar'     => '<circle cx="11" cy="8.5" r="3.6"/><path d="M4 20.5c1.2-3.8 3.9-5.8 7-5.8s5.8 2 7 5.8"/><path d="M18 5.2a4.6 4.6 0 0 1 0 6.6M20.4 3a7.8 7.8 0 0 1 0 11"/>',
		'content'    => '<rect x="3" y="4" width="18" height="13" rx="3"/><path d="M10.2 8.3v4.9l4.3-2.45z" fill="currentColor" stroke="none"/><path d="M7.5 20.5h9"/>',
		'visibility' => '<circle cx="10.5" cy="10.5" r="6.2"/><path d="M15.2 15.2l5.3 5.3"/><path d="M10.5 7.4v6.2M7.4 10.5h6.2"/>',
		'software'   => '<path d="M8 7l-5 5 5 5M16 7l5 5-5 5M13.6 4.5l-3.2 15"/>',
		'cloud'      => '<path d="M7.2 18.5h10.2a4.1 4.1 0 0 0 .7-8.15 6.1 6.1 0 0 0-11.6-1.2 4.7 4.7 0 0 0 .7 9.35z"/><path d="M9.5 14.5h5"/>',
		'insurance'  => '<path d="M12 3l7.5 3v5.6c0 4.4-3.1 8.2-7.5 9.4-4.4-1.2-7.5-5-7.5-9.4V6z"/><path d="M9 12l2.2 2.2L15.5 10"/>',
		'bank'       => '<path d="M3.5 9.5L12 4l8.5 5.5M5 20.5h14M6.5 10.5v7M10 10.5v7M14 10.5v7M17.5 10.5v7"/>',
		'authority'  => '<path d="M4 20.5h16M5.5 17.5h13M7 17.5v-6M12 17.5v-6M17 17.5v-6M4.5 11.5h15L12 5z"/>',
		'health'     => '<path d="M12 20s-7.5-4.4-7.5-10A4.2 4.2 0 0 1 12 7.6 4.2 4.2 0 0 1 19.5 10c0 5.6-7.5 10-7.5 10z"/><path d="M7.5 12.5h2.6l1.2-2.2 1.8 4 1.1-1.8h2.3"/>',
		'retail'     => '<path d="M5 8h14l-1.1 12.5H6.1z"/><path d="M9 10.5V7a3 3 0 0 1 6 0v3.5"/>',
		'ecommerce'  => '<path d="M3 4.5h2.5l2.2 10.5h10.6l2.2-7.5H6.7"/><circle cx="9.5" cy="19" r="1.4"/><circle cx="16.5" cy="19" r="1.4"/>',
		'energy'     => '<path d="M13.5 3L5.5 13.5h6L10.5 21l8-10.5h-6z"/>',
		'logistics'  => '<path d="M3 6.5h11v10H3zM14 10h4l3 3.4v3.1h-7"/><circle cx="7" cy="18" r="1.8"/><circle cx="17.5" cy="18" r="1.8"/>',
		'mail'       => '<rect x="3" y="5" width="18" height="14" rx="3"/><path d="M4 7l8 6 8-6"/>',
		'phone'      => '<path d="M6.5 3.5h3l1.5 4-2 1.3a10.5 10.5 0 0 0 6.2 6.2l1.3-2 4 1.5v3a2 2 0 0 1-2.2 2A16.5 16.5 0 0 1 4.5 5.7a2 2 0 0 1 2-2.2z"/>',
		'pin'        => '<path d="M12 21s-6.5-5.6-6.5-11a6.5 6.5 0 0 1 13 0c0 5.4-6.5 11-6.5 11z"/><circle cx="12" cy="10" r="2.3"/>',
		'arrow'      => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'server'     => '<rect x="4" y="3.5" width="16" height="7" rx="2"/><rect x="4" y="13.5" width="16" height="7" rx="2"/><path d="M7.5 7h.01M7.5 17h.01M11 7h5.5M11 17h5.5"/>',
		'shield'     => '<path d="M12 3l7.5 3v5.6c0 4.4-3.1 8.2-7.5 9.4-4.4-1.2-7.5-5-7.5-9.4V6z"/><rect x="9" y="11" width="6" height="4.5" rx="1"/><path d="M10.2 11V9.6a1.8 1.8 0 0 1 3.6 0V11"/>',
		'sliders'    => '<path d="M5 4v16M12 4v16M19 4v16"/><circle cx="5" cy="9" r="2" fill="currentColor"/><circle cx="12" cy="15" r="2" fill="currentColor"/><circle cx="19" cy="7" r="2" fill="currentColor"/>',
		'pulse'      => '<path d="M3 12h4l2.5-6 4 12 2.5-6H21"/>',
		'bolt'       => '<path d="M13.5 3L5.5 13.5h6L10.5 21l8-10.5h-6z"/>',
		'wrench'     => '<path d="M14.7 6.3a4 4 0 0 0-5.3 5.3L4 17l3 3 5.4-5.4a4 4 0 0 0 5.3-5.3l-2.6 2.6-2.4-.6-.6-2.4z"/>',
		'scale'      => '<path d="M12 4v16M7 20.5h10M5 7.5h14M5 7.5l-2.5 6a2.8 2.8 0 0 0 5 0zM19 7.5l-2.5 6a2.8 2.8 0 0 0 5 0z"/>',
		'building'   => '<path d="M4.5 20.5V5.5l7-2v17M11.5 8.5l8 2.5v9.5M3 20.5h18M7.5 8h1M7.5 11.5h1M7.5 15h1M15 13h1M15 16.5h1"/>',
		'people'     => '<circle cx="9" cy="8.5" r="3.2"/><path d="M3 19.5c.9-3.3 3.2-5 6-5s5.1 1.7 6 5"/><circle cx="17" cy="9.5" r="2.5"/><path d="M15.8 14.6c2.3.2 4 1.8 4.7 4.4"/>',
		'doc'        => '<path d="M6.5 3.5h7l4 4v13h-11z"/><path d="M13.5 3.5v4h4M9 12h6M9 15.5h6"/>',
		'receipt'    => '<path d="M6 3.5h12v17l-2-1.3-2 1.3-2-1.3-2 1.3-2-1.3-2 1.3z"/><path d="M9 8h6M9 11.5h6M9 15h3.5"/>',
		'check'      => '<path d="M5 12.5l4.2 4.2L19 7"/>',
		'office'     => '<rect x="3.5" y="4" width="17" height="12" rx="2"/><path d="M8.5 20h7M12 16v4"/><path d="M8 9.5l2.5 2.5L16 7.5"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return sprintf(
		'<svg class="al-icon" width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">%2$s</svg>',
		(int) $size,
		$paths[ $name ]
	);
}

/**
 * The seven services. Order = order on the site.
 *
 * @return array<string, array>
 */
function albato_services() {
	$s = array(
		'private-ki'               => array(
			'icon'     => 'shield',
			'title'    => 'Private KI',
			'short'    => 'Ihre eigene KI auf einem Server in Deutschland, in der Cloud oder lokal.',
			'h1'       => 'Ihre eigene KI. Auf Ihrem Server in Deutschland.',
			'intro'    => 'Wir richten eine KI ein, die nur Ihnen gehört, und betreiben sie auf einem eigenen Server in Deutschland, in der Cloud oder bei Ihnen vor Ort.',
			'lists'    => array(),
			'notes'    => array(),
			'ref'      => 'Die KI-Plattform SteuerAssist läuft mit selbst betriebenen Modellen auf eigener Infrastruktur.',
			'tech'     => array( 'Llama', 'Mistral', 'Qwen', 'DeepSeek', 'Ollama', 'vLLM', 'Open WebUI', 'RAG', 'Docker' ),
			'faq'      => array(),
			'cta'      => 'Bereit für Ihre eigene KI?',
			'seo'      => array( 'Private KI auf eigenem Server in Deutschland', 'Ihre eigene KI für kleine Unternehmen, Mittelstand und Einrichtungen. Maßgeschneidert, auf einem Server in Deutschland, in der Cloud oder lokal. Daten bleiben bei Ihnen.' ),
		),
		'ki-agenten-chatbots'      => array(
			'icon'     => 'agent',
			'title'    => 'KI-Agenten & Chatbots',
			'short'    => 'Digitale Mitarbeitende, die Anfragen, E-Mails und Recherchen erledigen.',
			'h1'       => 'KI-Agenten und Chatbots, die echte Arbeit übernehmen',
			'intro'    => 'Wiederkehrende Anfragen, E-Mails und Recherchen binden täglich Stunden. Wir entwickeln KI-Agenten, die solche Aufgaben selbstständig erledigen und Ihr Team nur bei Ausnahmen einbinden.',
			'lists'    => array(
				array(
					'title' => 'Typische Einsätze',
					'items' => array(
						'Kundenservice-Chatbot, der rund um die Uhr aus Ihren eigenen Unterlagen antwortet',
						'Interner Wissensassistent für Handbücher, Verträge und Richtlinien',
						'E-Mail-Agent, der Anfragen sortiert und Antworten vorbereitet',
						'Angebots- und Antragsagent',
						'Voicebot für die Telefon-Hotline',
					),
				),
			),
			'notes'    => array(
				array( 'Datenschutz', 'Auf Wunsch laufen die Modelle lokal auf Ihrem Server oder in einer EU-Cloud. Ihre Daten bleiben in Ihrem Unternehmen.' ),
			),
			'ref'      => 'Unser Produkt SteuerAssist mit Chatbot und RAG-Wissenssystem.',
			'tech'     => array( 'LangGraph', 'Claude', 'GPT', 'Gemini', 'Ollama', 'Qdrant', 'MCP' ),
			'faq'      => array(
				array( 'Wie schnell steht ein erster Agent?', 'Für einen klar abgegrenzten Anwendungsfall entsteht der Prototyp in wenigen Wochen.' ),
				array( 'Was passiert, wenn der Agent etwas nicht weiß?', 'Dafür legen wir feste Regeln fest, ab wann er an einen Menschen übergibt.' ),
			),
			'cta'      => 'Welche Aufgabe soll Ihr erster Agent übernehmen?',
			'seo'      => array( 'KI-Agenten & Chatbots für Unternehmen', 'KI-Agenten und Chatbots, die Anfragen, E-Mails und Recherchen erledigen. Auf Wunsch DSGVO-konform auf eigenen Servern. Albato SoftIT aus Dortmund.' ),
		),
		'workflow-automatisierung' => array(
			'icon'     => 'workflow',
			'title'    => 'Workflow-Automatisierung',
			'short'    => 'Belege, Daten und Berichte laufen automatisch durch Ihre Systeme.',
			'h1'       => 'Büroprozesse automatisieren, Mitarbeitende entlasten',
			'intro'    => 'Belege abtippen, Daten zwischen Systemen kopieren, Berichte zusammenbauen. Solche Routinen automatisieren wir mit Workflows und KI. Ihr Team gewinnt Zeit für Kunden und Entscheidungen.',
			'lists'    => array(
				array(
					'title' => 'Typische Einsätze',
					'items' => array(
						'Rechnungen und Belege per OCR auslesen, prüfen und weitergeben',
						'E-Mails und Formulare automatisch ins CRM oder ERP übertragen',
						'Angebote, Rechnungen und Mahnungen aus Vorlagen erzeugen',
						'Wochenberichte automatisch erstellen und versenden',
						'Freigaben digital steuern',
					),
				),
			),
			'steps'    => array( 'Prozess aufnehmen', 'Potenzial bewerten', 'Workflow bauen', 'Mit echten Daten testen', 'Team schulen' ),
			'notes'    => array(),
			'ref'      => 'OCR und KI-gesteuertes Audit in unserem Produkt SteuerAssist.',
			'tech'     => array( 'n8n (selbst gehostet)', 'Dify', 'RPA', 'OpenCV', 'PaddleOCR' ),
			'faq'      => array(
				array( 'Müssen wir unsere Software wechseln?', 'Nein. Wir binden Ihre vorhandenen Systeme über Schnittstellen an.' ),
				array( 'Lohnt sich das für uns?', 'Das prüfen wir gemeinsam in einer Kurzberatung oder einer KI-Potenzialanalyse.' ),
			),
			'cta'      => 'Welcher Prozess kostet Sie die meiste Zeit?',
			'seo'      => array( 'Workflow-Automatisierung mit KI', 'Belege, E-Mails, Berichte und Freigaben automatisch verarbeiten. Workflow-Automatisierung mit n8n, OCR und KI für Ihr Büro.' ),
		),
		'ki-avatare'               => array(
			'icon'     => 'avatar',
			'title'    => 'Digitale Menschen & KI-Avatare',
			'short'    => 'Videos und Website-Begrüßung mit KI-Avatar, in jeder Sprache.',
			'h1'       => 'Digitale Menschen für Video, Website und Service',
			'intro'    => 'Ein KI-Avatar erklärt Produkte, schult Mitarbeitende oder begrüßt Besucher auf Ihrer Website. In mehreren Sprachen und ohne Drehtag.',
			'lists'    => array(
				array(
					'title' => 'Typische Einsätze',
					'items' => array(
						'Schulungs- und Onboarding-Videos',
						'Produkt- und Erklärvideos in mehreren Sprachen',
						'Begrüßungsavatar auf der Website',
						'Sprechender Avatar, der mit einem KI-Agenten Fragen beantwortet',
					),
				),
			),
			'notes'    => array(
				array( 'Rechtliches', 'KI-generierte Inhalte kennzeichnen wir nach EU AI Act. Echte Personen dienen nur mit ihrer Einwilligung als Vorlage.' ),
			),
			'ref'      => '',
			'tech'     => array( 'Sprachsynthese', 'Lippensynchronisation', 'Mehrsprachige Untertitel', 'KI-Agenten' ),
			'faq'      => array(
				array( 'Kann ich mich selbst als Avatar nutzen?', 'Ja. Aus einer kurzen Aufnahme entsteht Ihr digitaler Zwilling.' ),
			),
			'cta'      => 'Wofür würden Sie einen digitalen Menschen einsetzen?',
			'seo'      => array( 'Digitale Menschen & KI-Avatare', 'KI-Avatare für Schulungsvideos, Erklärvideos und die Website-Begrüßung, mehrsprachig und ohne Drehtag. Gekennzeichnet nach EU AI Act.' ),
		),
		'content-automation'       => array(
			'icon'     => 'content',
			'title'    => 'KI-Content & Social Media',
			'short'    => 'Von der Idee zum fertigen Post, automatisch produziert und geplant.',
			'h1'       => 'Content-Produktion auf Autopilot',
			'intro'    => 'Regelmäßig posten kostet Zeit. Wir bauen Workflows, die aus einer Idee Skript, Sprachaufnahme, Video, Untertitel und Posts erzeugen und zum passenden Zeitpunkt veröffentlichen. Die Freigabe bleibt bei Ihnen.',
			'lists'    => array(
				array(
					'title' => 'Typische Einsätze',
					'items' => array(
						'Kurzvideos für LinkedIn, Instagram, TikTok und YouTube Shorts',
						'Blogartikel und Newsletter aus einem Thema',
						'Mehrsprachige Versionen',
						'Redaktionsplan mit automatischer Veröffentlichung',
					),
				),
			),
			'notes'    => array(),
			'ref'      => '',
			'tech'     => array( 'ComfyUI', 'n8n', 'Postiz', 'Sprachsynthese' ),
			'faq'      => array(
				array( 'Klingt das nicht nach Massenware?', 'Wir stimmen Stil und Tonalität auf Ihre Marke ab und bauen eine Freigabestufe ein.' ),
			),
			'cta'      => 'Wie oft möchten Sie veröffentlichen?',
			'seo'      => array( 'KI-Content & Social-Media-Automatisierung', 'Aus einer Idee werden Skript, Video, Untertitel und Posts, automatisch produziert und geplant. Mit Freigabestufe für Ihre Marke.' ),
		),
		'ki-sichtbarkeit'          => array(
			'icon'     => 'visibility',
			'title'    => 'KI-Sichtbarkeit (GEO & SEO)',
			'short'    => 'Gefunden werden in Google, ChatGPT und Perplexity.',
			'h1'       => 'Sichtbar in Google, ChatGPT und Perplexity',
			'intro'    => 'Immer mehr Menschen stellen ihre Fragen direkt einer KI. Ob Ihr Unternehmen in der Antwort vorkommt, hängt von Technik, Struktur und Inhalten Ihrer Website ab. Wir machen sie fit für klassische Suche und KI-Suche.',
			'lists'    => array(
				array(
					'title' => 'Leistungen',
					'items' => array(
						'KI-Sichtbarkeits-Check: Crawler-Zugriff, Rendering, strukturierte Daten, Inhalte',
						'Technische Umsetzung: serverseitiges Rendering, Schema.org, robots.txt für KI-Crawler, IndexNow',
						'Inhalte entlang echter Kundenfragen strukturieren',
						'Monitoring der Zitierungen in Google und Copilot',
					),
				),
			),
			'notes'    => array(
				array( 'Warum Technik zählt', 'Viele KI-Crawler führen kein JavaScript aus. Inhalte, die erst im Browser entstehen, sehen sie nicht.' ),
			),
			'ref'      => 'Diese Website: serverseitig gerendert, mit strukturierten Daten und Freigabe für KI-Suchcrawler.',
			'tech'     => array( 'Schema.org', 'IndexNow', 'Google Search Console', 'Bing Webmaster Tools', 'robots.txt' ),
			'faq'      => array(
				array( 'Ist GEO etwas anderes als SEO?', 'GEO baut auf SEO auf und ergänzt es um alles, was KI-Systeme zum Zitieren brauchen.' ),
				array( 'Garantieren Sie einen Platz in den AI Overviews?', 'Nein, das kann niemand seriös. Wir schaffen die Voraussetzungen und messen die Wirkung.' ),
			),
			'cta'      => 'Wie sichtbar ist Ihre Website für KI? Fordern Sie den Check an.',
			'seo'      => array( 'KI-Sichtbarkeit: GEO & SEO für Google AI Overviews und ChatGPT', 'Damit KI-Suchsysteme Ihr Unternehmen finden und zitieren: Crawler-Zugriff, serverseitiges Rendering, Schema.org und Inhalte entlang echter Kundenfragen.' ),
		),
		'softwareentwicklung'      => array(
			'icon'     => 'software',
			'title'    => 'Software & Plattformen',
			'short'    => 'Portale und Fachanwendungen von der Anforderung bis zum Betrieb.',
			'h1'       => 'Softwareplattformen von der Idee bis zum Betrieb',
			'intro'    => 'Kundenportale, Fachanwendungen, mobile Apps. Wir übernehmen Konzept, Architektur, Entwicklung und Betrieb, als einzelner Experte oder mit Team.',
			'lists'    => array(
				array(
					'title' => 'Erfahrung',
					'items' => array(
						'Kundenportal eines großen Versicherers mit Micro-Frontends und AWS',
						'Online-Antragsportal einer Bundesbehörde',
						'Gesundheitsportal für eine Krankenkassen-IT',
						'Omnichannel-Shops im Handel',
					),
				),
				array(
					'title' => 'Modernisierung',
					'items' => array(
						'Java EE auf Jakarta EE',
						'Cobol-Migration',
						'Monolith zu Microservices',
					),
				),
			),
			'notes'    => array(
				array( 'Qualität', 'Testgetriebene Entwicklung, Testabdeckung bis 90 %, Sicherheit nach OWASP, Erfahrung mit BSI-TR und DORA.' ),
			),
			'ref'      => '',
			'tech'     => array( 'Angular', 'React', 'Next.js', 'Spring Boot', 'Node.js', 'FastAPI', 'Kotlin', 'Flutter' ),
			'faq'      => array(
				array( 'Übernehmen Sie auch bestehende Projekte?', 'Ja, inklusive Code-Review, Stabilisierung und Weiterentwicklung.' ),
			),
			'cta'      => 'Erzählen Sie uns von Ihrem Vorhaben.',
			'seo'      => array( 'Software- & Plattformentwicklung', 'Kundenportale, Fachanwendungen und mobile Apps von Konzept bis Betrieb. Erfahrung aus Projekten für Versicherer, Behörden und Handel.' ),
		),
		'cloud-devops'             => array(
			'icon'     => 'cloud',
			'title'    => 'Cloud & DevOps',
			'short'    => 'AWS, Azure, Google Cloud oder Ihre eigenen Server, sicher aufgebaut und betrieben.',
			'h1'       => 'Cloud-Infrastruktur, DevOps und Betrieb',
			'intro'    => 'Wir planen, migrieren und betreiben Ihre Systeme auf AWS, Azure, Google Cloud oder Ihrer eigenen Infrastruktur. Die passende Grundlage für Ihre Anwendungen und Ihre eigene KI.',
			'lists'    => array(
				array(
					'title' => 'Leistungen',
					'items' => array(
						'Cloud-Architektur und Migration',
						'Infrastructure as Code mit Terraform und AWS CDK',
						'CI/CD-Pipelines',
						'Kubernetes und Container',
						'Monitoring mit Prometheus und Grafana',
						'GPU-Server für KI-Modelle',
						'LLMOps',
					),
				),
			),
			'notes'    => array(),
			'ref'      => 'AWS-Architektur für ein Versicherungsportal und die selbst betriebene KI-Infrastruktur von SteuerAssist.',
			'tech'     => array( 'AWS', 'Azure', 'Google Cloud', 'Terraform', 'Kubernetes', 'Docker', 'Prometheus', 'Grafana' ),
			'faq'      => array(
				array( 'Welche Cloud passt zu uns?', 'Das hängt von Datenlage, bestehenden Verträgen und Compliance ab. Wir empfehlen herstellerneutral.' ),
				array( 'Kann unsere KI auch in der Cloud laufen?', 'Ja. Für Private KI nutzen wir dedizierte Server in deutschen Rechenzentren oder Ihre eigene Hardware. Mehr dazu auf der Seite Private KI.' ),
			),
			'cta'      => 'Wo sollen Ihre Systeme laufen?',
			'seo'      => array( 'Cloud & DevOps', 'Cloud-Architektur, Migration und Betrieb auf AWS, Azure und Google Cloud. Infrastructure as Code, CI/CD, Kubernetes und Monitoring.' ),
		),
	);
	return apply_filters( 'albato_services', $s );
}

/**
 * SEO title and description per page slug. Service pages are added automatically.
 *
 * @return array<string, array{0:string,1:string}>
 */
function albato_page_meta() {
	$meta = array(
		'__front'       => array( 'Albato SoftIT | Private KI auf deutschen Servern, KI-Agenten und Software', 'Ihre eigene KI auf einem Server in Deutschland, in der Cloud oder lokal. Für kleine Unternehmen, Mittelstand und Einrichtungen. Dazu KI-Agenten, Automatisierung und Software aus Dortmund.' ),
		'en'            => array( 'Private AI on your own server in Germany | Albato SoftIT', 'Your own AI for small businesses, SMEs and organisations. Tailored to your processes, hosted on a dedicated server in Germany, in the cloud or on-premises.' ),
		'zh'            => array( '德国专属服务器上的私有 AI | Albato SoftIT', '为小企业、中小企业和机构量身定制自己的 AI，部署在德国的专属服务器上，云端或本地均可。数据留在德国，包含运行和维护。' ),
		'leistungen'    => array( 'Leistungen für KI, Automatisierung und Software | Albato SoftIT', 'KI-Agenten, Workflow-Automatisierung, KI-Avatare, Content-Automation, KI-Sichtbarkeit, Softwareentwicklung und Cloud. Alle Leistungen von Albato SoftIT.' ),
		'zusammenarbeit' => array( 'Zusammenarbeit: Kurzberatung bis Team-Projekt | Albato SoftIT', 'Kurzberatung, KI-Potenzialanalyse, Festpreisprojekt, Experte im Team, Team-Projekt oder KI-Betrieb. Enterprise-Qualität zu fairen Konditionen, remote im DACH-Raum.' ),
		'projekte'      => array( 'Projekte und Referenzen | Albato SoftIT', 'Ausgewählte Projekte für Versicherer, Behörden, Gesundheitswesen und Handel sowie unser eigenes KI-Produkt SteuerAssist.' ),
		'ueber-uns'     => array( 'Über Albato SoftIT | Dong Yang, Diplom-Informatiker', 'Albato SoftIT ist das IT-Unternehmen von Dong Yang, Diplom-Informatiker der TU Dortmund. Seit 2007 Softwareentwicklung, mehr als 20 Projekte bis zum Go-live.' ),
		'kontakt'       => array( 'Kontakt | Albato SoftIT', 'Projekt anfragen, kostenlos und unverbindlich. Per E-Mail an info@albato.de oder über das Anfrageformular. Remote für Kunden im DACH-Raum.' ),
		'impressum'     => array( 'Impressum | Albato SoftIT', 'Impressum von Albato SoftIT, Inhaber Dong Yang, Dortmund.' ),
		'datenschutz'   => array( 'Datenschutzerklärung | Albato SoftIT', 'Datenschutzerklärung von Albato SoftIT: welche Daten wir beim Besuch der Website und bei Anfragen verarbeiten.' ),
	);
	foreach ( albato_services() as $slug => $svc ) {
		$meta[ $slug ] = array( $svc['seo'][0] . ' | Albato SoftIT', $svc['seo'][1] );
	}
	return apply_filters( 'albato_page_meta', $meta );
}

/**
 * Industries for the reference wall. A 'logo' URL can be added per entry once a client agreed.
 *
 * @return array
 */
function albato_industries() {
	return apply_filters(
		'albato_industries',
		array(
			array( 'insurance', 'Versicherungen' ),
			array( 'bank', 'Banken' ),
			array( 'authority', 'Bundesbehörden' ),
			array( 'health', 'Gesundheitswesen' ),
			array( 'retail', 'Handel' ),
			array( 'ecommerce', 'E-Commerce' ),
			array( 'energy', 'Energie' ),
			array( 'logistics', 'Logistik' ),
		)
	);
}

/**
 * Anonymised project cases (from the CV). Client names only after written approval.
 *
 * @return array
 */
function albato_cases() {
	return apply_filters(
		'albato_cases',
		array(
			array(
				'branche' => 'Versicherung',
				'jahr'    => '2025',
				'title'   => 'Kundenportal eines großen Versicherers',
				'text'    => 'Micro-Frontends für Kfz, Betriebshaftpflicht und Berufsunfähigkeit, eingebettet in das Portal eines Vertriebspartners. Spring-Boot-Services, AWS Lambda, S3 und CloudFront, automatisierte CI/CD-Pipelines und eine Google-Wallet-Schnittstelle.',
				'rolle'   => 'Solution Architect, Fullstack',
				'tags'    => array( 'Angular Elements', 'Spring Boot', 'AWS' ),
			),
			array(
				'branche' => 'Gastgewerbe & Handel',
				'jahr'    => '2024',
				'title'   => 'Cloudbasiertes Kassensystem mit KI',
				'text'    => 'KI-Architektur für ein Kassensystem mit mobilen Endgeräten. RAG-Chatbots, autonome Agenten zur Prozessautomatisierung, MLOps auf AWS SageMaker und eine eigene LLMOps-Plattform auf lokalen Servern für sensible Daten.',
				'rolle'   => 'Software-Architekt, Product Owner',
				'tags'    => array( 'RAG', 'KI-Agenten', 'MLOps' ),
			),
			array(
				'branche' => 'Bundesbehörde',
				'jahr'    => '2023',
				'title'   => 'Online-Antrag einer Bundesbehörde',
				'text'    => 'Federführende Entwicklung des Online-Antrags mit Angular und Spring Boot. Dazu die Migration einer Webanwendung von Java EE 8 auf Jakarta EE 10.',
				'rolle'   => 'Software-Architekt, Fullstack',
				'tags'    => array( 'Angular', 'Spring Boot', 'Jakarta EE' ),
			),
			array(
				'branche' => 'Gesundheitswesen',
				'jahr'    => '2021 bis 2022',
				'title'   => 'Präventionsportal einer Krankenkassen-IT',
				'text'    => 'Technische Konzeption und Machbarkeitsstudien im GKV-Umfeld, Microservice-Schnittstellen und Datenmigration. Entwicklung und Betrieb nach den Anforderungen an digitale Resilienz.',
				'rolle'   => 'Software-Architekt, Lead Developer',
				'tags'    => array( 'Microservices', 'DORA', 'ServiceNow' ),
			),
			array(
				'branche' => 'Handel',
				'jahr'    => '2019 bis 2020',
				'title'   => 'Omnichannel-Onlineshop einer Handelskette',
				'text'    => 'Technische Konzeption einer Omnichannel-Architektur auf Basis von SAP Commerce und Neuentwicklung des responsiven Frontends mit Angular. CI/CD-Pipelines auf GitLab.',
				'rolle'   => 'Berater, Frontend-Entwicklung',
				'tags'    => array( 'SAP Commerce', 'Angular', 'GitLab CI' ),
			),
		)
	);
}

/**
 * Collaboration models.
 *
 * @return array
 */
function albato_models() {
	return array(
		array( 'Kurzberatung', 'Eine schnelle Expertenmeinung zu Architektur, KI-Strategie oder einem konkreten Problem. Stundenweise, von einer Stunde bis zu wenigen Tagen.' ),
		array( 'KI-Potenzialanalyse', 'Ein Workshop zu Ihren Prozessen. Danach erhalten Sie einen Fahrplan mit priorisierten Anwendungsfällen und einer ersten Aufwandsschätzung.' ),
		array( 'Projekt zum Festpreis', 'Für klar definierte Vorhaben wie Prototyp, MVP oder Automatisierung. Werkvertrag mit festem Leistungsumfang und Abnahme.' ),
		array( 'Experte im Team', 'Erfahrene Unterstützung als Architekt oder Senior-Entwickler in Ihrem Team, als Freiberufler.' ),
		array( 'Team-Projekt', 'Für Vorhaben von der Idee bis zur Übergabe. Albato SoftIT steuert das Projekt und ergänzt es mit Partnern aus Deutschland und China.' ),
		array( 'KI-Betrieb', 'Nach dem Go-live kümmern wir uns um Hosting, Monitoring und Weiterentwicklung Ihrer Agenten und Automatisierungen. Monatlich, mit vereinbarten Reaktionszeiten.' ),
	);
}

/**
 * Process steps (shared by home and Zusammenarbeit).
 *
 * @return array
 */
function albato_steps() {
	return array(
		array( 'Anfrage', 'Kostenlos per E-Mail oder Anfrage-Assistent. Wir klären die Eckdaten, danach beraten wir Sie telefonisch.' ),
		array( 'Analyse', 'Prozesse und Daten verstehen, Anwendungsfall festlegen.' ),
		array( 'Proof of Concept', 'In wenigen Wochen ein funktionierender Prototyp.' ),
		array( 'Umsetzung', 'Kurze Iterationen mit regelmäßigen Demos.' ),
		array( 'Go-live & Betrieb', 'Einführung, Schulung, Monitoring, Weiterentwicklung.' ),
	);
}
