<?php
/**
 * Shared connection settings and the reservation shortcode generator.
 *
 * @package NiceMenu
 */

namespace NiceMenu\Integration;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Manages the public integration settings for the current WordPress site. */
final class Settings {
	const OPTION            = 'nicemenu_integration_settings';
	const ORIGIN            = 'https://nicemenu.ch';
	const PRIVACY_URL       = self::ORIGIN . '/datenschutz/';
	const GUEST_TERMS_URL   = self::ORIGIN . '/api/v1/public/legal/published?owner=0&location=platform&product=account&language=de&kind=terms';
	const SERVICE_PLANS_URL = self::ORIGIN . '/preise/';

	const PAGES   = array(
		'overview'     => 'nicemenu-dashboard',
		'reservations' => 'nicemenu-reservations',
		'connection'   => 'nicemenu-connection',
		'support'      => 'nicemenu-support',
	);
	const CORNERS = array( 'top-left', 'top-right', 'bottom-left', 'bottom-right' );

	/**
	 * Registered administration screen hooks.
	 *
	 * @var array
	 */
	private array $menu_hooks = array( 'settings_page_nicemenu' );

	/** Link to the published NiceMenu privacy page in the WordPress request language. */
	public static function privacy_url(): string {
		$locale = strtolower( substr( determine_locale(), 0, 2 ) );
		return match ( $locale ) {
			'fr'    => self::ORIGIN . '/fr/protection-donnees/',
			'it'    => self::ORIGIN . '/it/protezione-dati/',
			'de'    => self::PRIVACY_URL,
			default => self::ORIGIN . '/en/privacy/',
		};
	}

	/** Link to the published service plans, without requesting external resources. */
	public static function service_plans_url(): string {
		$locale = strtolower( substr( determine_locale(), 0, 2 ) );
		return match ( $locale ) {
			'fr'    => self::ORIGIN . '/fr/tarifs/',
			'it'    => self::ORIGIN . '/it/prezzi/',
			'de'    => self::SERVICE_PLANS_URL,
			default => self::ORIGIN . '/en/pricing/',
		};
	}

