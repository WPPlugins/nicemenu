<?php
/**
 * Account-authorized, one-time import of public widget settings.
 *
 * @package NiceMenu
 */

namespace NiceMenu\Integration;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Uses the existing NiceMenu sign-in without receiving account passwords or sessions. */
final class Connection {
	const OPTION = 'nicemenu_account_connection';

	/**
	 * Retain the shared settings controller.
	 *
	 * @param Settings $settings Shared settings controller.
	 */
	public function __construct( private readonly Settings $settings ) {}

	/** Register only within the normal, authenticated WordPress admin flow. */
	public function register(): void {
		add_action( 'admin_init', array( $this, 'handle' ), 5 );
	}

	/**
	 * Read the account-approved connection, matched to the public widget identity.
	 *
	 * @return array|false
	 */
	public function get() {
		$settings = $this->settings->get();
		$identity = $this->settings->connection( $settings['embed_url'], $settings['public_token'] );
		$stored   = get_option( self::OPTION, array() );
		if ( false === $identity || ! is_array( $stored ) || ! isset( $stored['identity_hash'], $stored['location_name'] ) || ! is_string( $stored['identity_hash'] ) || ! is_string( $stored['location_name'] ) ) {
			return false;
		}
		return hash_equals( $this->identity_hash( $identity ), $stored['identity_hash'] ) ? $stored : false;
	}

	/**
	 * Bind the approval to the selected public widget identity.
	 *
	 * @param array $identity Validated public widget identity.
	 * @return string
	 */
	private function identity_hash( array $identity ): string {
		return hash( 'sha256', $identity['url'] . '|' . $identity['token'] );
	}

	/**
	 * Allow the official service or explicitly configured local fixtures.
	 *
	 * @return string|false
	 */
	private function service_url() {
		$url   = apply_filters( 'nicemenu_connection_service_url', 'https://nicemenu.ch/kassenmanager/' );
		$parts = is_string( $url ) ? wp_parse_url( $url ) : false;
		if ( ! is_array( $parts ) || isset( $parts['user'] ) || isset( $parts['pass'] ) || isset( $parts['query'] ) || isset( $parts['fragment'] ) ) {
			return false;
		}
		$official = 'https' === ( $parts['scheme'] ?? '' ) && 'nicemenu.ch' === ( $parts['host'] ?? '' ) && ! isset( $parts['port'] );
		$local    = 'local' === wp_get_environment_type() && in_array( $parts['scheme'] ?? '', array( 'http', 'https' ), true ) && in_array( $parts['host'] ?? '', array( 'localhost', '127.0.0.1', '[::1]' ), true );
		return $official || $local ? trailingslashit( $url ) : false;
	}

	/**
	 * Build the callback for this WordPress site.
	 *
	 * @return string
	 */
	public function callback_url(): string {
		return add_query_arg(
			array(
				'page'            => 'nicemenu',
				'nicemenu_action' => 'callback',
			),
			admin_url( 'options-general.php' )
		);
	}

	/**
	 * Bind an unpredictable attempt to the current WordPress user.
	 *
	 * @param string $state Unpredictable per-attempt state.
	 * @return string
	 */
	private function attempt_key( string $state ): string {
		return 'nicemenu_connect_' . get_current_user_id() . '_' . hash( 'sha256', $state );
	}

	/**
	 * Return to the settings with a known result.
	 *
	 * @param string $notice Known, non-sensitive result.
	 */
	private function finish( string $notice ): void {
		wp_safe_redirect(
			add_query_arg(
				array(
					'page'            => 'nicemenu',
					'view'            => 'connected' === $notice ? 'overview' : 'connection',
					'nicemenu_notice' => $notice,
				),
				admin_url( 'options-general.php' )
			)
		);
		exit;
	}

	/** Process sign-in start, callback or disconnect on the plugin's own admin page. */
	public function handle(): void {
		global $pagenow;
		$page = isset( $_GET['page'] ) && is_string( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
		if ( 'options-general.php' !== $pagenow || 'nicemenu' !== $page || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$action = isset( $_GET['nicemenu_action'] ) && is_string( $_GET['nicemenu_action'] ) ? sanitize_key( wp_unslash( $_GET['nicemenu_action'] ) ) : '';
		if ( ! in_array( $action, array( 'connect', 'callback', 'disconnect' ), true ) ) {
			return;
		}
		nocache_headers();
		header( 'Referrer-Policy: no-referrer' );
		if ( 'callback' === $action ) {
			$this->complete();
			return;
		}
		if ( 'POST' !== sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ?? '' ) ) ) {
			wp_die( esc_html__( 'Please start the connection from the NiceMenu settings.', 'nicemenu' ), '', array( 'response' => 405 ) );
		}
		check_admin_referer( 'nicemenu_connect', 'disconnect' === $action ? '_wpnonce_disconnect' : '_wpnonce' );
		if ( 'disconnect' === $action ) {
			delete_option( self::OPTION );
			Service_Status::clear();
			update_option( Settings::OPTION, $this->settings->sanitize( array( 'enabled' => '0' ) ) );
			$this->finish( 'disconnected' );
		}
		$service = $this->service_url();
		if ( false === $service ) {
			$this->finish( 'unavailable' );
		}
		$state    = $this->encode( random_bytes( 32 ) );
		$verifier = $this->encode( random_bytes( 32 ) );
		$attempt  = array(
			'verifier' => $verifier,
			'redirect' => $this->callback_url(),
			'service'  => $service,
			'enabled'  => isset( $_POST['nicemenu_enable_service'] ) && '1' === $_POST['nicemenu_enable_service'] ? '1' : '0',
		);
		if ( ! set_transient( $this->attempt_key( $state ), $attempt, 10 * MINUTE_IN_SECONDS ) ) {
			$this->finish( 'unavailable' );
		}
		$url  = add_query_arg(
			array(
				'nicemenu_wordpress_connect' => '1',
				'redirect_uri'               => rawurlencode( $attempt['redirect'] ),
				'state'                      => $state,
				'code_challenge'             => $this->encode( hash( 'sha256', $verifier, true ) ),
			),
			$service
		);
		$host = wp_parse_url( $service, PHP_URL_HOST );
		add_filter( 'allowed_redirect_hosts', static fn( $hosts ) => array_merge( $hosts, array( $host ) ) );
		wp_safe_redirect( $url );
		exit;
	}

