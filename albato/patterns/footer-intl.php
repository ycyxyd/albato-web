<?php
/**
 * Title: Footer für die englische und chinesische Seite
 * Slug: albato/footer-intl
 * Categories: albato
 * Inserter: false
 *
 * @package Albato
 */

$albato_lang  = albato_lang();
$albato_email = albato_contact_email();
$albato_t     = array(
	'en' => array( 'Private AI on German servers, AI agents, automation and software. Dortmund, Germany, remote across Germany, Austria and Switzerland.', 'Legal notice (German)', 'Privacy policy (German)', 'Cookie settings', 'Deutsche Website' ),
	'zh' => array( '德国服务器上的私有 AI、AI 智能体、自动化和软件开发。位于德国多特蒙德，为德国、奥地利和瑞士的客户远程服务。', '网站信息（Impressum，德语）', '隐私政策（德语）', 'Cookie 设置', 'Deutsche Website' ),
);
$albato_t     = isset( $albato_t[ $albato_lang ] ) ? $albato_t[ $albato_lang ] : $albato_t['en'];
?>
<!-- wp:group {"tagName":"footer","align":"full","className":"al-footer al-footer--intl","layout":{"type":"constrained","wideSize":"1240px"}} -->
<footer class="wp-block-group alignfull al-footer al-footer--intl">
<!-- wp:html -->
<div class="alignwide al-footer__intl">
	<a class="al-logo al-logo--footer" href="<?php echo esc_url( albato_languages()[ $albato_lang ]['url'] ); ?>"><img class="al-logo__img" src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/albato-logo-stacked.svg?v=' . ALBATO_VERSION ); ?>" width="120" height="126" alt="Albato SoftIT" loading="lazy"></a>
	<div class="al-footer__intl-text">
		<p><?php echo esc_html( $albato_t[0] ); ?></p>
		<p class="al-footer__contact"><a href="mailto:<?php echo esc_attr( $albato_email ); ?>"><?php echo esc_html( $albato_email ); ?></a></p>
	</div>
	<ul class="al-footer__intl-links">
		<li><a href="/impressum/"><?php echo esc_html( $albato_t[1] ); ?></a></li>
		<li><a href="/datenschutz/"><?php echo esc_html( $albato_t[2] ); ?></a></li>
		<li><a href="#cookie-einstellungen" class="cky-banner-element"><?php echo esc_html( $albato_t[3] ); ?></a></li>
		<li><a href="/" lang="de" hreflang="de"><?php echo esc_html( $albato_t[4] ); ?></a></li>
	</ul>
</div>
<div class="alignwide al-footer__bottom">
	<p>© 2026 Albato SoftIT, Inh. Dong Yang</p>
	<p><?php echo albato_lang_switch( $albato_lang, true ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in function. ?></p>
</div>
<!-- /wp:html -->
</footer>
<!-- /wp:group -->