	/** Register WordPress administration hooks. */
	public function register(): void {
		add_action( 'admin_menu', array( $this, 'menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_init', array( $this, 'privacy_content' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'assets' ) );
	}

	/**
	 * Read settings for the current site, without a network request.
	 *
	 * @return array
	 */
	public function get(): array {
		$saved    = get_option( self::OPTION, array() );
		$defaults = array(
			'enabled'              => '0',
			'embed_url'            => '',
			'public_token'         => '',
			'profile'              => 'standard',
			'view'                 => 'mini',
			'language'             => 'auto',
			'loading'              => 'automatic',
			'mini_automatic'       => '0',
			'mini_position'        => 'bottom-right',
			'mini_offset_x'        => '20',
			'mini_offset_y'        => '20',
			'mini_label'           => '',
			'mini_shape'           => 'label',
			'mini_scope'           => 'all',
			'mini_page_ids'        => '',
			'mini_devices'         => 'all',
			'mini_mobile_custom'   => '0',
			'mini_mobile_position' => 'bottom-right',
			'mini_mobile_offset_x' => '20',
			'mini_mobile_offset_y' => '20',
		);
		$defaults = array_merge( $defaults, Appearance::defaults() );
		if ( ! is_array( $saved ) ) {
			return $defaults;
		}
		foreach ( $defaults as $key => $value ) {
			if ( isset( $saved[ $key ] ) && is_string( $saved[ $key ] ) ) {
				$defaults[ $key ] = $saved[ $key ];
			}
		}
		return Appearance::migrate( $defaults, $saved );
	}

	/**
	 * Normalize selected WordPress page IDs without accepting arbitrary values.
	 *
	 * @param mixed $value Submitted or stored page selection.
	 * @return array|false
	 */
	public static function page_ids( $value ) {
		if ( is_string( $value ) ) {
			$value = explode( ',', $value );
		}
		if ( ! is_array( $value ) || count( $value ) > 501 ) {
			return false;
		}
		$ids = array();
		foreach ( $value as $id ) {
			if ( '' === $id ) {
				continue;
			}
			if ( ! is_int( $id ) && ! is_string( $id ) ) {
				return false;
			}
			$id = (string) $id;
			if ( ! preg_match( '/^[1-9]\d{0,18}$/D', $id ) || (string) (int) $id !== $id ) {
				return false;
			}
			$ids[] = (int) $id;
		}
		$ids = array_values( array_unique( $ids ) );
		if ( count( $ids ) > 500 ) {
			return false;
		}
		sort( $ids, SORT_NUMERIC );
		return $ids;
	}

	/**
	 * Accept only public NiceMenu reservation identities, never arbitrary endpoints.
	 *
	 * @param mixed $url Public embed URL.
	 * @param mixed $token Optional public widget token.
	 * @return array|false
	 */
	public function connection( $url, $token = '' ) {
		if ( ! is_string( $url ) || ! is_string( $token ) || strlen( $url ) > 2048 ) {
			return false;
		}
		$parts = wp_parse_url( trim( $url ) );
		if ( ! is_array( $parts ) || 'https' !== ( $parts['scheme'] ?? '' ) || ! in_array( strtolower( $parts['host'] ?? '' ), array( 'nicemenu.ch', 'nicemenu.webjungle.ch' ), true ) || isset( $parts['user'], $parts['pass'] ) || isset( $parts['user'] ) || isset( $parts['port'] ) || isset( $parts['fragment'] ) ) {
			return false;
		}
		if ( ! preg_match( '#^/reservieren/([A-Za-z0-9_-]{1,128})/?$#D', $parts['path'] ?? '', $match ) ) {
			return false;
		}
		$query = array();
		wp_parse_str( $parts['query'] ?? '', $query );
		// A newly pasted embed URL is authoritative, including for shared default IDs.
		$token = array_key_exists( 'token', $query ) ? $query['token'] : trim( $token );
		if ( ! is_string( $token ) || ! preg_match( '/^[A-Za-z0-9_-]{1,256}$/D', $token ) ) {
			return false;
		}
		$profile = $query['widget'] ?? 'standard';
		$profile = is_string( $profile ) && preg_match( '/^[A-Za-z0-9_-]{1,64}$/D', $profile ) ? $profile : 'standard';
		return array(
			'location' => $match[1],
			'token'    => $token,
			'profile'  => $profile,
			'url'      => add_query_arg( array( 'token' => $token ), self::ORIGIN . '/reservieren/' . rawurlencode( $match[1] ) . '/' ),
		);
	}

	/**
	 * Validate a partial settings update; invalid connections retain the old state.
	 *
	 * @param mixed $input Submitted settings.
	 * @return array
	 */
	public function sanitize( $input ): array {
		$previous = $this->get();
		if ( ! is_array( $input ) ) {
			return $previous;
		}
		$next = $previous;
		foreach ( array_keys( $previous ) as $key ) {
			if ( array_key_exists( $key, $input ) ) {
				if ( 'mini_page_ids' === $key ) {
					$ids = self::page_ids( $input[ $key ] );
					if ( false === $ids ) {
						add_settings_error( self::OPTION, 'invalid_pages', __( 'Select up to 500 valid WordPress pages. The previous settings have been kept.', 'nicemenu' ) );
						return $previous;
					}
					$next[ $key ] = implode( ',', $ids );
					continue;
				}
				if ( ! is_string( $input[ $key ] ) ) {
					add_settings_error( self::OPTION, 'invalid_value', __( 'Please use the provided fields and a valid NiceMenu embed link.', 'nicemenu' ) );
					return $previous;
				}
				$next[ $key ] = trim( $input[ $key ] );
			}
		}
		foreach ( array(
			'mini_offset_x'        => 64,
			'mini_offset_y'        => 120,
			'mini_mobile_offset_x' => 64,
			'mini_mobile_offset_y' => 120,
		) as $key => $maximum ) {
			if ( ! preg_match( '/^\d{1,3}$/D', $next[ $key ] ) || (int) $next[ $key ] > $maximum ) {
				add_settings_error( self::OPTION, 'invalid_design', __( 'Use the available design options and the indicated spacing limits.', 'nicemenu' ) );
				return $previous;
			}
		}
		if ( ! Appearance::valid( $next ) ) {
			add_settings_error( self::OPTION, 'invalid_design', __( 'Use valid colors, fonts and the indicated design limits. The previous settings have been kept.', 'nicemenu' ) );
			return $previous;
		}
		$next['mini_label'] = wp_html_excerpt( sanitize_text_field( $next['mini_label'] ), 80, '' );
		$next['enabled']    = '1' === $next['enabled'] ? '1' : '0';
		foreach ( array(
			'view'                 => array( 'inline', 'mini', 'button' ),
			'language'             => array( 'auto', 'de', 'fr', 'it', 'en' ),
			'loading'              => array( 'automatic', 'click' ),
			'mini_automatic'       => array( '0', '1' ),
			'mini_position'        => self::CORNERS,
			'mini_shape'           => array( 'label', 'icon' ),
			'mini_scope'           => array( 'all', 'include', 'exclude' ),
			'mini_devices'         => array( 'all', 'desktop', 'mobile' ),
			'mini_mobile_custom'   => array( '0', '1' ),
			'mini_mobile_position' => self::CORNERS,
			'button_template'      => array( 'theme', 'managed', 'nicemenu', 'outline', 'rounded' ),
			'mini_template'        => array( 'theme', 'managed', 'nicemenu', 'outline', 'rounded' ),
			'button_size'          => array( 'compact', 'normal', 'large' ),
			'mini_size'            => array( 'compact', 'normal', 'large' ),
			'button_icon'          => array( 'none', 'calendar', 'arrow' ),
			'mini_icon'            => array( 'none', 'calendar', 'arrow' ),
			'button_align'         => array( 'left', 'center', 'full' ),
			'mini_align'           => array( 'left', 'center', 'full' ),
		) as $key => $values ) {
			if ( ! in_array( $next[ $key ], $values, true ) ) {
				add_settings_error( self::OPTION, 'invalid_choice', __( 'Please select one of the available options.', 'nicemenu' ) );
				return $previous;
			}
		}
		if ( ! preg_match( '/^[A-Za-z0-9_-]{1,64}$/D', $next['profile'] ) ) {
			add_settings_error( self::OPTION, 'invalid_profile', __( 'The widget profile may contain letters, numbers, underscores and hyphens only.', 'nicemenu' ) );
			return $previous;
		}
		if ( '' === $next['embed_url'] && '0' === $next['enabled'] ) {
			$next['public_token'] = '';
			return $next;
		}
		// Allow explicitly rotating the public token without reusing it from the old URL.
		if ( $next['embed_url'] === $previous['embed_url'] && $next['public_token'] !== $previous['public_token'] ) {
			$next['embed_url'] = remove_query_arg( 'token', $next['embed_url'] );
		}
		$connection = $this->connection( $next['embed_url'], $next['public_token'] );
		if ( false === $connection ) {
			add_settings_error( self::OPTION, 'invalid_connection', __( 'Enter an HTTPS NiceMenu reservation link and its public widget token. The previous settings have been kept.', 'nicemenu' ) );
			return $previous;
		}
		$next['embed_url']    = $connection['url'];
		$next['public_token'] = $connection['token'];
		if ( isset( $input['embed_url'] ) && $input['embed_url'] !== $previous['embed_url'] && $next['profile'] === $previous['profile'] ) {
			$next['profile'] = $connection['profile'];
		}
		return $next;
	}

	/** Register settings with WordPress' capability and nonce protected form flow. */
	public function register_settings(): void {
		register_setting(
			'nicemenu',
			self::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize' ),
				'show_in_rest'      => false,
			)
		);
	}

