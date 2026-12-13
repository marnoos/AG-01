document.addEventListener('DOMContentLoaded', () => {
	const table = document.getElementById('resultsTable');
	if (!table) return;

	const searchInput = document.getElementById('searchInput');
	const classFilter = document.getElementById('classFilter');
	const examFilter = document.getElementById('examFilter');
	const rows = [...table.querySelectorAll('tbody tr')];
	const detailModal = CBT.bindModal('detailModal', ['closeDetailModal', 'okDetailBtn']);

	function filterRows() {
		const q = (searchInput?.value || '').trim().toLowerCase();
		const cls = classFilter?.value || 'all';
		const exam = examFilter?.value || 'all';
		let visible = 0;

		rows.forEach((row) => {
			const matchText = row.innerText.toLowerCase().includes(q);
			const matchClass = cls === 'all' || row.dataset.class === cls;
			const matchExam = exam === 'all' || row.dataset.exam === exam;
			const show = matchText && matchClass && matchExam;
			row.style.display = show ? '' : 'none';
			if (show) visible++;
		});

		const emptyState = document.getElementById('emptyState');
		if (emptyState) emptyState.style.display = visible ? 'none' : 'block';
		const countEl = document.getElementById('resultCount');
		if (countEl) countEl.textContent = `Menampilkan ${visible} dari ${rows.length} hasil`;
	}

	[searchInput, classFilter, examFilter].forEach((el) => {
		if (el) el.addEventListener('input', filterRows);
		if (el) el.addEventListener('change', filterRows);
	});

	document.getElementById('resetBtn')?.addEventListener('click', () => {
		if (searchInput) searchInput.value = '';
		if (classFilter) classFilter.value = 'all';
		if (examFilter) examFilter.value = 'all';
		document.querySelectorAll('.filter-date').forEach((i) => { i.value = ''; });
		filterRows();
	});

	function exportCsv() {
		const visibleRows = rows.filter((row) => row.style.display !== 'none');
		const header = [...table.querySelectorAll('thead th')].slice(0, 7).map((cell) => cell.innerText.trim());
		const data = visibleRows.map((row) => [...row.cells].slice(0, 7).map((cell) => cell.innerText.trim()));
		CBT.exportCsv('hasil-ujian-peserta.csv', header, data);
		CBT.toast('Laporan hasil ujian berhasil diekspor.');
	}

	document.getElementById('exportBtn')?.addEventListener('click', exportCsv);
	document.getElementById('tableExport')?.addEventListener('click', exportCsv);
	document.getElementById('printBtn')?.addEventListener('click', () => window.print());

	document.querySelectorAll('.action-link[data-detail]').forEach((btn) => {
		btn.addEventListener('click', () => {
			const data = JSON.parse(btn.dataset.detail || '{}');
			document.getElementById('detailStudent').textContent = data.student_name || '-';
			document.getElementById('detailExam').textContent = data.exam_name || '-';
			document.getElementById('detailScore').textContent = `${data.score ?? 0} / 100`;
			document.getElementById('detailBreakdown').textContent = `Benar: ${data.correct ?? 0} · Salah: ${data.wrong ?? 0} · Kosong: ${data.unanswered ?? 0}`;
			document.getElementById('detailStatus').textContent = data.status || '-';
			detailModal.open();
		});
	});

	filterRows();
});
