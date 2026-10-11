<?php
/**
 * Title: Leistungen (horizontal)
 * Slug: albato/services
 * Categories: albato
 * Inserter: true
 *
 * @package Albato
 */

$albato_services = array();
$albato_n        = 0;
foreach ( albato_services() as $albato_slug => $albato_svc ) {
	++$albato_n;
	$albato_services[] = array( str_pad( (string) $albato_n, 2, '0', STR_PAD_LEFT ), $albato_svc['title'], $albato_svc['short'], '/leistungen/' . $albato_slug . '/', $albato_svc['icon'] );
}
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
		<span class="al-service__top"><span class="al-service-card__icon"><?php echo albato_icon( $albato_s[4], 28 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span><span class="al-mono" style="color:#7D8696"><?php echo esc_html( $albato_s[0] ); ?></span></span>
		<h3 style="margin:56px 0 12px"><?php echo esc_html( $albato_s[1] ); ?></h3>
		<p><?php echo esc_html( $albato_s[2] ); ?></p>
		<span class="al-service__more">Mehr erfahren →</span>
	</a>
<?php endforeach; ?>
</div>
<!-- /wp:html -->
</section>
<!-- /wp:group -->
