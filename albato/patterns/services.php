<?php
/**
 * Title: Leistungen (horizontal)
 * Slug: albato/services
 * Categories: albato
 * Inserter: true
 *
 * @package Albato
 */

$albato_services = array(
	array( '01', 'KI-Agenten &amp; Chatbots', 'Digitale Mitarbeitende, die Anfragen, E-Mails und Recherchen erledigen.', '/leistungen/ki-agenten-chatbots/' ),
	array( '02', 'Workflow-Automatisierung', 'Belege, Daten und Berichte laufen automatisch durch Ihre Systeme.', '/leistungen/workflow-automatisierung/' ),
	array( '03', 'Digitale Menschen &amp; KI-Avatare', 'Videos und Website-Begrüßung mit KI-Avatar, in jeder Sprache.', '/leistungen/ki-avatare/' ),
	array( '04', 'KI-Content &amp; Social Media', 'Von der Idee zum fertigen Post, automatisch produziert und geplant.', '/leistungen/content-automation/' ),
	array( '05', 'KI-Sichtbarkeit (GEO &amp; SEO)', 'Gefunden werden in Google, ChatGPT und Perplexity.', '/leistungen/ki-sichtbarkeit/' ),
	array( '06', 'Software &amp; Plattformen', 'Portale und Fachanwendungen von der Anforderung bis zum Betrieb.', '/leistungen/softwareentwicklung/' ),
	array( '07', 'Cloud, DevOps &amp; Private KI', 'AWS, Azure, Google Cloud oder Ihre eigenen Server, auf Wunsch mit lokaler KI.', '/leistungen/cloud-devops/' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"al-services","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","wideSize":"1240px"}} -->
<section id="leistungen" class="wp-block-group alignfull al-services" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:group {"align":"wide","className":"al-reveal","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group alignwide al-reveal">
<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"al-mono al-eyebrow"} -->
<p class="al-mono al-eyebrow">Leistungen</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Was wir für Sie automatisieren und bauen</h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->
<!-- wp:paragraph -->
<p><a href="/leistungen/"><strong>Alle Leistungen →</strong></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:html -->
<div class="al-services__track alignwide" role="list" aria-label="Leistungen">
<?php foreach ( $albato_services as $albato_s ) : ?>
	<a role="listitem" class="al-card al-service" href="<?php echo esc_url( $albato_s[3] ); ?>">
		<span class="al-mono" style="color:#7D8696"><?php echo esc_html( $albato_s[0] ); ?></span>
		<h3 style="margin:72px 0 12px"><?php echo wp_kses_post( $albato_s[1] ); ?></h3>
		<p><?php echo esc_html( $albato_s[2] ); ?></p>
		<span class="al-service__more">Mehr erfahren →</span>
	</a>
<?php endforeach; ?>
</div>
<!-- /wp:html -->
</section>
<!-- /wp:group -->
