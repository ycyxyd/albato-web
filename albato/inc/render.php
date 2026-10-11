<?php
/**
 * Markup helpers used by the page patterns. Every helper returns block markup
 * (a group block with HTML inside), so pages stay server-rendered and editable
 * in the Site Editor.
 *
 * @package Albato
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Business data used in several places (filterable, see inc/schema.php).
 */
function albato_contact_email() {
	$d = albato_business_data();
	return $d['email'] ? $d['email'] : 'info@albato.de';
}

/**
 * Escape helper for text that may contain an ampersand already encoded.
 *
 * @param string $t Text.
 */
function albato_e( $t ) {
	return esc_html( wp_specialchars_decode( $t, ENT_QUOTES ) );
}

/**
 * Wrap HTML in a full-width section group.
 *
 * @param string $html  Inner HTML.
 * @param string $class Extra classes (al-section, al-section--alt ...).
 * @param string $id    Anchor id.
 * @param string $size  'wide' (1240px) or 'narrow' (760px) content.
 */
function albato_section( $html, $class = 'al-section', $id = '', $size = 'wide' ) {
	$layout = array( 'type' => 'constrained' );
	if ( 'wide' === $size ) {
		$layout['wideSize'] = '1240px';
	}
	$attrs = array(
		'tagName'   => 'section',
		'align'     => 'full',
		'className' => $class,
		'layout'    => $layout,
	);
	if ( $id ) {
		$attrs['anchor'] = $id;
	}
	$out  = '<!-- wp:group ' . wp_json_encode( $attrs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . " -->\n";
	$out .= '<section' . ( $id ? ' id="' . esc_attr( $id ) . '"' : '' ) . ' class="wp-block-group alignfull ' . esc_attr( $class ) . "\">\n";
	$out .= "<!-- wp:html -->\n" . $html . "\n<!-- /wp:html -->\n";
	$out .= "</section>\n<!-- /wp:group -->\n\n";
	return $out;
}

/**
 * Button link.
 *
 * @param string $label Label.
 * @param string $url   URL.
 * @param string $kind  '' or 'ghost'.
 */
function albato_button( $label, $url, $kind = '' ) {
	return sprintf(
		'<a class="al-btn%s" href="%s">%s</a>',
		$kind ? ' al-btn--' . esc_attr( $kind ) : '',
		esc_url( $url ),
		esc_html( $label )
	);
}

/**
 * Breadcrumb list.
 *
 * @param array $crumbs [ [label, url|null], ... ] without "Startseite".
 */
function albato_crumbs( $crumbs ) {
	$items = '<li><a href="/">Startseite</a></li>';
	$last  = count( $crumbs ) - 1;
	foreach ( $crumbs as $i => $c ) {
		if ( $i === $last || empty( $c[1] ) ) {
			$items .= '<li aria-current="page">' . albato_e( $c[0] ) . '</li>';
		} else {
			$items .= '<li><a href="' . esc_url( $c[1] ) . '">' . albato_e( $c[0] ) . '</a></li>';
		}
	}
	return '<nav class="al-crumbs al-mono" aria-label="Brotkrümelnavigation"><ol>' . $items . '</ol></nav>';
}

/**
 * Page hero with optional aside.
 *
 * @param array $a eyebrow, h1, intro, crumbs, buttons [[label,url,kind]], aside (HTML), icon.
 */
function albato_page_hero( $a ) {
	$a       = wp_parse_args(
		$a,
		array(
			'eyebrow' => '',
			'h1'      => '',
			'intro'   => '',
			'crumbs'  => array(),
			'buttons' => array(),
			'aside'   => '',
			'icon'    => '',
		)
	);
	$buttons = '';
	foreach ( $a['buttons'] as $b ) {
		$buttons .= albato_button( $b[0], $b[1], isset( $b[2] ) ? $b[2] : '' );
	}
	$html  = '<div class="alignwide al-page-hero__grid' . ( $a['aside'] ? ' has-aside' : '' ) . '">';
	$html .= '<div class="al-page-hero__main">';
	$html .= $a['crumbs'] ? albato_crumbs( $a['crumbs'] ) : '';
	if ( $a['icon'] ) {
		$html .= '<span class="al-page-hero__icon">' . albato_icon( $a['icon'], 30 ) . '</span>';
	}
	$html .= $a['eyebrow'] ? '<p class="al-mono al-eyebrow">' . albato_e( $a['eyebrow'] ) . '</p>' : '';
	$html .= '<h1 class="al-page-title">' . albato_e( $a['h1'] ) . '</h1>';
	$html .= $a['intro'] ? '<p class="al-lead">' . albato_e( $a['intro'] ) . '</p>' : '';
	$html .= $buttons ? '<div class="al-actions">' . $buttons . '</div>' : '';
	$html .= '</div>';
	$html .= $a['aside'] ? '<aside class="al-page-hero__aside">' . $a['aside'] . '</aside>' : '';
	$html .= '</div>';
	return albato_section( $html, 'al-page-hero' );
}

/**
 * Section heading (eyebrow + h2 + optional text).
 *
 * @param string $eyebrow Eyebrow.
 * @param string $h2      Heading.
 * @param string $text    Text.
 */
function albato_heading( $eyebrow, $h2, $text = '' ) {
	$html  = '<div class="alignwide al-heading al-reveal">';
	$html .= $eyebrow ? '<p class="al-mono al-eyebrow">' . albato_e( $eyebrow ) . '</p>' : '';
	$html .= '<h2>' . albato_e( $h2 ) . '</h2>';
	$html .= $text ? '<p class="al-heading__text">' . albato_e( $text ) . '</p>' : '';
	$html .= '</div>';
	return $html;
}

/**
 * Grid columns for n items and the span of the first item, so rows end flush
 * (5 items: 3 columns, first spans 2; 7 items: 4 columns, first spans 2).
 *
 * @param int $n Item count.
 * @return array{0:int,1:int}
 */
function albato_grid_layout( $n ) {
	$cols  = $n <= 4 ? max( 1, $n ) : ( $n <= 6 ? 3 : 4 );
	$extra = ( $n % $cols ) ? $cols - ( $n % $cols ) : 0;
	return array( $cols, 1 + $extra );
}

/**
 * Numbered feature cards.
 *
 * @param array $items Strings or [title, text].
 */
function albato_feature_grid( $items ) {
	list( $cols, $span ) = albato_grid_layout( count( $items ) );
	$html                = '<ol class="alignwide al-grid al-feature-grid" style="--al-cols:' . (int) $cols . '">';
	foreach ( $items as $i => $item ) {
		$num = str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT );
		if ( is_array( $item ) ) {
			$body = '<h3>' . albato_e( $item[0] ) . '</h3><p>' . albato_e( $item[1] ) . '</p>';
		} else {
			$body = '<p class="al-feature__text">' . albato_e( $item ) . '</p>';
		}
		$wide  = ( 0 === $i && $span > 1 ) ? ' al-span" style="--al-span:' . (int) $span : '';
		$html .= '<li class="al-card al-feature al-reveal' . $wide . '"><span class="al-mono al-feature__num">' . $num . '</span>' . $body . '</li>';
	}
	$html .= '</ol>';
	return $html;
}

