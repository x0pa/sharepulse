<?php
/**
 * Optional WooCommerce product page integration.
 */

declare(strict_types=1);

namespace SharePulse;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class WooCommerce {

	public function register(): void {
		add_action( 'plugins_loaded', array( $this, 'maybe_hook' ) );
	}

	public function maybe_hook(): void {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}

		$settings = Settings::get();
		if ( empty( $settings['targeting']['woocommerce_enabled'] ) ) {
			return;
		}

		$hook = (string) ( $settings['targeting']['woocommerce_hook'] ?? 'woocommerce_share' );
		add_action( $hook, array( $this, 'render_product_buttons' ), 25 );
	}

	public function render_product_buttons(): void {
		echo Renderer::render(
			null,
			array(
				'position' => 'woocommerce',
			)
		); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
