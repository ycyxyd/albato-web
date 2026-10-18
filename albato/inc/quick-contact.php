<?php
/**
 * Quick contact at the right edge: WhatsApp, Telegram (KI-Assistent) and WeChat with QR codes.
 * Hidden by default, slides out on hover (desktop) or tap (touch).
 * Appears only when at least one channel is set (Einstellungen > Albato).
 * QR codes are rendered locally with qrcode-generator (MIT, Kazuhiko Arase); no external requests.
 *
 * @package Albato
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Channels that are configured.
 *
 * @return array{whatsapp:string,wa_url:string,tg_url:string,wechat_qr:string,wechat_id:string}
 */
function albato_quick_contact_data() {
	$d      = albato_business_data();
	$digits = preg_replace( '/\D+/', '', (string) ( $d['whatsapp'] ?? '' ) );
	if ( 0 === strpos( $digits, '00' ) ) {
		$digits = substr( $digits, 2 );
	} elseif ( 0 === strpos( $digits, '0' ) ) {
		$digits = '49' . substr( $digits, 1 ); // German national format.
	}
	return array(
		'whatsapp'  => (string) ( $d['whatsapp'] ?? '' ),
		'wa_url'    => $digits ? 'https://wa.me/' . $digits . '?text=' . rawurlencode( 'Hallo Albato SoftIT, ich habe eine Frage zu ' ) : '',
		'tg_url'    => function_exists( 'albato_telegram_url' ) ? albato_telegram_url() : '',
		'wechat_qr' => (string) ( $d['wechat_qr'] ?? '' ),
		'wechat_id' => (string) ( $d['wechat_id'] ?? '' ),
	);
}

/**
 * Whether the widget is active.
 */
function albato_quick_contact_active() {
	$q = albato_quick_contact_data();
	return '' !== $q['wa_url'] || '' !== $q['tg_url'] || '' !== $q['wechat_qr'];
}

add_action(
	'wp_enqueue_scripts',
	function () {
		if ( albato_quick_contact_active() ) {
			wp_enqueue_script( 'albato-qrcode', get_template_directory_uri() . '/assets/vendor/qrcode-generator.min.js', array(), '1.4.4', array( 'in_footer' => true, 'strategy' => 'defer' ) );
		}
	}
);

