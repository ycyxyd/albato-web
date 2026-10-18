<?php
/**
 * Client IP behind Cloudflare.
 *
 * When the site runs behind the Cloudflare proxy, REMOTE_ADDR is a Cloudflare
 * edge address. The visitor address is then in CF-Connecting-IP. That header
 * is only trusted when the request really comes from a Cloudflare range,
 * otherwise anyone could fake it and bypass the rate limits.
 *
 * Source of the ranges: https://www.cloudflare.com/ips/ (checked 18.10.2026).
 *
 * @package Albato
 */

defined( 'ABSPATH' ) || exit;

/**
 * Cloudflare edge ranges (IPv4 and IPv6).
 *
 * @return string[]
 */
function albato_cloudflare_ranges() {
	return (array) apply_filters(
		'albato_cloudflare_ranges',
		array(
			'173.245.48.0/20',
			'103.21.244.0/22',
			'103.22.200.0/22',
			'103.31.4.0/22',
			'141.101.64.0/18',
			'108.162.192.0/18',
			'190.93.240.0/20',
			'188.114.96.0/20',
			'197.234.240.0/22',
			'198.41.128.0/17',
			'162.158.0.0/15',
			'104.16.0.0/13',
			'104.24.0.0/14',
			'172.64.0.0/13',
			'131.0.72.0/22',
			'2400:cb00::/32',
			'2606:4700::/32',
			'2803:f800::/32',
			'2405:b500::/32',
			'2405:8100::/32',
			'2a06:98c0::/29',
			'2c0f:f248::/32',
		)
	);
}

/**
 * Is the IP inside the CIDR range? Works for IPv4 and IPv6.
 *
 * @param string $ip   Address.
 * @param string $cidr Range like 1.2.3.0/24.
 * @return bool
 */
function albato_ip_in_range( $ip, $cidr ) {
	$parts = explode( '/', $cidr, 2 );
	if ( 2 !== count( $parts ) ) {
		return false;
	}
	$ip_bin  = @inet_pton( $ip ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	$net_bin = @inet_pton( $parts[0] ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	if ( false === $ip_bin || false === $net_bin || strlen( $ip_bin ) !== strlen( $net_bin ) ) {
		return false;
	}
	$bits  = (int) $parts[1];
	$bytes = intdiv( $bits, 8 );
	if ( 0 !== substr_compare( $ip_bin, $net_bin, 0, $bytes ) ) {
		return false;
	}
	$rest = $bits % 8;
	if ( 0 === $rest ) {
		return true;
	}
	$mask = ( 0xFF << ( 8 - $rest ) ) & 0xFF;
	return ( ord( $ip_bin[ $bytes ] ) & $mask ) === ( ord( $net_bin[ $bytes ] ) & $mask );
}

/**
 * Is the address a Cloudflare edge?
 *
 * @param string $ip Address.
 * @return bool
 */
function albato_is_cloudflare_ip( $ip ) {
	foreach ( albato_cloudflare_ranges() as $range ) {
		if ( albato_ip_in_range( $ip, $range ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Visitor IP for rate limits. Only used hashed, never stored in clear text.
 *
 * @return string
 */
function albato_client_ip() {
	$remote = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	if ( '' !== $remote && isset( $_SERVER['HTTP_CF_CONNECTING_IP'] ) && albato_is_cloudflare_ip( $remote ) ) {
		$cf = sanitize_text_field( wp_unslash( $_SERVER['HTTP_CF_CONNECTING_IP'] ) );
		if ( filter_var( $cf, FILTER_VALIDATE_IP ) ) {
			return $cf;
		}
	}
	return $remote;
}
