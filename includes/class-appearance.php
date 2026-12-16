<?php
/**
 * Validated button appearance matching the shared NiceMenu button designer.
 *
 * @package NiceMenu
 */

namespace NiceMenu\Integration;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Keeps both local designs independent and supports centrally managed buttons. */
final class Appearance {
	const FONT = '"Inter", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif';

	/**
	 * Numeric field limits, shared with the NiceMenu designer contract.
	 *
	 * @return array
	 */
	public static function ranges(): array {
		return array(
			'radius'         => array( 0, 100, 1 ),
			'border_width'   => array( 0, 12, 1 ),
			'padding_y'      => array( 0, 80, 1 ),
			'padding_x'      => array( 0, 120, 1 ),
			'font_size'      => array( 12, 64, 1 ),
			'font_weight'    => array( 100, 900, 100 ),
			'letter_spacing' => array( -2, 10, 0.1 ),
			'transition_ms'  => array( 0, 2000, 1 ),
		);
	}

	/**
	 * Default values for the two independent designs.
	 *
	 * @return array
	 */
	public static function defaults(): array {
		$result = array();
		foreach ( array( 'button', 'mini' ) as $prefix ) {
			foreach ( array(
				'template'           => 'nicemenu',
				'background'         => '#c62d4d',
				'color'              => '#ffffff',
				'border_color'       => '#c62d4d',
				'hover_background'   => '#c62d4d',
				'hover_color'        => '#ffffff',
				'hover_border_color' => '#c62d4d',
				'radius'             => '10',
				'size'               => 'normal',
				'icon'               => 'calendar',
				'align'              => 'center',
				'font_family'        => self::FONT,
				'font_size'          => '18',
				'font_weight'        => '600',
				'letter_spacing'     => '0',
				'uppercase'          => '0',
				'border_width'       => '2',
				'padding_y'          => '14',
				'padding_x'          => '24',
				'transition_ms'      => '200',
			) as $key => $value ) {
				$result[ $prefix . '_' . $key ] = $value;
			}
		}
		$result['button_template'] = 'theme';
		$result['button_icon']     = 'none';
		return $result;
	}

	/**
	 * Expand old settings without replacing saved designs or writing to storage.
	 *
	 * @param array $settings Merged settings.
	 * @param array $saved Original stored values.
	 * @return array
	 */
	public static function migrate( array $settings, array $saved ): array {
		foreach ( array( 'button', 'mini' ) as $prefix ) {
			$outline = 'outline' === $settings[ $prefix . '_template' ];
			$derived = array(
				'border_color'       => $settings[ $prefix . '_background' ],
				'hover_background'   => $settings[ $prefix . '_background' ],
				'hover_color'        => $settings[ $prefix . '_color' ],
				'hover_border_color' => $settings[ $prefix . '_background' ],
			);
			if ( isset( $saved[ $prefix . '_template' ] ) ) {
				$derived['font_size']   = 'large' === $settings[ $prefix . '_size' ] ? '18' : '16';
				$derived['font_family'] = 'inherit';
				$derived['padding_y']   = '10';
				$derived['padding_x']   = '20';
			}
			foreach ( $derived as $key => $value ) {
				if ( ! isset( $saved[ $prefix . '_' . $key ] ) ) {
					$settings[ $prefix . '_' . $key ] = $value;
				}
			}
			// Old outline presets used the fill color as their visible text color.
			if ( $outline && ! isset( $saved[ $prefix . '_border_color' ] ) ) {
				$settings[ $prefix . '_color' ]      = $settings[ $prefix . '_background' ];
				$settings[ $prefix . '_background' ] = 'transparent';
			}
		}
		return $settings;
	}

