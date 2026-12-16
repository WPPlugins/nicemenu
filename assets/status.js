/* An explicit, administrator-initiated public configuration check. No requests on page load. */
(function () {
	'use strict';
	const panel = document.querySelector('[data-nicemenu-service-status]');
	if (!panel) return;
	const button = panel.querySelector('[data-nicemenu-check-service]');
	const message = panel.querySelector('[data-nicemenu-status-message]');
	const time = panel.querySelector('[data-nicemenu-status-time]');
	const timeLabel = panel.querySelector('[data-nicemenu-status-time-label]');
	const subscribers = new Set();
	const parse = (value, fallback) => { try { return JSON.parse(value); } catch { return fallback; } };
	const messages = parse(panel.dataset.messages, {});
	const states = ['reachable', 'rejected', 'unavailable', 'unexpected', 'unconnected'];
	const valid = value => value && states.includes(value.state) && Number.isFinite(value.checked_at) && (value.state !== 'reachable' || value.button?.version === 1);
	let snapshot = parse(panel.dataset.snapshot, null);
	if (!valid(snapshot)) snapshot = null;
	let pending = false;
	const report = document.querySelector('[data-nicemenu-report]');
	function refreshReport() {
		if (report) report.value = report.dataset.base + '\nPublic configuration: ' + (snapshot?.state || 'not checked');
	}
	function render(state) {
		panel.dataset.state = state;
		message.textContent = messages[state] || messages.error || '';
		if (timeLabel) timeLabel.hidden = !snapshot;
		if (time) time.textContent = snapshot ? new Date(snapshot.checked_at * 1000).toLocaleString(document.documentElement.lang || undefined) : '';
		refreshReport();
	}
	window.NiceMenuServiceStatus = {
		get: () => snapshot,
		subscribe: listener => { subscribers.add(listener); }
	};
	button.addEventListener('click', async () => {
		if (pending) return;
		pending = true;
		button.disabled = true;
		panel.setAttribute('aria-busy', 'true');
		render('loading');
		try {
			const response = await fetch(panel.dataset.endpoint, {
				method: 'POST', credentials: 'same-origin', cache: 'no-store',
				headers: { Accept: 'application/json' },
				body: new URLSearchParams({ _wpnonce: panel.dataset.nonce })
			});
			const result = response.ok ? await response.json() : null;
			if (!result || result.success !== true || !valid(result.data)) throw new Error('check failed');
			snapshot = result.data;
			render(snapshot.state);
		} catch {
			snapshot = null;
			render('error');
		} finally {
			pending = false;
			button.disabled = false;
			panel.removeAttribute('aria-busy');
			subscribers.forEach(listener => listener(snapshot));
		}
	});
	const copy = document.querySelector('[data-nicemenu-copy-report]');
	if (copy && report) {
		const feedback = document.querySelector('[data-nicemenu-report-feedback]');
		copy.addEventListener('click', async () => {
			try { await navigator.clipboard.writeText(report.value); feedback.textContent = feedback.dataset.success; }
			catch { report.focus(); report.select(); feedback.textContent = feedback.dataset.failure; }
		});
	}
	refreshReport();
})();
