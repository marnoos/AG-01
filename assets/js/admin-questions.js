document.addEventListener('DOMContentLoaded', () => {
	// 1. Bank Soal Page
	const bankCfg = window.BANK_SOAL_CONFIG;
	if (bankCfg) {
		let questions = bankCfg.questions || [];
		const rows = document.getElementById('rows');
		const search = document.getElementById('search');
		const subject = document.getElementById('subject');
		const level = document.getElementById('level');
		const form = document.getElementById('form');
		const modalCtrl = CBT.bindModal('backdrop', ['close', 'cancel']);

		const renderBank = () => {
			const q = (search?.value || '').toLowerCase().trim();
			const s = subject?.value || '';
			const l = level?.value || '';

			const found = questions.filter((x) =>
				(!q || `${x.text} ${x.code} ${x.topic || ''}`.toLowerCase().includes(q)) &&
				(!s || x.subject === s) &&
				(!l || x.level === l)
			);

			if (rows) {
				rows.innerHTML = found.length
					? found.map((x) => {
						const lvlClass = x.level === 'Mudah' ? 'pass' : (x.level === 'Sulit' ? 'fail' : 'soon');
						const stClass = x.status === 'Aktif' ? 'active' : 'draft';
						return `
							<tr>
								<td><input type="checkbox" class="rowcheck" aria-label="Pilih ${CBT.safe(x.code)}"></td>
								<td>
									<div class="item-title">${CBT.safe(x.text)}</div>
									<div class="item-sub">${CBT.safe(x.code)} · ${CBT.safe(x.topic || 'Umum')}</div>
								</td>
								<td><span class="badge info">${CBT.safe(x.subject)}</span></td>
								<td><span class="badge ${lvlClass}">${CBT.safe(x.level)}</span></td>
								<td>${CBT.safe(x.type)}</td>
								<td><span class="badge ${stClass}">${CBT.safe(x.status)}</span></td>
								<td>
									<div class="row-actions">
										<a class="icon-action" href="${bankCfg.inputUrl}&id=${encodeURIComponent(x.id)}" title="Edit Lengkap">↗</a>
										<button class="icon-action edit" type="button" data-id="${CBT.safe(x.id)}" title="Edit Cepat">✎</button>
										<button class="icon-action delete" type="button" data-id="${CBT.safe(x.id)}" title="Hapus">⌫</button>
									</div>
								</td>
							</tr>
						`;
					}).join('')
					: '<tr><td colspan="7" class="empty-state" style="display:table-cell">Soal tidak ditemukan. Coba ubah kata kunci atau filter.</td></tr>';
			}

			const count = document.getElementById('count');
			if (count) count.textContent = `Menampilkan ${found.length} dari ${questions.length} soal`;
			const totalEl = document.getElementById('totalStat');
			const activeEl = document.getElementById('activeStat');
			const draftEl = document.getElementById('draftStat');
			if (totalEl) totalEl.textContent = questions.length;
			if (activeEl) activeEl.textContent = questions.filter((x) => x.status === 'Aktif').length;
			if (draftEl) draftEl.textContent = questions.filter((x) => x.status !== 'Aktif').length;
		};

		[search, subject, level].forEach((el) => {
			if (el) el.addEventListener('input', renderBank);
			if (el) el.addEventListener('change', renderBank);
		});

		const addBtn = document.getElementById('addBtn');
		if (addBtn) {
			addBtn.addEventListener('click', () => {
				form.reset();
				form.elements.id.value = '';
				document.getElementById('formTitle').textContent = 'Tambah Soal Cepat';
				modalCtrl.open();
			});
		}

		if (form) {
			form.addEventListener('submit', async (e) => {
				e.preventDefault();
				const payload = {
					id: form.elements.id.value,
					text: form.elements.text.value.trim(),
					subject: form.elements.subject.value,
					level: form.elements.level.value,
					type: form.elements.type.value,
					status: form.elements.status.value,
					exam_id: form.elements.exam_id.value,
					options: [
						form.elements.opt_a.value.trim() || 'Pilihan A',
						form.elements.opt_b.value.trim() || 'Pilihan B',
						form.elements.opt_c.value.trim() || 'Pilihan C',
						form.elements.opt_d.value.trim() || 'Pilihan D',
					],
					correct: Number(form.elements.correct.value || 0),
				};

				try {
					const res = await CBT.apiPost(bankCfg.saveUrl, payload);
					questions = res.questions;
					modalCtrl.close();
					renderBank();
					CBT.toast(res.message);
				} catch (err) {
					CBT.toast(err.message);
				}
			});
		}

		if (rows) {
			rows.addEventListener('click', async (e) => {
				const edit = e.target.closest('.edit');
				const del = e.target.closest('.delete');
				if (edit) {
					const q = questions.find((x) => x.id === edit.dataset.id);
					if (!q) return;
					form.elements.id.value = q.id;
					form.elements.text.value = q.text || '';
					form.elements.subject.value = q.subject || '';
					form.elements.level.value = q.level || 'Sedang';
					form.elements.type.value = q.type || 'Pilihan Ganda';
					form.elements.status.value = q.status || 'Aktif';
					form.elements.exam_id.value = q.exam_id || '';
					const opts = q.options || [];
					form.elements.opt_a.value = opts[0] || '';
					form.elements.opt_b.value = opts[1] || '';
					form.elements.opt_c.value = opts[2] || '';
					form.elements.opt_d.value = opts[3] || '';
					form.elements.correct.value = String(q.correct ?? 0);
					document.getElementById('formTitle').textContent = 'Edit Soal';
					modalCtrl.open();
				}
				if (del) {
					if (confirm('Hapus soal ini dari bank soal?')) {
						try {
							const res = await CBT.apiPost(bankCfg.deleteUrl, { id: del.dataset.id });
							questions = res.questions;
							renderBank();
							CBT.toast(res.message);
						} catch (err) {
							CBT.toast(err.message);
						}
					}
				}
			});
		}

		const selectAll = document.getElementById('all');
		if (selectAll) {
			selectAll.addEventListener('change', (e) => {
				document.querySelectorAll('.rowcheck').forEach((c) => {
					c.checked = e.target.checked;
				});
			});
		}

		const exportBtn = document.getElementById('export');
		if (exportBtn) {
			exportBtn.addEventListener('click', () => {
				CBT.exportCsv(
					'bank-soal-cbt.csv',
					['Kode', 'Pertanyaan', 'Mata Pelajaran', 'Tingkat', 'Jenis', 'Status'],
					questions.map((x) => [x.code, x.text, x.subject, x.level, x.type, x.status])
				);
				CBT.toast('Data bank soal berhasil diekspor.');
			});
		}

		renderBank();
	}

	// 2. Input Soal Page
	const inputCfg = window.INPUT_SOAL_CONFIG;
	if (inputCfg) {
		const optionList = document.getElementById('optionList');
		const choiceCount = document.getElementById('choiceCount');
		const questionForm = document.getElementById('questionForm');
		const letters = ['A', 'B', 'C', 'D', 'E'];

		const existing = inputCfg.editingQuestion || null;
		let selectedCorrect = existing ? Number(existing.correct || 0) : 0;

		function renderOptions(presetOptions = null) {
			const count = Number(choiceCount.value);
			if (selectedCorrect >= count) selectedCorrect = 0;

			optionList.innerHTML = letters.slice(0, count).map((letter, index) => {
				const val = presetOptions && presetOptions[index] ? presetOptions[index] : '';
				const isCorrect = index === selectedCorrect;
				return `
					<div class="option-row${isCorrect ? ' correct' : ''}" data-index="${index}">
						<span class="option-letter">${letter}</span>
						<input aria-label="Pilihan ${letter}" type="text" value="${CBT.safe(val)}" placeholder="Tulis pilihan jawaban ${letter.toLowerCase()}..." required>
						<button class="correct-toggle" type="button" aria-label="Tandai pilihan ${letter} sebagai jawaban benar" aria-pressed="${isCorrect}">✓</button>
					</div>
				`;
			}).join('');
		}

		if (existing && existing.options && existing.options.length === 5) {
			choiceCount.value = '5';
		}

		renderOptions(existing ? existing.options : null);

		choiceCount.addEventListener('change', () => {
			const currentVals = [...optionList.querySelectorAll('input')].map((i) => i.value);
			renderOptions(currentVals);
		});

		optionList.addEventListener('click', (event) => {
			const button = event.target.closest('.correct-toggle');
			if (!button) return;
			const targetRow = button.closest('.option-row');
			selectedCorrect = Number(targetRow.dataset.index || 0);
			optionList.querySelectorAll('.option-row').forEach((row) => {
				const active = row === targetRow;
				row.classList.toggle('correct', active);
				row.querySelector('.correct-toggle').setAttribute('aria-pressed', String(active));
			});
		});

		async function submitQuestion(status) {
			if (!questionForm.reportValidity()) return;
			const options = [...optionList.querySelectorAll('input')].map((i) => i.value.trim());
			const payload = {
				id: inputCfg.editingQuestion ? inputCfg.editingQuestion.id : '',
				exam_id: document.getElementById('exam').value,
				subject: document.getElementById('subject').value,
				topic: document.getElementById('topic').value.trim(),
				text: document.getElementById('question').value.trim(),
				options,
				correct: selectedCorrect,
				points: Number(document.getElementById('points').value || 10),
				level: document.getElementById('difficulty').value,
				type: 'Pilihan Ganda',
				status,
			};

			try {
				const res = await CBT.apiPost(inputCfg.saveUrl, payload);
				CBT.toast(res.message);
				if (!inputCfg.editingQuestion) {
					questionForm.reset();
					choiceCount.value = '4';
					selectedCorrect = 0;
					renderOptions();
				}
			} catch (err) {
				CBT.toast(err.message);
			}
		}

		questionForm.addEventListener('submit', (e) => {
			e.preventDefault();
			submitQuestion('Aktif');
		});

		const saveDraftBtn = document.getElementById('saveDraft');
		if (saveDraftBtn) {
			saveDraftBtn.addEventListener('click', () => submitQuestion('Draft'));
		}

		// Import CSV
		const importCard = document.getElementById('importCard');
		const showImport = document.getElementById('showImport');
		const hideImport = document.getElementById('hideImport');
		const chooseFile = document.getElementById('chooseFile');
		const importFile = document.getElementById('importFile');

		if (showImport && importCard) {
			showImport.addEventListener('click', () => {
				importCard.hidden = false;
				importCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
			});
		}
		if (hideImport && importCard) {
			hideImport.addEventListener('click', () => { importCard.hidden = true; });
		}
		if (chooseFile && importFile) {
			chooseFile.addEventListener('click', () => importFile.click());
			importFile.addEventListener('change', async (event) => {
				const file = event.target.files[0];
				if (!file) return;
				document.getElementById('fileName').textContent = `File dipilih: ${file.name}`;

				const text = await file.text();
				const lines = text.split(/\r?\n/).map((l) => l.trim()).filter(Boolean);
				if (lines.length < 2) {
					CBT.toast('File CSV kosong atau tidak memiliki data.');
					return;
				}

				const items = lines.slice(1).map((line) => {
					const cols = line.split(',').map((c) => c.replace(/^"|"$/g, '').trim());
					const keyMap = { A: 0, B: 1, C: 2, D: 3, E: 4 };
					return {
						text: cols[0] || '',
						options: [cols[1] || 'A', cols[2] || 'B', cols[3] || 'C', cols[4] || 'D'],
						correct: keyMap[(cols[5] || 'A').toUpperCase()] ?? 0,
						subject: cols[6] || document.getElementById('subject').value || 'Umum',
						points: Number(cols[7] || 10),
						exam_id: document.getElementById('exam').value || '',
					};
				}).filter((x) => x.text);

				if (items.length) {
					try {
						const res = await CBT.apiPost(inputCfg.importUrl, { items });
						CBT.toast(res.message);
					} catch (err) {
						CBT.toast(err.message);
					}
				}
			});
		}
	}
});
