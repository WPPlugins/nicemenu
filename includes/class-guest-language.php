<?php
/**
 * Resolve and translate the reservation UI for each individual visitor widget.
 *
 * @package NiceMenu
 */

namespace NiceMenu\Integration;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Guest copy follows the widget language rather than the WordPress admin locale. */
final class Guest_Language {
	private const LOCALES = array(
		'de' => 'de_CH_informal',
		'fr' => 'fr_FR',
		'it' => 'it_IT',
		'en' => 'en_US',
	);

	/**
	 * Cache parsed language catalogues for this request, without switching the site locale.
	 *
	 * @var array
	 */
	private static array $catalogues = array();

	/** The safe fallback for all unsupported visitor languages. */
	private static function english(): array {
		return array(
			'code'   => 'en',
			'locale' => self::LOCALES['en'],
		);
	}

	/**
	 * Map a real language/locale to the supported guest languages. Unknown languages
	 * deliberately use English instead of inheriting a different site's language.
	 *
	 * @param mixed $value Current language or locale from WordPress or a multilingual plugin.
	 * @return array|null
	 */
	private static function parse( $value ): ?array {
		if ( ! is_string( $value ) || ! preg_match( '/^([a-z]{2})(?:[-_][a-z0-9]{2,8})*$/iD', $value, $match ) ) {
			return null;
		}
		$code = strtolower( $match[1] );
		if ( ! isset( self::LOCALES[ $code ] ) ) {
			return self::english();
		}
		$locale = self::LOCALES[ $code ];
		// Honour a real regional locale and the two official German formality
		// variants when auto selects that locale. Do not invent variants.
		if ( preg_match( '/^[a-z]{2}[-_]([a-z]{2})(?:[-_]|$)/iD', $value, $region ) ) {
			$locale = $code . '_' . strtoupper( $region[1] );
		}
		$normalized = strtolower( str_replace( '-', '_', $value ) );
		if ( 'de_ch_informal' === $normalized ) {
			$locale = 'de_CH_informal';
		} elseif ( 'de_de_formal' === $normalized ) {
			$locale = 'de_DE_formal';
		}
		return array(
			'code'   => $code,
			'locale' => $locale,
		);
	}

	/**
	 * Resolve auto for the current public page, or an explicit language regardless of locale.
	 *
	 * @param string $requested Configured widget language.
	 * @return array{code:string,locale:string}
	 */
	public static function resolve( string $requested ): array {
		if ( 'auto' !== $requested ) {
			return self::parse( $requested ) ?? self::english();
		}
		// The language of the content currently being rendered takes precedence
		// over WordPress installation and administrator preferences.
		if ( function_exists( 'pll_current_language' ) ) {
			$selected = self::parse( pll_current_language( 'locale' ) ) ?? self::parse( pll_current_language( 'slug' ) );
			if ( null !== $selected ) {
				return $selected;
			}
		}
		$selected = self::parse( apply_filters( 'wpml_current_language', null ) ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Documented WPML interoperability filter, not a hook owned by NiceMenu.
		if ( null !== $selected ) {
			return $selected;
		}
		return self::parse( get_locale() ) ?? self::english();
	}

	/**
	 * Load the selected plugin catalog using WordPress' native translation reader.
	 * Read only installed WordPress language packs. Explicit widget languages
	 * can differ from the administrator without switching the surrounding locale.
	 *
	 * @param string $locale The resolved, approved locale.
	 * @return array
	 */
	private static function catalogues( string $locale ): array {
		if ( ! isset( self::$catalogues[ $locale ] ) ) {
			self::$catalogues[ $locale ] = array();
			// Only a validated language/region pair may form a file path.
			if ( ! preg_match( '/^(?:de|fr|it|en)_[A-Z]{2}$/D', $locale ) && ! in_array( $locale, array( 'de_CH_informal', 'de_DE_formal' ), true ) ) {
				return array();
			}
			$canonical = self::LOCALES[ substr( $locale, 0, 2 ) ];
			foreach ( array_unique( array( $locale, $canonical ) ) as $candidate ) {
				if ( defined( 'WP_LANG_DIR' ) ) {
					$base = WP_LANG_DIR . '/plugins/nicemenu-' . $candidate;
					foreach ( array( $base . '.l10n.php', $base . '.mo' ) as $file ) {
						$catalogue = \WP_Translation_File::create( $file );
						if ( false !== $catalogue ) {
							self::$catalogues[ $locale ][] = $catalogue;
						}
					}
				}
			}
		}
		return self::$catalogues[ $locale ];
	}

	/**
	 * When WordPress is already using the guest locale, honour its ordinary
	 * gettext translations and filters as well as the official language packs.
	 * Literal gettext messages also keep these sources available to translators.
	 *
	 * @return array
	 */
	private static function wordpress_messages(): array {
		return array(
			'label'   => __( 'Book a table', 'nicemenu' ),
			'load'    => __( 'Load reservations', 'nicemenu' ),
			'note'    => __( 'Loading connects your browser to NiceMenu.', 'nicemenu' ),
			'loading' => __( 'Loading reservations…', 'nicemenu' ),
			'error'   => __( 'The widget could not be loaded. Please use the reservation link.', 'nicemenu' ),
		);
	}

	/**
	 * Translate the same gettext sources used by the admin/native catalogues, but
	 * select the guest locale explicitly. Do not switch the global WordPress locale.
	 *
	 * @param string $locale The resolved guest locale.
	 * @return array
	 */
	public static function messages( string $locale ): array {
		// Fixed English msgids, included in the nicemenu translation catalogue.
		$messages  = array(
			'label'   => 'Book a table',
			'load'    => 'Load reservations',
			'note'    => 'Loading connects your browser to NiceMenu.',
			'loading' => 'Loading reservations…',
			'error'   => 'The widget could not be loaded. Please use the reservation link.',
		);
		$wordpress = array();
		if ( get_locale() === $locale && determine_locale() === $locale && \WP_Translation_Controller::get_instance()->get_locale() === $locale ) {
			$wordpress = self::wordpress_messages();
		}
		foreach ( $messages as $key => $source ) {
			if ( isset( $wordpress[ $key ] ) && '' !== $wordpress[ $key ] && $wordpress[ $key ] !== $source ) {
				$messages[ $key ] = $wordpress[ $key ];
				continue;
			}
			foreach ( self::catalogues( $locale ) as $catalogue ) {
				$translation = $catalogue->translate( $source );
				if ( is_string( $translation ) && '' !== $translation ) {
					$messages[ $key ] = $translation;
					break;
				}
			}
		}
		return $messages;
	}

	/**
	 * Local labels for the settings and block previews, without a service request.
	 *
	 * @return array<string,string>
	 */
	public static function preview_labels(): array {
		$labels = array();
		foreach ( array( 'auto', 'de', 'fr', 'it', 'en' ) as $language ) {
			$locale              = self::resolve( $language )['locale'];
			$labels[ $language ] = self::messages( $locale )['label'];
		}
		return $labels;
	}
}
