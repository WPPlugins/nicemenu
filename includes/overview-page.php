<?php
/**
 * Overview of the connected site and available products.
 *
 * @package NiceMenu
 */

namespace NiceMenu\Integration;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap nicemenu-settings nicemenu-dashboard" data-nicemenu-dashboard>
	<?php require __DIR__ . '/admin-header.php'; ?>
	<hr class="wp-header-end">
	<?php require __DIR__ . '/admin-navigation.php'; ?>
	<section class="nicemenu-intro" aria-labelledby="nicemenu-overview-title">
		<div><p class="nicemenu-kicker"><?php esc_html_e( 'Your NiceMenu access', 'nicemenu' ); ?></p><h2 id="nicemenu-overview-title"><?php esc_html_e( 'Your restaurant, connected.', 'nicemenu' ); ?></h2><p><?php esc_html_e( 'Set up the tools your website needs. Your reservation rules and guest management stay in NiceMenu.', 'nicemenu' ); ?></p></div>
		<a class="button" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Open your website', 'nicemenu' ); ?> <span aria-hidden="true">↗</span></a>
	</section>
	<div class="nicemenu-overview-grid">
		<section class="nicemenu-card nicemenu-module-card" aria-labelledby="nicemenu-reservation-module-title">
			<div class="nicemenu-module-icon"><span class="dashicons dashicons-calendar-alt" aria-hidden="true"></span></div>
			<h2 id="nicemenu-reservation-module-title"><?php esc_html_e( 'Reservations', 'nicemenu' ); ?></h2>
			<p><?php esc_html_e( 'Embed an inline form, a reservation button or a floating mini widget on your website.', 'nicemenu' ); ?></p>
			<ul class="nicemenu-checklist">
				<li><span class="nicemenu-step-icon is-done" aria-hidden="true">✓</span><div><strong><?php esc_html_e( 'Restaurant connected', 'nicemenu' ); ?></strong><span><?php echo esc_html( $nicemenu_account['location_name'] ); ?></span></div></li>
				<li><span class="nicemenu-step-icon<?php echo '1' === $settings['enabled'] ? ' is-done' : ''; ?>" aria-hidden="true"><?php echo '1' === $settings['enabled'] ? '✓' : '2'; ?></span><div><strong><?php echo '1' === $settings['enabled'] ? esc_html__( 'Service enabled', 'nicemenu' ) : esc_html__( 'Enable reservations', 'nicemenu' ); ?></strong><span><?php esc_html_e( 'Control whether your website can load the NiceMenu service.', 'nicemenu' ); ?></span></div></li>
				<li><span class="nicemenu-step-icon<?php echo '1' === $settings['mini_automatic'] ? ' is-done' : ''; ?>" aria-hidden="true"><?php echo '1' === $settings['mini_automatic'] ? '✓' : '3'; ?></span><div><strong><?php echo '1' === $settings['mini_automatic'] ? esc_html__( 'Automatic mini widget configured', 'nicemenu' ) : esc_html__( 'Choose an embedding method', 'nicemenu' ); ?></strong><span><?php esc_html_e( 'Use a block, shortcode or the automatic mini widget, then check your website.', 'nicemenu' ); ?></span></div></li>
			</ul>
			<div class="nicemenu-module-actions"><a class="button button-primary" href="<?php echo esc_url( $nicemenu_url( 'reservations' ) ); ?>"><?php esc_html_e( 'Configure reservations', 'nicemenu' ); ?> <span aria-hidden="true">→</span></a><a class="button" href="<?php echo esc_url( $nicemenu_url( 'support' ) ); ?>"><?php esc_html_e( 'Help & support', 'nicemenu' ); ?></a></div>
		</section>
		<section class="nicemenu-card" aria-labelledby="nicemenu-location-title">
			<p class="nicemenu-kicker"><?php esc_html_e( 'Connection', 'nicemenu' ); ?></p><h2 id="nicemenu-location-title"><?php echo esc_html( $nicemenu_account['location_name'] ); ?></h2>
			<div class="nicemenu-badge is-success"><span aria-hidden="true">✓</span> <?php esc_html_e( 'Location approved', 'nicemenu' ); ?></div>
			<p><?php esc_html_e( 'Your website location is saved. Check its public configuration whenever you need to verify the connection.', 'nicemenu' ); ?></p>
			<?php require __DIR__ . '/status-panel.php'; ?>
			<p class="nicemenu-connected-actions"><a href="<?php echo esc_url( $nicemenu_url( 'connection' ) ); ?>"><?php esc_html_e( 'Manage connection', 'nicemenu' ); ?> →</a></p>
		</section>
	</div>
	<?php require __DIR__ . '/admin-footer.php'; ?>
</div>
