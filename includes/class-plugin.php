<?php
/**
 * Main plugin orchestrator.
 */

declare(strict_types=1);

namespace SharePulse;

use SharePulse\Admin\Admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Plugin {

	private static ?Plugin $instance = null;

	public static function instance(): Plugin {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {}

	public function init(): void {
		add_action( 'init', array( $this, 'register_block' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_frontend_assets' ) );

		( new Positions() )->register();
		( new Share_Counts() )->register();
		( new Shortcode() )->register();
		( new WooCommerce() )->register();

		if ( is_admin() ) {
			( new Admin() )->register();
		}
	}

	public function register_block(): void {
		$block_dir = SHAREPULSE_PATH . 'blocks/share-buttons';
		if ( ! is_dir( $block_dir ) ) {
			return;
		}

		wp_register_script(
			'sharepulse-block-editor',
			SHAREPULSE_URL . 'blocks/share-buttons/editor.js',
			array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render' ),
			SHAREPULSE_VERSION,
			true
		);

		register_block_type(
			$block_dir,
			array(
				'render_callback' => array( $this, 'render_block' ),
			)
		);
	}

	/**
	 * @param array<string,mixed> $attributes Block attributes.
	 */
	public function render_block( array $attributes ): string {
		$networks = isset( $attributes['networks'] ) && is_array( $attributes['networks'] )
			? $attributes['networks']
			: null;

		$args = array(
			'position' => 'block',
			'style'    => isset( $attributes['style'] ) ? sanitize_key( (string) $attributes['style'] ) : '',
			'counts'   => isset( $attributes['showCounts'] ) ? (bool) $attributes['showCounts'] : null,
		);

		return Renderer::render( $networks, $args );
	}

	public function enqueue_frontend_assets(): void {
		wp_enqueue_style(
			'sharepulse-frontend',
			SHAREPULSE_URL . 'assets/css/frontend.css',
			array(),
			SHAREPULSE_VERSION
		);

		wp_enqueue_script(
			'sharepulse-frontend',
			SHAREPULSE_URL . 'assets/js/frontend.js',
			array(),
			SHAREPULSE_VERSION,
			true
		);

		$settings = Settings::get();

		wp_localize_script(
			'sharepulse-frontend',
			'sharePulseConfig',
			array(
				'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
				'nonce'        => wp_create_nonce( 'sharepulse_counts' ),
				'countsEnable' => ! empty( $settings['counts']['enabled'] ),
				'popup'        => $settings['positions']['popup'],
				'flyin'        => $settings['positions']['flyin'],
				'media'        => $settings['positions']['media'],
				'copiedText'   => __( 'Copied!', 'sharepulse' ),
			)
		);
	}
}
