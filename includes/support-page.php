<?php
/**
 * Local troubleshooting and a minimal, manually copied support report.
 *
 * @package NiceMenu
 */

namespace NiceMenu\Integration;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$nicemenu_report = implode(
	"\n",
	array(
		'NiceMenu ' . NICEMENU_INTEGRATION_VERSION,
		'WordPress: ' . get_bloginfo( 'version' ),
		'PHP: ' . PHP_VERSION,
		'Block theme: ' . ( wp_is_block_theme() ? 'yes' : 'no' ),
		'Elementor: ' . ( defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : 'not active' ),
		'Local approval: yes',
		'Service enabled: ' . ( '1' === $settings['enabled'] ? 'yes' : 'no' ),
		'Loading: ' . ( 'click' === $settings['loading'] ? 'click' : 'automatic' ),
		'Automatic mini: ' . ( '1' === $settings['mini_automatic'] ? 'yes' : 'no' ),
		'Mini scope: ' . ( in_array( $settings['mini_scope'], array( 'all', 'include', 'exclude' ), true ) ? $settings['mini_scope'] : 'unknown' ),
		'Mini devices: ' . ( in_array( $settings['mini_devices'], array( 'all', 'desktop', 'mobile' ), true ) ? $settings['mini_devices'] : 'unknown' ),
	)
);
?>
<div class="wrap nicemenu-settings nicemenu-dashboard" data-nicemenu-dashboard>
	<?php require __DIR__ . '/admin-header.php'; ?>
	<hr class="wp-header-end">
	<?php require __DIR__ . '/admin-navigation.php'; ?>
	<section class="nicemenu-intro" aria-labelledby="nicemenu-support-title"><div><p class="nicemenu-kicker"><?php esc_html_e( 'Help & support', 'nicemenu' ); ?></p><h2 id="nicemenu-support-title"><?php esc_html_e( 'Everything working as expected?', 'nicemenu' ); ?></h2><p><?php esc_html_e( 'Check the connection or prepare a short technical report to share with NiceMenu support.', 'nicemenu' ); ?></p></div><a class="button" href="https://nicemenu.ch/termin-vereinbaren/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Contact NiceMenu', 'nicemenu' ); ?> ↗</a></section>
	<div class="nicemenu-overview-grid">
		<section class="nicemenu-card nicemenu-guide"><h2><?php esc_html_e( 'Troubleshooting', 'nicemenu' ); ?></h2>
			<details open><summary><?php esc_html_e( 'Why is the mini widget missing?', 'nicemenu' ); ?></summary><p><?php esc_html_e( 'Check the connection, service switch, page selection and device rules. Clear the page cache. Your theme must call wp_footer(). A widget disabled in NiceMenu may also be hidden.', 'nicemenu' ); ?></p></details>
			<details><summary><?php esc_html_e( 'Two reservation buttons on the website?', 'nicemenu' ); ?></summary><p><?php esc_html_e( 'The plugin prevents an extra automatic mini widget when its own mini shortcode, block or Elementor widget is present. Remove an older manually installed NiceMenu widget yourself after checking the new embed. The plugin never edits your theme or removes other scripts.', 'nicemenu' ); ?></p></details>
			<details><summary><?php esc_html_e( 'Why does the live design differ from the preview?', 'nicemenu' ); ?></summary><p><?php esc_html_e( 'Retrieve the latest NiceMenu design in the plugin, check your selected design source, save local changes and clear page caches. The website theme may supply additional fonts and styles.', 'nicemenu' ); ?></p></details>
			<details><summary><?php esc_html_e( 'Service terms and privacy', 'nicemenu' ); ?></summary><p><?php esc_html_e( 'Restaurant service agreements are arranged separately with NiceMenu.', 'nicemenu' ); ?></p><p><a href="<?php echo esc_url( Settings::service_plans_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Service plans', 'nicemenu' ); ?></a> · <a href="<?php echo esc_url( Settings::privacy_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'NiceMenu privacy policy', 'nicemenu' ); ?></a> · <a href="<?php echo esc_url( Settings::GUEST_TERMS_URL ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'NiceMenu guest terms (German)', 'nicemenu' ); ?></a></p></details>
		</section>
		<section class="nicemenu-card"><h2><?php esc_html_e( 'Technical report', 'nicemenu' ); ?></h2><p><?php esc_html_e( 'This report excludes your site URL, location name, widget token, credentials, customer data and logs. Nothing is sent automatically.', 'nicemenu' ); ?></p>
			<?php require __DIR__ . '/status-panel.php'; ?>
			<label for="nicemenu-report"><?php esc_html_e( 'Support report', 'nicemenu' ); ?></label><textarea id="nicemenu-report" class="nicemenu-report" rows="13" readonly data-nicemenu-report data-base="<?php echo esc_attr( $nicemenu_report ); ?>"><?php echo esc_textarea( $nicemenu_report . "\nPublic configuration: " . ( $nicemenu_status['state'] ?? 'not checked' ) ); ?></textarea>
			<button type="button" class="button" data-nicemenu-copy-report><?php esc_html_e( 'Copy report', 'nicemenu' ); ?></button><p data-nicemenu-report-feedback role="status" data-success="<?php esc_attr_e( 'Report copied.', 'nicemenu' ); ?>" data-failure="<?php esc_attr_e( 'Copy the selected report manually.', 'nicemenu' ); ?>"></p>
		</section>
	</div>
	<?php require __DIR__ . '/admin-footer.php'; ?>
</div>
