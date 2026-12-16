/* NiceMenu administration: local previews, with an explicitly requested public design snapshot. */
(function () {
	'use strict';
	const root = document.querySelector('[data-nicemenu-settings]');
	if (!root) return;
	if (!root.querySelector('[data-nicemenu-generated-code]')) return;
	const form = root.querySelector('form');
	const field = key => document.getElementById('nicemenu-' + key);
	const value = key => field(key).value;
	const tabs = Array.from(root.querySelectorAll('[data-nicemenu-tab]'));
	let activeTab = 'shortcodes';
	function rememberTab(name) {
		if (!window.location || !window.history) return;
		const url = new URL(window.location.href);
		url.searchParams.set('tab', name);
		window.history.replaceState(null, '', url.href);
		const referer = form.querySelector('input[name="_wp_http_referer"]');
		if (referer) referer.value = url.pathname + url.search;
	}
	function selectTab(name) {
		if (!tabs.some(tab => tab.dataset.nicemenuTab === name)) return;
		activeTab = name;
		tabs.forEach(tab => {
			const selected = tab.dataset.nicemenuTab === name;
			tab.setAttribute('aria-selected', String(selected));
			tab.tabIndex = selected ? 0 : -1;
			document.getElementById(tab.getAttribute('aria-controls')).hidden = !selected;
		});
		rememberTab(name);
		update();
	}
	tabs.forEach((tab, index) => {
		tab.addEventListener('click', () => selectTab(tab.dataset.nicemenuTab));
		tab.addEventListener('keydown', event => {
			let next;
			if (event.key === 'ArrowRight') next = (index + 1) % tabs.length;
			if (event.key === 'ArrowLeft') next = (index + tabs.length - 1) % tabs.length;
			if (event.key === 'Home') next = 0;
			if (event.key === 'End') next = tabs.length - 1;
			if (next === undefined) return;
			event.preventDefault(); selectTab(tabs[next].dataset.nicemenuTab); tabs[next].focus();
		});
	});
	const targetSelect = field('design-target');
	const auto = field('mini-automatic');
	const code = root.querySelector('[data-nicemenu-generated-code]');
	const copyStatus = root.querySelector('[data-nicemenu-copy-status]');
	const saveStatus = root.querySelector('[data-nicemenu-save-state]');
	const site = root.querySelector('[data-nicemenu-preview-site]');
	const labelField = root.querySelector('[data-nicemenu-generator-label]');
	const initialLabel = labelField.placeholder;
	let guestLabels = {};
	try { guestLabels = JSON.parse(root.dataset.nicemenuGuestLabels || '{}') || {}; } catch { /* Keep the translated HTML placeholder. */ }
	const guestLanguage = () => value('language') === 'auto' ? root.dataset.nicemenuGuestAutoLanguage : value('language');
	const defaultLabel = () => guestLabels[value('language')] || initialLabel;
	const clean = text => text.replace(/[<>\[\]]/g, '').replace(/"/g, '”').trim();
	const statusSource = window.NiceMenuServiceStatus;
	const centralButton = () => {
		const snapshot = statusSource?.get();
		return snapshot?.state === 'reachable' && snapshot.button?.version === 1 ? snapshot.button : null;
	};

	const lastDesign = {};
	function appearance(target) {
		const map = { background:'background', color:'color', border_color:'borderColor', hover_background:'hoverBackground', hover_color:'hoverColor', hover_border_color:'hoverBorderColor', font_family:'fontFamily', font_size:'fontSize', font_weight:'fontWeight', letter_spacing:'letterSpacing', radius:'radius', border_width:'borderWidth', padding_y:'paddingY', padding_x:'paddingX', transition_ms:'transitionMs' };
		const raw = {};
		for (const [key, property] of Object.entries(map)) {
			const input = value(target + '_' + key);
			raw[property] = input.trim() === '' && lastDesign[target] ? lastDesign[target][property] : input;
		}
		raw.uppercase = value(target + '_uppercase') === '1';
		raw.fullWidth = value(target + '_align') === 'full';
		const design = window.NiceMenuButtonDesign.buttonDesign(raw);
		lastDesign[target] = design;
		return design;
	}
	function preview(target, label) {
		const template = value(target + '_template');
		const central = centralButton();
		const design = template === 'managed' ? window.NiceMenuButtonDesign.buttonDesign(central?.design || {}, central?.legacy || {}) : appearance(target);
		const iconOnly = target === 'mini' && value('mini_shape') === 'icon';
		const chosenIcon = value(target + '_icon');
		const icon = iconOnly && chosenIcon === 'none' ? 'calendar' : chosenIcon;
		const button = document.createElement('span');
		button.className = 'nicemenu-preview-trigger';
		button.dataset.icon = icon;
		button.dataset.iconOnly = String(iconOnly);
		button.dataset.state = value('preview-state');
		button.setAttribute('aria-label', label);
		if (guestLanguage()) button.setAttribute('lang', guestLanguage());
		if (template === 'theme') {
			button.style.cssText = window.NiceMenuButtonDesign.buttonStyle(window.NiceMenuButtonDesign.buttonDesign({background:'#3858a4',radius:5,fontFamily:'inherit',fontSize:16}));
		} else button.style.cssText = window.NiceMenuButtonDesign.buttonStyle(design);
		if (iconOnly) { button.style.width = 'auto'; button.style.minWidth = '48px'; }
		if (icon !== 'none') {
			const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
			svg.setAttribute('viewBox', '0 0 24 24'); svg.setAttribute('width', '20'); svg.setAttribute('height', '20'); svg.setAttribute('fill', 'none'); svg.setAttribute('stroke', 'currentColor'); svg.setAttribute('stroke-width', '1.8'); svg.setAttribute('aria-hidden', 'true');
			const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
			path.setAttribute('d', icon === 'arrow' ? 'M5 12h14m-6-6 6 6-6 6' : 'M5 5h14v15H5zM8 2v6m8-6v6M5 10h14');
			svg.appendChild(path); button.appendChild(svg);
		}
		if (!iconOnly) { const text = document.createElement('span'); text.textContent = label; button.appendChild(text); }
		return button;
	}
	function update() {
		const view = value('view');
		const automatic = auto.checked && view === 'mini';
		const pageRules = root.querySelector('[data-nicemenu-page-rules]');
		if (pageRules) pageRules.hidden = value('mini_scope') === 'all';
		const emptySelection = root.querySelector('[data-nicemenu-empty-selection]');
		if (emptySelection) emptySelection.hidden = value('mini_scope') !== 'include' || !!root.querySelector('[data-nicemenu-page-choice] input:checked');
		const mobileCustom = field('mini-mobile-custom');
		const mobileFields = root.querySelector('[data-nicemenu-mobile-position]');
		if (mobileFields) mobileFields.hidden = !mobileCustom.checked;
		root.querySelector('[data-nicemenu-code-box]').hidden = automatic;
		root.querySelector('[data-nicemenu-auto-notice]').hidden = !automatic;
		const managed = view !== 'inline' && value((view === 'mini' ? 'mini' : 'button') + '_template') === 'managed';
		const shortcodeLabel = root.querySelector('[data-nicemenu-shortcode-label]');
		if (shortcodeLabel) shortcodeLabel.hidden = managed;
		const attrs = { view };
		if (!managed) attrs.profile = value('profile');
		attrs.language = value('language'); attrs.loading = value('loading');
		if (!managed && clean(labelField.value)) attrs.label = clean(labelField.value);
		code.value = '[nicemenu_reservation' + Object.entries(attrs).map(([key, text]) => ' ' + key + '="' + clean(text) + '"').join('') + ']';
		root.querySelectorAll('[data-nicemenu-design]').forEach(panel => { panel.hidden = panel.dataset.nicemenuDesign !== targetSelect.value; });
		for (const target of ['mini', 'button']) {
			const theme = ['theme','managed'].includes(value(target + '_template'));
			const localPanel = root.querySelector('[data-nicemenu-local-design="' + target + '"]');
			if (localPanel) localPanel.hidden = theme;
			const managedNote = root.querySelector('[data-nicemenu-managed-note="' + target + '"]');
			if (managedNote) managedNote.hidden = value(target + '_template') !== 'managed';
			for (const key of ['background','color','border_color','hover_background','hover_color','hover_border_color','radius','font_family','font_size','letter_spacing','border_width','padding_y','padding_x','transition_ms']) field(target + '_' + key).readOnly = theme;
			root.querySelectorAll('[data-nicemenu-color-for^="nicemenu-' + target + '_"]').forEach(picker => { const current = document.getElementById(picker.dataset.nicemenuColorFor).value; picker.disabled = theme; picker.value = current === 'transparent' ? '#ffffff' : (/^#[a-f0-9]{6}$/i.test(current) ? current : picker.value); });
		}
		const selected = activeTab === 'design' ? targetSelect.value : activeTab === 'mini' ? 'mini' : view;
		const central = centralButton();
		const localizedLabel = defaultLabel();
		const centralLabel = central?.label?.trim() === 'Tisch reservieren' ? localizedLabel : central?.label;
		labelField.placeholder = localizedLabel;
		field('mini-label').placeholder = localizedLabel;
		const miniLabel = (value('mini_template') !== 'managed' && selected === 'mini' && !auto.checked ? labelField.value.trim() : '') || value('mini-label').trim() || (value('mini_template') === 'managed' ? centralLabel : '') || localizedLabel;
		const label = (value('button_template') === 'managed' ? centralLabel : labelField.value.trim()) || localizedLabel;
		const normal = root.querySelector('[data-nicemenu-preview-button]');
		normal.replaceChildren(); normal.hidden = selected !== 'button';
		if (!normal.hidden) {
			const button = preview('button', label);
			const align = value('button_align'); normal.style.textAlign = align === 'center' ? 'center' : 'left';
			if (align === 'full' && value('button_template') !== 'managed') button.style.width = '100%';
			normal.appendChild(button);
		}
		root.querySelector('[data-nicemenu-preview-inline]').hidden = selected !== 'inline';
		const mini = root.querySelector('[data-nicemenu-preview-mini]');
		const mobile = value('preview-width') === 'mobile';
		const device = field('mini_devices')?.value || 'all';
		const automaticInPreview = auto.checked && (selected !== 'mini' || activeTab !== 'design');
		const hiddenDevice = automaticInPreview && device !== 'all' && (device === 'mobile') !== mobile;
		mini.replaceChildren(); mini.hidden = (selected !== 'mini' && !auto.checked) || hiddenDevice;
		if (!mini.hidden) mini.appendChild(preview('mini', miniLabel));
		const separateMobile = mobile && mobileCustom?.checked;
		const [vertical, horizontal] = value(separateMobile ? 'mini_mobile_position' : 'mini_position').split('-');
		mini.style.top = ''; mini.style.bottom = ''; mini.style.left = ''; mini.style.right = '';
		mini.style[vertical] = Math.min(120, Math.max(0, Number(value(separateMobile ? 'mini-mobile-offset-y' : 'mini-offset-y')))) + 'px';
		mini.style[horizontal] = Math.min(64, Math.max(0, Number(value(separateMobile ? 'mini-mobile-offset-x' : 'mini-offset-x')))) + 'px';
		site.dataset.width = value('preview-width');
		const note = root.querySelector('[data-nicemenu-preview-note]');
		if (note) {
			const template = selected === 'inline' ? 'inline' : value(selected + '_template');
			note.textContent = hiddenDevice && selected === 'mini' ? note.dataset.hiddenDevice : template === 'managed' ? (central ? note.dataset.managed : note.dataset.example) : template === 'theme' ? note.dataset.theme : template === 'inline' ? note.dataset.inline : note.dataset.local;
		}
		const guideCode = root.querySelector('[data-nicemenu-guide-code]');
		guideCode.textContent = code.value;
		guideCode.hidden = automatic;
		root.querySelectorAll('[data-nicemenu-transparent-for]').forEach(toggle => { toggle.checked = document.getElementById(toggle.dataset.nicemenuTransparentFor).value === 'transparent'; });
		copyStatus.textContent = '';
	}
	root.querySelectorAll('[data-nicemenu-open-tab]').forEach(button => button.addEventListener('click', () => {
		if (button.dataset.nicemenuOpenTarget) targetSelect.value = button.dataset.nicemenuOpenTarget;
		selectTab(button.dataset.nicemenuOpenTab);
		tabs.find(tab => tab.dataset.nicemenuTab === activeTab)?.focus();
	}));
	const search = root.querySelector('[data-nicemenu-page-search]');
	if (search) search.addEventListener('input', () => {
		const term = search.value.trim().toLocaleLowerCase();
		let matches = 0;
		root.querySelectorAll('[data-nicemenu-page-choice]').forEach(choice => {
			choice.hidden = !choice.textContent.toLocaleLowerCase().includes(term);
			if (!choice.hidden) matches++;
		});
		const noPages = root.querySelector('[data-nicemenu-no-pages]');
		if (noPages) noPages.hidden = matches > 0;
	});
	field('view').addEventListener('change', () => { if (['mini', 'button'].includes(value('view'))) targetSelect.value = value('view'); });
	const embedField = field('embed-url');
	if (embedField) embedField.addEventListener('change', function () {
		try {
			const url = new URL(this.value);
			if (url.protocol !== 'https:' || !['nicemenu.ch', 'nicemenu.webjungle.ch'].includes(url.hostname) || url.username || url.password || url.port || !/^\/reservieren\/[A-Za-z0-9_-]{1,128}\/?$/.test(url.pathname)) return;
			field('public-token').value = url.searchParams.get('token') || '';
			if (/^[A-Za-z0-9_-]{1,64}$/.test(url.searchParams.get('widget') || '')) field('profile').value = url.searchParams.get('widget');
		} catch { /* Invalid links are reported by the native settings save. */ }
	});
	root.querySelectorAll('[data-nicemenu-color-for]').forEach(picker => {
		const input = document.getElementById(picker.dataset.nicemenuColorFor);
		picker.addEventListener('input', () => { input.value = picker.value; });
		input.addEventListener('input', () => { if (/^#[0-9a-f]{6}$/i.test(input.value)) picker.value = input.value; });
	});
	root.querySelectorAll('[data-nicemenu-transparent-for]').forEach(toggle => {
		toggle.addEventListener('change', () => { document.getElementById(toggle.dataset.nicemenuTransparentFor).value = toggle.checked ? 'transparent' : '#ffffff'; markDirty(); });
	});
	for (const target of ['mini', 'button']) {
		field(target + '_template').addEventListener('change', function () {
			const presets = {
				nicemenu:{background:'#c62d4d',color:'#ffffff',border_color:'#c62d4d',hover_background:'#a9233f',hover_color:'#ffffff',hover_border_color:'#a9233f',radius:'10',icon:'calendar'},
				outline:{background:'transparent',color:'#303847',border_color:'#303847',hover_background:'#303847',hover_color:'#ffffff',hover_border_color:'#303847',radius:'5',icon:'arrow'},
				rounded:{background:'#303847',color:'#ffffff',border_color:'#303847',hover_background:'#1c2330',hover_color:'#ffffff',hover_border_color:'#1c2330',radius:'32',icon:'none'}
			};
			if (!presets[this.value]) return;
			const base = window.NiceMenuButtonDesign.buttonDesign({});
			const typography = {font_family:base.fontFamily,font_size:base.fontSize,font_weight:base.fontWeight,letter_spacing:base.letterSpacing,uppercase:'0',border_width:base.borderWidth,padding_y:base.paddingY,padding_x:base.paddingX,transition_ms:base.transitionMs,size:'normal'};
			for (const [part, text] of Object.entries({...typography,...presets[this.value]})) field(target + '_' + part).value = String(text);
		});
		field(target + '_size').addEventListener('change', function () {
			const preset = {compact:['16','10','16'],normal:['18','14','24'],large:['20','16','32']}[this.value];
			if (preset) ['font_size','padding_y','padding_x'].forEach((key,index) => { field(target + '_' + key).value = preset[index]; });
		});
	}
	root.querySelectorAll('input[type="number"]').forEach(input => {
		let previous = input.value;
		input.addEventListener('focus',() => { previous = input.value; });
		input.addEventListener('blur',() => {
			const parsed = Number(input.value);
			const next = input.value.trim() && Number.isFinite(parsed) ? Math.max(Number(input.min),Math.min(Number(input.max),parsed)) : Number(previous);
			input.value = String(Math.round(next * 10) / 10);
			update();
		});
	});
	const signature = () => typeof FormData === 'function' ? JSON.stringify(Array.from(new FormData(form).entries()).filter(([key]) => key.startsWith('nicemenu_integration_settings['))) : null;
	const savedSignature = signature();
	let dirty = false, submitting = false;
	function markDirty() {
		dirty = savedSignature === null || signature() !== savedSignature;
		saveStatus.textContent = dirty ? saveStatus.dataset.dirty : '';
	}
	form.addEventListener('input', event => { if (event.target.name || event.target.dataset.nicemenuColorFor) markDirty(); update(); });
	form.addEventListener('change', event => { if (event.target.name) markDirty(); update(); });
	form.addEventListener('reset', () => { setTimeout(() => { dirty = false; saveStatus.textContent = ''; root.querySelectorAll('[data-nicemenu-color-for]').forEach(picker => { const color = document.getElementById(picker.dataset.nicemenuColorFor).value; picker.value = color === 'transparent' ? '#ffffff' : color; }); update(); }, 0); });
	form.addEventListener('submit', () => { submitting = true; });
	if (window.addEventListener) window.addEventListener('beforeunload', event => {
		if (dirty && !submitting) { event.preventDefault(); event.returnValue = ''; }
	});
	form.addEventListener('invalid', event => {
		const design = event.target.closest('[data-nicemenu-design]');
		if (design) { targetSelect.value = design.dataset.nicemenuDesign; selectTab('design'); }
		else selectTab(event.target.closest('#nicemenu-panel-mini') ? 'mini' : 'shortcodes');
		let details = event.target.closest('details');
		while (details) { details.open = true; details = details.parentElement.closest('details'); }
	}, true);
	root.querySelector('[data-nicemenu-copy]').addEventListener('click', async () => {
		try { await navigator.clipboard.writeText(code.value); copyStatus.textContent = copyStatus.dataset.success; }
		catch { code.focus(); code.select(); copyStatus.textContent = copyStatus.dataset.failure; }
	});
	if (statusSource) statusSource.subscribe(() => update());
	if (window.matchMedia && window.matchMedia('(max-width: 767px)').matches) field('preview-width').value = 'mobile';
	const initialTab = window.location ? new URL(window.location.href).searchParams.get('tab') : null;
	if (tabs.some(tab => tab.dataset.nicemenuTab === initialTab)) selectTab(initialTab);
	else update();
})();