	/**
	 * Encode random state and PKCE bytes using the standard base64url alphabet.
	 *
	 * @param string $bytes Raw random or hash bytes.
	 * @return string
	 */
	private function encode( string $bytes ): string {
		// phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode -- Standard base64url for PKCE and random state; never executable code.
		return rtrim( strtr( base64_encode( $bytes ), '+/', '-_' ), '=' );
	}

	/** Validate state, current WordPress user, one-time code and returned public identity. */
	private function complete(): void {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Callback validates one-time, user-bound state and PKCE instead of a form nonce.
		$state = isset( $_GET['state'] ) && is_string( $_GET['state'] ) ? sanitize_text_field( wp_unslash( $_GET['state'] ) ) : '';
		if ( ! preg_match( '/^[A-Za-z0-9_-]{43}$/D', $state ) ) {
			$this->finish( 'expired' );
		}
		$key     = $this->attempt_key( $state );
		$attempt = get_transient( $key );
		delete_transient( $key );
		if ( ! is_array( $attempt ) || $this->callback_url() !== ( $attempt['redirect'] ?? '' ) || $this->service_url() !== ( $attempt['service'] ?? '' ) ) {
			$this->finish( 'expired' );
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- User-bound callback state was checked above; cancellation does not change an existing connection.
		if ( isset( $_GET['error'] ) ) {
			$this->finish( 'cancelled' );
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Callback validates one-time, user-bound state and PKCE instead of a form nonce.
		$code = isset( $_GET['code'] ) && is_string( $_GET['code'] ) ? sanitize_text_field( wp_unslash( $_GET['code'] ) ) : '';
		if ( ! preg_match( '/^[a-f0-9]{64}$/D', $code ) ) {
			$this->finish( 'expired' );
		}
		$endpoint = trailingslashit( $attempt['service'] ) . 'api/wordpress-connect/exchange';
		$response = wp_remote_post(
			$endpoint,
			array(
				'timeout'             => 15,
				'redirection'         => 0,
				'limit_response_size' => 8192,
				'headers'             => array(
					'Content-Type' => 'application/json',
					'Accept'       => 'application/json',
				),
				'body'                => wp_json_encode(
					array(
						'code'          => $code,
						'redirect_uri'  => $attempt['redirect'],
						'code_verifier' => $attempt['verifier'],
					)
				),
			)
		);
		if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
			$this->finish( 'unavailable' );
		}
		$payload  = json_decode( wp_remote_retrieve_body( $response ), true );
		$identity = is_array( $payload ) ? $this->settings->connection( $payload['embed_url'] ?? '', $payload['public_token'] ?? '' ) : false;
		if ( false === $identity || ! isset( $payload['location_id'], $payload['location_name'], $payload['profile'] ) || $identity['location'] !== $payload['location_id'] || ! is_string( $payload['location_name'] ) || strlen( $payload['location_name'] ) > 512 || ! is_string( $payload['profile'] ) || ! preg_match( '/^[A-Za-z0-9_-]{1,64}$/D', $payload['profile'] ) ) {
			$this->finish( 'unavailable' );
		}
		$settings = $this->settings->sanitize(
			array(
				'embed_url'    => $identity['url'],
				'public_token' => $identity['token'],
				'profile'      => $payload['profile'],
				'enabled'      => $attempt['enabled'],
			)
		);
		update_option( Settings::OPTION, $settings );
		$readback = $this->settings->get();
		$check    = $this->settings->connection( $readback['embed_url'], $readback['public_token'] );
		if ( false === $check || ! hash_equals( $this->identity_hash( $identity ), $this->identity_hash( $check ) ) ) {
			$this->finish( 'unavailable' );
		}
		Service_Status::clear();
		update_option(
			self::OPTION,
			array(
				'identity_hash' => $this->identity_hash( $identity ),
				'location_name' => sanitize_text_field( $payload['location_name'] ),
				'connected_at'  => time(),
			),
			false
		);
		$this->finish( 'connected' );
	}
}
