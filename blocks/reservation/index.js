/* NiceMenu: native block controls with a local, non-interactive preview. No service requests. */
(function (wp) {
	'use strict';
	const { createElement: h, Fragment } = wp.element;
	const { InspectorControls, useBlockProps } = wp.blockEditor;
	const { PanelBody, SelectControl, TextControl } = wp.components;
	const { __ } = wp.i18n;
	const display = () => [
		{ label: __('Inline form', 'nicemenu'), value: 'inline' },
		{ label: __('Reservation button', 'nicemenu'), value: 'button' },
		{ label: __('Mini widget', 'nicemenu'), value: 'mini' }
	];
	const languages = () => [
		{ label: __('Use plugin settings', 'nicemenu'), value: 'default' },
		{ label: __('Website language', 'nicemenu'), value: 'auto' },
		{ label: __('German', 'nicemenu'), value: 'de' }, { label: __('French', 'nicemenu'), value: 'fr' },
		{ label: __('Italian', 'nicemenu'), value: 'it' }, { label: __('English', 'nicemenu'), value: 'en' }
	];
	function Edit({ attributes, setAttributes }) {
		const { view = 'inline', label = '', profile = '', language = 'default', loading = 'default' } = attributes;
		const props = useBlockProps({ className: 'nicemenu-block-editor' });
		const choices = display();
		const title = choices.find(choice => choice.value === view)?.label || choices[0].label;
		const guestPreview = window.NiceMenuGuestPreview || {};
		const selection = language === 'default' ? (guestPreview.defaultLanguage || 'auto') : language;
		const guestLanguage = selection === 'auto' ? guestPreview.autoLanguage : selection;
		const guestLabel = guestPreview.labels?.[selection] || __('Book a table', 'nicemenu');
		return h(Fragment, null,
			h(InspectorControls, null,
				h(PanelBody, { title: __('Reservation settings', 'nicemenu'), initialOpen: true },
					h(SelectControl, { label: __('Display', 'nicemenu'), value: view, options: choices, onChange: value => setAttributes({ view: value }) }),
					h(TextControl, { label: __('Button label (optional)', 'nicemenu'), value: label, maxLength: 80, onChange: value => setAttributes({ label: value.slice(0, 80) }), help: __('Leave empty to use the configured label.', 'nicemenu') }),
					h(SelectControl, { label: __('Language', 'nicemenu'), value: language, options: languages(), onChange: value => setAttributes({ language: value }) }),
					h(SelectControl, { label: __('Loading', 'nicemenu'), value: loading, options: [
						{ label: __('Use plugin settings', 'nicemenu'), value: 'default' },
						{ label: __('Automatically', 'nicemenu'), value: 'automatic' },
						{ label: __('Only after a click', 'nicemenu'), value: 'click' }
					], onChange: value => setAttributes({ loading: value }) }),
					h(TextControl, { label: __('Widget profile', 'nicemenu'), value: profile, maxLength: 64, onChange: value => setAttributes({ profile: value.replace(/[^A-Za-z0-9_-]/g, '').slice(0,64) }), help: __('Leave empty to use the configured profile.', 'nicemenu') })
				)
			),
			h('div', props,
				h('div', { className: 'nicemenu-block-kicker' }, 'NiceMenu'),
				h('strong', { className: 'nicemenu-block-title' }, title),
				view === 'inline' ? h('div', { className: 'nicemenu-block-form', 'aria-hidden': true }, h('span'), h('span'), h('span')) : h('span', { className: 'nicemenu-block-button', lang: guestLanguage || undefined }, label || guestLabel),
				h('p', null, __('Local editor preview. The live widget uses your saved NiceMenu settings.', 'nicemenu'))
			)
		);
	}
	wp.blocks.registerBlockType('nicemenu/reservation', {
		title: __('NiceMenu reservations', 'nicemenu'), category: 'widgets', icon: 'calendar-alt', edit: Edit, save: () => null
	});
})(window.wp);
