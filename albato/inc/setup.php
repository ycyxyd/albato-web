<?php
/**
 * One-time site setup when the theme is activated: pages, permalinks, tagline.
 * Existing pages with the same slug are kept as they are.
 *
 * @package Albato
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Pages the theme expects. The content comes from the templates page-{slug}.html.
 *
 * @return array [slug => [title, parent slug]]
 */
function albato_expected_pages() {
	$pages = array(
		'leistungen'     => array( 'Leistungen', '' ),
		'zusammenarbeit' => array( 'Zusammenarbeit', '' ),
		'projekte'       => array( 'Projekte', '' ),
		'ueber-uns'      => array( 'Über uns', '' ),
		'kontakt'        => array( 'Kontakt', '' ),
		'impressum'      => array( 'Impressum', '' ),
		'datenschutz'    => array( 'Datenschutz', '' ),
		'en'             => array( 'Private AI (English)', '' ),
		'zh'             => array( '私有 AI（中文）', '' ),
	);
	foreach ( albato_services() as $slug => $s ) {
		$pages[ $slug ] = array( wp_specialchars_decode( $s['title'] ), 'leistungen' );
	}
	return $pages;
}

/**
 * Create missing pages and return a report.
 *
 * @return array
 */
function albato_ensure_pages() {
	$report = array();
	foreach ( albato_expected_pages() as $slug => $info ) {
		$path     = $info[1] ? $info[1] . '/' . $slug : $slug;
		$existing = get_page_by_path( $path, OBJECT, 'page' );
		if ( $existing ) {
			if ( 'publish' !== $existing->post_status ) {
				wp_update_post( array( 'ID' => $existing->ID, 'post_status' => 'publish' ) );
			}
			$report[ $path ] = 'vorhanden (' . $existing->ID . ')';
			continue;
		}
		$parent = 0;
		if ( $info[1] ) {
			$p      = get_page_by_path( $info[1], OBJECT, 'page' );
			$parent = $p ? $p->ID : 0;
		}
		$id              = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $info[0],
				'post_name'    => $slug,
				'post_parent'  => $parent,
				'post_content' => '<!-- wp:paragraph --><p>Der Inhalt dieser Seite kommt aus dem Theme (Vorlage page-' . esc_html( $slug ) . ').</p><!-- /wp:paragraph -->',
				'menu_order'   => 0,
			)
		);
		$report[ $path ] = is_wp_error( $id ) ? 'Fehler: ' . $id->get_error_message() : 'angelegt (' . $id . ')';
	}
	return $report;
}

add_action(
	'after_switch_theme',
	function () {
		albato_ensure_pages();
		if ( '' === (string) get_option( 'permalink_structure' ) ) {
			update_option( 'permalink_structure', '/%postname%/' );
		}
		if ( '' === (string) get_option( 'blogdescription' ) || 'Just another WordPress site' === get_option( 'blogdescription' ) ) {
			update_option( 'blogdescription', 'Private KI auf deutschen Servern, KI-Agenten und Software aus Dortmund' );
		}
		flush_rewrite_rules();
	}
);

/**
 * After a theme update: create pages that new versions expect (e.g. /leistungen/private-ki/, /en/, /zh/).
 */
add_action(
	'admin_init',
	function () {
		if ( ALBATO_VERSION === get_option( 'albato_pages_version' ) || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		albato_ensure_pages();
		flush_rewrite_rules();
		update_option( 'albato_pages_version', ALBATO_VERSION, false );
	}
);

/**
 * Admin-only REST route to re-run the page setup (used by the deploy checklist).
 */
add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'albato/v1',
			'/setup',
			array(
				'methods'             => 'POST',
				'permission_callback' => function () {
					return current_user_can( 'manage_options' );
				},
				'callback'            => function () {
					$report = albato_ensure_pages();
					flush_rewrite_rules();
					return array(
						'pages'     => $report,
						'permalink' => get_option( 'permalink_structure' ),
						'theme'     => get_stylesheet(),
						'version'   => ALBATO_VERSION,
					);
				},
			)
		);
	}
);