/**
 * FAQ accordion (native details/summary, readable without JS).
 *
 * @param array $faq [[q, a], ...].
 */
function albato_faq( $faq ) {
	$html = '<div class="alignwide al-faq">';
	foreach ( $faq as $i => $qa ) {
		$html .= '<details class="al-faq__item al-reveal"' . ( 0 === $i ? ' open' : '' ) . '><summary><span>' . albato_e( $qa[0] ) . '</span><span class="al-faq__plus" aria-hidden="true"></span></summary><div class="al-faq__a"><p>' . albato_e( $qa[1] ) . '</p></div></details>';
	}
	$html .= '</div>';
	return $html;
}

/**
 * Closing call to action band.
 *
 * @param string $heading Question.
 * @param string $text    Supporting text.
 */
function albato_cta( $heading, $text = '' ) {
	$email = albato_contact_email();
	if ( ! $text ) {
		$text = 'Ihre Anfrage ist kostenlos und unverbindlich. Wir klären die Eckdaten und beraten Sie anschließend telefonisch.';
	}
	$html  = '<div class="alignwide al-cta-band al-reveal">';
	$html .= '<div class="al-cta-band__text"><h2>' . albato_e( $heading ) . '</h2><p>' . albato_e( $text ) . '</p></div>';
	$html .= '<div class="al-actions">' . albato_button( 'Projekt anfragen', '/kontakt/' ) . albato_button( 'E-Mail schreiben', 'mailto:' . $email, 'ghost' ) . '</div>';
	$html .= '</div>';
	return albato_section( $html, 'al-section al-section--cta' );
}

/**
 * Process steps.
 *
 * @param array $steps [[title, text], ...].
 */
function albato_steps_html( $steps ) {
	$cols = count( $steps );
	$html = '<ol class="al-steps alignwide" style="--al-steps:' . (int) $cols . '"><li class="al-steps__line" aria-hidden="true"></li>';
	foreach ( $steps as $i => $s ) {
		$last  = ( $i === $cols - 1 ) ? ' al-step__num--last' : '';
		$html .= '<li class="al-step"><div class="al-step__num' . $last . '">' . ( $i + 1 ) . '</div><h3>' . albato_e( $s[0] ) . '</h3>' . ( ! empty( $s[1] ) ? '<p>' . albato_e( $s[1] ) . '</p>' : '' ) . '</li>';
	}
	$html .= '</ol>';
	return $html;
}

