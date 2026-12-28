<?php
/**
 * HTML renderer for social share button bars.
 */

declare(strict_types=1);

namespace SharePulse;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Renderer {

	/**
	 * @param array<int,string>|null $networks Override enabled networks.
	 * @param array<string,mixed>    $args     Render options (position, style, counts, url, title, image, hide_on_mobile, extra_class).
	 */
	public static function render( ?array $networks = null, array $args = array() ): string {
		$settings = Settings::get();
		$design   = $settings['design'];
		$all      = Networks::all();

		$selected = is_array( $networks ) ? $networks : $settings['networks'];
		$selected = array_values(
			array_filter(
				$selected,
				static fn ( string $slug ): bool => isset( $all[ $slug ] )
			)
		);

		if ( empty( $selected ) ) {
			return '';
		}

		$position = sanitize_key( (string) ( $args['position'] ?? 'inline' ) );
		$style    = ! empty( $args['style'] ) ? sanitize_key( (string) $args['style'] ) : (string) $design['style'];
		$size     = (string) $design['size'];
		$align    = (string) $design['alignment'];
		$anim     = (string) $design['animation'];
		$spacing  = (int) $design['spacing'];
		$counts   = array_key_exists( 'counts', $args ) && null !== $args['counts']
			? (bool) $args['counts']
			: ! empty( $settings['counts']['enabled'] );

		$show_labels = 'sidebar' !== $position && 'media' !== $position && ! empty( $design['show_labels'] );
		$url         = ! empty( $args['url'] ) ? (string) $args['url'] : self::current_url();
		$title       = ! empty( $args['title'] ) ? (string) $args['title'] : wp_get_document_title();
		$image       = ! empty( $args['image'] ) ? (string) $args['image'] : self::current_image();

		$classes = array(
			'sp-bar',
			'sp-pos-' . $position,
			'sp-style-' . $style,
			'sp-size-' . $size,
			'sp-align-' . $align,
			'sp-anim-' . $anim,
		);

		if ( ! empty( $args['hide_on_mobile'] ) ) {
			$classes[] = 'sp-hide-mobile';
		}

		if ( ! empty( $args['extra_class'] ) ) {
			$classes[] = sanitize_html_class( (string) $args['extra_class'] );
		}

		$css_vars = array(
			'--sp-gap:' . $spacing . 'px',
		);

		if ( ! empty( $design['custom_color'] ) ) {
			$css_vars[] = '--sp-custom-bg:' . $design['custom_color'];
			$classes[]  = 'sp-has-custom-color';
		}
		if ( ! empty( $design['hover_color'] ) ) {
			$css_vars[] = '--sp-custom-hover:' . $design['hover_color'];
		}

		$html  = sprintf(
			'<nav class="%s" style="%s" aria-label="%s" data-sp-url="%s" data-sp-counts="%s">',
			esc_attr( implode( ' ', $classes ) ),
			esc_attr( implode( ';', $css_vars ) ),
			esc_attr__( 'Share this content', 'sharepulse' ),
			esc_url( $url ),
			$counts ? '1' : '0'
		);

		if ( $counts && ! empty( $settings['counts']['show_total'] ) && 'sidebar' !== $position ) {
			$html .= '<div class="sp-total" aria-live="polite"><span class="sp-total-num" data-sp-total="1">0</span><span class="sp-total-label">' . esc_html__( 'Shares', 'sharepulse' ) . '</span></div>';
		}

		$html .= '<div class="sp-buttons">';

		foreach ( $selected as $slug ) {
			$net   = $all[ $slug ];
			$href  = Networks::share_url( $slug, $url, $title, $image );
			$attrs = 'copy' === $slug
				? sprintf( 'href="%s" data-sp-copy="%s"', esc_url( $url ), esc_url( $url ) )
				: sprintf( 'href="%s" target="_blank" rel="noopener noreferrer nofollow"', esc_url( $href ) );

			$html .= sprintf(
				'<a class="sp-btn sp-net-%1$s" style="--sp-brand:%2$s" %3$s data-network="%1$s" aria-label="%4$s">',
				esc_attr( $slug ),
				esc_attr( $net['color'] ),
				$attrs,
				esc_attr(
					'copy' === $slug
						? __( 'Copy link', 'sharepulse' )
						/* translators: %s: social network name. */
						: sprintf( __( 'Share on %s', 'sharepulse' ), $net['label'] )
				)
			);
			$html .= '<span class="sp-icon">' . $net['svg'] . '</span>';

			if ( $show_labels ) {
				$html .= '<span class="sp-label">' . esc_html( $net['label'] ) . '</span>';
			}

			if ( $counts && 'copy' !== $slug && 'email' !== $slug ) {
				$html .= '<span class="sp-count" data-sp-net-count="' . esc_attr( $slug ) . '"></span>';
			}

			$html .= '</a>';
		}

		$html .= '</div></nav>';

		return $html;
	}

	public static function current_url(): string {
		if ( is_singular() ) {
			$permalink = get_permalink();
			if ( is_string( $permalink ) ) {
				return $permalink;
			}
		}
		return home_url( add_query_arg( array(), $GLOBALS['wp']->request ?? '' ) );
	}

	public static function current_image(): string {
		if ( is_singular() ) {
			$thumb = get_the_post_thumbnail_url( get_the_ID() ?: null, 'large' );
			if ( is_string( $thumb ) ) {
				return $thumb;
			}
		}
		return '';
	}
}
