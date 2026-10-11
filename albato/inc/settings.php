<?php
/**
 * Settings page "Einstellungen > Albato": business details that change without code.
 * Values here override the defaults in albato_business_data().
 *
 * @package Albato
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Field definitions: option key => [label, type, help].
 */
function albato_settings_fields() {
	return array(
		'albato_inquiry_email'    => array( 'E-Mail für Anfragen', 'email', 'Hierhin gehen Kontaktformular und Anfrage-Assistent. Standard: info@albato.de' ),
		'albato_phone'            => array( 'Telefon (geschäftlich)', 'text', 'Erscheint in Impressum, Kontakt und strukturierten Daten, z. B. +49 231 1234567' ),
		'albato_vat_id'           => array( 'USt-IdNr.', 'text', 'Erscheint im Impressum, sobald eingetragen.' ),
		'albato_steuerassist_url' => array( 'SteuerAssist-Website', 'url', 'Link im Produkt-Block auf Startseite, Projekte und Über uns.' ),
		'albato_whatsapp'         => array( 'WhatsApp-Nummer', 'text', 'Internationales Format, z. B. +49 176 12345678. Aktiviert den WhatsApp-Kontakt am rechten Rand.' ),
		'albato_wechat_id'        => array( 'WeChat-ID', 'text', 'Optional, wird unter dem QR-Code angezeigt.' ),
		'albato_wechat_qr'        => array( 'WeChat-QR-Code (Bild-URL)', 'media', 'Bild in der Mediathek hochladen und hier auswählen. Aktiviert den WeChat-Kontakt am rechten Rand.' ),
		'_ai'                     => array( 'KI-Assistent (Website-Chat und Telegram)', 'section', 'Der Assistent beantwortet Fragen zu Leistungen und Zusammenarbeit. Er hat keinen Zugriff auf E-Mails, Daten oder Einstellungen und kann nur Text antworten.' ),
		'albato_ai_preset'        => array( 'Anbieter', 'select', 'Cloudflare: Konto-ID und API-Token (Vorlage „Workers AI“) aus dash.cloudflare.com. Das Gratis-Kontingent reicht für etwa 150 Antworten am Tag, danach pausiert der Assistent bis zum nächsten Tag. Es entstehen keine Kosten.' ),
		'albato_ai_account'       => array( 'Cloudflare-Konto-ID', 'text', 'Nur für Cloudflare. 32 Zeichen, steht im Cloudflare-Dashboard rechts unter „Account ID“.' ),
		'albato_ai_key'           => array( 'API-Schlüssel', 'secret', 'Wird verschlüsselt gespeichert und nie angezeigt. Leer lassen = unverändert, „-“ = löschen.' ),
		'albato_ai_model'         => array( 'Modell', 'text', 'Leer lassen für den Standard des Anbieters. Cloudflare: @cf/mistralai/mistral-small-3.1-24b-instruct' ),
		'albato_ai_base'          => array( 'API-Adresse (nur Benutzerdefiniert)', 'url', 'OpenAI-kompatible Basis-URL, z. B. https://api.example.eu/v1' ),
		'albato_ai_provider'      => array( 'Anbieter für die Datenschutzerklärung (nur Benutzerdefiniert)', 'text', 'Name und Sitz des Anbieters, z. B. „Beispiel GmbH, Berlin“.' ),
		'albato_ai_cap'           => array( 'Höchstzahl Antworten pro Tag', 'number', 'Schutz vor Missbrauch und Kosten. Standard: 300' ),
		'albato_ai_web'           => array( 'Website-Chat', 'checkbox', 'KI-Assistent im Chatfenster („Projekt anfragen“ unten rechts) anbieten.' ),
		'albato_tg_token'         => array( 'Telegram-Bot-Token', 'secret', 'Von @BotFather. Wird verschlüsselt gespeichert. Danach unten „Telegram verbinden“ klicken. Nur auf albato.de verbinden, nicht auf staging (ein Bot hat nur eine Webhook-Adresse).' ),
	);
}

/**
 * Options for select fields.
 *
 * @param string $key Option name.
 */
function albato_settings_choices( $key ) {
	if ( 'albato_ai_preset' === $key && function_exists( 'albato_ai_presets' ) ) {
		return wp_list_pluck( albato_ai_presets(), 'label' );
	}
	return array();
}

