<?php
/**
 * Registers display positions: inline, floating sidebar, fly-in, popup, on-media.
 */

declare(strict_types=1);

namespace SharePulse;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Positions {

	public function register(): void {
		add_filter( 'the_content', array( $this, 'inject_inline' ), 20 );
		add_action( 'wp_footer', array( $this, 'render_overlays' ) );
	}

	private function is_targeted_post_type(): bool {
		if ( ! is_singular() ) {
			return false;
		}
		$settings   = Settings::get();
		$post_types = $settings['targeting']['post_types'] ?? array();
		$current    = get_post_type();
		return is_string( $current ) && in_array( $current, $post_types, true );
	}

	public function inject_inline( string $content ): string {
		if ( ! $this->is_targeted_post_type() || ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}

		$settings = Settings::get();
		$inline   = $settings['positions']['inline'];

		if ( empty( $inline['enabled'] ) ) {
			return $content;
		}

		$bar = Renderer::render(
			null,
			array(
				'position'       => 'inline',
				'hide_on_mobile' => ! empty( $inline['hide_on_mobile'] ),
			)
		);

		$placement = $inline['placement'] ?? 'below';

		if ( 'above' === $placement ) {
			return $bar . $content;
		}

		if ( 'both' === $placement ) {
			return $bar . $content . $bar;
		}

		return $content . $bar;
	}

	public function render_overlays(): void {
		if ( ! $this->is_targeted_post_type() ) {
			return;
		}

		$settings = Settings::get();
		$sidebar  = $settings['positions']['sidebar'];
		$flyin    = $settings['positions']['flyin'];
		$popup    = $settings['positions']['popup'];
		$media    = $settings['positions']['media'];

		if ( ! empty( $sidebar['enabled'] ) ) {
			echo Renderer::render(
				null,
				array(
					'position'       => 'sidebar',
					'hide_on_mobile' => ! empty( $sidebar['hide_on_mobile'] ),
					'extra_class'    => 'sp-side-' . ( $sidebar['side'] ?? 'left' ),
				)
			); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}

		if ( ! empty( $flyin['enabled'] ) ) {
			$classes = array(
				'sp-flyin',
				'sp-flyin-' . ( $flyin['side'] ?? 'right' ),
			);
			if ( ! empty( $flyin['hide_on_mobile'] ) ) {
				$classes[] = 'sp-hide-mobile';
			}
			echo '<div id="sp-flyin" class="' . esc_attr( implode( ' ', $classes ) ) . '" hidden aria-hidden="true">';
			echo '<button type="button" class="sp-close" data-sp-close="flyin" aria-label="' . esc_attr__( 'Close share box', 'sharepulse' ) . '">&times;</button>';
			if ( ! empty( $flyin['title'] ) ) {
				echo '<div class="sp-overlay-title">' . esc_html( (string) $flyin['title'] ) . '</div>';
			}
			echo Renderer::render( null, array( 'position' => 'flyin' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo '</div>';
		}

		if ( ! empty( $popup['enabled'] ) ) {
			$classes = array( 'sp-popup-backdrop' );
			if ( ! empty( $popup['hide_on_mobile'] ) ) {
				$classes[] = 'sp-hide-mobile';
			}
			echo '<div id="sp-popup" class="' . esc_attr( implode( ' ', $classes ) ) . '" hidden aria-hidden="true" role="dialog" aria-modal="true">';
			echo '<div class="sp-popup-dialog">';
			echo '<button type="button" class="sp-close" data-sp-close="popup" aria-label="' . esc_attr__( 'Close share popup', 'sharepulse' ) . '">&times;</button>';
			if ( ! empty( $popup['title'] ) ) {
				echo '<h3 class="sp-overlay-title">' . esc_html( (string) $popup['title'] ) . '</h3>';
			}
			if ( ! empty( $popup['message'] ) ) {
				echo '<p class="sp-overlay-message">' . esc_html( (string) $popup['message'] ) . '</p>';
			}
			echo Renderer::render( null, array( 'position' => 'popup' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo '</div></div>';
		}

		if ( ! empty( $media['enabled'] ) ) {
			echo '<template id="sp-media-template">';
			echo Renderer::render(
				array( 'pinterest', 'facebook', 'x', 'copy' ),
				array(
					'position'       => 'media',
					'hide_on_mobile' => ! empty( $media['hide_on_mobile'] ),
					'extra_class'    => 'sp-media-' . ( $media['position'] ?? 'top-left' ),
				)
			); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo '</template>';
		}
	}
}
