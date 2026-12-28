<?php
/**
 * Social network registry: labels, brand colors, share URL templates, inline SVGs.
 */

declare(strict_types=1);

namespace SharePulse;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Networks {

	/**
	 * @return array<string,array{label:string,color:string,url:string,svg:string}>
	 */
	public static function all(): array {
		return array(
			'facebook'  => array(
				'label' => 'Facebook',
				'color' => '#1877F2',
				'url'   => 'https://www.facebook.com/sharer/sharer.php?u={url}',
				'svg'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M22 12.06C22 6.5 17.52 2 12 2S2 6.5 2 12.06c0 5.02 3.66 9.18 8.44 9.94v-7.03H7.9v-2.91h2.54V9.85c0-2.51 1.49-3.9 3.77-3.9 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56v1.88h2.78l-.44 2.91h-2.34V22c4.78-.76 8.44-4.92 8.44-9.94Z"/></svg>',
			),
			'x'         => array(
				'label' => 'X',
				'color' => '#111111',
				'url'   => 'https://twitter.com/intent/tweet?url={url}&text={title}',
				'svg'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M18.24 2.25h3.31l-7.23 8.26 8.5 11.24h-6.66l-5.21-6.82-5.97 6.82H2.67l7.73-8.84L2.25 2.25h6.83l4.71 6.23 4.45-6.23Zm-1.16 17.52h1.83L7.08 4.13H5.12l11.96 15.64Z"/></svg>',
			),
			'linkedin'  => array(
				'label' => 'LinkedIn',
				'color' => '#0A66C2',
				'url'   => 'https://www.linkedin.com/sharing/share-offsite/?url={url}',
				'svg'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28ZM5.34 7.43a2.06 2.06 0 1 1 0-4.12 2.06 2.06 0 0 1 0 4.12ZM7.12 20.45H3.56V9h3.56v11.45Z"/></svg>',
			),
			'pinterest' => array(
				'label' => 'Pinterest',
				'color' => '#E60023',
				'url'   => 'https://pinterest.com/pin/create/button/?url={url}&media={image}&description={title}',
				'svg'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2a10 10 0 0 0-3.64 19.31c-.09-.79-.17-2 .04-2.86l1.2-5.08s-.31-.62-.31-1.53c0-1.43.83-2.5 1.86-2.5.88 0 1.3.66 1.3 1.45 0 .88-.56 2.2-.85 3.42-.24 1.02.51 1.86 1.52 1.86 1.83 0 3.23-1.93 3.23-4.7 0-2.46-1.77-4.18-4.29-4.18-2.92 0-4.64 2.19-4.64 4.46 0 .88.34 1.83.76 2.34a.3.3 0 0 1 .07.29l-.29 1.16c-.04.19-.15.23-.35.14-1.31-.61-2.13-2.53-2.13-4.07 0-3.32 2.41-6.36 6.95-6.36 3.65 0 6.49 2.6 6.49 6.08 0 3.63-2.29 6.55-5.46 6.55-1.07 0-2.07-.55-2.41-1.21l-.66 2.5c-.24.91-.88 2.06-1.31 2.76A10 10 0 1 0 12 2Z"/></svg>',
			),
			'whatsapp'  => array(
				'label' => 'WhatsApp',
				'color' => '#25D366',
				'url'   => 'https://api.whatsapp.com/send?text={title}%20{url}',
				'svg'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12.04 2a9.9 9.9 0 0 0-8.46 15.08L2 22l5.06-1.33A9.92 9.92 0 1 0 12.04 2Zm5.78 14.08c-.24.67-1.4 1.29-1.93 1.36-.49.07-1.12.1-1.8-.11a16.4 16.4 0 0 1-1.63-.6c-2.87-1.24-4.74-4.13-4.88-4.32-.14-.19-1.16-1.55-1.16-2.96 0-1.4.74-2.1 1-2.38.26-.28.57-.35.76-.35h.55c.18 0 .42-.07.65.5.24.58.82 2 .89 2.15.07.14.12.31.02.5-.1.19-.14.31-.29.48-.14.17-.3.37-.43.5-.14.14-.29.29-.12.57.17.29.74 1.22 1.59 1.98 1.09.97 2.02 1.27 2.3 1.41.29.14.45.12.62-.07.17-.19.71-.83.9-1.12.19-.29.38-.24.64-.14.26.1 1.66.78 1.95.92.29.14.48.21.55.33.07.12.07.69-.17 1.36Z"/></svg>',
			),
			'reddit'    => array(
				'label' => 'Reddit',
				'color' => '#FF4500',
				'url'   => 'https://www.reddit.com/submit?url={url}&title={title}',
				'svg'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M22 12.1a2.1 2.1 0 0 0-3.56-1.5 10.3 10.3 0 0 0-5.6-1.78l.95-4.48 3.1.66a1.5 1.5 0 1 0 .25-1.08l-3.48-.74a.55.55 0 0 0-.65.42l-1.06 5c-2.3.06-4.38.73-5.94 1.79a2.1 2.1 0 1 0-2.33 3.45 4.2 4.2 0 0 0-.06.7c0 3.55 4.13 6.42 9.23 6.42s9.23-2.87 9.23-6.42c0-.23-.02-.46-.06-.68A2.1 2.1 0 0 0 22 12.1ZM8.5 13.5a1.3 1.3 0 1 1 2.6 0 1.3 1.3 0 0 1-2.6 0Zm7.32 3.58a5.4 5.4 0 0 1-7.64 0 .5.5 0 0 1 .7-.7 4.4 4.4 0 0 0 6.24 0 .5.5 0 1 1 .7.7Zm-.52-2.28a1.3 1.3 0 1 1 0-2.6 1.3 1.3 0 0 1 0 2.6Z"/></svg>',
			),
			'viber'     => array(
				'label' => 'Viber',
				'color' => '#7360F2',
				'url'   => 'viber://forward?text={title}%20{url}',
				'svg'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12.2 2C7.4 2 4 4.8 4 9.7c0 2.9 1.1 5 3.1 6.3V20l3.7-2c.5.1 1 .1 1.4.1 4.8 0 8.2-2.8 8.2-7.7C20.4 4.8 17 2 12.2 2Zm4.1 10.6c-.2.5-1.1 1-1.5 1-.4.1-.9.1-1.5-.1-2.2-.8-3.8-2.6-4.5-4.7-.2-.6-.2-1.1 0-1.5.2-.4.7-1.1 1.2-1.2.3-.1.6 0 .8.4l.8 1.6c.1.3.1.6-.1.8l-.5.5c.6 1.1 1.5 2 2.6 2.5l.5-.5c.2-.2.5-.3.8-.1l1.5.7c.4.2.5.5.4.9Z"/></svg>',
			),
			'telegram'  => array(
				'label' => 'Telegram',
				'color' => '#26A5E4',
				'url'   => 'https://t.me/share/url?url={url}&text={title}',
				'svg'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M21.9 4.6 18.7 19.8c-.2 1.1-.9 1.3-1.8.8l-5-3.7-2.4 2.3c-.3.3-.5.5-1 .5l.4-5.1 9.3-8.4c.4-.4-.1-.6-.6-.2L6.1 13.2 1.2 11.7c-1.1-.3-1.1-1.1.2-1.6l19.1-7.4c.9-.3 1.7.2 1.4 1.9Z"/></svg>',
			),
			'threads'   => array(
				'label' => 'Threads',
				'color' => '#000000',
				'url'   => 'https://www.threads.net/intent/post?text={title}%20{url}',
				'svg'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12.1 2c5.7 0 9.4 3.6 9.4 9.7 0 6.3-3.7 10.3-9.5 10.3-5.9 0-9.5-3.9-9.5-10S6.2 2 12.1 2Zm.2 4.3c-1.9 0-3.3.8-4 2.1l1.9 1c.4-.7 1.1-1.1 2-1.1 1.3 0 2.1.7 2.2 1.9-.6-.1-1.2-.2-1.9-.2-2.6 0-4.3 1.3-4.3 3.4 0 2 1.6 3.3 3.8 3.3 1.7 0 3-.8 3.7-2.1.2 1.3-.3 2.5-1.5 3.1a5 5 0 0 1-2.5.6c-2.9 0-4.7-1.9-4.7-5.1S9 6.3 12.3 6.3Zm-.1 5.5c.6 0 1.2.1 1.7.3-.1 1.5-1 2.4-2.3 2.4-1 0-1.6-.5-1.6-1.2 0-.9.9-1.5 2.2-1.5Z"/></svg>',
			),
			'bluesky'   => array(
				'label' => 'Bluesky',
				'color' => '#0085FF',
				'url'   => 'https://bsky.app/intent/compose?text={title}%20{url}',
				'svg'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 10.8c-1.1-2.2-4.1-6.2-6.8-8.1C2.6.9 1.6 1.2 1.6 2.9c0 1.3.7 8.4 1.1 9.6.8 2.4 3.5 3 5.9 2.6-3.7.6-4.7 2.7-2.6 4.8 3.8 3.9 5.5-1 6-2.2.5 1.2 2.2 6.1 6 2.2 2.1-2.1 1.1-4.2-2.6-4.8 2.4.4 5.1-.2 5.9-2.6.4-1.2 1.1-8.3 1.1-9.6 0-1.7-1-2-3.6-.2-2.7 1.9-5.7 5.9-6.8 8.1Z"/></svg>',
			),
			'email'     => array(
				'label' => 'Email',
				'color' => '#555555',
				'url'   => 'mailto:?subject={title}&body={url}',
				'svg'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M4 5h16a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Zm0 2v.4l8 5 8-5V7H4Zm16 10V9.7l-7.5 4.7a1 1 0 0 1-1 0L4 9.7V17h16Z"/></svg>',
			),
			'copy'      => array(
				'label' => 'Copy Link',
				'color' => '#374151',
				'url'   => '#copy',
				'svg'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M16 1H4a2 2 0 0 0-2 2v14h2V3h12V1Zm3 4H8a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h11a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2Zm0 16H8V7h11v14Z"/></svg>',
			),
		);
	}

	public static function share_url( string $slug, string $url, string $title, string $image = '' ): string {
		$all = self::all();
		if ( ! isset( $all[ $slug ] ) ) {
			return '#';
		}

		if ( 'copy' === $slug ) {
			return $url;
		}

		return strtr(
			$all[ $slug ]['url'],
			array(
				'{url}'   => rawurlencode( $url ),
				'{title}' => rawurlencode( html_entity_decode( $title, ENT_QUOTES, 'UTF-8' ) ),
				'{image}' => rawurlencode( $image ),
			)
		);
	}
}