add_action(
	'admin_init',
	function () {
		foreach ( albato_settings_fields() as $key => $f ) {
			if ( 'section' === $f[1] ) {
				continue;
			}
			$sanitize = 'sanitize_text_field';
			if ( 'email' === $f[1] ) {
				$sanitize = 'sanitize_email';
			} elseif ( 'url' === $f[1] || 'media' === $f[1] ) {
				$sanitize = 'esc_url_raw';
			} elseif ( 'number' === $f[1] ) {
				$sanitize = 'absint';
			} elseif ( 'checkbox' === $f[1] ) {
				$sanitize = function ( $v ) {
					return $v ? '1' : '';
				};
			} elseif ( 'select' === $f[1] ) {
				$sanitize = function ( $v ) use ( $key ) {
					$v = sanitize_key( (string) $v );
					return array_key_exists( $v, albato_settings_choices( $key ) ) ? $v : '';
				};
			} elseif ( 'secret' === $f[1] ) {
				$sanitize = albato_secret_sanitizer( $key );
			}
			register_setting( 'albato_settings', $key, array( 'type' => 'string', 'sanitize_callback' => $sanitize, 'default' => '' ) );
		}
	}
);

add_action(
	'admin_menu',
	function () {
		add_options_page( 'Albato', 'Albato', 'manage_options', 'albato', 'albato_settings_page' );
	}
);

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		if ( 'settings_page_albato' === $hook ) {
			wp_enqueue_media();
		}
	}
);

/**
 * Render the settings page.
 */
