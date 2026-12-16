=== NiceMenu – Restaurant Table Reservations ===
Contributors: webjungle
Tags: restaurant, reservations, booking, nicemenu
Requires at least: 6.6
Tested up to: 7.1
Requires PHP: 8.3
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Connect your restaurant to NiceMenu. Add reservation forms, buttons and mini widgets with native blocks, Elementor or shortcodes.

== Description ==

NiceMenu connects your WordPress website to the NiceMenu restaurant service. The first module provides reservations; the plugin structure allows additional NiceMenu features to be delivered in future plugin updates. Only reservations are included in this release.

* Sign in directly to NiceMenu and import the selected location automatically.
* Embed the reservation form directly in a page.
* Show a compact mini widget or a button opening the NiceMenu reservation dialog.
* Open the dedicated NiceMenu dashboard for connection, embedding, design and support; existing Settings > NiceMenu links still work.
* Add the native NiceMenu reservations block in Gutenberg, or the NiceMenu reservations widget in Elementor when Elementor is installed.
* Generate and copy shortcodes as an alternative for the classic editor and other page builders.
* Enable one automatic mini widget through the theme footer; show it on all, selected or all except selected pages and on desktop, mobile or both.
* Set independent mobile positioning, four corner positions, spacing, label and icon-only appearance.
* Design the mini widget and reservation button separately with theme, NiceMenu, outline and rounded templates.
* Edit normal/hover colors, transparency, borders, font family/size/weight, letter spacing, uppercase, padding, radius and transition duration.
* Select the current centrally managed NiceMenu button settings, theme styling or independent local templates.
* Preview Normal, Hover and Keyboard focus locally. Deliberately retrieve the latest public NiceMenu design when using the centrally managed design.
* Check the approved public configuration and copy a redacted technical support report, with no background telemetry.
* Follow the WordPress user's language with standard WordPress.org language packs. Select the guest widget language independently, or follow the current frontend language (including WPML and Polylang).
* Choose automatic loading on pages with a shortcode, or click-to-load.
* Keep availability, opening hours, capacities, booking rules and design in NiceMenu.