	/** Register the product navigation and keep existing settings links working. */
	public function menu(): void {
		$this->menu_hooks[] = add_menu_page( __( 'NiceMenu', 'nicemenu' ), 'NiceMenu', 'manage_options', self::PAGES['overview'], array( $this, 'page' ), 'dashicons-food' );
		foreach ( array(
			'overview'     => __( 'Overview', 'nicemenu' ),
			'reservations' => __( 'Reservations', 'nicemenu' ),
			'connection'   => __( 'Connection', 'nicemenu' ),
			'support'      => __( 'Help & support', 'nicemenu' ),
		) as $view => $label ) {
			$this->menu_hooks[] = add_submenu_page( self::PAGES['overview'], $label, $label, 'manage_options', self::PAGES[ $view ], array( $this, 'page' ) );
		}
		$this->menu_hooks[] = add_options_page( __( 'NiceMenu', 'nicemenu' ), 'NiceMenu', 'manage_options', 'nicemenu', array( $this, 'page' ) );
	}

	/**
	 * A canonical screen URL, or the supported legacy settings route.
	 *
	 * @param string $view Requested product area.
	 * @param bool   $legacy Use the original settings entry.
	 * @return string
	 */
	public static function page_url( string $view = 'overview', bool $legacy = false ): string {
		$view = isset( self::PAGES[ $view ] ) ? $view : 'overview';
		return $legacy ? add_query_arg(
			array(
				'page' => 'nicemenu',
				'view' => $view,
			),
			admin_url( 'options-general.php' )
		) : add_query_arg( 'page', self::PAGES[ $view ], admin_url( 'admin.php' ) );
	}