/**
 * Service cards grid (Leistungen overview and related links).
 *
 * @param string $exclude Slug to leave out.
 * @param bool   $compact Small variant.
 */
function albato_service_cards( $exclude = '', $compact = false ) {
	$count               = count( albato_services() ) - ( $exclude ? 1 : 0 );
	list( $cols, $span ) = albato_grid_layout( $count );
	$html                = '<div class="alignwide al-grid al-service-grid' . ( $compact ? ' al-service-grid--compact' : '' ) . '" style="--al-cols:' . (int) $cols . '">';
	$i                   = 0;
	$first               = true;
	foreach ( albato_services() as $slug => $s ) {
		++$i;
		if ( $slug === $exclude ) {
			continue;
		}
		$wide  = ( $first && $span > 1 ) ? ' al-span" style="--al-span:' . (int) $span : '';
		$first = false;
		$html .= '<a class="al-card al-service-card al-reveal' . $wide . '" href="' . esc_url( '/leistungen/' . $slug . '/' ) . '">';
		$html .= '<span class="al-service-card__top"><span class="al-service-card__icon">' . albato_icon( $s['icon'], $compact ? 22 : 28 ) . '</span><span class="al-mono al-service-card__num">' . str_pad( (string) $i, 2, '0', STR_PAD_LEFT ) . '</span></span>';
		$html .= '<h3>' . albato_e( $s['title'] ) . '</h3>';
		$html .= $compact ? '' : '<p>' . albato_e( $s['short'] ) . '</p>';
		$html .= '<span class="al-service-card__more">Mehr erfahren ' . albato_icon( 'arrow', 16 ) . '</span>';
		$html .= '</a>';
	}
	$html .= '</div>';
	return $html;
}

/**
 * Complete service page.
 *
 * @param string $slug Service slug.
 */
function albato_render_service_page( $slug ) {
	$all = albato_services();
	if ( ! isset( $all[ $slug ] ) ) {
		return '';
	}
	$s   = $all[ $slug ];
	$pos = array_search( $slug, array_keys( $all ), true ) + 1;

	$aside  = '<div class="al-card al-card--glass al-glance">';
	$aside .= '<p class="al-mono al-glance__label">Auf einen Blick</p>';
	if ( ! empty( $s['tech'] ) ) {
		$aside .= '<p class="al-glance__title">Technologien</p><ul class="al-chips">';
		foreach ( $s['tech'] as $t ) {
			$aside .= '<li class="al-chip">' . albato_e( $t ) . '</li>';
		}
		$aside .= '</ul>';
	}
	if ( ! empty( $s['ref'] ) ) {
		$aside .= '<p class="al-glance__title">Referenz</p><p class="al-glance__text">' . albato_e( $s['ref'] ) . '</p>';
	}
	$aside .= '<p class="al-glance__title">Zusammenarbeit</p><p class="al-glance__text">Kurzberatung, Festpreisprojekt oder Team. <a href="/zusammenarbeit/">Modelle ansehen</a></p>';
	$aside .= '</div>';

	$out = albato_page_hero(
		array(
			'crumbs'  => array( array( 'Leistungen', '/leistungen/' ), array( $s['title'], null ) ),
			'icon'    => $s['icon'],
			'eyebrow' => str_pad( (string) $pos, 2, '0', STR_PAD_LEFT ) . ' · ' . $s['title'],
			'h1'      => $s['h1'],
			'intro'   => $s['intro'],
			'buttons' => array( array( 'Projekt anfragen', '/kontakt/' ), array( 'Alle Leistungen', '/leistungen/', 'ghost' ) ),
			'aside'   => $aside,
		)
	);

	foreach ( $s['lists'] as $n => $list ) {
		$html = albato_heading( '', $list['title'] ) . albato_feature_grid( $list['items'] );
		$out .= albato_section( $html, 0 === $n % 2 ? 'al-section' : 'al-section al-section--alt' );
	}

	if ( ! empty( $s['steps'] ) ) {
		$steps = array();
		foreach ( $s['steps'] as $st ) {
			$steps[] = array( $st, '' );
		}
		$out .= albato_section( albato_heading( 'Vorgehen', 'So entsteht Ihre Automatisierung' ) . albato_steps_html( $steps ), 'al-section al-section--alt' );
	}

	if ( ! empty( $s['notes'] ) ) {
		$html = '<div class="alignwide al-notes">';
		foreach ( $s['notes'] as $note ) {
			$html .= '<div class="al-note al-reveal"><p class="al-mono al-note__label">' . albato_e( $note[0] ) . '</p><p class="al-note__text">' . albato_e( $note[1] ) . '</p></div>';
		}
		$html .= '</div>';
		$out  .= albato_section( $html, 'al-section al-section--tight' );
	}

	$out .= albato_section( albato_heading( 'FAQ', 'Häufige Fragen' ) . albato_faq( $s['faq'] ), 'al-section' );
	$out .= albato_cta( $s['cta'] );
	$out .= albato_section( albato_heading( 'Weitere Leistungen', 'Das könnte Sie auch interessieren' ) . albato_service_cards( $slug, true ), 'al-section al-section--alt' );
	return $out;
}

