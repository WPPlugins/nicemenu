<?php
/**
 * Shared, deliberate service-check control. Uses only the public button projection.
 *
 * @package NiceMenu
 */

namespace NiceMenu\Integration;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$nicemenu_status_messages = array(
	'idle'        => __( 'No recent check. Your saved location is connected locally.', 'nicemenu' ),
	'loading'     => __( 'Checking the public NiceMenu configuration…', 'nicemenu' ),
	'reachable'   => __( 'The public widget configuration is reachable.', 'nicemenu' ),
	'rejected'    => __( 'NiceMenu did not accept this widget identity. Check the location and reconnect if needed.', 'nicemenu' ),
	'unavailable' => __( 'NiceMenu could not be reached. Your saved settings have not changed.', 'nicemenu' ),
	'unexpected'  => __( 'The service returned an unexpected configuration. Retry or contact support.', 'nicemenu' ),
	'unconnected' => __( 'The location connection changed. Reload this page before checking again.', 'nicemenu' ),
	'error'       => __( 'The check could not be completed. Reload this page and try again.', 'nicemenu' ),
);
$nicemenu_state           = isset( $nicemenu_status_messages[ $nicemenu_status['state'] ?? '' ] ) ? $nicemenu_status['state'] : 'idle';
?>
<div class="nicemenu-status-panel" data-nicemenu-service-status data-endpoint="<?php echo esc_url( Service_Status::endpoint() ); ?>" data-nonce="<?php echo esc_attr( wp_create_nonce( 'nicemenu_status' ) ); ?>" data-snapshot="<?php echo esc_attr( wp_json_encode( $nicemenu_status ) ); ?>" data-messages="<?php echo esc_attr( wp_json_encode( $nicemenu_status_messages ) ); ?>" data-state="<?php echo esc_attr( $nicemenu_state ); ?>">
	<div class="nicemenu-status-row"><span class="nicemenu-status-dot" aria-hidden="true"></span><strong><?php esc_html_e( 'Connection check', 'nicemenu' ); ?></strong></div>
	<p data-nicemenu-status-message role="status"><?php echo esc_html( $nicemenu_status_messages[ $nicemenu_state ] ); ?></p>
	<p class="nicemenu-status-time"><span data-nicemenu-status-time-label <?php echo empty( $nicemenu_status['checked_at'] ) ? 'hidden' : ''; ?>><?php esc_html_e( 'Last checked:', 'nicemenu' ); ?> </span><time data-nicemenu-status-time><?php echo empty( $nicemenu_status['checked_at'] ) ? '' : esc_html( wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), (int) $nicemenu_status['checked_at'] ) ); ?></time></p>
	<button type="button" class="button" data-nicemenu-check-service><?php esc_html_e( 'Check connection & design', 'nicemenu' ); ?></button>
	<p class="description"><?php esc_html_e( 'Only the public widget identity and button configuration are checked. No booking is made and no customer records are requested.', 'nicemenu' ); ?></p>
</div>
