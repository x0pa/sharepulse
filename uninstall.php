<?php
/**
 * Clean up plugin data on uninstall.
 */

declare(strict_types=1);

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'sharepulse_settings' );

global $wpdb;
$wpdb->query(
	"DELETE FROM {$wpdb->options}
	 WHERE option_name LIKE '\_transient\_ss\_counts\_%'
	    OR option_name LIKE '\_transient\_timeout\_ss\_counts\_%'"
);
