<?php
/**
 * Centralized settings schema, defaults, and sanitization.
 */

declare(strict_types=1);

namespace SharePulse;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Settings {

	public const OPTION_KEY = 'sharepulse_settings';

	/**
	 * @return array<string,mixed>
	 */
	public static function defaults(): array {
		return array(
			'networks'  => array(
				'facebook',
				'x',
				'linkedin',
				'pinterest',
				'whatsapp',
				'reddit',
				'telegram',
				'email',
				'copy',
			),
			'positions' => array(
				'inline'  => array(
					'enabled'        => true,
					'placement'      => 'below', // above, below, both.
					'hide_on_mobile' => false,
				),
				'sidebar' => array(
					'enabled'        => true,
					'side'           => 'left', // left, right.
					'hide_on_mobile' => true,
				),
				'flyin'   => array(
					'enabled'        => false,
					'side'           => 'right', // left, right.
					'scroll_percent' => 40,
					'title'          => __( 'Share this post', 'sharepulse' ),
					'hide_on_mobile' => true,
				),
				'popup'   => array(
					'enabled'        => false,
					'trigger'        => 'exit', // exit, scroll.
					'scroll_percent' => 60,
					'title'          => __( 'Enjoying this article?', 'sharepulse' ),
					'message'        => __( 'Share it with your friends and followers!', 'sharepulse' ),
					'hide_on_mobile' => true,
				),
				'media'   => array(
					'enabled'        => false,
					'position'       => 'top-left', // top-left, top-right, bottom-left, bottom-right.
					'min_width'      => 300,
					'min_height'     => 200,
					'hide_on_mobile' => true,
				),
			),
			'design'    => array(
				'style'        => 'rounded', // rounded, flat, outline, circle.
				'size'         => 'md',      // sm, md, lg.
				'spacing'      => 8,
				'alignment'    => 'left',    // left, center, right.
				'animation'    => 'lift',    // none, lift, scale, fade.
				'show_labels'  => true,
				'custom_color' => '',
				'hover_color'  => '',
			),
			'targeting' => array(
				'post_types'          => array( 'post', 'page' ),
				'woocommerce_enabled' => true,
				'woocommerce_hook'    => 'woocommerce_share',
			),
			'counts'    => array(
				'enabled'            => false,
				'show_total'         => true,
				'cache_ttl'          => 3600,
				'facebook_app_id'    => '',
				'facebook_app_secret'=> '',
			),
		);
	}

	public static function maybe_seed_defaults(): void {
		if ( false === get_option( self::OPTION_KEY, false ) ) {
			add_option( self::OPTION_KEY, self::defaults() );
		}
	}

