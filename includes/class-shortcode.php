<?php
/**
 * [sharepulse] shortcode handler.
 */

declare(strict_types=1);

namespace SharePulse;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Shortcode {

	public function register(): void {
		add_shortcode( 'sharepulse', array( $this, 'render' ) );
	}

	/**
	 * @param array<string,mixed>|string $atts Shortcode attributes.
	 */
	public function render( array|string $atts ): string {
		$atts = shortcode_atts(
			array(
				'networks' => '',
				'style'    => '',
				'counts'   => '',
				'url'      => '',
				'title'    => '',
			),
			is_array( $atts ) ? $atts : array(),
			'sharepulse'
		);

		$networks = null;
		if ( '' !== trim( (string) $atts['networks'] ) ) {
			$networks = array_map( 'sanitize_key', array_map( 'trim', explode( ',', (string) $atts['networks'] ) ) );
		}

		$counts = null;
		if ( '' !== $atts['counts'] ) {
			$counts = filter_var( $atts['counts'], FILTER_VALIDATE_BOOLEAN );
		}

		return Renderer::render(
			$networks,
			array(
				'position' => 'shortcode',
				'style'    => sanitize_key( (string) $atts['style'] ),
				'counts'   => $counts,
				'url'      => esc_url_raw( (string) $atts['url'] ),
				'title'    => sanitize_text_field( (string) $atts['title'] ),
			)
		);
	}
}