function albato_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	echo '<div class="wrap"><h1>Albato: Firmendaten, Kontakt und KI-Assistent</h1>';
	$status = get_transient( 'albato_settings_status' );
	if ( $status ) {
		delete_transient( 'albato_settings_status' );
		echo '<div class="notice notice-info"><p>' . esc_html( $status ) . '</p></div>';
	}
	echo '<p>Leere Felder blenden die zugehörigen Elemente auf der Website aus.</p>';
	echo '<form method="post" action="options.php">';
	settings_fields( 'albato_settings' );
	echo '<table class="form-table" role="presentation">';
	foreach ( albato_settings_fields() as $key => $f ) {
		if ( 'section' === $f[1] ) {
			echo '</table><h2>' . esc_html( $f[0] ) . '</h2><p>' . esc_html( $f[2] ) . '</p><table class="form-table" role="presentation">';
			continue;
		}
		$val = get_option( $key, '' );
		echo '<tr><th scope="row"><label for="' . esc_attr( $key ) . '">' . esc_html( $f[0] ) . '</label></th><td>';
		if ( 'select' === $f[1] ) {
			$cur = '' !== $val ? $val : 'cloudflare';
			echo '<select name="' . esc_attr( $key ) . '" id="' . esc_attr( $key ) . '">';
			foreach ( albato_settings_choices( $key ) as $v => $label ) {
				echo '<option value="' . esc_attr( $v ) . '"' . selected( $cur, $v, false ) . '>' . esc_html( $label ) . '</option>';
			}
			echo '</select>';
		} elseif ( 'checkbox' === $f[1] ) {
			echo '<label><input name="' . esc_attr( $key ) . '" id="' . esc_attr( $key ) . '" type="checkbox" value="1"' . checked( '1', (string) $val, false ) . '> Aktiv</label>';
		} elseif ( 'secret' === $f[1] ) {
			$has = '' !== (string) $val && function_exists( 'albato_secret' ) && '' !== albato_secret( $key );
			echo '<input name="' . esc_attr( $key ) . '" id="' . esc_attr( $key ) . '" type="password" value="" autocomplete="new-password" class="regular-text" placeholder="' . esc_attr( $has ? 'gespeichert' : 'nicht gesetzt' ) . '">';
		} else {
			$type = 'media' === $f[1] ? 'url' : $f[1];
			echo '<input name="' . esc_attr( $key ) . '" id="' . esc_attr( $key ) . '" type="' . esc_attr( $type ) . '" value="' . esc_attr( $val ) . '" class="regular-text">';
		}
		if ( 'media' === $f[1] ) {
			echo ' <button type="button" class="button" data-albato-media="' . esc_attr( $key ) . '">Aus Mediathek wählen</button>';
			if ( $val ) {
				echo '<p><img src="' . esc_url( $val ) . '" alt="" style="max-width:140px;height:auto;margin-top:8px;border:1px solid #ddd"></p>';
			}
		}
		echo '<p class="description">' . esc_html( $f[2] ) . '</p></td></tr>';
	}
	echo '</table>';
	submit_button( 'Speichern' );
	echo '</form>';

	if ( function_exists( 'albato_ai_ready' ) ) {
		$ready = albato_ai_ready();
		$tg    = (string) get_option( 'albato_tg_username', '' );
		echo '<h2>Status</h2><table class="form-table" role="presentation">';
		echo '<tr><th>KI-Anbieter</th><td>' . ( $ready ? 'eingerichtet' : 'unvollständig (Anbieter, Konto-ID bzw. API-Adresse und API-Schlüssel nötig)' ) . '</td></tr>';
		echo '<tr><th>Website-Chat</th><td>' . ( albato_ai_web_active() ? 'aktiv' : 'aus' ) . '</td></tr>';
		echo '<tr><th>Telegram</th><td>' . ( $tg ? 'verbunden: <a href="' . esc_url( 'https://t.me/' . $tg ) . '" target="_blank" rel="noopener">@' . esc_html( $tg ) . '</a>' : 'nicht verbunden' ) . '</td></tr>';
		$err = (string) get_option( 'albato_ai_last_error', '' );
		if ( $err ) {
			echo '<tr><th>Letzter Fehler</th><td><code>' . esc_html( $err ) . '</code></td></tr>';
		}
		echo '<tr><th>Antworten heute</th><td>' . (int) get_transient( 'albato_ai_day_' . gmdate( 'Ymd' ) ) . '</td></tr>';
		echo '</table>';
		$btn = function ( $do, $label, $primary = false ) {
			echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="display:inline-block;margin-right:8px">';
			echo '<input type="hidden" name="action" value="albato_telegram"><input type="hidden" name="do" value="' . esc_attr( $do ) . '">';
			wp_nonce_field( 'albato_telegram' );
			submit_button( $label, $primary ? 'primary' : 'secondary', 'submit', false );
			echo '</form>';
		};
		$btn( 'test', 'KI-Verbindung testen' );
		$btn( 'connect', 'Telegram verbinden', true );
		if ( $tg ) {
			$btn( 'disconnect', 'Telegram trennen' );
		}
	}
	echo '</div>';
	?>
	<script>
	document.querySelectorAll('[data-albato-media]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var frame = wp.media({ title: 'Bild wählen', library: { type: 'image' }, multiple: false });
			frame.on('select', function () {
				var a = frame.state().get('selection').first().toJSON();
				document.getElementById(btn.getAttribute('data-albato-media')).value = a.url;
			});
			frame.open();
		});
	});
	</script>
	<?php
}

/**
 * Options override the code defaults.
 */
add_filter(
	'albato_business_data',
	function ( $d ) {
		$map = array(
			'albato_phone'            => 'telephone',
			'albato_vat_id'           => 'vat_id',
			'albato_steuerassist_url' => 'steuerassist_url',
			'albato_whatsapp'         => 'whatsapp',
			'albato_wechat_id'        => 'wechat_id',
			'albato_wechat_qr'        => 'wechat_qr',
		);
		foreach ( $map as $opt => $key ) {
			$v = (string) get_option( $opt, '' );
			if ( '' !== $v ) {
				$d[ $key ] = $v;
			} elseif ( ! isset( $d[ $key ] ) ) {
				$d[ $key ] = '';
			}
		}
		return $d;
	},
	5
);

add_filter(
	'albato_inquiry_recipient',
	function ( $to ) {
		$v = (string) get_option( 'albato_inquiry_email', '' );
		return is_email( $v ) ? $v : $to;
	}
);

/**
 * Link to the settings page from the themes screen.
 */
add_filter(
	'theme_action_links',
	function ( $actions, $theme ) {
		if ( 'albato' === $theme->get_stylesheet() ) {
			$actions['settings'] = '<a href="' . esc_url( admin_url( 'options-general.php?page=albato' ) ) . '">Einstellungen</a>';
		}
		return $actions;
	},
	10,
	2
);
