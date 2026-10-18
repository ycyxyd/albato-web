<?php
/**
 * Title: Header für die englische und chinesische Seite
 * Slug: albato/header-intl
 * Categories: albato
 * Inserter: false
 *
 * @package Albato
 */

$albato_lang = albato_lang();
$albato_cta  = array( 'en' => 'Contact', 'zh' => '联系我们', 'de' => 'Kontakt' );
$albato_home = albato_languages()[ $albato_lang ]['url'];
?>
<!-- wp:group {"tagName":"header","className":"al-header al-header--intl","align":"full","layout":{"type":"constrained","wideSize":"1240px"}} -->
<header class="wp-block-group alignfull al-header al-header--intl">
<!-- wp:html -->
<div class="alignwide al-header__row">
<a class="al-logo" href="<?php echo esc_url( $albato_home ); ?>"><img class="al-logo__img" src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/albato-logo-horizontal.svg?v=' . ALBATO_VERSION ); ?>" width="164" height="48" alt="Albato SoftIT"></a>
<?php echo albato_pk_menu( $albato_lang ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in function. ?>
<div class="al-header__end">
<?php echo albato_lang_switch( $albato_lang, true ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in function. ?>
<a class="al-btn al-btn--small" href="#kontakt"><?php echo esc_html( $albato_cta[ $albato_lang ] ); ?></a>
</div>
</div>
<!-- /wp:html -->
</header>
<!-- /wp:group -->
