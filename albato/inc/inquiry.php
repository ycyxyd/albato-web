<?php
/**
 * Inquiries from the contact form and the Anfrage-Assistent.
 * Every inquiry is stored as a private post (type albato_anfrage) and sent by e-mail.
 * Spam protection: honeypot, signed time token, rate limit per IP hash.
 *
 * @package Albato
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Private post type "Anfragen" (only visible in wp-admin).
 */
add_action(
	'init',
	function () {
		register_post_type(
			'albato_anfrage',
			array(
				'labels'          => array(
					'name'          => 'Anfragen',
					'singular_name' => 'Anfrage',
					'menu_name'     => 'Anfragen',
					'all_items'     => 'Alle Anfragen',
					'edit_item'     => 'Anfrage ansehen',
				),
				'public'          => false,
				'show_ui'         => true,
				'show_in_menu'    => true,
				'show_in_rest'    => false,
				'menu_icon'       => 'dashicons-email-alt',
				'menu_position'   => 25,
				'supports'        => array( 'title', 'editor' ),
				'capability_type' => 'post',
				'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'    => true,
			)
		);
	}
);

/**
 * Signed timestamp: "time.hash".
 */
function albato_inquiry_token() {
	$t = time();
	return $t . '.' . substr( wp_hash( 'albato_anfrage|' . $t ), 0, 20 );
}

/**
 * Check token: valid signature, at least 3 seconds and at most 2 days old.
 *
 * @param string $token Token.
 */
function albato_inquiry_token_ok( $token ) {
	if ( ! is_string( $token ) || ! preg_match( '/^(\d{9,11})\.([a-f0-9]{20})$/', $token, $m ) ) {
		return false;
	}
	$t = (int) $m[1];
	if ( ! hash_equals( substr( wp_hash( 'albato_anfrage|' . $t ), 0, 20 ), $m[2] ) ) {
		return false;
	}
	$age = time() - $t;
	return $age >= 3 && $age <= 2 * DAY_IN_SECONDS;
}

/**
 * Fill the token placeholder in the contact form on every request.
 */
add_filter(
	'render_block',
	function ( $content, $block ) {
		if ( 'core/html' === $block['blockName'] && false !== strpos( $content, '%%ALBATO_TOKEN%%' ) ) {
			$content = str_replace( '%%ALBATO_TOKEN%%', esc_attr( albato_inquiry_token() ), $content );
		}
		if ( 'core/html' === $block['blockName'] && false !== strpos( $content, '%%ALBATO_NOTICE%%' ) ) {
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
			$state = isset( $_GET['anfrage'] ) ? sanitize_key( wp_unslash( $_GET['anfrage'] ) ) : '';
			if ( 'ok' === $state ) {
				$notice = '<p class="al-form__notice is-ok" role="status" aria-live="polite">Danke, Ihre Anfrage ist angekommen. Wir melden uns per E-Mail und vereinbaren einen Termin für die telefonische Beratung.</p>';
			} elseif ( 'fehler' === $state ) {
				$notice = '<p class="al-form__notice is-error" role="status" aria-live="polite">Die Anfrage konnte nicht gesendet werden. Bitte prüfen Sie Ihre Angaben oder schreiben Sie an ' . esc_html( albato_contact_email() ) . '.</p>';
			} else {
				$notice = '<p class="al-form__notice" role="status" aria-live="polite" hidden></p>';
			}
			$content = str_replace( '%%ALBATO_NOTICE%%', $notice, $content );
		}
		return $content;
	},
	10,
	2
);

/**
 * Error messages in the visitor's language.
 *
 * @param string $key  Message key.
 * @param string $lang de|en|zh.
 */
function albato_inquiry_msg( $key, $lang ) {
	$m = array(
		'token'   => array( 'de' => 'Bitte laden Sie die Seite neu und senden Sie die Anfrage noch einmal.', 'en' => 'Please reload the page and send the enquiry again.', 'zh' => '请刷新页面后重新发送。' ),
		'fields'  => array( 'de' => 'Bitte füllen Sie Name, E-Mail und Ihre Nachricht aus.', 'en' => 'Please enter your name, email and message.', 'zh' => '请填写姓名、电子邮件和留言。' ),
		'consent' => array( 'de' => 'Bitte bestätigen Sie die Einwilligung zur Speicherung Ihrer Angaben.', 'en' => 'Please confirm your consent to storing your details.', 'zh' => '请勾选同意保存您的信息。' ),
		'rate'    => array( 'de' => 'Zu viele Anfragen in kurzer Zeit. Bitte schreiben Sie uns direkt per E-Mail.', 'en' => 'Too many enquiries in a short time. Please email us directly.', 'zh' => '短时间内提交次数过多，请直接发邮件给我们。' ),
	);
	return isset( $m[ $key ][ $lang ] ) ? $m[ $key ][ $lang ] : $m[ $key ]['de'];
}

/**
 * Process one inquiry.
 *
 * @param array $in Raw input.
 * @return true|WP_Error
 */