	/**
	 * Validate all local design fields in a partial update.
	 *
	 * @param array $settings Candidate settings.
	 * @return bool
	 */
	public static function valid( array $settings ): bool {
		foreach ( array( 'button', 'mini' ) as $prefix ) {
			foreach ( self::ranges() as $key => $range ) {
				$value = $settings[ $prefix . '_' . $key ];
				if ( ! preg_match( '/^-?\d+(?:\.\d)?$/D', $value ) || (float) $value < $range[0] || (float) $value > $range[1] || abs( (float) $value / $range[2] - round( (float) $value / $range[2] ) ) > 0.0001 ) {
					return false;
				}
			}
			foreach ( array( 'background', 'color', 'border_color', 'hover_background', 'hover_color', 'hover_border_color' ) as $key ) {
				$value       = $settings[ $prefix . '_' . $key ];
				$transparent = in_array( $key, array( 'background', 'border_color', 'hover_background', 'hover_border_color' ), true );
				if ( ! ( $transparent && 'transparent' === $value ) && ! preg_match( '/^#[a-f0-9]{6}$/iD', $value ) ) {
					return false;
				}
			}
			if ( ! preg_match( '/^[a-z0-9 ,\'"-]{1,120}$/iD', $settings[ $prefix . '_font_family' ] ) || ! in_array( $settings[ $prefix . '_uppercase' ], array( '0', '1' ), true ) ) {
				return false;
			}
		}
		return true;
	}

	/**
	 * Public design using the exact shared formatter property names.
	 *
	 * @param array  $settings Validated settings.
	 * @param string $view Button or mini.
	 * @return array
	 */
	public static function design( array $settings, string $view ): array {
		$prefix = 'mini' === $view ? 'mini' : 'button';
		$map    = array(
			'background'         => 'background',
			'color'              => 'color',
			'border_color'       => 'borderColor',
			'hover_background'   => 'hoverBackground',
			'hover_color'        => 'hoverColor',
			'hover_border_color' => 'hoverBorderColor',
			'font_family'        => 'fontFamily',
			'font_size'          => 'fontSize',
			'font_weight'        => 'fontWeight',
			'letter_spacing'     => 'letterSpacing',
			'radius'             => 'radius',
			'border_width'       => 'borderWidth',
			'padding_y'          => 'paddingY',
			'padding_x'          => 'paddingX',
			'transition_ms'      => 'transitionMs',
		);
		$result = array();
		foreach ( $map as $key => $property ) {
			$value               = $settings[ $prefix . '_' . $key ];
			$result[ $property ] = isset( self::ranges()[ $key ] ) ? (float) $value : $value;
		}
		$result['uppercase'] = '1' === $settings[ $prefix . '_uppercase' ];
		$result['fullWidth'] = 'full' === $settings[ $prefix . '_align' ];
		return $result;
	}

	/**
	 * Known classes and safe CSS variables, also usable without JavaScript.
	 *
	 * @param array  $settings Saved settings.
	 * @param string $view Mini or button.
	 * @return array
	 */
	public static function attributes( array $settings, string $view ): array {
		$prefix = 'mini' === $view ? 'mini' : 'button';
		if ( ! self::valid( $settings ) ) {
			$settings = array_merge( $settings, self::defaults() );
		}
		$template = in_array( $settings[ $prefix . '_template' ], array( 'theme', 'managed', 'nicemenu', 'outline', 'rounded' ), true ) ? $settings[ $prefix . '_template' ] : 'theme';
		$size     = in_array( $settings[ $prefix . '_size' ], array( 'compact', 'normal', 'large' ), true ) ? $settings[ $prefix . '_size' ] : 'normal';
		$align    = in_array( $settings[ $prefix . '_align' ], array( 'left', 'center', 'full' ), true ) ? $settings[ $prefix . '_align' ] : 'center';
		$style    = '';
		$design   = self::design( $settings, $view );
		foreach ( $design as $key => $value ) {
			if ( is_bool( $value ) ) {
				continue;
			}
			$style .= '--nicemenu-' . strtolower( preg_replace( '/([A-Z])/', '-$1', $key ) ) . ':' . $value . ( is_float( $value ) ? ( 'transitionMs' === $key ? 'ms' : ( 'fontWeight' === $key ? '' : 'px' ) ) : '' ) . ';';
		}
		$style .= '--nicemenu-transform:' . ( $design['uppercase'] ? 'uppercase' : 'none' ) . ';';
		return array(
			'class' => 'nicemenu-template-' . $template . ' nicemenu-size-' . $size . ' nicemenu-align-' . $align,
			'style' => $style,
			'icon'  => in_array( $settings[ $prefix . '_icon' ], array( 'calendar', 'arrow' ), true ) ? $settings[ $prefix . '_icon' ] : 'none',
		);
	}
}
