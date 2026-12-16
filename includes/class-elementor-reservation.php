<?php
/**
 * Optional Elementor reservation widget. Loaded only after Elementor registers its widgets.
 *
 * @package NiceMenu
 */

namespace NiceMenu\Integration;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Thin adapter; all rendering and validation remain in the reservation module. */
final class Elementor_Reservation extends \Elementor\Widget_Base {
	/**
	 * Shared reservation module for the current request.
	 *
	 * @var Reservations|null
	 */
	private static ?Reservations $renderer = null;

	/**
	 * Assign the shared renderer for Elementor instances.
	 *
	 * @param Reservations $reservations The registered reservation module.
	 */
	public static function set_renderer( Reservations $reservations ): void {
		self::$renderer = $reservations;
	}

	/**
	 * Return the stable Elementor widget identifier.
	 *
	 * @return string
	 */
	public function get_name(): string {
		return 'nicemenu-reservation';
	}

	/**
	 * Return the widget title.
	 *
	 * @return string
	 */
	public function get_title(): string {
		return __( 'NiceMenu reservations', 'nicemenu' );
	}

	/**
	 * Return the widget icon.
	 *
	 * @return string
	 */
	public function get_icon(): string {
		return 'eicon-calendar';
	}

	/**
	 * Return the widget categories.
	 *
	 * @return array
	 */
	public function get_categories(): array {
		return array( 'general' );
	}

	/** Register native Elementor controls without exposing account identifiers. */
	protected function register_controls(): void {
		$this->start_controls_section( 'nicemenu_content', array( 'label' => __( 'Reservation settings', 'nicemenu' ) ) );
		$this->add_control(
			'view',
			array(
				'label'   => __( 'Display', 'nicemenu' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'inline',
				'options' => array(
					'inline' => __( 'Inline form', 'nicemenu' ),
					'button' => __( 'Reservation button', 'nicemenu' ),
					'mini'   => __( 'Mini widget', 'nicemenu' ),
				),
			)
		);
		$this->add_control(
			'label',
			array(
				'label'       => __( 'Button label (optional)', 'nicemenu' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '',
				'description' => __( 'Leave empty to use the configured label.', 'nicemenu' ),
			)
		);
		$this->add_control(
			'language',
			array(
				'label'   => __( 'Language', 'nicemenu' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'default',
				'options' => array(
					'default' => __( 'Use plugin settings', 'nicemenu' ),
					'auto'    => __( 'Website language', 'nicemenu' ),
					'de'      => __( 'German', 'nicemenu' ),
					'fr'      => __( 'French', 'nicemenu' ),
					'it'      => __( 'Italian', 'nicemenu' ),
					'en'      => __( 'English', 'nicemenu' ),
				),
			)
		);
		$this->add_control(
			'loading',
			array(
				'label'   => __( 'Loading', 'nicemenu' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'default',
				'options' => array(
					'default'   => __( 'Use plugin settings', 'nicemenu' ),
					'automatic' => __( 'Automatically', 'nicemenu' ),
					'click'     => __( 'Only after a click', 'nicemenu' ),
				),
			)
		);
		$this->add_control(
			'profile',
			array(
				'label'       => __( 'Widget profile', 'nicemenu' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '',
				'description' => __( 'Leave empty to use the configured profile.', 'nicemenu' ),
			)
		);
		$this->end_controls_section();
	}

	/** Do not freeze connection-dependent markup or generated element IDs in Elementor's cache. */
	protected function is_dynamic_content(): bool {
		return true;
	}

	/** Render only through the common escaped output path. */
	protected function render(): void {
		if ( null !== self::$renderer ) {
			echo self::$renderer->editor_render( $this->get_settings_for_display() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Shared renderer returns fully escaped public markup or local editor placeholder.
		}
	}
}
