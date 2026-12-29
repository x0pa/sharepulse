<?php
/**
 * Plugin Name:       SharePulse
 * Plugin URI:        https://github.com/sharepulse/sharepulse
 * Description:       Fast, lightweight, 100% free social media share buttons for WordPress. Includes inline, floating sidebar, on-media, popup, fly-in, WooCommerce, Gutenberg block, shortcode, and cached share counts.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      8.0
 * Author:            SharePulse Contributors
 * Update URI:        false
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       sharepulse
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SHAREPULSE_VERSION', '1.0.0' );
define( 'SHAREPULSE_FILE', __FILE__ );
define( 'SHAREPULSE_PATH', plugin_dir_path( __FILE__ ) );
define( 'SHAREPULSE_URL', plugin_dir_url( __FILE__ ) );

require_once SHAREPULSE_PATH . 'includes/class-autoloader.php';

SharePulse\Autoloader::register();

register_activation_hook(
	__FILE__,
	static function (): void {
		SharePulse\Settings::maybe_seed_defaults();
	}
);

SharePulse\Plugin::instance()->init();
