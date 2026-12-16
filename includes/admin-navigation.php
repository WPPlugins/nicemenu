<?php
/**
 * Product navigation: show only the modules actually shipped with this release.
 *
 * @package NiceMenu
 */

namespace NiceMenu\Integration;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<nav class="nicemenu-navigation" aria-label="<?php esc_attr_e( 'NiceMenu navigation', 'nicemenu' ); ?>">
	<?php
	foreach ( array(
		'overview'     => array( 'dashicons-dashboard', __( 'Overview', 'nicemenu' ) ),
		'reservations' => array( 'dashicons-calendar-alt', __( 'Reservations', 'nicemenu' ) ),
		'connection'   => array( 'dashicons-admin-links', __( 'Connection', 'nicemenu' ) ),
		'support'      => array( 'dashicons-sos', __( 'Help & support', 'nicemenu' ) ),
	) as $nicemenu_key => $nicemenu_item ) :
		?>
		<a href="<?php echo esc_url( $nicemenu_url( $nicemenu_key ) ); ?>" <?php echo $nicemenu_view === $nicemenu_key ? 'aria-current="page"' : ''; ?>><span class="dashicons <?php echo esc_attr( $nicemenu_item[0] ); ?>" aria-hidden="true"></span><?php echo esc_html( $nicemenu_item[1] ); ?></a>
	<?php endforeach; ?>
</nav>