function albato_handle_inquiry( $in ) {
	$lang = isset( $in['lang'] ) && in_array( $in['lang'], array( 'de', 'en', 'zh' ), true ) ? $in['lang'] : 'de';
	if ( ! empty( $in['website'] ) ) {
		return true; // Honeypot filled: pretend success, store nothing.
	}
	if ( ! albato_inquiry_token_ok( isset( $in['al_t'] ) ? $in['al_t'] : '' ) ) {
		return new WP_Error( 'albato_token', albato_inquiry_msg( 'token', $lang ) );
	}

	$f = array();
	foreach ( array( 'name', 'company', 'email', 'phone', 'service', 'timeframe' ) as $k ) {
		$f[ $k ] = isset( $in[ $k ] ) ? sanitize_text_field( wp_unslash( $in[ $k ] ) ) : '';
	}
	$f['message'] = isset( $in['message'] ) ? sanitize_textarea_field( wp_unslash( $in['message'] ) ) : '';
	$f['email']   = sanitize_email( $f['email'] );
	$consent      = ! empty( $in['consent'] );

	if ( '' === $f['name'] || '' === $f['message'] || ! is_email( $f['email'] ) ) {
		return new WP_Error( 'albato_fields', albato_inquiry_msg( 'fields', $lang ) );
	}
	if ( ! $consent ) {
		return new WP_Error( 'albato_consent', albato_inquiry_msg( 'consent', $lang ) );
	}
	foreach ( array( 'name' => 120, 'company' => 160, 'email' => 160, 'phone' => 60, 'service' => 80, 'timeframe' => 40, 'message' => 4000 ) as $k => $max ) {
		$f[ $k ] = mb_substr( $f[ $k ], 0, $max );
	}

	// Rate limit: 5 inquiries per hour per IP (only a hash is kept, for one hour).
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'albato_rl_' . md5( wp_hash( $ip ) );
	$cnt = (int) get_transient( $key );
	if ( $cnt >= 5 ) {
		return new WP_Error( 'albato_rate', albato_inquiry_msg( 'rate', $lang ) );
	}
	set_transient( $key, $cnt + 1, HOUR_IN_SECONDS );

	$lines = array(
		'Name: ' . $f['name'],
		'Firma: ' . ( $f['company'] ? $f['company'] : '-' ),
		'E-Mail: ' . $f['email'],
		'Telefon: ' . ( $f['phone'] ? $f['phone'] : '-' ),
		'Leistung: ' . ( $f['service'] ? $f['service'] : '-' ),
		'Zeitraum: ' . ( $f['timeframe'] ? $f['timeframe'] : '-' ),
		'Quelle: ' . ( ! empty( $in['source'] ) ? sanitize_text_field( wp_unslash( $in['source'] ) ) : 'Kontaktformular' ),
		'Sprache: ' . strtoupper( $lang ),
		'Einwilligung zur Speicherung: ja (' . wp_date( 'd.m.Y H:i' ) . ')',
		'',
		$f['message'],
	);
	$body  = implode( "\n", $lines );
	$title = 'Anfrage von ' . $f['name'] . ( $f['company'] ? ' (' . $f['company'] . ')' : '' );

	wp_insert_post(
		array(
			'post_type'    => 'albato_anfrage',
			'post_status'  => 'private',
			'post_title'   => $title,
			'post_content' => esc_html( $body ),
		)
	);

	// Inquiries go to the business mailbox (readable in Plesk webmail); a reply goes straight to the sender.
	$to      = apply_filters( 'albato_inquiry_recipient', albato_contact_email() );
	$host    = wp_parse_url( home_url(), PHP_URL_HOST );
	$headers = array(
		'From: Albato SoftIT Website <wordpress@' . preg_replace( '/^www\./', '', (string) $host ) . '>',
		'Reply-To: ' . str_replace( array( "\r", "\n", '<', '>' ), '', $f['name'] ) . ' <' . $f['email'] . '>',
	);
	$sent    = wp_mail( $to, '[albato.de] ' . $title, $body, $headers );
	if ( ! $sent ) {
		// Fallback: the inquiry is stored anyway; also try the WordPress admin address.
		wp_mail( get_option( 'admin_email' ), '[albato.de] ' . $title, $body, $headers );
	}

	return true;
}

/**
 * REST endpoint for the JS form and the Anfrage-Assistent.
 */
add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'albato/v1',
			'/anfrage',
			array(
				'methods'             => 'POST',
				'permission_callback' => '__return_true',
				'callback'            => function ( WP_REST_Request $req ) {
					$res = albato_handle_inquiry( $req->get_params() );
					if ( is_wp_error( $res ) ) {
						return new WP_REST_Response( array( 'ok' => false, 'message' => $res->get_error_message() ), 400 );
					}
					return new WP_REST_Response( array( 'ok' => true ), 200 );
				},
			)
		);
	}
);

/**
 * Fallback without JavaScript: classic form post to admin-post.php.
 */
function albato_inquiry_post_fallback() {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- public form, protected by signed token.
	$res  = albato_handle_inquiry( $_POST );
	$lang = isset( $_POST['lang'] ) ? sanitize_key( wp_unslash( $_POST['lang'] ) ) : 'de';
	$back = home_url( in_array( $lang, array( 'en', 'zh' ), true ) ? '/' . $lang . '/' : '/kontakt/' );
	$url  = is_wp_error( $res ) ? add_query_arg( 'anfrage', 'fehler', $back ) : add_query_arg( 'anfrage', 'ok', $back );
	wp_safe_redirect( $url . '#formular' );
	exit;
}
add_action( 'admin_post_nopriv_albato_anfrage', 'albato_inquiry_post_fallback' );
add_action( 'admin_post_albato_anfrage', 'albato_inquiry_post_fallback' );

/**
 * Data for the front end script.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		$data = array(
			'endpoint' => esc_url_raw( rest_url( 'albato/v1/anfrage' ) ),
			'token'    => albato_inquiry_token(),
			'email'    => albato_contact_email(),
			'services' => array_values( wp_list_pluck( albato_services(), 'title' ) ),
		);
		wp_add_inline_script( 'albato-main', 'window.albatoInquiry = ' . wp_json_encode( $data ) . ';', 'before' );
	},
	20
);
