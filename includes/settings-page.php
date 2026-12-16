<?php
/**
 * NiceMenu settings, shortcode generator, design editor and instructions.
 *
 * @package NiceMenu
 * @var array $settings Current settings, checked by the settings controller.
 */

namespace NiceMenu\Integration;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$nicemenu_select = static function ( string $key, string $label, array $options ) use ( $settings ): void {
	?>
	<label for="nicemenu-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label>
	<select id="nicemenu-<?php echo esc_attr( $key ); ?>" name="nicemenu_integration_settings[<?php echo esc_attr( $key ); ?>]">
		<?php foreach ( $options as $value => $nicemenu_text ) : ?>
			<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $settings[ $key ], $value ); ?>><?php echo esc_html( $nicemenu_text ); ?></option>
		<?php endforeach; ?>
	</select>
	<?php
};
?>
<div class="wrap nicemenu-settings nicemenu-dashboard" data-nicemenu-settings data-nicemenu-guest-labels="<?php echo esc_attr( wp_json_encode( Guest_Language::preview_labels() ) ); ?>" data-nicemenu-guest-auto-language="<?php echo esc_attr( Guest_Language::resolve( 'auto' )['code'] ); ?>">
	<?php require __DIR__ . '/admin-header.php'; ?>
	<hr class="wp-header-end">
	<?php require __DIR__ . '/admin-navigation.php'; ?>
	<section class="nicemenu-intro"><div><h2><?php esc_html_e( 'Reservations', 'nicemenu' ); ?></h2><p><?php esc_html_e( 'Choose how guests book, adjust the design and control the floating mini widget.', 'nicemenu' ); ?></p></div><a class="button" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Open your website', 'nicemenu' ); ?> ↗</a></section>
	<?php settings_errors( Settings::OPTION ); ?>
	<form action="options.php" method="post" data-nicemenu-form>
		<?php settings_fields( 'nicemenu' ); ?>
		<div class="nicemenu-service-bar">
			<span class="nicemenu-connected"><span aria-hidden="true">●</span> <?php esc_html_e( 'NiceMenu connected', 'nicemenu' ); ?></span>
			<input type="hidden" name="nicemenu_integration_settings[enabled]" value="0">
			<label><input type="checkbox" name="nicemenu_integration_settings[enabled]" value="1" <?php checked( $settings['enabled'], '1' ); ?>> <strong><?php esc_html_e( 'Enable the NiceMenu service', 'nicemenu' ); ?></strong></label>
		</div>
		<div class="nicemenu-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Reservation settings', 'nicemenu' ); ?>">
			<button type="button" role="tab" id="nicemenu-tab-shortcodes" aria-controls="nicemenu-panel-shortcodes" aria-selected="true" data-nicemenu-tab="shortcodes"><?php esc_html_e( 'Embedding', 'nicemenu' ); ?></button>
			<button type="button" role="tab" id="nicemenu-tab-design" aria-controls="nicemenu-panel-design" aria-selected="false" tabindex="-1" data-nicemenu-tab="design"><?php esc_html_e( 'Design buttons', 'nicemenu' ); ?></button>
			<button type="button" role="tab" id="nicemenu-tab-mini" aria-controls="nicemenu-panel-mini" aria-selected="false" tabindex="-1" data-nicemenu-tab="mini"><?php esc_html_e( 'Mini widget', 'nicemenu' ); ?></button>
			<button type="button" role="tab" id="nicemenu-tab-guide" aria-controls="nicemenu-panel-guide" aria-selected="false" tabindex="-1" data-nicemenu-tab="guide"><?php esc_html_e( 'Instructions', 'nicemenu' ); ?></button>
		</div>
		<div class="nicemenu-workspace">
			<div>
				<section class="nicemenu-card" id="nicemenu-panel-shortcodes" role="tabpanel" aria-labelledby="nicemenu-tab-shortcodes">
					<h2><?php esc_html_e( 'Choose your widget', 'nicemenu' ); ?></h2>
					<div class="nicemenu-fields">
						<div>
						<?php
						$nicemenu_select(
							'view',
							__( 'Display', 'nicemenu' ),
							array(
								'mini'   => __( 'Mini widget', 'nicemenu' ),
								'button' => __( 'Reservation button', 'nicemenu' ),
								'inline' => __( 'Inline form', 'nicemenu' ),
							)
						);
						?>
						</div>
						<div data-nicemenu-shortcode-label><label for="nicemenu-generator-label"><?php esc_html_e( 'Shortcode button label', 'nicemenu' ); ?></label><input id="nicemenu-generator-label" type="text" maxlength="80" data-nicemenu-generator-label placeholder="<?php esc_attr_e( 'Book a table', 'nicemenu' ); ?>"><p class="description"><?php esc_html_e( 'Optional. An empty label follows the widget language.', 'nicemenu' ); ?></p></div>
					</div>
					<div class="nicemenu-embed-methods"><p><strong><?php esc_html_e( 'WordPress block editor', 'nicemenu' ); ?> / Elementor</strong><br><?php esc_html_e( 'Search for “NiceMenu reservations” in your editor and choose the display. Or use the shortcode below.', 'nicemenu' ); ?></p><button type="button" class="button" data-nicemenu-open-tab="mini"><?php esc_html_e( 'Configure automatic mini widget', 'nicemenu' ); ?> →</button></div>
					<details class="nicemenu-advanced"><summary><?php esc_html_e( 'Profile, language and loading', 'nicemenu' ); ?></summary><div class="nicemenu-fields">
						<div><label for="nicemenu-profile"><?php esc_html_e( 'Widget profile', 'nicemenu' ); ?></label><input type="text" id="nicemenu-profile" name="nicemenu_integration_settings[profile]" pattern="[A-Za-z0-9_-]{1,64}" maxlength="64" required value="<?php echo esc_attr( $settings['profile'] ); ?>"></div>
						<div>
						<?php
						$nicemenu_select(
							'language',
							__( 'Language', 'nicemenu' ),
							array(
								'auto' => __( 'Website language', 'nicemenu' ),
								'de'   => __( 'German', 'nicemenu' ),
								'fr'   => __( 'French', 'nicemenu' ),
								'it'   => __( 'Italian', 'nicemenu' ),
								'en'   => __( 'English', 'nicemenu' ),
							)
						);
						?>
						</div>
						<div class="nicemenu-wide">
						<?php
						$nicemenu_select(
							'loading',
							__( 'Loading', 'nicemenu' ),
							array(
								'automatic' => __( 'Automatically', 'nicemenu' ),
								'click'     => __( 'Only after a click', 'nicemenu' ),
							)
						);
						?>
						<p class="description"><?php esc_html_e( 'Click-to-load starts the NiceMenu connection only after visitor interaction.', 'nicemenu' ); ?></p></div>
					</div></details>
					<div class="nicemenu-code-box" data-nicemenu-code-box><label for="nicemenu-generated-code"><?php esc_html_e( 'Your shortcode', 'nicemenu' ); ?></label><textarea id="nicemenu-generated-code" data-nicemenu-generated-code readonly rows="3">[nicemenu_reservation]</textarea><button class="button" type="button" data-nicemenu-copy><?php esc_html_e( 'Copy shortcode', 'nicemenu' ); ?></button><p role="status" data-nicemenu-copy-status data-success="<?php esc_attr_e( 'Shortcode copied.', 'nicemenu' ); ?>" data-failure="<?php esc_attr_e( 'Copy the selected shortcode manually.', 'nicemenu' ); ?>"></p></div>
					<p class="nicemenu-auto-notice" data-nicemenu-auto-notice hidden><?php esc_html_e( 'No shortcode needed. The automatic mini widget follows your saved page and device rules.', 'nicemenu' ); ?></p>
				</section>
				<section class="nicemenu-card" id="nicemenu-panel-design" role="tabpanel" aria-labelledby="nicemenu-tab-design" hidden>
					<h2><?php esc_html_e( 'Make it yours', 'nicemenu' ); ?></h2>
					<p><?php esc_html_e( 'The reservation button and mini widget have independent designs. Choose central NiceMenu settings, your website theme, or a local template with the full button editor.', 'nicemenu' ); ?></p>
					<label for="nicemenu-design-target"><?php esc_html_e( 'Design for', 'nicemenu' ); ?></label><select id="nicemenu-design-target"><option value="mini"><?php esc_html_e( 'Mini widget', 'nicemenu' ); ?></option><option value="button"><?php esc_html_e( 'Reservation button', 'nicemenu' ); ?></option></select>
					<?php foreach ( array( 'mini', 'button' ) as $nicemenu_target ) : ?>
						<div data-nicemenu-design="<?php echo esc_attr( $nicemenu_target ); ?>" <?php echo 'button' === $nicemenu_target ? 'hidden' : ''; ?>>
							<div class="nicemenu-fields"><div class="nicemenu-wide">
							<?php
							$nicemenu_select(
								$nicemenu_target . '_template',
								__( 'Design source / template', 'nicemenu' ),
								array(
									'managed'  => __( 'Use current NiceMenu settings', 'nicemenu' ),
									'theme'    => __( 'Website theme', 'nicemenu' ),
									'nicemenu' => __( 'NiceMenu template — edit here', 'nicemenu' ),
									'outline'  => __( 'Outline', 'nicemenu' ),
									'rounded'  => __( 'Rounded', 'nicemenu' ),
								)
							);
							?>
							<p class="description"><?php esc_html_e( 'NiceMenu settings follow the centrally saved design, label and profile on each page load. Website theme keeps your existing theme styles. Local templates are edited below.', 'nicemenu' ); ?></p>
							</div></div>
							<p class="nicemenu-auto-notice" data-nicemenu-managed-note="<?php echo esc_attr( $nicemenu_target ); ?>" hidden><?php esc_html_e( 'The live button uses the latest NiceMenu settings. Use the connection check to retrieve the current public design for this preview. Edit the central design in NiceMenu.', 'nicemenu' ); ?></p>
							<div data-nicemenu-local-design="<?php echo esc_attr( $nicemenu_target ); ?>">
							<h3><?php esc_html_e( 'Colors and hover', 'nicemenu' ); ?></h3><div class="nicemenu-fields">
							<?php
							foreach ( array(
								'background'         => __( 'Background', 'nicemenu' ),
								'color'              => __( 'Text color', 'nicemenu' ),
								'border_color'       => __( 'Border color', 'nicemenu' ),
								'hover_background'   => __( 'Hover background', 'nicemenu' ),
								'hover_color'        => __( 'Hover text color', 'nicemenu' ),
								'hover_border_color' => __( 'Hover border color', 'nicemenu' ),
							) as $nicemenu_part => $nicemenu_text ) :
								?>
								<div><label for="nicemenu-<?php echo esc_attr( $nicemenu_target . '_' . $nicemenu_part ); ?>"><?php echo esc_html( $nicemenu_text ); ?></label><div class="nicemenu-color"><input type="color" aria-label="<?php echo esc_attr( $nicemenu_text ); ?>" data-nicemenu-color-for="nicemenu-<?php echo esc_attr( $nicemenu_target . '_' . $nicemenu_part ); ?>" value="<?php echo esc_attr( 'transparent' === $settings[ $nicemenu_target . '_' . $nicemenu_part ] ? '#ffffff' : $settings[ $nicemenu_target . '_' . $nicemenu_part ] ); ?>"><input type="text" id="nicemenu-<?php echo esc_attr( $nicemenu_target . '_' . $nicemenu_part ); ?>" name="nicemenu_integration_settings[<?php echo esc_attr( $nicemenu_target . '_' . $nicemenu_part ); ?>]" value="<?php echo esc_attr( $settings[ $nicemenu_target . '_' . $nicemenu_part ] ); ?>" pattern="<?php echo in_array( $nicemenu_part, array( 'color', 'hover_color' ), true ) ? '#[A-Fa-f0-9]{6}' : '#[A-Fa-f0-9]{6}|transparent'; ?>" maxlength="11" required></div>
									<?php if ( ! in_array( $nicemenu_part, array( 'color', 'hover_color' ), true ) ) : ?>
								<label class="nicemenu-check"><input type="checkbox" data-nicemenu-transparent-for="nicemenu-<?php echo esc_attr( $nicemenu_target . '_' . $nicemenu_part ); ?>" <?php checked( $settings[ $nicemenu_target . '_' . $nicemenu_part ], 'transparent' ); ?>> <?php esc_html_e( 'Transparent', 'nicemenu' ); ?></label>
								<?php endif; ?></div>
							<?php endforeach; ?>
							</div>
							<h3><?php esc_html_e( 'Typography', 'nicemenu' ); ?></h3><div class="nicemenu-fields">
							<div class="nicemenu-wide"><label for="nicemenu-<?php echo esc_attr( $nicemenu_target ); ?>_font_family"><?php esc_html_e( 'Font family', 'nicemenu' ); ?></label><input type="text" id="nicemenu-<?php echo esc_attr( $nicemenu_target ); ?>_font_family" name="nicemenu_integration_settings[<?php echo esc_attr( $nicemenu_target ); ?>_font_family]" maxlength="120" required list="nicemenu-fonts-<?php echo esc_attr( $nicemenu_target ); ?>" value="<?php echo esc_attr( $settings[ $nicemenu_target . '_font_family' ] ); ?>"><datalist id="nicemenu-fonts-<?php echo esc_attr( $nicemenu_target ); ?>"><option value="<?php echo esc_attr( Appearance::FONT ); ?>">Inter</option><option value="inherit"><?php esc_html_e( 'Website font', 'nicemenu' ); ?></option></datalist><p class="description"><?php esc_html_e( 'Inter is bundled locally. Use inherit for your website font. Other fonts must already be loaded by your theme.', 'nicemenu' ); ?></p></div>
							<div>
							<?php
							$nicemenu_select(
								$nicemenu_target . '_font_weight',
								__( 'Font weight', 'nicemenu' ),
								array(
									'100' => '100',
									'200' => '200',
									'300' => '300',
									'400' => '400',
									'500' => '500',
									'600' => '600',
									'700' => '700',
									'800' => '800',
									'900' => '900',
								)
							);
							?>
									</div>
							<div>
							<?php
							$nicemenu_select(
								$nicemenu_target . '_uppercase',
								__( 'Letter case', 'nicemenu' ),
								array(
									'0' => __( 'As entered', 'nicemenu' ),
									'1' => __( 'Uppercase', 'nicemenu' ),
								)
							);
							?>
									</div>
							</div>
							<h3><?php esc_html_e( 'Shape, spacing and transition', 'nicemenu' ); ?></h3><div class="nicemenu-fields">
							<?php
							foreach ( array(
								'font_size'      => __( 'Font size (12–64 px)', 'nicemenu' ),
								'letter_spacing' => __( 'Letter spacing (−2–10 px)', 'nicemenu' ),
								'radius'         => __( 'Corner radius (0–100 px)', 'nicemenu' ),
								'border_width'   => __( 'Border width (0–12 px)', 'nicemenu' ),
								'padding_y'      => __( 'Vertical padding (0–80 px)', 'nicemenu' ),
								'padding_x'      => __( 'Horizontal padding (0–120 px)', 'nicemenu' ),
								'transition_ms'  => __( 'Hover transition (0–2000 ms)', 'nicemenu' ),
							) as $nicemenu_part => $nicemenu_text ) :
								?>
							<div><label for="nicemenu-<?php echo esc_attr( $nicemenu_target . '_' . $nicemenu_part ); ?>"><?php echo esc_html( $nicemenu_text ); ?></label><input type="number" id="nicemenu-<?php echo esc_attr( $nicemenu_target . '_' . $nicemenu_part ); ?>" name="nicemenu_integration_settings[<?php echo esc_attr( $nicemenu_target . '_' . $nicemenu_part ); ?>]" min="<?php echo esc_attr( Appearance::ranges()[ $nicemenu_part ][0] ); ?>" max="<?php echo esc_attr( Appearance::ranges()[ $nicemenu_part ][1] ); ?>" step="<?php echo esc_attr( Appearance::ranges()[ $nicemenu_part ][2] ); ?>" value="<?php echo esc_attr( $settings[ $nicemenu_target . '_' . $nicemenu_part ] ); ?>" required></div>
							<?php endforeach; ?>
							<div>
							<?php
							$nicemenu_select(
								$nicemenu_target . '_size',
								__( 'Size preset', 'nicemenu' ),
								array(
									'compact' => __( 'Compact', 'nicemenu' ),
									'normal'  => __( 'Normal', 'nicemenu' ),
									'large'   => __( 'Large', 'nicemenu' ),
								)
							);
							?>
									</div>
							</div><p class="description"><?php esc_html_e( '0 ms disables color transitions. Reduced-motion preferences are respected. Numeric fields can be cleared while editing; completed values are checked on save.', 'nicemenu' ); ?></p>
							</div>
							<div class="nicemenu-fields"><div>
							<?php
							$nicemenu_select(
								$nicemenu_target . '_icon',
								__( 'Icon', 'nicemenu' ),
								array(
									'none'     => __( 'None', 'nicemenu' ),
									'calendar' => __( 'Calendar', 'nicemenu' ),
									'arrow'    => __( 'Arrow', 'nicemenu' ),
								)
							);
							?>
																</div>
							<div <?php echo 'mini' === $nicemenu_target ? 'hidden' : ''; ?>>
							<?php
							$nicemenu_select(
								$nicemenu_target . '_align',
								__( 'Alignment', 'nicemenu' ),
								array(
									'left'   => __( 'Left', 'nicemenu' ),
									'center' => __( 'Center', 'nicemenu' ),
									'full'   => __( 'Full width', 'nicemenu' ),
								)
							);
							?>
									</div></div>
						</div>
					<?php endforeach; ?>
				</section>
				<?php require __DIR__ . '/mini-widget-panel.php'; ?>
				<section class="nicemenu-card nicemenu-guide" id="nicemenu-panel-guide" role="tabpanel" aria-labelledby="nicemenu-tab-guide" hidden>
					<h2><?php esc_html_e( 'Ready in a few steps', 'nicemenu' ); ?></h2>
					<h3><?php esc_html_e( 'Automatic mini widget', 'nicemenu' ); ?></h3><ol><li><?php esc_html_e( 'Connect NiceMenu and enable the service.', 'nicemenu' ); ?></li><li><?php esc_html_e( 'Open Mini widget, choose pages and devices, and enable automatic display.', 'nicemenu' ); ?></li><li><?php esc_html_e( 'Choose position and design, save, then clear your website cache.', 'nicemenu' ); ?></li></ol>
					<p><code data-nicemenu-guide-code>[nicemenu_reservation]</code></p>
					<h3><?php esc_html_e( 'WordPress block editor', 'nicemenu' ); ?></h3><p><?php esc_html_e( 'Insert the NiceMenu reservations block, choose its display and save your page. The standard Shortcode block also works.', 'nicemenu' ); ?></p>
					<h3>Elementor</h3><p><?php esc_html_e( 'Find the NiceMenu reservations widget in Elementor, select its display and update your page. The Shortcode widget also works.', 'nicemenu' ); ?></p>
					<h3><?php esc_html_e( 'Classic editor', 'nicemenu' ); ?></h3><p><?php esc_html_e( 'Paste the shortcode into its own paragraph and save the page.', 'nicemenu' ); ?></p>
					<details><summary><?php esc_html_e( 'Which settings belong in NiceMenu?', 'nicemenu' ); ?></summary><p><?php esc_html_e( 'Availability, opening hours, areas, tables, capacities and the reservation dialog stay in NiceMenu. WordPress controls the placement and appearance of the website buttons.', 'nicemenu' ); ?></p></details>
					<details><summary><?php esc_html_e( 'Why is the mini widget missing?', 'nicemenu' ); ?></summary><p><?php esc_html_e( 'Check the connection, service switch and automatic display, then clear the page cache. Your theme must call wp_footer(). A profile disabled in NiceMenu also hides its widget.', 'nicemenu' ); ?></p></details>
					<details><summary><?php esc_html_e( 'Service terms and privacy', 'nicemenu' ); ?></summary>
						<p><?php esc_html_e( 'Restaurant service agreements are arranged separately with NiceMenu.', 'nicemenu' ); ?></p>
						<p><a href="<?php echo esc_url( Settings::service_plans_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Service plans', 'nicemenu' ); ?></a> · <a href="<?php echo esc_url( Settings::GUEST_TERMS_URL ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'NiceMenu guest terms (German)', 'nicemenu' ); ?></a> · <a href="<?php echo esc_url( Settings::privacy_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'NiceMenu privacy policy', 'nicemenu' ); ?></a></p>
					</details>
				</section>
			</div>
			<aside class="nicemenu-card nicemenu-preview" aria-label="<?php esc_attr_e( 'Local design preview', 'nicemenu' ); ?>">
				<h2><?php esc_html_e( 'Preview', 'nicemenu' ); ?></h2><p><?php esc_html_e( 'Local preview of your website embedding. No live reservation form is loaded.', 'nicemenu' ); ?></p>
				<div class="nicemenu-preview-tools"><label for="nicemenu-preview-width"><?php esc_html_e( 'View', 'nicemenu' ); ?></label><select id="nicemenu-preview-width"><option value="desktop"><?php esc_html_e( 'Desktop', 'nicemenu' ); ?></option><option value="mobile"><?php esc_html_e( 'Mobile', 'nicemenu' ); ?></option></select><label for="nicemenu-preview-state"><?php esc_html_e( 'State', 'nicemenu' ); ?></label><select id="nicemenu-preview-state"><option value="normal"><?php esc_html_e( 'Normal', 'nicemenu' ); ?></option><option value="hover"><?php esc_html_e( 'Hover', 'nicemenu' ); ?></option><option value="focus"><?php esc_html_e( 'Keyboard focus', 'nicemenu' ); ?></option></select></div>
				<div class="nicemenu-preview-site" data-nicemenu-preview-site><div class="nicemenu-preview-page"><div class="nicemenu-preview-lines" aria-hidden="true"></div><div data-nicemenu-preview-inline hidden><strong><?php esc_html_e( 'Reservation form', 'nicemenu' ); ?></strong><p><?php esc_html_e( 'The live form follows your NiceMenu profile.', 'nicemenu' ); ?></p></div><div data-nicemenu-preview-button></div></div><div data-nicemenu-preview-mini></div></div>
				<p data-nicemenu-preview-note data-managed="<?php esc_attr_e( 'Preview uses the last retrieved public NiceMenu design.', 'nicemenu' ); ?>" data-example="<?php esc_attr_e( 'Example design. Check the connection to retrieve your saved NiceMenu design.', 'nicemenu' ); ?>" data-theme="<?php esc_attr_e( 'Theme styling is shown as an example. Check your actual website for exact fonts and colors.', 'nicemenu' ); ?>" data-local="<?php esc_attr_e( 'Preview of your current local design settings.', 'nicemenu' ); ?>" data-hidden-device="<?php esc_attr_e( 'The automatic mini widget is hidden on this device.', 'nicemenu' ); ?>" data-inline="<?php esc_attr_e( 'The live form follows your NiceMenu profile.', 'nicemenu' ); ?>"></p><p class="description"><?php esc_html_e( 'Changes become public only after saving. Clear any page cache afterwards.', 'nicemenu' ); ?></p>
				<?php require __DIR__ . '/status-panel.php'; ?>
			</aside>
		</div>
		<footer class="nicemenu-save"><?php submit_button( __( 'Save settings', 'nicemenu' ), 'primary', 'submit', false ); ?> <button type="reset" class="button"><?php esc_html_e( 'Discard changes', 'nicemenu' ); ?></button><span role="status" data-nicemenu-save-state data-dirty="<?php esc_attr_e( 'Unsaved changes', 'nicemenu' ); ?>"></span></footer>
	</form>
	<?php require __DIR__ . '/admin-footer.php'; ?>
</div>
