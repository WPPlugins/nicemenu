<?php
/**
 * First-run account connection; widget editing follows successful authorization.
 *
 * @package NiceMenu
 */

namespace NiceMenu\Integration;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap nicemenu-settings nicemenu-connection-page" data-nicemenu-settings data-nicemenu-connection-page>
	<hr class="wp-header-end">
	<div class="nm-editorial-login" data-login-product="gateway">
		<div class="nm-editorial-login__layout">
			<div class="nm-editorial-login__left">
				<?php require __DIR__ . '/admin-header.php'; ?>
				<section class="nm-editorial-login__main" aria-labelledby="nicemenu-connect-title">
					<p class="nm-editorial-login__kicker"><?php echo false === $nicemenu_account ? esc_html__( 'Your NiceMenu access', 'nicemenu' ) : esc_html__( 'NiceMenu connection', 'nicemenu' ); ?></p>
					<h1 id="nicemenu-connect-title"><?php echo false === $nicemenu_account ? esc_html__( 'Connect your restaurant', 'nicemenu' ) : esc_html__( 'Manage your restaurant connection', 'nicemenu' ); ?></h1>
					<p class="nm-editorial-login__intro"><?php esc_html_e( 'Sign in to NiceMenu and choose your location. Your widget settings are imported automatically.', 'nicemenu' ); ?></p>
					<?php if ( false !== $nicemenu_account ) : ?>
						<p class="nicemenu-connected"><span aria-hidden="true">●</span> <?php esc_html_e( 'Connected location:', 'nicemenu' ); ?> <strong><?php echo esc_html( $nicemenu_account['location_name'] ); ?></strong></p>
							<?php require __DIR__ . '/status-panel.php'; ?>
					<?php endif; ?>
					<form class="nm-editorial-login__form nicemenu-connect-form" action="<?php echo esc_url( admin_url( 'options-general.php?page=nicemenu&nicemenu_action=connect' ) ); ?>" method="post">
						<?php wp_nonce_field( 'nicemenu_connect' ); ?>
						<div class="nicemenu-connect-details">
							<label class="nicemenu-check nicemenu-connect-consent">
								<input type="checkbox" name="nicemenu_enable_service" value="1" aria-describedby="nicemenu-service-disclosure" <?php checked( $settings['enabled'], '1' ); ?>>
								<span><?php esc_html_e( 'Enable reservation widgets after connecting.', 'nicemenu' ); ?></span>
							</label>
							<div id="nicemenu-service-disclosure">
								<p><?php esc_html_e( 'Reservation details are sent directly to NiceMenu.', 'nicemenu' ); ?> <a href="<?php echo esc_url( Settings::privacy_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'NiceMenu privacy policy', 'nicemenu' ); ?></a> · <a href="<?php echo esc_url( Settings::GUEST_TERMS_URL ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'NiceMenu guest terms (German)', 'nicemenu' ); ?></a></p>
								<p><?php esc_html_e( 'Restaurant service agreements are arranged separately with NiceMenu.', 'nicemenu' ); ?> <a href="<?php echo esc_url( Settings::service_plans_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Service plans', 'nicemenu' ); ?></a></p>
							</div>
						</div>
						<button class="nm-editorial-login__submit" type="submit">
							<?php echo false === $nicemenu_account ? esc_html__( 'Connect with NiceMenu', 'nicemenu' ) : esc_html__( 'Connect another location', 'nicemenu' ); ?>
							<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14m-7-7 7 7-7 7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
						</button>
						<p class="nm-editorial-login__hint nicemenu-connect-password"><?php esc_html_e( 'Your password stays with NiceMenu.', 'nicemenu' ); ?></p>
					</form>
					<?php if ( false === $nicemenu_account ) : ?>
						<p class="nm-editorial-login__signup"><?php esc_html_e( 'New to NiceMenu?', 'nicemenu' ); ?> <a href="https://nicemenu.ch/registrieren/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Create a NiceMenu account', 'nicemenu' ); ?></a></p>
					<?php else : ?>
						<form class="nicemenu-disconnect" action="<?php echo esc_url( admin_url( 'options-general.php?page=nicemenu&nicemenu_action=disconnect' ) ); ?>" method="post">
							<?php wp_nonce_field( 'nicemenu_connect', '_wpnonce_disconnect', false ); ?>
							<p><?php esc_html_e( 'Disconnecting disables the website widgets. Your saved designs are kept.', 'nicemenu' ); ?></p>
							<button type="submit" class="button"><?php esc_html_e( 'Disconnect NiceMenu', 'nicemenu' ); ?></button>
						</form>
					<?php endif; ?>
				</section>
				<?php require __DIR__ . '/admin-footer.php'; ?>
			</div>
			<aside class="nm-editorial-login__photo">
				<img src="<?php echo esc_url( plugins_url( 'assets/login-photo-gateway.webp', NICEMENU_INTEGRATION_FILE ) ); ?>" width="1086" height="1448" alt="" decoding="async" fetchpriority="high">
				<div class="nm-editorial-login__photo-copy">
					<p><?php esc_html_e( 'Made for hospitality.', 'nicemenu' ); ?></p>
					<strong><?php esc_html_e( 'Your restaurant. Your tools.', 'nicemenu' ); ?></strong>
					<span><?php esc_html_e( 'One system for your everyday restaurant operations.', 'nicemenu' ); ?></span>
				</div>
			</aside>
		</div>
	</div>
</div>
