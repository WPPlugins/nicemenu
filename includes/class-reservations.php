<?php
/**
 * Reservation module: render public identities, reuse the hosted NiceMenu widget.
 *
 * @package NiceMenu
 */

namespace NiceMenu\Integration;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-guest-language.php';

/** Embeds reservations using the existing public NiceMenu service. */
final class Reservations implements Module {
	/**
	 * Shared plugin settings.
	 *
	 * @var Settings
	 */
	private Settings $settings;

	/**
	 * Whether a mini widget has already been rendered in this request.
	 *
	 * @var bool
	 */
	private bool $mini_rendered = false;

	/**
	 * Prevent repeated footer hooks from creating another widget.
	 *
	 * @var bool
	 */
	private bool $footer_rendered = false;

	/**
	 * Create a reservation module.
	 *
	 * @param Settings $settings Shared settings.
	 */
	public function __construct( Settings $settings ) {
		$this->settings = $settings;
	}

	/** Register the stable reservation shortcode. */
	public function register(): void {
		add_shortcode( 'nicemenu_reservation', array( $this, 'shortcode' ) );
		add_action( 'init', array( $this, 'register_block' ), 20 );
		add_action( 'elementor/widgets/register', array( $this, 'register_elementor' ) );
		add_action( 'wp_footer', array( $this, 'footer' ), 10 );
		add_action( 'wp_enqueue_scripts', array( $this, 'automatic_assets' ) );
	}

	/** Preload the automatic widget's local assets before the theme prints its head. */
	public function automatic_assets(): void {
		$settings = $this->settings->get();
		if ( $this->automatic_applies( $settings ) ) {
			$this->assets();
		}
	}

	/**
	 * Whether an automatic mini widget belongs on this request's page.
	 *
	 * @param array $settings Saved site settings.
	 * @return bool
	 */
	private function automatic_applies( array $settings ): bool {
		if ( self::editor_context() || is_feed() || is_embed() || wp_doing_ajax() || '1' !== $settings['enabled'] || '1' !== $settings['mini_automatic'] || false === $this->settings->connection( $settings['embed_url'], $settings['public_token'] ) ) {
			return false;
		}
		$ids = Settings::page_ids( $settings['mini_page_ids'] );
		if ( false === $ids ) {
			return false;
		}
		$selected = is_page() && in_array( get_queried_object_id(), $ids, true );
		return match ( $settings['mini_scope'] ) {
			'all' => true,
			'include' => $selected,
			'exclude' => ! $selected,
			default => false,
		};
	}

	/** Add one mini widget before WordPress prints its footer scripts. */
	public function footer(): void {
		if ( $this->mini_rendered || $this->footer_rendered || ! $this->automatic_applies( $this->settings->get() ) ) {
			return;
		}
		$this->footer_rendered = true;
		echo $this->render( array( 'view' => 'mini' ), true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- The renderer returns fully escaped markup.
	}

	/** Register the native block through WordPress' metadata API. */
	public function register_block(): void {
		wp_register_script( 'nicemenu-reservation-editor', plugins_url( 'blocks/reservation/index.js', NICEMENU_INTEGRATION_FILE ), array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n' ), NICEMENU_INTEGRATION_VERSION, true );
		wp_set_script_translations( 'nicemenu-reservation-editor', 'nicemenu' );
		register_block_type( dirname( NICEMENU_INTEGRATION_FILE ) . '/blocks/reservation', array( 'render_callback' => array( $this, 'editor_render' ) ) );
		add_action( 'enqueue_block_editor_assets', array( $this, 'block_preview_labels' ), 20 );
	}

	/** Attach plain guest-label preview data only to the editor script. */
	public function block_preview_labels(): void {
		$language = $this->settings->get()['language'];
		$preview  = array(
			'labels'          => Guest_Language::preview_labels(),
			'defaultLanguage' => in_array( $language, array( 'auto', 'de', 'fr', 'it', 'en' ), true ) ? $language : 'auto',
			'autoLanguage'    => Guest_Language::resolve( 'auto' )['code'],
		);
		wp_add_inline_script( 'nicemenu-reservation-editor', 'window.NiceMenuGuestPreview=' . wp_json_encode( $preview, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ) . ';', 'before' );
	}

	/**
	 * Add the optional Elementor widget without requiring Elementor to run the plugin.
	 *
	 * @param object $manager Elementor widgets manager.
	 */
	public function register_elementor( $manager ): void {
		if ( ! class_exists( '\Elementor\Widget_Base' ) ) {
			return;
		}
		require_once __DIR__ . '/class-elementor-reservation.php';
		Elementor_Reservation::set_renderer( $this );
		$manager->register( new Elementor_Reservation() );
	}

	/**
	 * Render Gutenberg and Elementor through the identical shortcode contract.
	 * Unset editor defaults inherit the saved site setting (including managed designs).
	 *
	 * @param array $attributes Block or widget settings.
	 * @return string
	 */
	public function editor_render( array $attributes ): string {
		$args = array();
		foreach ( array( 'view', 'profile', 'language', 'loading', 'label' ) as $key ) {
			$value = $attributes[ $key ] ?? '';
			if ( is_string( $value ) && '' !== $value && 'default' !== $value ) {
				$args[ $key ] = $value;
			}
		}
		return $this->shortcode( $args );
	}

	/** Determine a local editor/preview context where no remote widget may load. */
	private static function editor_context(): bool {
		if ( is_admin() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
			return true;
		}
		if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance ) ) {
			$elementor = \Elementor\Plugin::$instance;
			return ( isset( $elementor->editor ) && $elementor->editor->is_edit_mode() ) || ( isset( $elementor->preview ) && $elementor->preview->is_preview_mode() );
		}
		return false;
	}

