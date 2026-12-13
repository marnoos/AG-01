document.addEventListener('DOMContentLoaded', () => {
	// 1. Data Peserta
	const partCfg = window.PARTICIPANT_CONFIG;
	if (partCfg) {
		let participants = partCfg.participants || [];
		const rows = document.getElementById('participantRows');
		const searchInput = document.getElementById('searchInput');
		const classFilter = document.getElementById('classFilter');
		const statusFilter = document.getElementById('statusFilter');
		const form = document.getElementById('participantForm');
		const modalCtrl = CBT.bindModal('modalBackdrop', ['cancelBtn', 'closeModal']);

		function render() {
			const q = (searchInput?.value || '').toLowerCase().trim();
			const cl = classFilter?.value || '';
			const st = statusFilter?.value || '';

			const filtered = participants.filter((p) =>
				(`${p.name} ${p.id} ${p.email}`.toLowerCase().includes(q)) &&
				(!cl || p.class === cl) &&
				(!st || p.status === st)
			);

			if (rows) {
				rows.innerHTML = filtered.length
					? filtered.map((p) => {
						const stClass = p.status === 'Aktif' ? 'active' : (p.status === 'Menunggu' ? 'pending' : 'inactive');
						return `
							<tr>
								<td>
									<div class="person-cell">
										<div class="person-avatar">${CBT.initials(p.name)}</div>
										<div>
											<div class="item-title">${CBT.safe(p.name)}</div>
											<div class="item-sub">${CBT.safe(p.id)}</div>
										</div>
									</div>
								</td>
								<td>${CBT.safe(p.class)}</td>
								<td>${CBT.safe(p.email)}</td>
								<td>${CBT.safe(p.date)}</td>
								<td><span class="badge ${stClass}">${CBT.safe(p.status)}</span></td>
								<td>
									<div class="row-actions">
										<button class="icon-action edit-btn" type="button" data-id="${CBT.safe(p.id)}" title="Edit peserta">✎</button>
										<button class="icon-action delete delete-btn" type="button" data-id="${CBT.safe(p.id)}" title="Hapus peserta">⌫</button>
									</div>
								</td>
							</tr>
						`;
					}).join('')
					: '<tr><td colspan="6" class="empty-state" style="display:table-cell">Tidak ada peserta yang cocok.</td></tr>';
			}

			document.getElementById('resultCount').textContent = `Menampilkan ${filtered.length} dari ${participants.length} peserta`;
			document.getElementById('totalStat').textContent = participants.length;
			document.getElementById('activeStat').textContent = participants.filter((p) => p.status === 'Aktif').length;
			document.getElementById('pendingStat').textContent = participants.filter((p) => p.status === 'Menunggu').length;
			document.getElementById('inactiveStat').textContent = participants.filter((p) => p.status === 'Nonaktif').length;
		}

		function openModal(item = null) {
			form.reset();
			form.elements.editing_id.value = item ? item.id : '';
			document.getElementById('modalTitle').textContent = item ? 'Edit Peserta' : 'Tambah Peserta';
			if (item) {
				form.elements.name.value = item.name;
				form.elements.id.value = item.id;
				form.elements.class.value = item.class;
				form.elements.email.value = item.email;
				form.elements.status.value = item.status;
			}
			modalCtrl.open();
		}

		document.getElementById('addBtn')?.addEventListener('click', () => openModal());
		[searchInput, classFilter, statusFilter].forEach((el) => {
			if (el) el.addEventListener('input', render);
			if (el) el.addEventListener('change', render);
		});

		form?.addEventListener('submit', async (e) => {
			e.preventDefault();
			const payload = Object.fromEntries(new FormData(form).entries());
			try {
				const res = await CBT.apiPost(partCfg.saveUrl, payload);
				participants = res.participants;
				modalCtrl.close();
				render();
				CBT.toast(res.message);
			} catch (err) {
				CBT.toast(err.message);
			}
		});

		rows?.addEventListener('click', async (e) => {
			const edit = e.target.closest('.edit-btn');
			const del = e.target.closest('.delete-btn');
			if (edit) {
				const item = participants.find((p) => p.id === edit.dataset.id);
				if (item) openModal(item);
			}
			if (del) {
				const item = participants.find((p) => p.id === del.dataset.id);
				if (item && confirm(`Hapus peserta ${item.name}?`)) {
					try {
						const res = await CBT.apiPost(partCfg.deleteUrl, { id: item.id });
						participants = res.participants;
						render();
						CBT.toast(res.message);
					} catch (err) {
						CBT.toast(err.message);
					}
				}
			}
		});

		document.getElementById('exportBtn')?.addEventListener('click', () => {
			CBT.exportCsv(
				'data-peserta-cbt.csv',
				['Nomor Peserta', 'Nama', 'Kelas', 'Email', 'Terdaftar', 'Status'],
				participants.map((p) => [p.id, p.name, p.class, p.email, p.date, p.status])
			);
			CBT.toast('Data peserta berhasil diekspor.');
		});

		render();
	}

	// 2. Manajemen Pengguna
	const userCfg = window.USER_MGMT_CONFIG;
	if (userCfg) {
		let users = userCfg.users || [];
		const rows = document.getElementById('rows');
		const search = document.getElementById('search');
		const roleFilter = document.getElementById('roleFilter');
		const statusFilter = document.getElementById('statusFilter');
		const form = document.getElementById('userForm');
		const modalCtrl = CBT.bindModal('backdrop', ['close', 'cancel']);

		function renderUsers() {
			const q = (search?.value || '').trim().toLowerCase();
			const r = roleFilter?.value || '';
			const s = statusFilter?.value || '';

			const list = users.filter((u) =>
				(!q || `${u.name} ${u.email} ${u.id}`.toLowerCase().includes(q)) &&
				(!r || u.role === r) &&
				(!s || u.status === s)
			);

			if (rows) {
				rows.innerHTML = list.length
					? list.map((u) => {
						const roleClass = u.role === 'Admin' ? 'info' : (u.role === 'Guru' ? 'soon' : 'active');
						const statusClass = u.status === 'Aktif' ? 'active' : (u.status === 'Menunggu' ? 'pending' : 'inactive');
						return `
							<tr>
								<td>
									<div class="person-cell">
										<div class="person-avatar">${CBT.initials(u.name)}</div>
										<div>
											<div class="item-title">${CBT.safe(u.name)}</div>
											<div class="item-sub">${CBT.safe(u.email)}</div>
										</div>
									</div>
								</td>
								<td>${CBT.safe(u.id)}</td>
								<td><span class="badge ${roleClass}">${CBT.safe(u.role)}</span></td>
								<td>${CBT.safe(u.unit)}</td>
								<td><span class="badge ${statusClass}">${CBT.safe(u.status)}</span></td>
								<td>${CBT.safe(u.last_active || 'Baru saja')}</td>
								<td>
									<div class="row-actions">
										<button class="icon-action" type="button" data-edit="${CBT.safe(u.id)}" title="Edit">✎</button>
										<button class="icon-action delete" type="button" data-delete="${CBT.safe(u.id)}" title="Hapus">⌫</button>
									</div>
								</td>
							</tr>
						`;
					}).join('')
					: '<tr><td colspan="7" class="empty-state" style="display:table-cell">Pengguna tidak ditemukan.</td></tr>';
			}

			document.getElementById('count').textContent = `Menampilkan ${list.length} dari ${users.length} pengguna`;
			document.getElementById('total').textContent = users.length;
			document.getElementById('active').textContent = users.filter((u) => u.status === 'Aktif').length;
			document.getElementById('pending').textContent = users.filter((u) => u.status === 'Menunggu').length;
			document.getElementById('teachers').textContent = users.filter((u) => u.role === 'Guru').length;
		}

		function openUserModal(user = null) {
			form.reset();
			form.elements.id.value = user ? user.id : '';
			document.getElementById('modalTitle').textContent = user ? 'Edit Pengguna' : 'Tambah Pengguna';
			if (user) {
				form.elements.name.value = user.name;
				form.elements.email.value = user.email;
				form.elements.role.value = user.role;
				form.elements.status.value = user.status;
				form.elements.unit.value = user.unit || '';
			}
			modalCtrl.open();
		}

		document.getElementById('addBtn')?.addEventListener('click', () => openUserModal());
		[search, roleFilter, statusFilter].forEach((el) => {
			if (el) el.addEventListener('input', renderUsers);
			if (el) el.addEventListener('change', renderUsers);
		});

		form?.addEventListener('submit', async (e) => {
			e.preventDefault();
			const payload = Object.fromEntries(new FormData(form).entries());
			try {
				const res = await CBT.apiPost(userCfg.saveUrl, payload);
				users = res.users;
				modalCtrl.close();
				renderUsers();
				CBT.toast(res.message);
			} catch (err) {
				CBT.toast(err.message);
			}
		});

		rows?.addEventListener('click', async (e) => {
			const edit = e.target.closest('[data-edit]');
			const del = e.target.closest('[data-delete]');
			if (edit) {
				const u = users.find((x) => x.id === edit.dataset.edit);
				if (u) openUserModal(u);
			}
			if (del) {
				const u = users.find((x) => x.id === del.dataset.delete);
				if (u && confirm(`Hapus akun ${u.name}?`)) {
					try {
						const res = await CBT.apiPost(userCfg.deleteUrl, { id: u.id });
						users = res.users;
						renderUsers();
						CBT.toast(res.message);
					} catch (err) {
						CBT.toast(err.message);
					}
				}
			}
		});

		renderUsers();
	}
});