	/** Read the selected route; no settings or account data are changed. */
	private function requested_view(): string {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only navigation between this plugin's views.
		$page = isset( $_GET['page'] ) && is_string( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
		$view = array_search( $page, self::PAGES, true );
		if ( false !== $view ) {
			return $view;
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- The original settings URL remains supported.
		$view = isset( $_GET['view'] ) && is_string( $_GET['view'] ) ? sanitize_key( wp_unslash( $_GET['view'] ) ) : '';
		return isset( self::PAGES[ $view ] ) ? $view : 'overview';
	}

	/**
	 * Load local administration assets on this page only.
	 *
	 * @param string $hook Current admin page.
	 */
	public function assets( string $hook ): void {
		if ( ! in_array( $hook, $this->menu_hooks, true ) ) {
			return;
		}
		wp_enqueue_style( 'nicemenu-login-fonts', plugins_url( 'assets/marketing-fonts.css', NICEMENU_INTEGRATION_FILE ), array(), NICEMENU_INTEGRATION_VERSION );
		wp_enqueue_style( 'nicemenu-admin', plugins_url( 'assets/admin.css', NICEMENU_INTEGRATION_FILE ), array( 'nicemenu-login-fonts' ), NICEMENU_INTEGRATION_VERSION );
		$account = ( new Connection( $this ) )->get();
		$view    = $this->requested_view();
		if ( false === $account || 'connection' === $view ) {
			wp_enqueue_style( 'nicemenu-login-layout', plugins_url( 'assets/login-gateway.css', NICEMENU_INTEGRATION_FILE ), array( 'nicemenu-admin', 'nicemenu-login-fonts' ), NICEMENU_INTEGRATION_VERSION );
			wp_enqueue_style( 'nicemenu-connection', plugins_url( 'assets/connection.css', NICEMENU_INTEGRATION_FILE ), array( 'nicemenu-login-layout' ), NICEMENU_INTEGRATION_VERSION );
		}
		if ( false !== $account ) {
			wp_enqueue_script( 'nicemenu-status', plugins_url( 'assets/status.js', NICEMENU_INTEGRATION_FILE ), array(), NICEMENU_INTEGRATION_VERSION, true );
			if ( 'reservations' === $view ) {
				wp_enqueue_script( 'nicemenu-button-design', plugins_url( 'assets/button-design.js', NICEMENU_INTEGRATION_FILE ), array(), NICEMENU_INTEGRATION_VERSION, true );
				wp_enqueue_script( 'nicemenu-admin', plugins_url( 'assets/admin.js', NICEMENU_INTEGRATION_FILE ), array( 'nicemenu-button-design', 'nicemenu-status' ), NICEMENU_INTEGRATION_VERSION, true );
			}
		}
	}

	/** Suggest factual service information for the site's privacy policy. */
	public function privacy_content(): void {
		wp_add_privacy_policy_content(
			'NiceMenu',
			wp_kses_post(
				'<p>' . __( 'This website uses NiceMenu for restaurant reservations. When a widget loads, the browser connects to nicemenu.ch, transmitting technical connection data such as the IP address. Reservation details entered by the visitor are sent directly to NiceMenu. This WordPress plugin does not store reservation records or add analytics. The service widget uses session storage to maintain a reservation flow and may load OpenStreetMap tiles and Nominatim address lookup when its location features are used. External directions links open Google Maps only when followed. Review the actual restaurant configuration, optional media, storage, recipients and applicable consent requirements before publishing your privacy policy.', 'nicemenu' ) . '</p>' .
				'<p>' . __( 'If available, the hosted NiceMenu widget offers optional reservation diagnostics in its privacy information. Only with separate consent, it measures form steps, booking selections and technical timing using a pseudonymous session. Contact details and free-text field contents are not collected for this measurement. Booking is available without diagnostics. Consent can be withdrawn in the widget. The WordPress plugin does not enable or manage this measurement itself.', 'nicemenu' ) . '</p>' .
				'<p><a href="' . esc_url( self::privacy_url() ) . '">' . esc_html__( 'NiceMenu privacy policy', 'nicemenu' ) . '</a> · <a href="' . esc_url( self::GUEST_TERMS_URL ) . '">' . esc_html__( 'NiceMenu guest terms (German)', 'nicemenu' ) . '</a></p>'
			)
		);
	}

	/** Render the settings and shortcode generator without any external requests. */
	public function page(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$settings         = $this->get();
		$nicemenu_account = ( new Connection( $this ) )->get();
		$nicemenu_view    = $this->requested_view();
		$nicemenu_setup   = false === $nicemenu_account || 'connection' === $nicemenu_view;
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only chooses the link format for read-only navigation.
		$nicemenu_legacy = ! isset( $_GET['page'] ) || 'nicemenu' === sanitize_key( is_string( $_GET['page'] ) ? wp_unslash( $_GET['page'] ) : '' );
		$nicemenu_url    = static fn( string $view ): string => self::page_url( $view, $nicemenu_legacy );
		$nicemenu_status = ( new Service_Status( $this ) )->snapshot();
		if ( $nicemenu_setup ) {
			require __DIR__ . '/connection-page.php';
		} elseif ( 'reservations' === $nicemenu_view ) {
			require __DIR__ . '/settings-page.php';
		} elseif ( 'support' === $nicemenu_view ) {
			require __DIR__ . '/support-page.php';
		} else {
			require __DIR__ . '/overview-page.php';
		}
	}
}
