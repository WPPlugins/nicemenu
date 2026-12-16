<?php
/**
 * Explicit, read-only verification of the public NiceMenu button configuration.
 *
 * @package NiceMenu
 */

namespace NiceMenu\Integration;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Checks the approved public identity, without loading the booking form or customer data. */
final class Service_Status {
	const CACHE = 'nicemenu_public_snapshot';

	/**
	 * Create the status reporter for this site.
	 *
	 * @param Settings $settings Shared site settings.
	 */
	public function __construct( private readonly Settings $settings ) {}

	/** Register a capability- and nonce-protected request on the existing settings route. */
	public function register(): void {
		add_action( 'admin_init', array( $this, 'handle' ) );
	}

	/**
	 * Return the deliberate administrator-initiated status check URL.
	 *
	 * @return string
	 */
	public static function endpoint(): string {
		return add_query_arg(
			array(
				'page'            => 'nicemenu',
				'nicemenu_action' => 'status',
			),
			admin_url( 'options-general.php' )
		);
	}

	/**
	 * Read the short-lived result only if it still belongs to the approved location.
	 *
	 * @return array|null
	 */
	public function snapshot(): ?array {
		$account = ( new Connection( $this->settings ) )->get();
		$saved   = get_transient( self::CACHE );
		if ( false === $account || ! is_array( $saved ) || ( $saved['identity_hash'] ?? '' ) !== $account['identity_hash'] || ! is_array( $saved['result'] ?? null ) ) {
			return null;
		}
		return $saved['result'];
	}

	/** Clear the snapshot on account disconnect or reconnection. */
	public static function clear(): void {
		delete_transient( self::CACHE );
	}

	/**
	 * Only forward documented scalar fields of the narrow public presentation.
	 * The shared button formatter performs the same normalization as on the website.
	 *
	 * @param mixed $button Service response.
	 * @return array|null
	 */
	private function presentation( $button ): ?array {
		if ( ! is_array( $button ) || 1 !== ( $button['version'] ?? null ) || ! is_string( $button['label'] ?? null ) || ! is_string( $button['profile_id'] ?? null ) || ! preg_match( '/^[A-Za-z0-9_-]{1,128}$/D', $button['profile_id'] ) || ! is_array( $button['design'] ?? null ) || ! is_array( $button['legacy'] ?? array() ) ) {
			return null;
		}
		$design = array();
		$legacy = array();
		foreach ( array( 'background', 'color', 'borderColor', 'hoverBackground', 'hoverColor', 'hoverBorderColor', 'fontFamily', 'fontSize', 'fontWeight', 'letterSpacing', 'uppercase', 'radius', 'borderWidth', 'paddingY', 'paddingX', 'fullWidth', 'transitionMs' ) as $key ) {
			$value = $button['design'][ $key ] ?? null;
			if ( is_scalar( $value ) && strlen( (string) $value ) <= 120 ) {
				// All strings are restricted to the character set used by the shared design contract.
				if ( ! is_string( $value ) || preg_match( '/^[a-zA-Z0-9#., \'"-]*$/D', $value ) ) {
					$design[ $key ] = $value;
				}
			}
		}
		foreach ( array( 'reservation_widget_button_color', 'reservation_widget_button_text_color', 'reservation_widget_button_radius' ) as $key ) {
			$value = $button['legacy'][ $key ] ?? null;
			if ( is_scalar( $value ) && strlen( (string) $value ) <= 120 && preg_match( '/^[#a-fA-F0-9.-]*$/D', (string) $value ) ) {
				$legacy[ $key ] = $value;
			}
		}
		return array(
			'version'    => 1,
			'label'      => wp_html_excerpt( sanitize_text_field( $button['label'] ), 80, '' ),
			'profile_id' => $button['profile_id'],
			'design'     => (object) $design,
			'legacy'     => (object) $legacy,
		);
	}

	/**
	 * Request only the public design for this site's approved account connection.
	 * No booking, availability, account, customer or full configuration request is made.
	 *
	 * @return array
	 */
	public function refresh(): array {
		$now    = time();
		$result = array(
			'state'      => 'unconnected',
			'checked_at' => $now,
			'button'     => null,
		);
		if ( ! current_user_can( 'manage_options' ) ) {
			return $result;
		}
		$account  = ( new Connection( $this->settings ) )->get();
		$settings = $this->settings->get();
		$identity = $this->settings->connection( $settings['embed_url'], $settings['public_token'] );
		if ( false === $account || false === $identity ) {
			return $result;
		}
		$cached = $this->snapshot();
		if ( null !== $cached && $now - (int) $cached['checked_at'] < 3 ) {
			return $cached;
		}
		$url             = add_query_arg(
			array(
				'menu_id'      => $identity['location'],
				'token'        => $identity['token'],
				'presentation' => 'button',
			),
			Settings::ORIGIN . '/api/v1/public/reservations/config'
		);
		$response        = wp_safe_remote_get(
			$url,
			array(
				'timeout'             => 7,
				'redirection'         => 0,
				'limit_response_size' => 16384,
				'headers'             => array(
					'Accept'        => 'application/json',
					'Cache-Control' => 'no-store',
				),
				'user-agent'          => 'NiceMenu WordPress/' . NICEMENU_INTEGRATION_VERSION,
				'cookies'             => array(),
			)
		);
		$result['state'] = 'unavailable';
		if ( ! is_wp_error( $response ) ) {
			$code = wp_remote_retrieve_response_code( $response );
			if ( in_array( $code, array( 401, 403, 404 ), true ) ) {
				$result['state'] = 'rejected';
			} elseif ( 200 === $code ) {
				$payload = json_decode( wp_remote_retrieve_body( $response ), true );
				$button  = is_array( $payload ) && true === ( $payload['success'] ?? false ) ? $this->presentation( $payload['button'] ?? null ) : null;
				if ( null !== $button ) {
					$result['state']  = 'reachable';
					$result['button'] = $button;
				} else {
					$result['state'] = 'unexpected';
				}
			}
		}
		// A concurrent disconnect/reconnect must not expose the previous location's result.
		$current = ( new Connection( $this->settings ) )->get();
		if ( false === $current || $current['identity_hash'] !== $account['identity_hash'] ) {
			return array(
				'state'      => 'unconnected',
				'checked_at' => $now,
				'button'     => null,
			);
		}
		set_transient(
			self::CACHE,
			array(
				'identity_hash' => $account['identity_hash'],
				'result'        => $result,
			),
			15 * MINUTE_IN_SECONDS
		);
		return $result;
	}

	/** Handle only the explicitly initiated POST, on the approved settings screen. */
	public function handle(): void {
		global $pagenow;
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Route selection only; the action checks capability, method and nonce below.
		$page   = isset( $_GET['page'] ) && is_string( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
		$action = isset( $_GET['nicemenu_action'] ) && is_string( $_GET['nicemenu_action'] ) ? sanitize_key( wp_unslash( $_GET['nicemenu_action'] ) ) : '';
		// phpcs:enable WordPress.Security.NonceVerification.Recommended
		if ( 'options-general.php' !== $pagenow || 'nicemenu' !== $page || 'status' !== $action ) {
			return;
		}
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( null, 403 );
		}
		if ( 'POST' !== sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ?? '' ) ) ) {
			wp_send_json_error( null, 405 );
		}
		check_admin_referer( 'nicemenu_status', '_wpnonce' );
		nocache_headers();
		wp_send_json_success( $this->refresh() );
	}
}
