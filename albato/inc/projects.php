<?php
/**
 * Full project history for the Projekte page (accordion), taken from the CV.
 * Client names stay anonymous until the client agreed in writing. To show a name,
 * set 'kunde' for that entry (via the albato_projects filter).
 *
 * Group keys: ki (KI & eigene Produkte), finanz (Versicherungen & Banken),
 * oeffentlich (Behörden & Gesundheit), handel (Handel & E-Commerce), industrie (Energie & Industrie).
 *
 * @package Albato
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Filter groups shown above the accordion.
 */
function albato_project_groups() {
	return array(
		'ki'          => 'KI & eigene Produkte',
		'finanz'      => 'Versicherungen & Banken',
		'oeffentlich' => 'Behörden & Gesundheit',
		'handel'      => 'Handel & E-Commerce',
		'industrie'   => 'Energie & Industrie',
	);
}

/**
 * All projects, newest first.
 */
function albato_projects() {
	$p = array(
		array(
			'zeit'    => 'seit 2026',
			'gruppe'  => array( 'finanz', 'ki' ),
			'branche' => 'Versicherung',
			'title'   => 'Versicherungsanwendungen eines großen Versicherungskonzerns',
			'kurz'    => 'Modernisierung und Weiterentwicklung mehrerer Fachanwendungen mit KI-gestützter Entwicklung.',
			'rolle'   => 'Senior Fullstack Developer und AI Consultant',
			'team'    => '15',
			'punkte'  => array(
				'Wartung, Weiterentwicklung und Modernisierung einer zentralen Anwendung',
				'Analyse und Behebung von Fehlern und Performance-Problemen, Refactoring der Code-Basis',
				'Verantwortung für die CI/CD-Pipeline, Ausbau der automatisierten Tests',
				'AI-Driven Development mit Claude Code und Copilot, strukturiertes LLM-Logging',
			),
			'tech'    => array( 'Angular', 'TypeScript', 'Java', 'Prisma', 'Docker', 'Redis', 'Vitest', 'Playwright', 'Prometheus', 'Grafana', 'Claude Code' ),
		),
		array(
			'zeit'    => '2025 bis 2026',
			'gruppe'  => array( 'ki' ),
			'branche' => 'Steuerberatung · eigenes Produkt',
			'title'   => 'SteuerAssist: KI-Plattform für deutsche Steuerprozesse',
			'kurz'    => 'Eigene AI-first-Plattform für Steuerunterlagen, als Web-App und mobile App.',
			'rolle'   => 'Gründer, Lead Fullstack und AI Engineer',
			'team'    => '3',
			'punkte'  => array(
				'Modulare Architektur mit Next.js, Node.js-API-Gateway und FastAPI für die LLM-Inferenz',
				'Multi-Agent-System mit RAG über Vektor- und Graphdatenbanken (Qdrant, pgvector, Neo4j)',
				'OCR-Pipeline mit Qualitätsprüfung (OpenCV, PaddleOCR) und KI-gesteuertem Audit',
				'Lokaler LLM-Betrieb mit Ollama auf eigenem Server, hybride Nutzung von GPT, Claude und Gemini',
				'Native iOS- und Android-App, 16 Sprachen, testgetriebene Entwicklung mit Prompt-Regressionstests',
			),
			'tech'    => array( 'Next.js', 'React', 'Node.js', 'FastAPI', 'LangGraph', 'Qdrant', 'Neo4j', 'Ollama', 'PostgreSQL', 'BullMQ', 'Docker', 'Capacitor' ),
		),
		array(
			'zeit'    => '2025',
			'gruppe'  => array( 'finanz' ),
			'branche' => 'Versicherung',
			'title'   => 'Kundenportal eines großen Versicherers für einen Vertriebspartner',
			'kurz'    => 'Micro-Frontends, Spring-Boot-Services und Serverless auf AWS für ein hochverfügbares Kundenportal.',
			'rolle'   => 'Solution Architect, Fullstack und AWS Developer',
			'team'    => '11 bis 13',
			'punkte'  => array(
				'Micro-Frontends mit Angular Elements für Kfz, Betriebshaftpflicht und Berufsunfähigkeit',
				'Anbindung von Spring-Boot-Microservices an die On-Premise-Cloud des Versicherers',
				'AWS Lambda (auch in Rust), S3, CloudFront, Kafka auf Amazon MSK, Infrastruktur mit Terraform',
				'Google-Wallet-Schnittstelle, sicherer Kunden-Login mit OAuth2 und Keycloak, Prozesse mit Camunda',
				'Testabdeckung von 90 % mit Unit-, Integrations- und E2E-Tests, KI-gestützte Code-Reviews',
			),
			'tech'    => array( 'Angular', 'Spring Boot', 'Java 21', 'AWS Lambda', 'Terraform', 'Kafka', 'Camunda', 'Keycloak', 'Playwright', 'GitLab CI' ),
		),
		array(
			'zeit'    => '2024',
			'gruppe'  => array( 'ki', 'handel' ),
			'branche' => 'Gastgewerbe, Handel, Logistik',
			'title'   => 'Cloudbasiertes Kassensystem mit KI-Agenten',
			'kurz'    => 'Werkvertrag: Kassensystem mit mobilen Endgeräten, RAG-Chatbots und autonomen Agenten.',
			'rolle'   => 'Software-Architekt, Product Owner, Scrum Master',
			'team'    => '4',
			'punkte'  => array(
				'KI-Architektur und technische Konzeption für die Integration generativer KI',
				'RAG-Chatbots und autonome Agenten für Buchungsvorgänge und Lagerlogistik',
				'MLOps auf AWS SageMaker, eigene LLMOps-Plattform auf lokalen Servern für sensible Daten',
				'Mobile Kassen-App für iOS und Android, Microservices und Micro-Frontends',
				'Infrastruktur auf AWS (Elastic Beanstalk, Fargate, Lambda), CI/CD mit CodePipeline',
			),
			'tech'    => array( 'Angular', 'Spring Boot', 'Kotlin', 'Python', 'AWS SageMaker', 'Kubeflow', 'MLflow', 'Dify', 'Kubernetes', 'Cloudflare' ),
		),
		array(
			'zeit'    => '2023',
			'gruppe'  => array( 'oeffentlich' ),
			'branche' => 'Bundesbehörde',
			'title'   => 'Online-Antragsportal einer Bundesbehörde',
			'kurz'    => 'Federführende Entwicklung des Online-Antrags, Modernisierung und sichere Bescheiderzeugung.',
			'rolle'   => 'Software-Architekt und Fullstack-Entwickler',
			'team'    => '5 bis 11',
			'punkte'  => array(
				'Online-Antrag mit Angular und Spring Boot, dynamische Formulare mit Validierungsregeln',
				'Migration der Webanwendung von Java EE 8 auf Jakarta EE 10',
				'Automatisierter Register-Abgleich zwischen Behördenregistern (JSR-352 Batch)',
				'Massenhafte Erzeugung rechtssicherer Bescheide als PDF, Output-Management',
				'Entwicklung nach BSI-TR-03107 und BSI-TR-03161, Sicherheitstests vor jedem Release, Sicherheitsüberprüfung Ü2',
			),
			'tech'    => array( 'Angular', 'Spring Boot', 'Jakarta EE', 'JSR-352', 'React', 'Keycloak', 'WildFly', 'GitLab CI' ),
		),
		array(
			'zeit'    => '2023',
			'gruppe'  => array( 'handel' ),
			'branche' => 'Lebensmitteleinzelhandel',
			'title'   => 'B2C-Onlineshop eines führenden Lebensmitteleinzelhändlers',
			'kurz'    => 'Weiterentwicklung auf SAP Commerce Cloud und Coaching des internen Teams.',
			'rolle'   => 'Fullstack-Entwickler und Coach',
			'team'    => '3 bis 5',
			'punkte'  => array(
				'Technische Konzeption von Fachanforderungen, Coaching zu Architektur und Code-Qualität',
				'End-to-End-Integration eines Zahlungsdienstleisters inklusive Transaktions-Tracking',
				'Code- und Architektur-Reviews, Integrationstests, Releasemanagement',
			),
			'tech'    => array( 'SAP Commerce Cloud', 'SAP CPI', 'Java', 'Jenkins', 'Azure', 'SonarQube' ),
		),
		array(
			'zeit'    => '2021 bis 2022',
			'gruppe'  => array( 'oeffentlich', 'finanz' ),
			'branche' => 'Gesundheitswesen (GKV)',
			'title'   => 'Präventionsportal einer Krankenkassen-IT',
			'kurz'    => 'Neuausrichtung eines E-Commerce-Portals für Gesundheitsangebote inklusive Datenmigration.',
			'rolle'   => 'Software-Architekt und Lead Fullstack Developer',
			'team'    => '13 bis 15, in 5 Teams',
			'punkte'  => array(
				'Technische Konzeption und Machbarkeitsstudien im GKV-Umfeld',
				'Entwicklung und Betrieb nach den Anforderungen an digitale Resilienz (DORA)',
				'Responsives Portal mit SAP Spartacus, internes ERP mit Micro-Frontends',
				'Output-Management mit dynamischer PDF-Erzeugung, Releasemanagement über mehrere Teams',
			),
			'tech'    => array( 'SAP Commerce Cloud', 'SAP Spartacus', 'Angular', 'React', 'Java', 'Kubernetes', 'JMeter', 'Jenkins' ),
		),
		array(
			'zeit'    => '2020 bis 2021',
			'gruppe'  => array( 'finanz' ),
			'branche' => 'Versicherung',
			'title'   => 'Maßgeschneidertes Versicherungssystem von der Machbarkeitsstudie bis zum Go-live',
			'kurz'    => 'Gesamtverantwortung für Architektur, Entwicklung und Team eines individuellen Versicherungssystems.',
			'rolle'   => 'Software-Architekt, Projektleitung, Chefentwickler, Scrum Master',
			'team'    => '9 bis 13, in 2 Teams',
			'punkte'  => array(
				'3-Tier-Architektur mit Vue.js, Node.js und Oracle, Backoffice mit Quarkus',
				'Massenhafte Erstellung von Millionen Versicherungsscheinen und Beitragsrechnungen zum Jahresende',
				'Nächtliche Prüfung und Freigabe von Standard-Schadensfällen, Zinsberechnung für Lebensversicherungen',
				'Native mobile Apps, Penetrationstests vor Releases, Testabdeckung bis 90 %',
			),
			'tech'    => array( 'Vue.js', 'Node.js', 'GraphQL', 'Quarkus', 'Java EE', 'JSR-352', 'Oracle', 'Camunda', 'GitLab CI' ),
		),
		array(
			'zeit'    => '2019 bis 2020',
			'gruppe'  => array( 'handel' ),
			'branche' => 'Handel',
			'title'   => 'Omnichannel-Onlineshop einer großen Schuhhandelskette',
			'kurz'    => 'Neues Online-Portal und modernisierte interne SAP-Anwendungen für eine durchgängige Customer Journey.',
			'rolle'   => 'Berater und Frontend-Entwickler',
			'team'    => '8 bis 11, in 2 Teams',
			'punkte'  => array(
				'Technische Konzeption der Omnichannel-Architektur auf Basis von SAP Retail',
				'Neuentwicklung des Portals auf SAP Hybris 6 mit vollständig responsivem Angular-Frontend',
				'Interne Anwendungen mit SAPUI5 und Fiori auf SAP HANA, Schnittstellen zu sozialen Netzwerken',
				'DevOps und CI/CD auf Microsoft Azure und GitLab',
			),
			'tech'    => array( 'SAP Hybris', 'Angular', 'SAPUI5', 'SAP HANA', 'Java', 'Azure', 'GitLab CI', 'JMeter' ),
		),
		array(
			'zeit'    => '2019',
			'gruppe'  => array( 'finanz' ),
			'branche' => 'Versicherung und Bank',
			'title'   => 'Partner-Portal-App einer Versicherungsbank',
			'kurz'    => 'Konzeption, Migration und Weiterentwicklung kritischer Systeme im Versicherungsumfeld.',
			'rolle'   => 'Berater und Fullstack-Entwickler',
			'team'    => '8 bis 11, in 2 Teams',
			'punkte'  => array(
				'Technische Konzeption unter Berücksichtigung regulatorischer Vorgaben',
				'Weiterentwicklung der Partner-App, workflowbasierte Formularstrecken, testgetrieben',
				'Monitoring- und Backup-Strategien, Wartung der OpenShift-Cluster',
			),
			'tech'    => array( 'Java 11', 'Jakarta EE', 'React', 'Spring Boot', 'Camunda', 'RabbitMQ', 'OpenShift', 'Jenkins' ),
		),
		array(
			'zeit'    => '2019 bis 2020',
			'gruppe'  => array( 'handel' ),
			'branche' => 'E-Commerce',
			'title'   => 'Online-Drogerie-Shop von der Initialisierung bis zum Go-live',
			'kurz'    => 'Projektleitung und Umsetzung eines Onlineshops inklusive ERP-Integration.',
			'rolle'   => 'Projektleitung, Fullstack-Entwickler, Scrum Master',
			'team'    => '5',
			'punkte'  => array(
				'Projektleitung, Roadmap und Meilensteinplanung, Moderation aller Scrum-Termine',
				'Anforderungs-Workshops, Geschäftsprozesse in BPMN',
				'Integration in die bestehende ERP-Landschaft, Deployment auf Azure mit Docker und Kubernetes',
				'Benutzerhandbücher und Schulungen für Mitarbeitende',
			),
			'tech'    => array( 'Magento', 'PHP', 'MongoDB', 'Docker', 'Kubernetes', 'Azure', 'BPMN' ),
		),
		array(
			'zeit'    => '2018 bis 2019',
			'gruppe'  => array( 'finanz' ),
			'branche' => 'Versicherung und Bank',
			'title'   => 'Cobol-Migration und Microservices bei einem großen Versicherer',
			'kurz'    => 'Migration von Cobol nach Java, Datenbereitstellung für eine Partnerbank und interne Suchplattform.',
			'rolle'   => 'Berater, Fullstack-Entwickler, Teamleiter',
			'team'    => '9, in 8 Teams',
			'punkte'  => array(
				'Migration eines Cobol-Projekts in Java Batch und Java EE',
				'Teamleitung Microservices: Daten der Partnerbank aus der Cloud des Versicherers bereitstellen',
				'Spring Batch für Maklerdaten aus ganz Deutschland im 5-Minuten-Takt, Login über Kerberos und SAML',
				'Teamleitung Frontend: interne globale Suche als Angular-Bibliothek, Datenmigration DB2 nach PostgreSQL',
			),
			'tech'    => array( 'Java', 'Spring Boot', 'Spring Batch', 'Cobol', 'DB2', 'PostgreSQL', 'Angular', 'Kubernetes', 'ELK' ),
		),
		array(
			'zeit'    => '2017 bis 2018',
			'gruppe'  => array( 'handel' ),
			'branche' => 'Handel',
			'title'   => 'Omnichannel-Commerce eines Fachhändlers für Heimtierbedarf',
			'kurz'    => 'Weiterentwicklung der B2B- und B2C-Plattform und neue Schnittstelle zwischen SAP und Hybris.',
			'rolle'   => 'Berater und Fullstack-Entwickler',
			'team'    => '25, in 3 Teams',
			'punkte'  => array(
				'Weiterentwicklung zum Omnichannel-Commerce-System für Retail, B2B und B2C',
				'Neue Schnittstelle zwischen SAP und Hybris für das Produktinformationsmanagement',
				'Lieferanten-Schnittstellen auf Basis von Microservices, Betrieb auf OpenShift und AWS',
			),
			'tech'    => array( 'SAP Hybris', 'SAP S/4HANA', 'Java', 'Angular', 'Cassandra', 'OpenShift', 'AWS', 'JMeter' ),
		),
		array(
			'zeit'    => '2017',
			'gruppe'  => array( 'finanz' ),
			'branche' => 'Banken',
			'title'   => 'Risikoprofil und Anlageberatung für zwei Großbanken',
			'kurz'    => 'Produktentwicklung der Module Risikoprofil und Anlageberatung.',
			'rolle'   => 'Berater und Fullstack-Entwickler',
			'team'    => '10 bis 12',
			'punkte'  => array(
				'Realisierung der Module Risikoprofil und Anlageberatung',
				'Anbindung der Bankensysteme über SOAP-Webservices',
				'Microservices für den Datenaustausch zwischen Umfrageportal und Maklern, Unterstützung beim Rollout',
			),
			'tech'    => array( 'Java EE', 'AngularJS', 'Vue.js', 'LaxarJS', 'JAX-WS', 'PostgreSQL' ),
		),
		array(
			'zeit'    => '2017',
			'gruppe'  => array( 'handel' ),
			'branche' => 'Logistik',
			'title'   => 'Migration eines Kassensystems auf SAP bei einem Logistikkonzern',
			'kurz'    => 'Ablösung eines Standalone-Systems durch eine SAP-basierte Lösung.',
			'rolle'   => 'Berater und Fullstack-Entwickler',
			'team'    => '4',
			'punkte'  => array(
				'Migration des Frontends von Lotus Script auf SAPUI5 und Fiori',
				'Java-Anwendung auf der SAP Cloud Platform',
			),
			'tech'    => array( 'SAPUI5', 'Fiori', 'SAP Cloud Platform', 'Java', 'ABAP' ),
		),
		array(
			'zeit'    => '2014 bis 2016',
			'gruppe'  => array( 'handel' ),
			'branche' => 'Handel',
			'title'   => 'Multichannel-Plattform einer europäischen Schuhhandelskette',
			'kurz'    => 'Neue Vertriebsplattform und Betreuung von 26 Onlineshops in ganz Europa.',
			'rolle'   => 'Berater, Frontend-Entwickler, Teamleiter für eine Tochtermarke',
			'team'    => '8, in 3 Teams',
			'punkte'  => array(
				'Multichannel-Vertriebsplattform auf SAP Hybris, Anbindung von ERP, CRM und Supply Chain',
				'Konfiguration und Betreuung von 26 Shops europaweit, native Apps für iOS und Android',
				'Teamleitung für das komplette Redesign einer Tochtermarke',
				'Continuous Integration, automatisierte Screenshot-Tests, Sicherheitstests vor Releases',
			),
			'tech'    => array( 'SAP Hybris', 'Java EE', 'JavaScript', 'Kotlin', 'Jenkins', 'AWS' ),
		),
		array(
			'zeit'    => '2016',
			'gruppe'  => array( 'handel' ),
			'branche' => 'E-Commerce',
			'title'   => 'Onlineshop für Babynahrung',
			'kurz'    => 'Umsetzung von der Anforderungsanalyse bis zur Inbetriebnahme inklusive ERP.',
			'rolle'   => 'Projektleitung, Fullstack-Entwickler, Scrum Master',
			'team'    => '6',
			'punkte'  => array(
				'Onlineshop auf Magento mit Integration in Odoo ERP',
				'Koordination zwischen Kunde, Frontend-, Backend- und ERP-Team',
				'Schulungen und Benutzerhandbücher',
			),
			'tech'    => array( 'Magento', 'Odoo', 'PHP', 'JavaScript', 'AWS' ),
		),
		array(
			'zeit'    => '2015',
			'gruppe'  => array( 'industrie' ),
			'branche' => 'Energie',
			'title'   => 'ERP-Portal eines Energieversorgers',
			'kurz'    => 'Weiterentwicklung eines branchenspezifischen Portals inklusive Datenmigration.',
			'rolle'   => 'Fullstack-Entwickler',
			'team'    => '10',
			'punkte'  => array(
				'Anforderungsanalyse mit Fachexperten der Energiebranche und technische Konzeption',
				'Weiterentwicklung des ERP-Portals mit Spring und AngularJS, Datenmigration',
				'Aufbau eines neuen Scrum-Teams, Coaching der Entwickler',
			),
			'tech'    => array( 'AngularJS', 'Spring', 'Java', 'JBoss', 'MyBatis', 'MS SQL' ),
		),
		array(
			'zeit'    => '2014 bis 2015',
			'gruppe'  => array( 'handel' ),
			'branche' => 'Mode-Versandhandel',
			'title'   => 'Onlineshop eines Mode-Versandhändlers',
			'kurz'    => 'Backend-Komponenten auf SAP Hybris und Umstellung auf responsives Design.',
			'rolle'   => 'Berater, Backend- und Frontend-Entwickler',
			'team'    => '7 bis 8',
			'punkte'  => array(
				'Neue und überarbeitete Hybris-Extensions, Betreuung der Datenbank und Cron-Jobs',
				'Komplette Umstellung des Shops auf responsives Webdesign',
			),
			'tech'    => array( 'SAP Hybris', 'Java EE', 'Spring MVC', 'MySQL', 'Foundation' ),
		),
		array(
			'zeit'    => '2013',
			'gruppe'  => array( 'industrie' ),
			'branche' => 'Automobilzulieferer',
			'title'   => 'Diplomarbeit: Continuous Integration für Steuergeräte-Software',
			'kurz'    => 'CI-Umgebung zur Optimierung des Integrationsprozesses bei einem Automobilzulieferer.',
			'rolle'   => 'Diplomand (TU Dortmund)',
			'team'    => '',
			'punkte'  => array(
				'Pilotierung eines CI-Prozesses und Aufbau des CI-Servers bis zum Simulationsergebnis',
				'CI-Pipelines für variantenreiche Software mit Hardware-in-the-Loop',
				'Abstraktionsschicht für Logik unabhängig von MCU und FPGA',
			),
			'tech'    => array( 'Jenkins', 'Embedded C', 'SystemC', 'AUTOSAR', 'Python', 'Groovy' ),
		),
		array(
			'zeit'    => '2007 bis 2013',
			'gruppe'  => array( 'industrie' ),
			'branche' => 'Mittelstand',
			'title'   => 'Online-Portal eines mittelständischen Unternehmens',
			'kurz'    => 'Entwicklung und Betrieb eines Online-Portals neben dem Studium.',
			'rolle'   => 'Webentwickler und Mediengestalter (Werkstudent)',
			'team'    => '',
			'punkte'  => array(
				'Entwicklung und Wartung mit PHP, JavaScript, HTML und CSS',
				'Deployment und Bildbearbeitung',
			),
			'tech'    => array( 'PHP', 'JavaScript', 'MySQL', 'PostgreSQL' ),
		),
	);
	return apply_filters( 'albato_projects', $p );
}
