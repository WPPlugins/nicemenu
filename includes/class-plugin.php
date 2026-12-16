<?php
/**
 * Shared plugin bootstrap. Future features register as separate modules here.
 *
 * @package NiceMenu
 */

namespace NiceMenu\Integration;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Bootstraps shared services and the bundled feature modules. */
final class Plugin {
	/** Register the shared settings and the available feature modules. */
	public function register(): void {
		$settings = new Settings();
		$settings->register();
		( new Connection( $settings ) )->register();
		( new Service_Status( $settings ) )->register();
		$modules = array( new Reservations( $settings ) );
		foreach ( $modules as $module ) {
			$module->register();
		}
		add_filter( 'plugin_action_links_' . plugin_basename( NICEMENU_INTEGRATION_FILE ), array( $this, 'action_links' ) );
	}

	/**
	 * Add the settings shortcut to the plugins screen.
	 *
	 * @param array $links Existing links.
	 * @return array
	 */
	public function action_links( array $links ): array {
		if ( current_user_can( 'manage_options' ) ) {
			array_unshift( $links, '<a href="' . esc_url( Settings::page_url() ) . '">' . esc_html__( 'Settings', 'nicemenu' ) . '</a>' );
		}
		return $links;
	}
}
