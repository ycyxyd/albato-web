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
		'albato_ai_provider'      => array( 'KI-Assistent: Anbieter', 'text', 'Erst eintragen, wenn der Chatbot (AI Engine) aktiv ist, z. B. „Anthropic PBC, San Francisco, USA“. Ergänzt automatisch die Datenschutzerklärung.' ),
	);
}

add_action(
	'admin_init',
	function () {
		foreach ( albato_settings_fields() as $key => $f ) {
			$sanitize = 'sanitize_text_field';
			if ( 'email' === $f[1] ) {
				$sanitize = 'sanitize_email';
			} elseif ( 'url' === $f[1] || 'media' === $f[1] ) {
				$sanitize = 'esc_url_raw';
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
	echo '<div class="wrap"><h1>Albato: Firmendaten und Kontakt</h1>';
	echo '<p>Leere Felder blenden die zugehörigen Elemente auf der Website aus.</p>';
	echo '<form method="post" action="options.php">';
	settings_fields( 'albato_settings' );
	echo '<table class="form-table" role="presentation">';
	foreach ( albato_settings_fields() as $key => $f ) {
		$val  = get_option( $key, '' );
		$type = 'media' === $f[1] ? 'url' : $f[1];
		echo '<tr><th scope="row"><label for="' . esc_attr( $key ) . '">' . esc_html( $f[0] ) . '</label></th><td>';
		echo '<input name="' . esc_attr( $key ) . '" id="' . esc_attr( $key ) . '" type="' . esc_attr( $type ) . '" value="' . esc_attr( $val ) . '" class="regular-text">';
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
	echo '</form></div>';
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
 * When the AI chatbot is active its bubble sits bottom right: move our own buttons up.
 */
add_filter(
	'body_class',
	function ( $classes ) {
		if ( '' !== (string) get_option( 'albato_ai_provider', '' ) ) {
			$classes[] = 'al-has-ai';
		}
		return $classes;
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
