<?php
/**
 * Remove only this plugin's configuration on the current site.
 *
 * @package NiceMenu
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// No reservations or NiceMenu service data are stored or deleted by this plugin.
if ( is_multisite() ) {
	$nicemenu_offset = 0;
	do {
		$nicemenu_sites = get_sites(
			array(
				'fields' => 'ids',
				'number' => 100,
				'offset' => $nicemenu_offset,
			)
		);
		foreach ( $nicemenu_sites as $nicemenu_site_id ) {
			switch_to_blog( (int) $nicemenu_site_id );
			delete_option( 'nicemenu_integration_settings' );
			delete_option( 'nicemenu_account_connection' );
			delete_transient( 'nicemenu_public_snapshot' );
			restore_current_blog();
		}
		$nicemenu_offset    += 100;
		$nicemenu_site_count = count( $nicemenu_sites );
	} while ( 100 === $nicemenu_site_count );
} else {
	delete_option( 'nicemenu_integration_settings' );
	delete_option( 'nicemenu_account_connection' );
	delete_transient( 'nicemenu_public_snapshot' );
}
