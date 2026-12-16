<?php
/**
 * Automatic display rules and responsive positioning of the mini widget.
 *
 * @package NiceMenu
 */

namespace NiceMenu\Integration;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$nicemenu_positions = array(
	'bottom-right' => __( 'Bottom right', 'nicemenu' ),
	'bottom-left'  => __( 'Bottom left', 'nicemenu' ),
	'top-right'    => __( 'Top right', 'nicemenu' ),
	'top-left'     => __( 'Top left', 'nicemenu' ),
);
$nicemenu_page_ids  = Settings::page_ids( $settings['mini_page_ids'] );
$nicemenu_page_ids  = false === $nicemenu_page_ids ? array() : $nicemenu_page_ids;
$nicemenu_pages     = (array) get_pages(
	array(
		'post_status' => 'publish',
		'sort_column' => 'post_title',
		'sort_order'  => 'ASC',
	)
);
$nicemenu_seen      = array();
?>
<section class="nicemenu-card" id="nicemenu-panel-mini" role="tabpanel" aria-labelledby="nicemenu-tab-mini" hidden>
	<h2><?php esc_html_e( 'Mini widget on your website', 'nicemenu' ); ?></h2>
	<p><?php esc_html_e( 'Adds one floating button through the theme footer. No shortcode is required. An existing mini shortcode prevents a second automatic button.', 'nicemenu' ); ?></p>
	<label class="nicemenu-check nicemenu-option-row"><input type="hidden" name="nicemenu_integration_settings[mini_automatic]" value="0"><input type="checkbox" id="nicemenu-mini-automatic" name="nicemenu_integration_settings[mini_automatic]" value="1" <?php checked( $settings['mini_automatic'], '1' ); ?>><span><strong><?php esc_html_e( 'Enable automatic mini widget', 'nicemenu' ); ?></strong><small><?php esc_html_e( 'Display the floating reservation button on the selected pages and devices.', 'nicemenu' ); ?></small></span></label>
	<div class="nicemenu-mini-options" data-nicemenu-mini-options>
		<h3><?php esc_html_e( 'Display rules', 'nicemenu' ); ?></h3>
		<div class="nicemenu-fields">
			<div>
			<?php
			$nicemenu_select(
				'mini_scope',
				__( 'Show on', 'nicemenu' ),
				array(
					'all'     => __( 'All pages', 'nicemenu' ),
					'include' => __( 'Only selected pages', 'nicemenu' ),
					'exclude' => __( 'All except selected pages', 'nicemenu' ), // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude -- A form option, not a database query parameter.
				)
			);
			?>
			</div>
			<div>
			<?php
			$nicemenu_select(
				'mini_devices',
				__( 'Devices', 'nicemenu' ),
				array(
					'all'     => __( 'Desktop and mobile', 'nicemenu' ),
					'desktop' => __( 'Desktop only', 'nicemenu' ),
					'mobile'  => __( 'Mobile only', 'nicemenu' ),
				)
			);
			?>
			</div>
		</div>
		<div class="nicemenu-page-rules" data-nicemenu-page-rules <?php echo 'all' === $settings['mini_scope'] ? 'hidden' : ''; ?>>
			<fieldset><legend><?php esc_html_e( 'Select published pages', 'nicemenu' ); ?></legend>
				<label for="nicemenu-page-search" class="screen-reader-text"><?php esc_html_e( 'Search pages', 'nicemenu' ); ?></label><input type="search" id="nicemenu-page-search" data-nicemenu-page-search placeholder="<?php esc_attr_e( 'Search pages', 'nicemenu' ); ?>">
				<input type="hidden" name="nicemenu_integration_settings[mini_page_ids][]" value="">
				<div class="nicemenu-page-list" data-nicemenu-page-list>
					<?php foreach ( $nicemenu_pages as $nicemenu_page ) : ?>
						<?php
						$nicemenu_seen[]     = (int) $nicemenu_page->ID;
						$nicemenu_page_title = get_the_title( $nicemenu_page );
						?>
						<label class="nicemenu-check nicemenu-page-choice" data-nicemenu-page-choice><input type="checkbox" name="nicemenu_integration_settings[mini_page_ids][]" value="<?php echo esc_attr( (string) $nicemenu_page->ID ); ?>" <?php checked( in_array( (int) $nicemenu_page->ID, $nicemenu_page_ids, true ) ); ?>> <span><?php echo esc_html( '' !== $nicemenu_page_title ? $nicemenu_page_title : __( '(Untitled page)', 'nicemenu' ) ); ?></span></label>
					<?php endforeach; ?>
					<?php foreach ( array_diff( $nicemenu_page_ids, $nicemenu_seen ) as $nicemenu_missing ) : ?>
						<label class="nicemenu-check nicemenu-page-choice" data-nicemenu-page-choice><input type="checkbox" name="nicemenu_integration_settings[mini_page_ids][]" value="<?php echo esc_attr( (string) $nicemenu_missing ); ?>" checked> <span><?php /* translators: %d: WordPress page ID. */ echo esc_html( sprintf( __( 'Page #%d (not published)', 'nicemenu' ), $nicemenu_missing ) ); ?></span></label>
					<?php endforeach; ?>
					<p data-nicemenu-no-pages <?php echo ! empty( $nicemenu_pages ) || ! empty( $nicemenu_page_ids ) ? 'hidden' : ''; ?>><?php esc_html_e( 'No matching pages.', 'nicemenu' ); ?></p>
				</div>
			</fieldset>
			<p class="description"><?php esc_html_e( 'These rules affect only the automatic footer widget. Explicit shortcodes, blocks and Elementor widgets remain independent.', 'nicemenu' ); ?></p>
			<p class="nicemenu-auto-notice" data-nicemenu-empty-selection <?php echo 'include' !== $settings['mini_scope'] || ! empty( $nicemenu_page_ids ) ? 'hidden' : ''; ?>><?php esc_html_e( 'With no pages selected, the automatic widget will not appear.', 'nicemenu' ); ?></p>
		</div>
		<h3><?php esc_html_e( 'Position and appearance', 'nicemenu' ); ?></h3>
		<div class="nicemenu-fields">
			<div><?php $nicemenu_select( 'mini_position', __( 'Desktop position', 'nicemenu' ), $nicemenu_positions ); ?></div>
			<div>
			<?php
			$nicemenu_select(
				'mini_shape',
				__( 'Appearance', 'nicemenu' ),
				array(
					'label' => __( 'Icon and label', 'nicemenu' ),
					'icon'  => __( 'Icon only', 'nicemenu' ),
				)
			);
			?>
			</div>
			<div><label for="nicemenu-mini-offset-x"><?php esc_html_e( 'Horizontal spacing (0–64 px)', 'nicemenu' ); ?></label><input type="number" id="nicemenu-mini-offset-x" min="0" max="64" name="nicemenu_integration_settings[mini_offset_x]" value="<?php echo esc_attr( $settings['mini_offset_x'] ); ?>" required></div>
			<div><label for="nicemenu-mini-offset-y"><?php esc_html_e( 'Vertical spacing (0–120 px)', 'nicemenu' ); ?></label><input type="number" id="nicemenu-mini-offset-y" min="0" max="120" name="nicemenu_integration_settings[mini_offset_y]" value="<?php echo esc_attr( $settings['mini_offset_y'] ); ?>" required></div>
			<div class="nicemenu-wide"><label for="nicemenu-mini-label"><?php esc_html_e( 'Mini widget label', 'nicemenu' ); ?></label><input type="text" id="nicemenu-mini-label" maxlength="80" name="nicemenu_integration_settings[mini_label]" value="<?php echo esc_attr( $settings['mini_label'] ); ?>" placeholder="<?php esc_attr_e( 'Book a table', 'nicemenu' ); ?>"></div>
		</div>
		<label class="nicemenu-check nicemenu-option-row"><input type="hidden" name="nicemenu_integration_settings[mini_mobile_custom]" value="0"><input id="nicemenu-mini-mobile-custom" type="checkbox" name="nicemenu_integration_settings[mini_mobile_custom]" value="1" <?php checked( $settings['mini_mobile_custom'], '1' ); ?>><span><strong><?php esc_html_e( 'Separate mobile position', 'nicemenu' ); ?></strong><small><?php esc_html_e( 'Use different corner and spacing on screens up to 767 px wide.', 'nicemenu' ); ?></small></span></label>
		<div class="nicemenu-fields" data-nicemenu-mobile-position <?php echo '1' === $settings['mini_mobile_custom'] ? '' : 'hidden'; ?>>
			<div class="nicemenu-wide"><?php $nicemenu_select( 'mini_mobile_position', __( 'Mobile position', 'nicemenu' ), $nicemenu_positions ); ?></div>
			<div><label for="nicemenu-mini-mobile-offset-x"><?php esc_html_e( 'Horizontal spacing (0–64 px)', 'nicemenu' ); ?></label><input type="number" id="nicemenu-mini-mobile-offset-x" min="0" max="64" name="nicemenu_integration_settings[mini_mobile_offset_x]" value="<?php echo esc_attr( $settings['mini_mobile_offset_x'] ); ?>" required></div>
			<div><label for="nicemenu-mini-mobile-offset-y"><?php esc_html_e( 'Vertical spacing (0–120 px)', 'nicemenu' ); ?></label><input type="number" id="nicemenu-mini-mobile-offset-y" min="0" max="120" name="nicemenu_integration_settings[mini_mobile_offset_y]" value="<?php echo esc_attr( $settings['mini_mobile_offset_y'] ); ?>" required></div>
		</div>
		<p class="description"><?php esc_html_e( 'Position settings also apply to manually inserted mini widgets. Device and page rules apply only to the automatic one.', 'nicemenu' ); ?></p>
		<button type="button" class="button" data-nicemenu-open-tab="design" data-nicemenu-open-target="mini"><?php esc_html_e( 'Design the mini widget', 'nicemenu' ); ?> →</button>
	</div>
</section>
