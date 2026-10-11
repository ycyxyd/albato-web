<?php
/**
 * IndexNow: tells Bing, Yandex, Seznam and others about new or changed URLs right away.
 * Bing powers the web results of ChatGPT search and Copilot, so this helps AI visibility.
 * The key file is served dynamically at /{key}.txt.
 *
 * @package Albato
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Stable per-site key (32 hex chars).
 */
function albato_indexnow_key() {
	return substr( md5( wp_hash( 'albato-indexnow' ) ), 0, 32 );
}

/**
 * Serve the key file.
 */
add_action(
	'parse_request',
	function () {
		$uri  = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
		$path = trim( (string) wp_parse_url( $uri, PHP_URL_PATH ), '/' );
		if ( albato_indexnow_key() . '.txt' === $path ) {
			header( 'Content-Type: text/plain; charset=utf-8' );
			echo esc_html( albato_indexnow_key() );
			exit;
		}
	},
	0
);

/**
 * Submit URLs (only when the site is public).
 *
 * @param string[] $urls URLs on this host.
 * @return int|WP_Error HTTP status or error.
 */
function albato_indexnow_submit( $urls ) {
	if ( ! get_option( 'blog_public' ) || empty( $urls ) ) {
		return 0;
	}
	$host = wp_parse_url( home_url(), PHP_URL_HOST );
	$body = array(
		'host'        => $host,
		'key'         => albato_indexnow_key(),
		'keyLocation' => home_url( '/' . albato_indexnow_key() . '.txt' ),
		'urlList'     => array_values( array_unique( $urls ) ),
	);
	$res  = wp_remote_post(
		'https://api.indexnow.org/indexnow',
		array(
			'headers' => array( 'Content-Type' => 'application/json; charset=utf-8' ),
			'body'    => wp_json_encode( $body ),
			'timeout' => 10,
		)
	);
	return is_wp_error( $res ) ? $res : (int) wp_remote_retrieve_response_code( $res );
}

/**
 * Ping on publish and update of pages and posts.
 */
add_action(
	'transition_post_status',
	function ( $new, $old, $post ) {
		if ( 'publish' !== $new || ! in_array( $post->post_type, array( 'page', 'post' ), true ) || wp_is_post_revision( $post ) ) {
			return;
		}
		$url = get_permalink( $post );
		if ( $url ) {
			wp_schedule_single_event( time() + 30, 'albato_indexnow_ping', array( array( $url ) ) );
		}
	},
	10,
	3
);
add_action( 'albato_indexnow_ping', 'albato_indexnow_submit' );

/**
 * Admin route to submit all public pages once (after a relaunch).
 */
add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'albato/v1',
			'/indexnow',
			array(
				'methods'             => 'POST',
				'permission_callback' => function () {
					return current_user_can( 'manage_options' );
				},
				'callback'            => function () {
					$urls = array( home_url( '/' ) );
					foreach ( get_pages( array( 'post_status' => 'publish' ) ) as $p ) {
						$urls[] = get_permalink( $p );
					}
					$status = albato_indexnow_submit( $urls );
					return array(
						'status' => is_wp_error( $status ) ? $status->get_error_message() : $status,
						'count'  => count( $urls ),
						'key'    => albato_indexnow_key(),
					);
				},
			)
		);
	}
);
