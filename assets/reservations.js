/* Local adapter for the current NiceMenu readiness and public button presentation contracts. */
(function () {
	'use strict';
	const origin = 'https://nicemenu.ch';
	const mounted = new WeakSet();
	const presentations = new Map();
	const mobileQuery = typeof window.matchMedia === 'function' ? window.matchMedia('(max-width: 767px)') : null;
	function deviceAllowed(config) {
		if (!config.automaticMini || config.devices === 'all') return true;
		if (!['desktop','mobile'].includes(config.devices)) return false;
		return mobileQuery ? (config.devices === 'mobile') === mobileQuery.matches : config.devices === 'desktop';
	}
	function presentation(config) {
		const key = JSON.stringify([config.location, config.token]);
		if (!presentations.has(key)) {
			const endpoint = new URL('/api/v1/public/reservations/config', origin);
			endpoint.searchParams.set('menu_id', config.location);
			endpoint.searchParams.set('token', config.token);
			endpoint.searchParams.set('presentation', 'button');
			const signal = typeof AbortSignal !== 'undefined' && AbortSignal.timeout ? AbortSignal.timeout(5000) : undefined;
			let timer;
			const timeout = new Promise(resolve => { timer = setTimeout(() => resolve(null), 5000); });
			const read = fetch(endpoint.href, {credentials:'omit', cache:'no-store', referrerPolicy:'no-referrer', signal})
				.then(response => response.ok ? response.json() : null)
				.then(value => value && value.success === true && value.button && value.button.version === 1 ? value.button : null);
			presentations.set(key, Promise.race([read, timeout]).catch(() => null).finally(() => clearTimeout(timer)));
		}
		return presentations.get(key);
	}
	function applyPresentation(root, trigger, config, button) {
		if (!button || !trigger) return;
		if (window.NiceMenuButtonDesign) {
			const format = window.NiceMenuButtonDesign;
			trigger.style.cssText = format.buttonStyle(format.buttonDesign(button.design, button.legacy));
		}
		const centralLabel = typeof button.label === 'string' ? button.label.trim() : '';
		// The service's generic fallback is German even on French/Italian/English
		// pages. Keep the localized fallback supplied by WordPress; actual custom
		// central and per-widget labels remain unchanged.
		if (!config.labelOverride && centralLabel && centralLabel !== 'Tisch reservieren') {
			config.label = centralLabel.slice(0,80);
			const label = trigger.querySelector('[data-nicemenu-label]');
			if (label) label.textContent = config.label;
			trigger.setAttribute('aria-label',config.label);
			root.setAttribute('aria-label',config.label);
		}
		if (!config.profileOverride && /^[A-Za-z0-9_-]{1,128}$/.test(button.profile_id || '')) {
			config.profile = button.profile_id;
			const fallback = new URL(trigger.href);
			fallback.searchParams.set('widget',config.profile);
			trigger.href = fallback.href;
		}
	}
	function mount(root) {
		if (mounted.has(root)) return;
		let config;
		try { config = JSON.parse(root.dataset.nicemenuWidget); } catch { return; }
		if (!config || !/^[A-Za-z0-9_-]{1,128}$/.test(config.location || '') || !/^[A-Za-z0-9_-]{1,256}$/.test(config.token || '') || !/^[A-Za-z0-9_-]{1,64}$/.test(config.profile || '') || !['inline','mini','button'].includes(config.view) || !['de','fr','it','en'].includes(config.language) || !['automatic','click'].includes(config.loading)) return;
		// CSS alone would hide the button but still load the service. Wait until the configured viewport is eligible.
		if (!deviceAllowed(config)) return;
		mounted.add(root);
		const target = root.querySelector('[data-nicemenu-target]');
		const status = root.querySelector('[data-nicemenu-status]');
		const fallback = root.querySelector('[data-nicemenu-fallback]');
		const loadButton = root.querySelector('[data-nicemenu-load]');
		const trigger = root.querySelector('[data-nicemenu-trigger]');
		const popup = config.view !== 'inline';
		if (!target || !target.id || !status || !fallback) return;
		// The server-rendered link remains usable without JavaScript. With the
		// inline loader active, show it only as a recovery action, not a duplicate.
		if (!popup) {
			if (config.loading === 'click' && !loadButton) return;
			fallback.hidden = true;
		}
		let started = false, readyToOpen = false, failed = false, openWhenReady = false;
		function load(interacted) {
			if (!deviceAllowed(config)) return;
			if (interacted) openWhenReady = true;
			if (started) return;
			started = true;
			status.textContent = status.dataset.loading;
			if (loadButton) loadButton.disabled = true;
			let settled = false, timer;
			const observer = new MutationObserver(function () {
				if (target.classList.contains('nmw-is-disabled')) {
					settled = true; clearTimeout(timer); root.hidden = true; observer.disconnect(); return;
				}
				// The hosted inline widget can replace its form with an unavailable
				// notice, including after initially rendering the form scaffold.
				if (!popup && target.querySelector(':scope > .nmw-disabled')) {
					settled = false; showFailure(); return;
				}
				if (settled) return;
				// Older inline/launcher versions remain supported. Current custom popup
				// widgets have no extra launcher and signal their readiness explicitly.
				const ready = target.querySelector('form, [data-nmw-popup-launcher]');
				if (ready && (popup || !target.classList.contains('is-preloading'))) complete(ready);
			});
			function complete(ready) {
				if (settled || target.classList.contains('nmw-is-disabled')) return;
				settled = true; clearTimeout(timer); observer.disconnect();
				observer.observe(target,{attributes:true,attributeFilter:['class'],childList:!popup});
				status.textContent = '';
				const row = root.querySelector('[data-nicemenu-load-row]'); if (row) row.hidden = true;
				const note = root.querySelector('.nicemenu-service-note'); if (note) note.hidden = true;
				if (popup) {
					readyToOpen = true; failed = false;
					if (trigger) {
						trigger.dataset.nicemenuReservation = target.id;
						trigger.setAttribute('aria-haspopup','dialog');
						if (openWhenReady) trigger.click();
					} else if (ready) {
						fallback.hidden = true;
						if (openWhenReady) ready.click();
					}
				} else {
					fallback.hidden = true;
					failed = false;
					if (interacted) {
						const firstField = target.querySelector('input, select, button'); if (firstField) firstField.focus();
					}
				}
			}
			if (popup) target.addEventListener('nicemenu-reservation-ready',() => complete(target.querySelector('[data-nmw-popup-launcher]')),{once:true});
			observer.observe(target,{childList:true,subtree:true,attributes:true,attributeFilter:['class']});
			function showFailure() {
				failed = true; openWhenReady = false; clearTimeout(timer);
				status.textContent = status.dataset.error; fallback.hidden = false;
				if (!popup) {
					// The recovery link is the only actionable control after a failed load.
					const row = root.querySelector('[data-nicemenu-load-row]'); if (row) row.hidden = true;
					const note = root.querySelector('.nicemenu-service-note'); if (note) note.hidden = true;
				}
			}
			const failure = function () { if (!settled) showFailure(); };
			timer = setTimeout(failure,20000);
			function start() {
				if (root.hidden) return;
				const script = document.createElement('script');
				script.src = origin + '/kassenmanager/reservation-assets/reservation-widget.js';
				script.async = true;
				Object.assign(script.dataset,{target:target.id,menuId:config.location,token:config.token,widgetProfile:config.profile,locale:config.language,layout:'fullscreen',backend:'native',label:config.label,endpoint:origin+'/api/v1/public/reservations',configEndpoint:origin+'/api/v1/public/reservations/config'});
				if (popup) script.dataset.display = config.view === 'mini' && !trigger ? 'mini_popup' : 'popup_link';
				if (popup && trigger) { script.dataset.externalTriggers = 'true'; script.dataset.fallbackUrl = trigger.href; }
				script.addEventListener('error',failure,{once:true});
				// The service reads document.currentScript separately for every instance.
				document.head.appendChild(script);
			}
			if (popup && config.designSource === 'managed') presentation(config).then(button => { applyPresentation(root,trigger,config,button); start(); }).catch(start);
			else start();
		}
		if (popup && trigger) trigger.addEventListener('click',function (event) {
			if (readyToOpen || failed || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
			event.preventDefault(); load(true);
		});
		if (config.loading === 'click') {
			if (loadButton) loadButton.addEventListener('click',() => load(true),{once:true});
		} else load(false);
	}
	function scan(node) {
		if (node.nodeType !== 1 && node.nodeType !== 9) return;
		if (node.matches && node.matches('[data-nicemenu-widget]')) mount(node);
		node.querySelectorAll('[data-nicemenu-widget]').forEach(mount);
	}
	function start() {
		scan(document);
		new MutationObserver(records => records.forEach(record => record.addedNodes.forEach(scan))).observe(document.body,{childList:true,subtree:true});
		if (mobileQuery) {
			const rescan = () => scan(document);
			if (typeof mobileQuery.addEventListener === 'function') mobileQuery.addEventListener('change', rescan);
			else if (typeof mobileQuery.addListener === 'function') mobileQuery.addListener(rescan);
		}
	}
	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded',start,{once:true});
	else start();
})();
