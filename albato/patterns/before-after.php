<?php
/**
 * Title: Ohne KI / Mit KI
 * Slug: albato/before-after
 * Categories: albato
 * Inserter: true
 *
 * @package Albato
 */
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"color":{"background":"#0A0C12"},"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","wideSize":"1240px"}} -->
<section class="wp-block-group alignfull has-background" style="background-color:#0A0C12;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:paragraph {"align":"wide","className":"al-mono al-eyebrow al-reveal"} -->
<p class="alignwide al-mono al-eyebrow al-reveal">Vorher und nachher</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"align":"wide","className":"al-reveal"} -->
<h2 class="wp-block-heading alignwide al-reveal">Derselbe Prozess, zwei Welten</h2>
<!-- /wp:heading -->

<!-- wp:html -->
<div class="alignwide" data-al-tabs>
	<div class="al-tabs" role="tablist" aria-label="Ansicht wählen" style="margin:24px 0 40px">
		<button class="al-tab" role="tab" id="al-tab-manual" aria-controls="al-panel-manual" aria-selected="false">Ohne KI</button>
		<button class="al-tab" role="tab" id="al-tab-ki" aria-controls="al-panel-ki" aria-selected="true">Mit KI</button>
	</div>
	<div id="al-panel-manual" role="tabpanel" aria-labelledby="al-tab-manual" hidden>
		<div class="al-flow">
			<div class="al-card" style="padding:24px;opacity:.85"><span class="al-mono" style="color:#7D8696">Schritt 1</span><p style="margin:12px 0 0"><strong>E-Mail lesen</strong><br><small style="color:var(--al-muted)">Mitarbeiterin öffnet und sortiert</small></p></div>
			<div class="al-card" style="padding:24px;opacity:.85"><span class="al-mono" style="color:#7D8696">Schritt 2</span><p style="margin:12px 0 0"><strong>Unterlagen suchen</strong><br><small style="color:var(--al-muted)">Ordner, Laufwerke, Postfach</small></p></div>
			<div class="al-card" style="padding:24px;opacity:.85"><span class="al-mono" style="color:#7D8696">Schritt 3</span><p style="margin:12px 0 0"><strong>Angebot schreiben</strong><br><small style="color:var(--al-muted)">Vorlage kopieren, Werte eintragen</small></p></div>
			<div class="al-card" style="padding:24px;opacity:.85"><span class="al-mono" style="color:#7D8696">Schritt 4</span><p style="margin:12px 0 0"><strong>CRM pflegen</strong><br><small style="color:var(--al-muted)">Alles noch einmal abtippen</small></p></div>
		</div>
		<p style="margin-top:32px;max-width:760px;color:#C4CBD7">Eine Anfrage kommt per E-Mail. Jemand liest sie, sucht Unterlagen, schreibt ein Angebot und trägt alles ins CRM ein.</p>
	</div>
	<div id="al-panel-ki" role="tabpanel" aria-labelledby="al-tab-ki">
		<div class="al-flow">
			<div class="al-card" style="padding:24px;border-color:var(--al-accent)"><span class="al-mono" style="color:var(--al-accent)">Agent</span><p style="margin:12px 0 0"><strong>Liest die Anfrage</strong><br><small style="color:var(--al-muted)">Erkennt Kunde, Bedarf, Frist</small></p><div class="al-wire al-wire--on"></div></div>
			<div class="al-card" style="padding:24px;border-color:var(--al-accent)"><span class="al-mono" style="color:var(--al-accent)">Agent</span><p style="margin:12px 0 0"><strong>Findet die Unterlagen</strong><br><small style="color:var(--al-muted)">Durchsucht Ihr Wissen per RAG</small></p><div class="al-wire al-wire--on"></div></div>
			<div class="al-card" style="padding:24px;border-color:var(--al-accent)"><span class="al-mono" style="color:var(--al-accent)">Agent</span><p style="margin:12px 0 0"><strong>Entwirft das Angebot</strong><br><small style="color:var(--al-muted)">Mit Ihren Vorlagen und Preisen</small></p><div class="al-wire al-wire--on"></div></div>
			<div class="al-card" style="padding:24px;border-color:var(--al-accent-2)"><span class="al-mono" style="color:var(--al-accent-2)">Ihr Team</span><p style="margin:12px 0 0"><strong>Prüft und gibt frei</strong><br><small style="color:var(--al-muted)">CRM ist bereits gepflegt</small></p><div class="al-wire"></div></div>
		</div>
		<p style="margin-top:32px;max-width:760px;color:#C4CBD7">Der Agent liest die Anfrage, findet die passenden Unterlagen, entwirft das Angebot und pflegt das CRM. Ihr Team prüft und gibt frei.</p>
	</div>
</div>
<!-- /wp:html -->
</section>
<!-- /wp:group -->
