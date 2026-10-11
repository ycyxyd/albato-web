<?php
/**
 * robots.txt rules for classic and AI search crawlers.
 *
 * Search crawlers (they decide whether the site can be cited in answers) are always allowed.
 * Training crawlers can be blocked with the filter below without losing search visibility.
 *
 * @package Albato
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter(
	'robots_txt',
	function ( $output, $is_public ) {
		if ( ! $is_public ) {
			return $output; // Staging or "discourage search engines": keep WordPress' Disallow.
		}

		$block_training = apply_filters( 'albato_block_ai_training', false );

		$lines   = array();
		$lines[] = '';
		$lines[] = '# AI search crawlers (allowed: needed to appear in ChatGPT, Claude and Perplexity answers)';
		foreach ( array( 'OAI-SearchBot', 'ChatGPT-User', 'Claude-SearchBot', 'Claude-User', 'PerplexityBot', 'Perplexity-User' ) as $bot ) {
			$lines[] = 'User-agent: ' . $bot;
			$lines[] = 'Allow: /';
			$lines[] = '';
		}

		if ( $block_training ) {
			$lines[] = '# AI training crawlers (blocked; does not affect search visibility)';
			foreach ( array( 'GPTBot', 'ClaudeBot', 'Google-Extended', 'CCBot' ) as $bot ) {
				$lines[] = 'User-agent: ' . $bot;
				$lines[] = 'Disallow: /';
				$lines[] = '';
			}
		}

		return $output . implode( "\n", $lines );
	},
	10,
	2
);