The plugin is free. An account with reservations enabled at [NiceMenu](https://nicemenu.ch/) is required. NiceMenu is a separate service and may require a paid subscription. The plugin does not unlock locally included functionality by payment. See [NiceMenu pricing](https://nicemenu.ch/en/pricing/) for the service plans.

### External services and privacy

The integration is disabled until an administrator configures it and explicitly enables the NiceMenu service. Activation alone does not contact NiceMenu. No remote booking widget is loaded in WordPress administration or the editor.

Starting the connection opens the NiceMenu sign-in page at https://nicemenu.ch/kassenmanager/. The user chooses a location and approves the displayed WordPress website. A short-lived, one-time code and PKCE bind the callback to that website and the initiating WordPress administrator. WordPress exchanges the code by POSTing to `/kassenmanager/api/wordpress-connect/exchange` on nicemenu.ch and stores only the public widget identity, location name and approval metadata. This endpoint requires the approved one-time code and PKCE verifier; it is not a public information page. NiceMenu passwords and manager session cookies are not sent to WordPress. This server request occurs only after the administrator starts and approves the connection. Disconnecting disables website widgets and preserves their designs.

For the optional centrally managed design, the browser requests the same configuration endpoint with presentation=button to read only the public design, label and profile. This happens only when the service is allowed to load, including after interaction in click-to-load mode. Central design settings are not written from WordPress; edit them in NiceMenu. Explicit shortcode, block or Elementor label/profile attributes override the corresponding central values.

When an administrator explicitly clicks Check connection & design, WordPress sends the approved public widget identity to the `/api/v1/public/reservations/config` route on nicemenu.ch with `presentation=button`. The request transmits technical server connection data; it checks only the published button configuration, not a reservation or availability. The result and its limited public presentation fields are cached locally for up to 15 minutes and cleared on reconnect, disconnect or uninstall. No automatic status polling takes place. The technical support report is generated locally, excludes site URL, location name, widget identifiers, credentials, customer records and logs, and is copied manually rather than transmitted by the plugin.

When an enabled shortcode, block, Elementor widget or eligible automatic mini widget is rendered, a local loader loads the reservation service from https://nicemenu.ch/kassenmanager/reservation-assets/reservation-widget.js. The browser uses the service routes under `/api/v1/public/reservations` on nicemenu.ch for configuration, availability, holds, waitlists and reservation requests. Public reservation links use the `/reservieren/` route on the same host. These API routes require the configured public location, widget token and request parameters; they are not standalone information pages. The hosted widget also retrieves published legal information using the location, product, language and document kind. The [published NiceMenu guest terms (German)](https://nicemenu.ch/api/v1/public/legal/published?owner=0&location=platform&product=account&language=de&kind=terms) are publicly readable without a login. These requests provide the functional reservation service, not general-purpose plugin updates. All plugin updates use WordPress' normal plugin update mechanism.

Loading the service transmits technical connection data, including the visitor's IP address and browser request metadata, to NiceMenu. The public location ID, widget token, profile, language, selected dates, guest count and booking choices are used to display availability and process requests. When a visitor submits a reservation or related request, entered contact details and any optional notes are sent directly from their browser to NiceMenu. This plugin does not store reservation records, proxy form submissions, add analytics or send usage telemetry.

The hosted widget uses browser session storage for an anonymous reservation flow identifier and, where used, a location lookup cache. Actual storage and third-party connections depend on the restaurant configuration and current service widget. The administrator must assess the applicable consent requirements and publish an accurate site privacy notice. A draft is available in WordPress' Privacy Policy Guide. Click-to-load prevents the plugin from contacting the external service before the visitor chooses to load it; it is not a legal compliance guarantee or a consent-management platform.

If available, the hosted widget offers voluntary reservation diagnostics in its privacy information. The separate visitor consent is independent of making a reservation. When consent is given, the service uses a pseudonymous session in browser session storage and sends limited technical timing, booking selections (such as date, time and party size) and form-step events to the `/api/v1/public/reservations/diagnostics` route on nicemenu.ch. Contact details and free-text field contents are not collected for this measurement. The visitor can withdraw consent in the widget. The WordPress plugin does not add campaign parameters, start this measurement or collect its own analytics.

The service's optional map and address features may load individual map tiles from `tile.openstreetmap.org` and send an address query to `nominatim.openstreetmap.org`. Those requests transmit technical request data, and an address lookup sends the restaurant address being searched. See [OpenStreetMap privacy](https://osmfoundation.org/wiki/Privacy_Policy) and [acceptable use](https://operations.osmfoundation.org/policies/). Directions links open https://www.google.com/maps/ only when followed; see [Google privacy](https://policies.google.com/privacy) and [terms](https://policies.google.com/terms). Restaurant-configured images or other media may use additional hosts; review the actual widget configuration before enabling it.

Service provider: NiceMenu, a webjungle product. See [NiceMenu service information](https://nicemenu.ch/), [NiceMenu service plans](https://nicemenu.ch/en/pricing/), the [NiceMenu privacy policy](https://nicemenu.ch/en/privacy/) and the [published NiceMenu guest terms (German)](https://nicemenu.ch/api/v1/public/legal/published?owner=0&location=platform&product=account&language=de&kind=terms). Restaurant operators arrange their own service agreement and applicable data processing terms directly with NiceMenu before operating the service. The guest terms do not replace that agreement. The NiceMenu service agreement is separate from this plugin's GPL license. The plugin does not embed the NiceMenu account dashboard into WordPress.

The public widget token is an embedding identifier visible to website visitors. Never enter an account password, administrative token or private API key in the plugin settings.

A small webjungle creator credit is displayed only on this plugin's own administration page. The plugin adds no creator credit or promotional link to the public website.

### Bundled assets

Inter is bundled locally under the SIL Open Font License 1.1. See assets/fonts/Inter-OFL.txt and https://github.com/rsms/inter. The pure button formatter is generated from the shared NiceMenu designer source; no external formatter or font request is needed in the WordPress administration.

The complete TypeScript source for the bundled formatter is included in src/button-design.ts, together with the development-only build recipe src/build-button-design.mjs. To reproduce the readable JavaScript in a separate development copy, install TypeScript 5.9.3 using npm and run `node src/build-button-design.mjs` from the plugin directory. Node.js and npm are not required to use this WordPress plugin.

The connection screen shares the NiceMenu website's editorial login layout, original restaurant photo and locally bundled DM Sans and Plus Jakarta Sans fonts. The photo is an original generated scene for NiceMenu, bundled under GPL-2.0-or-later; see assets/login-photo-gateway-source.txt. Both fonts are distributed under the SIL Open Font License 1.1; see assets/fonts/licenses/. No external image or font request is made.

### Translations

All plugin interface text is prepared for translation with WordPress gettext and the nicemenu text domain, including settings, help, status messages, reservation controls and the native block editor. English is the source language. Translations are managed through translate.wordpress.org and delivered through WordPress' standard language-pack updates when available and approved. No translated PO, MO, PHP or JavaScript JSON catalogs are bundled. WordPress loads PHP translations on demand and the block editor uses WordPress' native script translations. Without an installed translation, the plugin uses its English source text. The guest widget can use a different language from the administrator without changing the site's locale.

== Installation ==

1. Upload the nicemenu folder to wp-content/plugins/, or upload the plugin ZIP under Plugins > Add New > Upload Plugin.
2. Activate NiceMenu.
3. Open NiceMenu in the WordPress administration menu.
4. Select Connect with NiceMenu, sign in on NiceMenu, choose your location and approve your WordPress website. The public widget settings are imported automatically.
5. Open Reservations. Select the widget profile, display, language and loading mode. Explicitly enable the service and save.
6. Add the NiceMenu reservations block or Elementor widget, paste [nicemenu_reservation] into a Shortcode block, or enable the automatic mini widget with its page and device rules.
7. Adjust the independent button and mini widget designs. Save, clear any page cache and check the public website.

Requires WordPress 6.6 or newer and PHP 8.3 or newer. No theme, WooCommerce, page builder or other plugin is required.

== Frequently Asked Questions ==

= Which shortcodes are available? =

Default display from the saved settings:

`[nicemenu_reservation]`

Inline form:

`[nicemenu_reservation view="inline"]`

Mini widget:

`[nicemenu_reservation view="mini"]`

Button with the existing NiceMenu dialog:

`[nicemenu_reservation view="button" label="Book a table"]`

Selected profile and language:

`[nicemenu_reservation profile="standard" language="de"]`

Wait for a visitor interaction before loading:

`[nicemenu_reservation loading="click"]`

Supported attributes are view (inline, mini, button), profile (the NiceMenu profile ID), language (auto, de, fr, it, en), label (up to 80 characters) and loading (automatic, click). The automatic language falls back to English when the website language is unsupported. Different instances may use different profiles and displays for the configured restaurant.

= How are languages selected on a multilingual website? =

NiceMenu administration follows your WordPress profile language using standard WordPress.org language packs when available. All plugin interface text is translatable; English is the source language and is used when no translation is installed. Translations are not included in the plugin ZIP.

Guest widgets follow the current page language when language is set to auto. On multilingual websites, the current Polylang or WPML language is used when available. The hosted reservation widget supports English, German, French and Italian. Unsupported guest languages fall back to English. You can set a language explicitly in the shortcode, block or Elementor widget and use a translated custom label per instance. The plugin's loading messages, fallback links and controls use an installed NiceMenu language pack for the selected guest language, or English source text when no translation is available, independently of your WordPress administration language.

= Can I show the mini widget without a shortcode? =

Yes. In NiceMenu > Reservations > Mini widget, enable automatic display, choose all, selected or excluded pages, desktop/mobile visibility, corner, spacing and design, then save. The theme must call wp_footer(). If a page already renders a NiceMenu mini shortcode, block or Elementor widget, the automatic footer instance is omitted. Page/device rules affect only the automatic widget. Explicit embeds remain independent. The automatic switch is independent of the saved default shortcode display.

= Where do bookings and settings live? =

Restaurant settings and bookings remain in NiceMenu. WordPress stores only this site's public embedding configuration. No opening hours, tables, capacities or reservation rules are duplicated or changed by the plugin.

= Does this include a Gutenberg block or Elementor widget? =

Yes. Search for NiceMenu reservations in the WordPress block inserter or, when Elementor is installed, its widget panel. Choose inline form, reservation button or mini widget, and optionally override language, label, profile and loading. Both use the same validated reservation renderer. Editor previews are local examples and make no service request. The standard Shortcode block and other page builders' shortcode elements continue to work.

= How can I check my connection? =

Open NiceMenu > Overview or Help & support and select Check connection & design. This verifies the public configuration and retrieves the managed design. It does not check available tables or make a booking. To check actual guest-facing availability, open your own website. Copy the minimal technical report if you need assistance.

= What if JavaScript or the service is unavailable? =

A regular public reservation link is rendered in the HTML. For inline forms, it is hidden while the local loader is active and the form is working, including after a successful reservation. It remains available without JavaScript and reappears when loading fails. For button and mini widgets, the visible trigger remains available. Availability of the external reservation page depends on the NiceMenu service.

= Can I disable the integration without losing the configuration? =

Yes. Disable it in NiceMenu > Reservations. Public shortcodes, blocks, Elementor widgets and the automatic mini widget then return no content, and the plugin does not enqueue their frontend assets. Clear any page cache after changing the integration settings. Deactivation preserves settings. Deleting the plugin removes its WordPress configuration; it never cancels or deletes reservations in NiceMenu.

= Does it work on a multisite network? =

Settings are stored separately per site. Configure each site separately. Uninstall removes the plugin configuration on all sites in the network.

== Screenshots ==

1. Connect your restaurant with the branded NiceMenu onboarding screen.
2. Overview of the approved location, reservation settings and connection check.
3. Reservation embedding with a local design preview and generated shortcode.
4. Independent button design and desktop/mobile preview.
5. Automatic mini widget with page and device rules.
6. Native NiceMenu reservations block in the WordPress editor.
7. Local help, connection verification and the minimal technical report.

== Changelog ==

= 1.0.0 =
* First public release of the NiceMenu reservation integration.
* Connect a restaurant location through secure NiceMenu sign-in, with explicit service activation.
* Embed inline reservation forms, buttons and floating mini widgets via shortcodes, the native WordPress block or Elementor.
* Configure independent button designs, responsive mini widget placement, display rules and local previews; optionally use the current NiceMenu design.
* Use native WordPress gettext and block-editor internationalization, with standard WordPress.org language packs and multilingual page language detection (including WPML and Polylang).
* Support click-to-load, accessible reservation links and recovery when the service is unavailable.
* Inspect the connection and copy a minimal technical support report without background analytics.

== Upgrade Notice ==

= 1.0.0 =
First public release. Configure and explicitly enable NiceMenu before adding reservations to your website. Requires WordPress 6.6 and PHP 8.3 or newer.