/**
 * SteuerAssist block (home, Projekte, Über uns). The link appears once a URL is set.
 */
function albato_product_block() {
	$d     = albato_business_data();
	$url   = isset( $d['steuerassist_url'] ) ? $d['steuerassist_url'] : '';
	$html  = '<div id="produkt" class="alignwide al-card al-product al-reveal">';
	$html .= '<div class="al-product__text"><p class="al-mono al-eyebrow al-eyebrow--violet">Eigenes Produkt</p><h2>SteuerAssist</h2>';
	$html .= '<p>Unsere eigene KI-Plattform für Steuerunterlagen, als Web-App und mobile App. Chatbot, RAG-Wissenssystem, OCR und KI-gesteuertes Audit arbeiten darin zusammen.</p>';
	if ( $url ) {
		$html .= '<p><a class="al-link-strong" href="' . esc_url( $url ) . '" rel="noopener">Zur SteuerAssist-Website ↗</a></p>';
	}
	$html .= '</div><ul class="al-product__tags">';
	foreach ( array( 'Chatbot', 'RAG', 'OCR', 'KI-Audit' ) as $t ) {
		$html .= '<li>' . esc_html( $t ) . '</li>';
	}
	$html .= '</ul></div>';
	return $html;
}

/**
 * Placeholder replaced per request with a signed timestamp (see inc/inquiry.php).
 */
function albato_inquiry_form() {
	$services = array();
	foreach ( albato_services() as $s ) {
		$services[] = $s['title'];
	}
	$services[] = 'Kurzberatung';
	$services[] = 'Weiß ich noch nicht';

	$opts = '<option value="">Bitte wählen</option>';
	foreach ( $services as $s ) {
		$opts .= '<option>' . albato_e( $s ) . '</option>';
	}
	$times = '<option value="">Bitte wählen</option><option>Sofort</option><option>In 1 bis 3 Monaten</option><option>Später</option>';

	$html  = '<form id="formular" class="al-form al-card" method="post" action="/wp-admin/admin-post.php" data-al-inquiry novalidate>';
	$html .= '<input type="hidden" name="action" value="albato_anfrage"><input type="hidden" name="al_t" value="%%ALBATO_TOKEN%%">';
	$html .= '<div class="al-hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>';
	$html .= '%%ALBATO_NOTICE%%';
	$html .= '<div class="al-field al-field--full"><label for="al-message">Worum geht es? <span aria-hidden="true">*</span></label><textarea id="al-message" name="message" rows="5" required maxlength="4000" placeholder="Beschreiben Sie kurz Ihr Vorhaben oder Ihre Frage."></textarea></div>';
	$html .= '<div class="al-field"><label for="al-service">Welche Leistung passt am ehesten?</label><select id="al-service" name="service">' . $opts . '</select></div>';
	$html .= '<div class="al-field"><label for="al-time">Gewünschter Zeitraum</label><select id="al-time" name="timeframe">' . $times . '</select></div>';
	$html .= '<div class="al-field"><label for="al-name">Name <span aria-hidden="true">*</span></label><input id="al-name" name="name" type="text" required maxlength="120" autocomplete="name"></div>';
	$html .= '<div class="al-field"><label for="al-company">Firma</label><input id="al-company" name="company" type="text" maxlength="160" autocomplete="organization"></div>';
	$html .= '<div class="al-field"><label for="al-email">E-Mail <span aria-hidden="true">*</span></label><input id="al-email" name="email" type="email" required maxlength="160" autocomplete="email"></div>';
	$html .= '<div class="al-field"><label for="al-phone">Telefon (optional)</label><input id="al-phone" name="phone" type="tel" maxlength="60" autocomplete="tel"></div>';
	$html .= '<div class="al-field al-field--full al-check"><input id="al-consent" name="consent" type="checkbox" value="1" required><label for="al-consent">Ich bin einverstanden, dass meine Angaben zur Bearbeitung der Anfrage gespeichert werden. Mehr dazu in der <a href="/datenschutz/">Datenschutzerklärung</a>. <span aria-hidden="true">*</span></label></div>';
	$html .= '<div class="al-field al-field--full al-form__submit"><button class="al-btn" type="submit">Anfrage senden</button><span class="al-form__hint">Kostenlos und unverbindlich</span></div>';
	$html .= '</form>';
	return $html;
}