add_action(
	'wp_footer',
	function () {
		if ( is_admin() || ! albato_quick_contact_active() ) {
			return;
		}
		$q  = albato_quick_contact_data();
		$lg = function_exists( 'albato_lang' ) ? albato_lang() : 'de';
		$tx = array(
			'de' => array( 'Schnellkontakt', 'Schnellkontakt öffnen', 'Direkt schreiben', 'Chat öffnen', 'Bot öffnen', 'Mit dem Smartphone scannen. Es gelten die Datenschutzbestimmungen des jeweiligen Dienstes.' ),
			'en' => array( 'Quick contact', 'Open quick contact', 'Message us', 'Open chat', 'Open bot', 'Scan with your smartphone. The privacy terms of each service apply.' ),
			'zh' => array( '快速联系', '打开快速联系', '直接联系我们', '打开聊天', '打开机器人', '用手机扫码。适用各服务自己的隐私条款。' ),
		);
		$tx = isset( $tx[ $lg ] ) ? $tx[ $lg ] : $tx['de'];
		$wa = '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path fill="currentColor" d="M12 2.5a9.5 9.5 0 0 0-8.2 14.3L2.5 21.5l4.8-1.3A9.5 9.5 0 1 0 12 2.5zm0 17.3a7.8 7.8 0 0 1-4-1.1l-.3-.2-2.8.8.8-2.7-.2-.3A7.8 7.8 0 1 1 12 19.8zm4.3-5.8c-.2-.1-1.4-.7-1.6-.8s-.4-.1-.5.1-.6.8-.8 1-.3.2-.5.1a6.4 6.4 0 0 1-3.2-2.8c-.2-.4.2-.4.7-1.3.1-.2 0-.3 0-.4l-.7-1.7c-.2-.5-.4-.4-.5-.4h-.5a.9.9 0 0 0-.7.3 2.8 2.8 0 0 0-.9 2.1 4.9 4.9 0 0 0 1 2.6 11.2 11.2 0 0 0 4.3 3.8c1.6.7 2.2.7 3 .6a2.6 2.6 0 0 0 1.7-1.2 2.1 2.1 0 0 0 .1-1.2c0-.1-.2-.2-.4-.3z"/></svg>';
		$tg = '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path fill="currentColor" d="M21.4 3.6 2.9 10.8c-1.3.5-1.2 1.2-.2 1.5l4.7 1.5 1.8 5.6c.2.6.4.8.8.8s.6-.2.9-.5l2.3-2.2 4.8 3.5c.9.5 1.5.2 1.7-.8l3.1-14.7c.3-1.3-.5-1.9-1.4-1.6zM9.6 14.2l-.4 4-1.4-4.6L18.6 7z"/></svg>';
		$wc = '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path fill="currentColor" d="M9.3 4C5.3 4 2 6.7 2 10.1c0 1.9 1 3.6 2.7 4.7l-.7 2 2.4-1.2c.8.2 1.7.4 2.6.4h.6a5 5 0 0 1-.2-1.4c0-3.2 3.1-5.8 6.9-5.8h.5C16 6.1 13 4 9.3 4zM6.9 7.7a.9.9 0 1 1 0 1.8.9.9 0 0 1 0-1.8zm4.8 0a.9.9 0 1 1 0 1.8.9.9 0 0 1 0-1.8zM22 14.6c0-2.8-2.8-5.1-6.2-5.1s-6.2 2.3-6.2 5.1 2.8 5.1 6.2 5.1c.7 0 1.4-.1 2-.3l2 1-.5-1.7c1.6-1 2.7-2.4 2.7-4.1zm-8.2-.9a.8.8 0 1 1 0-1.5.8.8 0 0 1 0 1.5zm4 0a.8.8 0 1 1 0-1.5.8.8 0 0 1 0 1.5z"/></svg>';

		echo '<aside class="al-quick" aria-label="' . esc_attr( $tx[0] ) . '" data-al-quick>';
		echo '<button type="button" class="al-quick__tab" aria-expanded="false" aria-controls="al-quick-panel"><span class="screen-reader-text">' . esc_html( $tx[1] ) . '</span>';
		if ( $q['wa_url'] ) {
			echo '<span class="al-quick__icon al-quick__icon--wa">' . $wa . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG.
		}
		if ( $q['tg_url'] ) {
			echo '<span class="al-quick__icon al-quick__icon--tg">' . $tg . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG.
		}
		if ( $q['wechat_qr'] ) {
			echo '<span class="al-quick__icon al-quick__icon--wc">' . $wc . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG.
		}
		echo '</button><div class="al-quick__panel" id="al-quick-panel"><p class="al-quick__title">' . esc_html( $tx[2] ) . '</p><div class="al-quick__items">';
		if ( $q['wa_url'] ) {
			echo '<div class="al-quick__item"><p class="al-mono al-quick__label"><span class="al-quick__icon al-quick__icon--wa">' . $wa . '</span>WhatsApp</p>'; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG.
			echo '<div class="al-quick__qr" data-al-qr="' . esc_attr( $q['wa_url'] ) . '" role="img" aria-label="QR-Code für WhatsApp"></div>';
			echo '<a class="al-btn al-quick__btn" href="' . esc_url( $q['wa_url'] ) . '" target="_blank" rel="noopener nofollow">' . esc_html( $tx[3] ) . '</a></div>';
		}
		if ( $q['tg_url'] ) {
			echo '<div class="al-quick__item"><p class="al-mono al-quick__label"><span class="al-quick__icon al-quick__icon--tg">' . $tg . '</span>Telegram · KI</p>'; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG.
			echo '<div class="al-quick__qr" data-al-qr="' . esc_attr( $q['tg_url'] ) . '" role="img" aria-label="QR-Code für den Telegram-Assistenten"></div>';
			echo '<a class="al-btn al-quick__btn al-quick__btn--tg" href="' . esc_url( $q['tg_url'] ) . '" target="_blank" rel="noopener nofollow">' . esc_html( $tx[4] ) . '</a></div>';
		}
		if ( $q['wechat_qr'] ) {
			echo '<div class="al-quick__item"><p class="al-mono al-quick__label"><span class="al-quick__icon al-quick__icon--wc">' . $wc . '</span>WeChat</p>'; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG.
			echo '<div class="al-quick__qr al-quick__qr--img"><img src="' . esc_url( $q['wechat_qr'] ) . '" alt="QR-Code für WeChat" loading="lazy" width="160" height="160"></div>';
			if ( $q['wechat_id'] ) {
				echo '<p class="al-quick__id">ID: <strong>' . esc_html( $q['wechat_id'] ) . '</strong></p>';
			}
			echo '</div>';
		}
		echo '</div><p class="al-quick__note">' . esc_html( $tx[5] ) . '</p></div></aside>';
	},
	20
);
