<?php
/**
 * Title: Ablauf, Zusammenarbeit und Abschluss
 * Slug: albato/process-collaboration-cta
 * Categories: albato
 * Inserter: true
 *
 * @package Albato
 */
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"color":{"background":"#0A0C12"},"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","wideSize":"1240px"}} -->
<section class="wp-block-group alignfull has-background" style="background-color:#0A0C12;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:paragraph {"align":"wide","className":"al-mono al-eyebrow al-reveal"} -->
<p class="alignwide al-mono al-eyebrow al-reveal">Ablauf</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"align":"wide","className":"al-reveal"} -->
<h2 class="wp-block-heading alignwide al-reveal">In fünf Schritten zum Ergebnis</h2>
<!-- /wp:heading -->
<!-- wp:html -->
<?php echo albato_steps_html( albato_steps() ); // phpcs:ignore WordPress.Security.EscapeOutput ?>

<!-- /wp:html -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","wideSize":"1240px"}} -->
<section id="zusammenarbeit" class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:paragraph {"align":"wide","className":"al-mono al-eyebrow al-reveal"} -->
<p class="alignwide al-mono al-eyebrow al-reveal">Zusammenarbeit</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"align":"wide","className":"al-reveal"} -->
<h2 class="wp-block-heading alignwide al-reveal">Flexibel in der Zusammenarbeit</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"wide","className":"al-reveal","style":{"color":{"text":"#C4CBD7"}}} -->
<p class="alignwide al-reveal has-text-color" style="color:#C4CBD7">Kurzberatung für eine Stunde, Festpreisprojekt oder ein ganzes Team. Sie wählen, was zur Aufgabe passt.</p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<div class="alignwide al-grid-3" style="margin-top:40px">
	<div class="al-card al-reveal" style="padding:28px"><h3>Kurzberatung</h3><p style="margin:0;color:var(--al-muted);font-size:15px">Eine schnelle Expertenmeinung, stundenweise bis zu wenigen Tagen.</p></div>
	<div class="al-card al-reveal" style="padding:28px"><h3>KI-Potenzialanalyse</h3><p style="margin:0;color:var(--al-muted);font-size:15px">Workshop und Fahrplan mit priorisierten Anwendungsfällen.</p></div>
	<div class="al-card al-reveal" style="padding:28px"><h3>Projekt zum Festpreis</h3><p style="margin:0;color:var(--al-muted);font-size:15px">Werkvertrag mit festem Umfang und Abnahme.</p></div>
	<div class="al-card al-reveal" style="padding:28px"><h3>Experte im Team</h3><p style="margin:0;color:var(--al-muted);font-size:15px">Architekt oder Senior-Entwickler in Ihrem Team, als Freiberufler.</p></div>
	<div class="al-card al-reveal" style="padding:28px"><h3>Team-Projekt</h3><p style="margin:0;color:var(--al-muted);font-size:15px">Von der Idee bis zur Übergabe, mit Entwicklern aus Deutschland und China.</p></div>
	<div class="al-card al-reveal" style="padding:28px"><h3>KI-Betrieb</h3><p style="margin:0;color:var(--al-muted);font-size:15px">Hosting, Monitoring und Weiterentwicklung Ihrer Agenten, monatlich.</p></div>
</div>
<div class="alignwide al-reveal" style="margin-top:40px;padding:28px 32px;border-radius:20px;border:1px solid rgba(46,230,242,0.35);display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:20px">
	<p style="margin:0;font-family:var(--wp--preset--font-family--display);font-size:22px;font-weight:600">Enterprise-Qualität zu fairen Konditionen.</p>
	<p style="margin:0;color:var(--al-muted);max-width:520px">Schlank aufgestellt, ohne Agentur-Overhead. Bei uns arbeitet KI mit. Das merken Sie im Angebot.</p>
</div>
<!-- /wp:html -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"className":"al-cta-orb","layout":{"type":"constrained","contentSize":"920px"}} -->
<section id="kontakt" class="wp-block-group alignfull al-cta-orb" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
<!-- wp:html -->
<div class="al-orb" data-al-orb aria-hidden="true"></div>
<!-- /wp:html -->
<!-- wp:heading {"textAlign":"center","className":"al-reveal","fontSize":"xx-large"} -->
<h2 class="wp-block-heading has-text-align-center al-reveal has-xx-large-font-size">Welche Aufgabe soll KI in Ihrem Unternehmen übernehmen?</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center","className":"al-reveal","fontSize":"large","style":{"color":{"text":"#C4CBD7"}}} -->
<p class="has-text-align-center al-reveal has-text-color has-large-font-size" style="color:#C4CBD7">Haben Sie Interesse? Dann melden Sie sich per E-Mail an info@albato.de oder über unseren Anfrage-Assistenten. Ihre Anfrage ist kostenlos und unverbindlich.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"className":"al-reveal","layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons al-reveal">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/kontakt/#formular" data-al-assistant>Anfrage starten</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="mailto:info@albato.de">E-Mail schreiben</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</section>
<!-- /wp:group -->