	/**
	 * @return array<string,mixed>
	 */
	public static function get(): array {
		$saved = get_option( self::OPTION_KEY, array() );
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}
		return self::merge_recursive( self::defaults(), $saved );
	}

	/**
	 * @param array<string,mixed> $defaults Default values.
	 * @param array<string,mixed> $saved    Saved values.
	 * @return array<string,mixed>
	 */
	private static function merge_recursive( array $defaults, array $saved ): array {
		$result = $defaults;
		foreach ( $saved as $key => $value ) {
			if ( is_array( $value ) && isset( $defaults[ $key ] ) && is_array( $defaults[ $key ] ) && ! array_is_list( $defaults[ $key ] ) ) {
				$result[ $key ] = self::merge_recursive( $defaults[ $key ], $value );
			} else {
				$result[ $key ] = $value;
			}
		}
		return $result;
	}

	/**
	 * Sanitize incoming settings array.
	 *
	 * @param mixed $input Raw option input.
	 * @return array<string,mixed>
	 */
	public static function sanitize( mixed $input ): array {
		$defaults = self::defaults();
		if ( ! is_array( $input ) ) {
			return $defaults;
		}

		$all_networks = array_keys( Networks::all() );
		$networks     = array();
		if ( isset( $input['networks'] ) && is_array( $input['networks'] ) ) {
			foreach ( $input['networks'] as $slug ) {
				$slug = sanitize_key( (string) $slug );
				if ( in_array( $slug, $all_networks, true ) && ! in_array( $slug, $networks, true ) ) {
					$networks[] = $slug;
				}
			}
		}

		$pos_in = is_array( $input['positions'] ?? null ) ? $input['positions'] : array();
		$positions = array(
			'inline'  => array(
				'enabled'        => ! empty( $pos_in['inline']['enabled'] ),
				'placement'      => self::enum( $pos_in['inline']['placement'] ?? 'below', array( 'above', 'below', 'both' ), 'below' ),
				'hide_on_mobile' => ! empty( $pos_in['inline']['hide_on_mobile'] ),
			),
			'sidebar' => array(
				'enabled'        => ! empty( $pos_in['sidebar']['enabled'] ),
				'side'           => self::enum( $pos_in['sidebar']['side'] ?? 'left', array( 'left', 'right' ), 'left' ),
				'hide_on_mobile' => ! empty( $pos_in['sidebar']['hide_on_mobile'] ),
			),
			'flyin'   => array(
				'enabled'        => ! empty( $pos_in['flyin']['enabled'] ),
				'side'           => self::enum( $pos_in['flyin']['side'] ?? 'right', array( 'left', 'right' ), 'right' ),
				'scroll_percent' => max( 5, min( 100, (int) ( $pos_in['flyin']['scroll_percent'] ?? 40 ) ) ),
				'title'          => sanitize_text_field( (string) ( $pos_in['flyin']['title'] ?? $defaults['positions']['flyin']['title'] ) ),
				'hide_on_mobile' => ! empty( $pos_in['flyin']['hide_on_mobile'] ),
			),
			'popup'   => array(
				'enabled'        => ! empty( $pos_in['popup']['enabled'] ),
				'trigger'        => self::enum( $pos_in['popup']['trigger'] ?? 'exit', array( 'exit', 'scroll' ), 'exit' ),
				'scroll_percent' => max( 5, min( 100, (int) ( $pos_in['popup']['scroll_percent'] ?? 60 ) ) ),
				'title'          => sanitize_text_field( (string) ( $pos_in['popup']['title'] ?? $defaults['positions']['popup']['title'] ) ),
				'message'        => sanitize_text_field( (string) ( $pos_in['popup']['message'] ?? $defaults['positions']['popup']['message'] ) ),
				'hide_on_mobile' => ! empty( $pos_in['popup']['hide_on_mobile'] ),
			),
			'media'   => array(
				'enabled'        => ! empty( $pos_in['media']['enabled'] ),
				'position'       => self::enum( $pos_in['media']['position'] ?? 'top-left', array( 'top-left', 'top-right', 'bottom-left', 'bottom-right' ), 'top-left' ),
				'min_width'      => max( 50, min( 2000, (int) ( $pos_in['media']['min_width'] ?? 300 ) ) ),
				'min_height'     => max( 50, min( 2000, (int) ( $pos_in['media']['min_height'] ?? 200 ) ) ),
				'hide_on_mobile' => ! empty( $pos_in['media']['hide_on_mobile'] ),
			),
		);

		$des_in = is_array( $input['design'] ?? null ) ? $input['design'] : array();
		$design = array(
			'style'        => self::enum( $des_in['style'] ?? 'rounded', array( 'rounded', 'flat', 'outline', 'circle' ), 'rounded' ),
			'size'         => self::enum( $des_in['size'] ?? 'md', array( 'sm', 'md', 'lg' ), 'md' ),
			'spacing'      => max( 0, min( 32, (int) ( $des_in['spacing'] ?? 8 ) ) ),
			'alignment'    => self::enum( $des_in['alignment'] ?? 'left', array( 'left', 'center', 'right' ), 'left' ),
			'animation'    => self::enum( $des_in['animation'] ?? 'lift', array( 'none', 'lift', 'scale', 'fade' ), 'lift' ),
			'show_labels'  => ! empty( $des_in['show_labels'] ),
			'custom_color' => self::sanitize_color( (string) ( $des_in['custom_color'] ?? '' ) ),
			'hover_color'  => self::sanitize_color( (string) ( $des_in['hover_color'] ?? '' ) ),
		);

		$tgt_in     = is_array( $input['targeting'] ?? null ) ? $input['targeting'] : array();
		$post_types = array();
		if ( isset( $tgt_in['post_types'] ) && is_array( $tgt_in['post_types'] ) ) {
			foreach ( $tgt_in['post_types'] as $pt ) {
				$post_types[] = sanitize_key( (string) $pt );
			}
		}
		$targeting = array(
			'post_types'          => array_values( array_unique( array_filter( $post_types ) ) ),
			'woocommerce_enabled' => ! empty( $tgt_in['woocommerce_enabled'] ),
			'woocommerce_hook'    => self::enum(
				$tgt_in['woocommerce_hook'] ?? 'woocommerce_share',
				array( 'woocommerce_share', 'woocommerce_single_product_summary', 'woocommerce_after_single_product_summary' ),
				'woocommerce_share'
			),
		);

		$cnt_in = is_array( $input['counts'] ?? null ) ? $input['counts'] : array();
		$counts = array(
			'enabled'             => ! empty( $cnt_in['enabled'] ),
			'show_total'          => ! empty( $cnt_in['show_total'] ),
			'cache_ttl'           => max( 300, min( 86400, (int) ( $cnt_in['cache_ttl'] ?? 3600 ) ) ),
			'facebook_app_id'     => sanitize_text_field( (string) ( $cnt_in['facebook_app_id'] ?? '' ) ),
			'facebook_app_secret' => sanitize_text_field( (string) ( $cnt_in['facebook_app_secret'] ?? '' ) ),
		);

		return array(
			'networks'  => $networks,
			'positions' => $positions,
			'design'    => $design,
			'targeting' => $targeting,
			'counts'    => $counts,
		);
	}

	/**
	 * @param array<int,string> $allowed Allowed values.
	 */
	private static function enum( mixed $value, array $allowed, string $fallback ): string {
		$value = sanitize_key( (string) $value );
		return in_array( $value, $allowed, true ) ? $value : $fallback;
	}

	private static function sanitize_color( string $color ): string {
		$color = trim( $color );
		if ( '' === $color ) {
			return '';
		}
		$hex = sanitize_hex_color( $color );
		return is_string( $hex ) ? $hex : '';
	}
}
