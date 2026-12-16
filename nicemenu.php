<?php
/**
 * Plugin Name: NiceMenu – Restaurant Table Reservations
 * Description: Connect your restaurant website to NiceMenu. Embed reservations with a form, mini widget or reservation button.
 * Version: 1.0.0
 * Requires at least: 6.6
 * Requires PHP: 8.3
 * Author: webjungle
 * Author URI: https://webjungle.ch/
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: nicemenu
 * Domain Path: /languages
 *
 * @package NiceMenu
 */

namespace NiceMenu\Integration;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'NICEMENU_INTEGRATION_VERSION', '1.0.0' );
define( 'NICEMENU_INTEGRATION_FILE', __FILE__ );

require_once __DIR__ . '/includes/interface-module.php';
require_once __DIR__ . '/includes/class-appearance.php';
require_once __DIR__ . '/includes/class-settings.php';
require_once __DIR__ . '/includes/class-connection.php';
require_once __DIR__ . '/includes/class-service-status.php';
require_once __DIR__ . '/includes/class-reservations.php';
require_once __DIR__ . '/includes/class-plugin.php';

add_action( 'plugins_loaded', array( new Plugin(), 'register' ) );