	/** Enqueue the bundled adapter once; no external request is made here. */
	private function assets(): void {
		wp_enqueue_script( 'nicemenu-button-design', plugins_url( 'assets/button-design.js', NICEMENU_INTEGRATION_FILE ), array(), NICEMENU_INTEGRATION_VERSION, true );
		wp_enqueue_script( 'nicemenu-reservations', plugins_url( 'assets/reservations.js', NICEMENU_INTEGRATION_FILE ), array( 'nicemenu-button-design' ), NICEMENU_INTEGRATION_VERSION, true );
		wp_enqueue_style( 'nicemenu-reservations', plugins_url( 'assets/reservations.css', NICEMENU_INTEGRATION_FILE ), array(), NICEMENU_INTEGRATION_VERSION );
	}

	/**
	 * Render an instance. Never fetch restaurant data in PHP or store bookings here.
	 *
	 * @param array|string $attributes Shortcode attributes.
	 * @return string
	 */
	public function shortcode( $attributes = array() ): string {
		return $this->render( $attributes, false );
	}

	/**
	 * Output the shared widget markup; automatic display rules never change explicit embeds.
	 *
	 * @param array|string $attributes Embed attributes.
	 * @param bool         $automatic Whether this is the automatic footer instance.
	 * @return string
	 */
	private function render( $attributes, bool $automatic ): string {
		if ( self::editor_context() ) {
			return '<p>' . esc_html__( 'NiceMenu reservation widget. The live widget is shown on your website.', 'nicemenu' ) . '</p>';
		}
		$settings = $this->settings->get();
		if ( '1' !== $settings['enabled'] ) {
			return '';
		}
		$connection = $this->settings->connection( $settings['embed_url'], $settings['public_token'] );
		if ( false === $connection ) {
			return '';
		}
		$original_attributes = is_array( $attributes ) ? $attributes : array();
		$attributes          = shortcode_atts(
			array(
				'view'     => $settings['view'],
				'profile'  => $settings['profile'],
				'language' => $settings['language'],
				'label'    => '',
				'loading'  => $settings['loading'],
			),
			is_array( $attributes ) ? $attributes : array(),
			'nicemenu_reservation'
		);
		foreach ( $attributes as $value ) {
			if ( ! is_string( $value ) ) {
				return '';
			}
		}
		if ( ! in_array( $attributes['view'], array( 'inline', 'mini', 'button' ), true ) || ! in_array( $attributes['loading'], array( 'automatic', 'click' ), true ) || ! in_array( $attributes['language'], array( 'auto', 'de', 'fr', 'it', 'en' ), true ) || ! preg_match( '/^[A-Za-z0-9_-]{1,64}$/D', $attributes['profile'] ) ) {
			return '';
		}
		if ( 'mini' === $attributes['view'] && '1' === $settings['mini_automatic'] && $this->mini_rendered ) {
			return '';
		}
		if ( 'mini' === $attributes['view'] && '' === $attributes['label'] ) {
			$attributes['label'] = $settings['mini_label'];
		}
		$guest_language = Guest_Language::resolve( $attributes['language'] );
		$language       = $guest_language['code'];
		$messages       = Guest_Language::messages( $guest_language['locale'] );
		$custom_label   = wp_html_excerpt( sanitize_text_field( $attributes['label'] ), 80, '' );
		$label          = '' !== $custom_label ? $custom_label : $messages['label'];
		$url            = add_query_arg(
			array(
				'widget' => $attributes['profile'],
				'lang'   => $language,
			),
			$connection['url']
		);
		$this->assets();
		if ( 'mini' === $attributes['view'] ) {
			$this->mini_rendered = true;
		}
		$appearance = Appearance::attributes( $settings, $attributes['view'] );
		$classes    = 'nicemenu-reservation nicemenu-view-' . $attributes['view'] . ' ' . $appearance['class'];
		$style      = $appearance['style'];
		$devices    = 'all';
		if ( 'mini' === $attributes['view'] ) {
			$position = in_array( $settings['mini_position'], Settings::CORNERS, true ) ? $settings['mini_position'] : 'bottom-right';
			$classes .= ' nicemenu-position-' . $position;
			$style   .= '--nicemenu-x:' . min( 64, max( 0, (int) $settings['mini_offset_x'] ) ) . 'px;--nicemenu-y:' . min( 120, max( 0, (int) $settings['mini_offset_y'] ) ) . 'px;';
			if ( '1' === $settings['mini_mobile_custom'] && in_array( $settings['mini_mobile_position'], Settings::CORNERS, true ) ) {
				$classes .= ' nicemenu-mobile-position-' . $settings['mini_mobile_position'];
				$style   .= '--nicemenu-mobile-x:' . min( 64, max( 0, (int) $settings['mini_mobile_offset_x'] ) ) . 'px;--nicemenu-mobile-y:' . min( 120, max( 0, (int) $settings['mini_mobile_offset_y'] ) ) . 'px;';
			}
			if ( $automatic && in_array( $settings['mini_devices'], array( 'all', 'desktop', 'mobile' ), true ) ) {
				$devices  = $settings['mini_devices'];
				$classes .= ' nicemenu-automatic-mini nicemenu-devices-' . $devices;
			}
		}
		$icon_only = 'mini' === $attributes['view'] && 'icon' === $settings['mini_shape'];
		$icon      = $icon_only && 'none' === $appearance['icon'] ? 'calendar' : $appearance['icon'];
		$id        = wp_unique_id( 'nicemenu-reservation-' );
		$data      = array(
			'location'        => $connection['location'],
			'token'           => $connection['token'],
			'profile'         => $attributes['profile'],
			'view'            => $attributes['view'],
			'language'        => $language,
			'loading'         => $attributes['loading'],
			'label'           => $label,
			'designSource'    => 'managed' === $settings[ ( 'mini' === $attributes['view'] ? 'mini' : 'button' ) . '_template' ] ? 'managed' : 'local',
			'profileOverride' => isset( $original_attributes['profile'] ),
			'labelOverride'   => '' !== $custom_label,
			'automaticMini'   => $automatic,
			'devices'         => $devices,
		);
		ob_start();
		?>
		<section class="<?php echo esc_attr( $classes ); ?>" style="<?php echo esc_attr( $style ); ?>" lang="<?php echo esc_attr( $language ); ?>" aria-label="<?php echo esc_attr( $label ); ?>" data-nicemenu-widget="<?php echo esc_attr( wp_json_encode( $data ) ); ?>">
			<div id="<?php echo esc_attr( $id ); ?>" data-nicemenu-target></div>
			<?php if ( 'click' === $attributes['loading'] && 'inline' === $attributes['view'] ) : ?>
				<p data-nicemenu-load-row><button type="button" class="nicemenu-load" data-nicemenu-load aria-controls="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $messages['load'] ); ?></button></p>
			<?php endif; ?>
			<?php if ( 'click' === $attributes['loading'] ) : ?>
				<p class="nicemenu-service-note"><?php echo esc_html( $messages['note'] ); ?></p>
			<?php endif; ?>
			<p class="nicemenu-status" role="status" data-nicemenu-status data-loading="<?php echo esc_attr( $messages['loading'] ); ?>" data-error="<?php echo esc_attr( $messages['error'] ); ?>"></p>
			<p data-nicemenu-fallback>
				<a class="nicemenu-trigger wp-element-button wp-block-button__link<?php echo $icon_only ? ' nicemenu-icon-only' : ''; ?>" href="<?php echo esc_url( $url ); ?>" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $label ); ?>" data-nicemenu-trigger data-icon="<?php echo esc_attr( $icon ); ?>">
					<?php if ( 'none' !== $icon ) : ?>
						<svg aria-hidden="true" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8"><path d="<?php echo 'arrow' === $icon ? 'M5 12h14m-6-6 6 6-6 6' : 'M5 5h14v15H5zM8 2v6m8-6v6M5 10h14'; ?>"/></svg>
					<?php endif; ?>
					<span data-nicemenu-label<?php echo $icon_only ? ' class="screen-reader-text"' : ''; ?>><?php echo esc_html( $label ); ?></span>
				</a>
			</p>
		</section>
		<?php
		return (string) ob_get_clean();
	}
}
