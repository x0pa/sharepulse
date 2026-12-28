<?php
/**
 * Async AJAX share count endpoint with WordPress transient caching.
 */

declare(strict_types=1);

namespace SharePulse;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Share_Counts {

	public function register(): void {
		add_action( 'wp_ajax_sharepulse_counts', array( $this, 'handle_ajax' ) );
		add_action( 'wp_ajax_nopriv_sharepulse_counts', array( $this, 'handle_ajax' ) );
	}

	public function handle_ajax(): void {
		check_ajax_referer( 'sharepulse_counts', 'nonce' );

		$url = isset( $_POST['url'] ) ? esc_url_raw( wp_unslash( (string) $_POST['url'] ) ) : '';
		if ( '' === $url || ! wp_http_validate_url( $url ) ) {
			wp_send_json_error( array( 'message' => 'Invalid URL' ), 400 );
		}

		$settings  = Settings::get();
		$cache_key = 'sp_counts_' . md5( $url );
		$cached    = get_transient( $cache_key );

		if ( is_array( $cached ) ) {
			wp_send_json_success( $cached );
		}

		$counts = array(
			'facebook'  => $this->fetch_facebook( $url, $settings['counts'] ),
			'pinterest' => $this->fetch_pinterest( $url ),
			'reddit'    => $this->fetch_reddit( $url ),
		);

		$counts = array_filter( $counts, static fn ( int $n ): bool => $n > 0 );
		$total  = array_sum( $counts );

		$payload = array(
			'networks' => $counts,
			'total'    => $total,
		);

		$ttl = max( 300, (int) ( $settings['counts']['cache_ttl'] ?? 3600 ) );
		set_transient( $cache_key, $payload, $ttl );

		wp_send_json_success( $payload );
	}

	/**
	 * @param array<string,mixed> $count_settings Count settings.
	 */
	private function fetch_facebook( string $url, array $count_settings ): int {
		$app_id     = trim( (string) ( $count_settings['facebook_app_id'] ?? '' ) );
		$app_secret = trim( (string) ( $count_settings['facebook_app_secret'] ?? '' ) );
		if ( '' === $app_id || '' === $app_secret ) {
			return 0;
		}

		$token    = $app_id . '|' . $app_secret;
		$endpoint = add_query_arg(
			array(
				'id'           => $url,
				'fields'       => 'engagement',
				'access_token' => $token,
			),
			'https://graph.facebook.com/v19.0/'
		);

		$response = wp_remote_get( $endpoint, array( 'timeout' => 4 ) );
		if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
			return 0;
		}

		$data = json_decode( wp_remote_retrieve_body( $response ), true );
		return (int) ( $data['engagement']['share_count'] ?? 0 );
	}

	private function fetch_pinterest( string $url ): int {
		$endpoint = add_query_arg(
			array( 'url' => $url ),
			'https://api.pinterest.com/v1/urls/count.json'
		);

		$response = wp_remote_get( $endpoint, array( 'timeout' => 4 ) );
		if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
			return 0;
		}

		$body = trim( wp_remote_retrieve_body( $response ) );
		if ( preg_match( '/^receiveCount\((.*)\)$/s', $body, $matches ) ) {
			$data = json_decode( $matches[1], true );
			return (int) ( $data['count'] ?? 0 );
		}
		return 0;
	}

	private function fetch_reddit( string $url ): int {
		$endpoint = add_query_arg(
			array( 'url' => $url ),
			'https://www.reddit.com/api/info.json'
		);

		$response = wp_remote_get(
			$endpoint,
			array(
				'timeout' => 4,
				'headers' => array( 'User-Agent' => 'SharePulseWordPressPlugin/1.0' ),
			)
		);
		if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
			return 0;
		}

		$data     = json_decode( wp_remote_retrieve_body( $response ), true );
		$children = $data['data']['children'] ?? array();
		$score    = 0;
		foreach ( $children as $child ) {
			$score += (int) ( $child['data']['score'] ?? 0 );
		}
		return $score;
	}
}
