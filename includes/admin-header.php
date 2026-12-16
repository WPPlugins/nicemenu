<?php
/**
 * Shared compact brand header and non-sensitive connection results.
 *
 * @package NiceMenu
 */

namespace NiceMenu\Integration;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<header class="nicemenu-header">
	<div class="nicemenu-brand<?php echo $nicemenu_setup ? ' nm-editorial-login__brand' : ''; ?>">
		<img src="<?php echo esc_url( plugins_url( 'assets/nicemenu-logo.png', NICEMENU_INTEGRATION_FILE ) ); ?>" width="40" height="40" alt="">
		<?php if ( $nicemenu_setup ) : ?>
			<span>NiceMenu</span>
		<?php else : ?>
			<div><h1>NiceMenu</h1><p><?php esc_html_e( 'Website integration', 'nicemenu' ); ?>
			<?php if ( false !== $nicemenu_account ) : ?>
				<span aria-hidden="true">·</span> <?php echo esc_html( $nicemenu_account['location_name'] ); ?>
			<?php endif; ?>
			</p></div>
		<?php endif; ?>
	</div>
	<nav class="nicemenu-header-actions" aria-label="<?php esc_attr_e( 'NiceMenu account', 'nicemenu' ); ?>">
		<?php
		if ( false !== $nicemenu_account && $nicemenu_setup ) :
			?>
			<a class="button" href="<?php echo esc_url( $nicemenu_url( 'overview' ) ); ?>"><?php esc_html_e( 'Back to settings', 'nicemenu' ); ?></a><?php endif; ?>
		<a class="button" href="https://nicemenu.ch/kassenmanager/?section=reservation-widget" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Open NiceMenu', 'nicemenu' ); ?> <span aria-hidden="true">↗</span></a>
	</nav>
</header>
<?php
$nicemenu_notices = array(
	'connected'    => __( 'Your NiceMenu location is connected. You can now configure your widgets.', 'nicemenu' ),
	'disconnected' => __( 'The connection was removed and the website widgets were disabled. Your designs have been kept.', 'nicemenu' ),
	'cancelled'    => __( 'The connection was cancelled. Your previous settings have been kept.', 'nicemenu' ),
	'expired'      => __( 'The connection request has expired. Please sign in to NiceMenu again.', 'nicemenu' ),
	'unavailable'  => __( 'The connection could not be completed. Please try again. Your previous connection has been kept.', 'nicemenu' ),
);
// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Displays only a known local message; no state is changed.
$nicemenu_notice = isset( $_GET['nicemenu_notice'] ) && is_string( $_GET['nicemenu_notice'] ) ? sanitize_key( wp_unslash( $_GET['nicemenu_notice'] ) ) : '';
if ( isset( $nicemenu_notices[ $nicemenu_notice ] ) ) :
	?>
	<div class="notice <?php echo in_array( $nicemenu_notice, array( 'expired', 'unavailable' ), true ) ? 'notice-error' : 'notice-success'; ?>" role="status"><p><?php echo esc_html( $nicemenu_notices[ $nicemenu_notice ] ); ?></p></div>
<?php endif; ?>
