<?php
/**
 * Contract for the feature modules shipped with NiceMenu.
 *
 * @package NiceMenu
 */

namespace NiceMenu\Integration;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

interface Module {
	/** Register this module's WordPress hooks. */
	public function register(): void;
}
