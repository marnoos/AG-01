document.addEventListener('DOMContentLoaded', () => {
	const cfg = window.EXAM_PAGE_CONFIG;
	if (!cfg) return;

	let exams = cfg.exams || [];
	const rows = document.getElementById('examRows');
	const search = document.getElementById('searchInput');
	const statusFilter = document.getElementById('statusFilter');
	const classFilter = document.getElementById('classFilter');
	const form = document.getElementById('examForm');
	const modalCtrl = CBT.bindModal('examModal', ['closeModal', 'cancelModal']);

	const statusClass = {
		'Berlangsung': 'live',
		'Akan Datang': 'soon',
		'Terjadwal': 'soon',
		'Draft': 'draft',
		'Selesai': 'done',
	};

	function render() {
		const q = (search?.value || '').toLowerCase().trim();
		const sf = statusFilter?.value || '';
		const cf = classFilter?.value || '';

		const filtered = exams.filter((e) => {
			const matchText = !q || `${e.name} ${e.subject} ${e.id}`.toLowerCase().includes(q);
			const matchStatus = !sf || e.status === sf;
			const matchClass = !cf || (e.kelas || '').includes(cf);
			return matchText && matchStatus && matchClass;
		});

		if (rows) {
			rows.innerHTML = filtered.map((e) => `
				<tr>
					<td>
						<div class="item-title">${CBT.safe(e.name)}</div>
						<div class="item-sub">${CBT.safe(e.id)} · ${e.duration} menit · ${CBT.safe(e.room || 'Online CBT')}</div>
					</td>
					<td>${CBT.safe(e.subject)}</td>
					<td>${CBT.safe(e.kelas)}</td>
					<td>
						<div style="font-weight:650">${CBT.safe(e.date_label || e.iso_date)}</div>
						<div class="item-sub">${CBT.safe(e.time_range || e.time_start)}</div>
					</td>
					<td>${Number(e.participants || 0).toLocaleString('id-ID')} siswa</td>
					<td><span class="badge ${statusClass[e.status] || 'draft'}">${CBT.safe(e.status)}</span></td>
					<td>
						<div class="row-actions">
							<a class="icon-action" title="Setting Ujian" href="${cfg.settingUrl}&id=${encodeURIComponent(e.id)}">⚙</a>
							<a class="icon-action" title="Input Soal" href="${cfg.inputQuestionUrl}&exam_id=${encodeURIComponent(e.id)}">✎ Soal</a>
							<button class="icon-action" type="button" title="Edit Ujian" data-edit="${CBT.safe(e.id)}">✎</button>
							<button class="icon-action delete" type="button" title="Hapus Ujian" data-delete="${CBT.safe(e.id)}">⌫</button>
						</div>
					</td>
				</tr>
			`).join('');
		}

		const empty = document.getElementById('emptyState');
		if (empty) empty.style.display = filtered.length ? 'none' : 'block';

		const count = document.getElementById('resultCount');
		if (count) count.textContent = `Menampilkan ${filtered.length} dari ${exams.length} ujian`;

		const totalStat = document.getElementById('totalStat');
		const activeStat = document.getElementById('activeStat');
		const scheduledStat = document.getElementById('scheduledStat');
		const finishedStat = document.getElementById('finishedStat');

		if (totalStat) totalStat.textContent = exams.length;
		if (activeStat) activeStat.textContent = exams.filter((e) => e.status === 'Berlangsung').length;
		if (scheduledStat) scheduledStat.textContent = exams.filter((e) => e.status === 'Akan Datang').length;
		if (finishedStat) finishedStat.textContent = exams.filter((e) => e.status === 'Selesai').length;
	}

	function openModal(exam = null) {
		if (!form) return;
		form.reset();
		document.getElementById('modalTitle').textContent = exam ? 'Edit Ujian' : 'Buat Ujian Baru';
		form.elements.id.value = exam ? exam.id : '';
		if (exam) {
			form.elements.name.value = exam.name || '';
			form.elements.subject.value = exam.subject || '';
			form.elements.kelas.value = exam.kelas || 'Kelas XII';
			form.elements.iso_date.value = exam.iso_date || '';
			form.elements.time_start.value = exam.time_start || '08:00';
			form.elements.duration.value = exam.duration || 90;
			form.elements.room.value = exam.room || 'Online CBT';
			form.elements.status.value = exam.status || 'Draft';
		}
		modalCtrl.open();
		setTimeout(() => form.elements.name.focus(), 50);
	}

	const addBtn = document.getElementById('addExam');
	if (addBtn) addBtn.addEventListener('click', () => openModal());

	if (form) {
		form.addEventListener('submit', async (e) => {
			e.preventDefault();
			const fd = new FormData(form);
			const payload = Object.fromEntries(fd.entries());
			try {
				const res = await CBT.apiPost(cfg.saveUrl, payload);
				exams = res.exams;
				modalCtrl.close();
				render();
				CBT.toast(res.message);
			} catch (err) {
				CBT.toast(err.message);
			}
		});
	}

	if (rows) {
		rows.addEventListener('click', async (e) => {
			const edit = e.target.closest('[data-edit]');
			const del = e.target.closest('[data-delete]');
			if (edit) {
				const item = exams.find((x) => x.id === edit.dataset.edit);
				if (item) openModal(item);
			}
			if (del) {
				const item = exams.find((x) => x.id === del.dataset.delete);
				if (item && confirm(`Hapus ujian "${item.name}"?`)) {
					try {
						const res = await CBT.apiPost(cfg.deleteUrl, { id: item.id });
						exams = res.exams;
						render();
						CBT.toast(res.message);
					} catch (err) {
						CBT.toast(err.message);
					}
				}
			}
		});
	}

	[search, statusFilter, classFilter].forEach((el) => {
		if (el) el.addEventListener('input', render);
		if (el) el.addEventListener('change', render);
	});

	const exportBtn = document.getElementById('exportBtn');
	if (exportBtn) {
		exportBtn.addEventListener('click', () => {
			CBT.exportCsv(
				'daftar-ujian-cbt.csv',
				['ID', 'Nama Ujian', 'Mata Pelajaran', 'Kelas', 'Tanggal', 'Waktu', 'Peserta', 'Status'],
				exams.map((e) => [e.id, e.name, e.subject, e.kelas, e.iso_date, e.time_range, e.participants, e.status])
			);
			CBT.toast('Data ujian berhasil diekspor.');
		});
	}

	render();
});
