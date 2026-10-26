<?php
/**
 * Albato theme setup.
 *
 * @package Albato
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ALBATO_VERSION', '0.5.1' );

require_once __DIR__ . '/inc/net.php';
require_once __DIR__ . '/inc/content.php';
require_once __DIR__ . '/inc/projects.php';
require_once __DIR__ . '/inc/schema.php';
require_once __DIR__ . '/inc/render.php';
require_once __DIR__ . '/inc/private-ki.php';
require_once __DIR__ . '/inc/inquiry.php';
require_once __DIR__ . '/inc/seo.php';
require_once __DIR__ . '/inc/robots.php';
require_once __DIR__ . '/inc/setup.php';
require_once __DIR__ . '/inc/indexnow.php';
require_once __DIR__ . '/inc/assistant.php';
require_once __DIR__ . '/inc/settings.php';
require_once __DIR__ . '/inc/quick-contact.php';

/**
 * Theme supports and editor styles.
 */
add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'editor-styles' );
		add_editor_style( 'assets/css/theme.css' );
		load_theme_textdomain( 'albato', get_template_directory() . '/languages' );
	}
);

/**
 * Front end assets. All files are served from the theme (no external CDN, DSGVO).
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		$uri = get_template_directory_uri();

		wp_enqueue_style( 'albato-lenis', $uri . '/assets/vendor/lenis.css', array(), '1.3.4' );
		wp_enqueue_style( 'albato-theme', $uri . '/assets/css/theme.css', array(), ALBATO_VERSION );

		$args = array(
			'in_footer' => true,
			'strategy'  => 'defer',
		);
		wp_enqueue_script( 'albato-gsap', $uri . '/assets/vendor/gsap.min.js', array(), '3.13.0', $args );
		wp_enqueue_script( 'albato-scrolltrigger', $uri . '/assets/vendor/ScrollTrigger.min.js', array( 'albato-gsap' ), '3.13.0', $args );
		wp_enqueue_script( 'albato-splittext', $uri . '/assets/vendor/SplitText.min.js', array( 'albato-gsap' ), '3.13.0', $args );
		wp_enqueue_script( 'albato-lenis', $uri . '/assets/vendor/lenis.min.js', array(), '1.3.4', $args );
		wp_enqueue_script( 'albato-fx', $uri . '/assets/js/fx.js', array(), ALBATO_VERSION, $args );
		wp_add_inline_script( 'albato-fx', 'window.albatoFx=' . wp_json_encode( array( 'orb' => $uri . '/assets/js/fx-orb.min.js?ver=' . ALBATO_VERSION ) ) . ';', 'before' );
		wp_enqueue_script( 'albato-main', $uri . '/assets/js/main.js', array( 'albato-fx', 'albato-gsap', 'albato-scrolltrigger', 'albato-splittext', 'albato-lenis' ), ALBATO_VERSION, $args );
	}
);

/**
 * Pattern category for the theme's sections.
 */
add_action(
	'init',
	function () {
		register_block_pattern_category( 'albato', array( 'label' => __( 'Albato Abschnitte', 'albato' ) ) );
	}
);

/**
 * Small cleanups: no emoji script, no XML-RPC.
 */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
add_filter( 'xmlrpc_enabled', '__return_false' );

/**
 * Favicon from the theme, used until a Site Icon is set in the Customizer.
 */
add_action(
	'wp_head',
	function () {
		if ( has_site_icon() ) {
			return;
		}
		$img = get_template_directory_uri() . '/assets/img/';
		printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( $img . 'favicon.svg?v=' . ALBATO_VERSION ) );
		printf( '<link rel="icon" href="%s" sizes="32x32" type="image/png">' . "\n", esc_url( $img . 'favicon-32.png?v=' . ALBATO_VERSION ) );
		printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( $img . 'favicon-180.png?v=' . ALBATO_VERSION ) );
		echo '<meta name="theme-color" content="#07080D">' . "\n";
	},
	2
);
