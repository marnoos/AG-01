/**
 * Core CBT Prototype Utilities (Toast, Modal, API Fetch, CSV Export).
 */
window.CBT = (() => {
	let toastTimer;

	function safe(value) {
		return String(value ?? '').replace(/[&<>"']/g, (c) => ({
			'&': '&amp;',
			'<': '&lt;',
			'>': '&gt;',
			'"': '&quot;',
			"'": '&#39;',
		}[c]));
	}

	function initials(name) {
		return String(name || 'U')
			.trim()
			.split(/\s+/)
			.slice(0, 2)
			.map((s) => s[0] || '')
			.join('')
			.toUpperCase() || 'U';
	}

	function toast(message, duration = 2600) {
		let el = document.getElementById('toast');
		if (!el) {
			el = document.createElement('div');
			el.id = 'toast';
			el.className = 'toast';
			el.setAttribute('role', 'status');
			document.body.appendChild(el);
		}
		el.textContent = message;
		el.classList.add('show');
		clearTimeout(toastTimer);
		toastTimer = setTimeout(() => el.classList.remove('show'), duration);
	}

	async function apiPost(url, data) {
		const res = await fetch(url, {
			method: 'POST',
			headers: {
				'Content-Type': 'application/json',
				'Accept': 'application/json',
			},
			body: JSON.stringify(data),
		});
		const json = await res.json();
		if (!res.ok || !json.ok) {
			throw new Error(json.message || 'Permintaan gagal diproses.');
		}
		return json;
	}

	function exportCsv(filename, headers, rows) {
		const lines = [headers, ...rows].map((row) =>
			row.map((val) => '"' + String(val ?? '').replaceAll('"', '""') + '"').join(',')
		);
		const blob = new Blob(['\ufeff' + lines.join('\n')], { type: 'text/csv;charset=utf-8' });
		const link = document.createElement('a');
		link.href = URL.createObjectURL(blob);
		link.download = filename;
		link.click();
		URL.revokeObjectURL(link.href);
	}

	function bindModal(overlayId, closeIds = []) {
		const overlay = document.getElementById(overlayId);
		if (!overlay) return { open: () => {}, close: () => {} };

		const close = () => overlay.classList.remove('open');
		const open = () => overlay.classList.add('open');

		closeIds.forEach((id) => {
			const btn = document.getElementById(id);
			if (btn) btn.addEventListener('click', close);
		});

		overlay.addEventListener('click', (e) => {
			if (e.target === overlay) close();
		});

		document.addEventListener('keydown', (e) => {
			if (e.key === 'Escape' && overlay.classList.contains('open')) close();
		});

		return { open, close, overlay };
	}

	return { safe, initials, toast, apiPost, exportCsv, bindModal };
})();
