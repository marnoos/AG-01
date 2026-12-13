<?php
$scripts = ['admin-participants.js'];
?>
<section class="page-head">
	<div>
		<div class="eyebrow">Administrasi</div>
		<h1>Manajemen Pengguna</h1>
		<p>Kelola akun admin, guru, dan siswa dalam sistem CBT.</p>
	</div>
	<button class="btn btn-primary" id="addBtn" type="button">＋ Tambah Pengguna</button>
</section>

<section class="stats">
	<div class="stat stat-flex">
		<div>
			<div class="stat-head">Total Pengguna</div>
			<div class="stat-value" id="total"><?= count($users) ?></div>
		</div>
		<div class="stat-icon">♙</div>
	</div>
	<div class="stat stat-flex">
		<div>
			<div class="stat-head">Pengguna Aktif</div>
			<div class="stat-value" id="active">0</div>
		</div>
		<div class="stat-icon green">✓</div>
	</div>
	<div class="stat stat-flex">
		<div>
			<div class="stat-head">Menunggu Aktivasi</div>
			<div class="stat-value" id="pending">0</div>
		</div>
		<div class="stat-icon orange">◷</div>
	</div>
	<div class="stat stat-flex">
		<div>
			<div class="stat-head">Guru</div>
			<div class="stat-value" id="teachers">0</div>
		</div>
		<div class="stat-icon purple">▣</div>
	</div>
</section>

<section class="panel">
	<div class="panel-head">
		<div>
			<h2>Daftar Pengguna</h2>
			<p>Lihat dan kelola seluruh akun pada sistem. Password bawaan akun baru: <code>siswa123</code> / <code>admin123</code>.</p>
		</div>
	</div>

	<div class="tools">
		<label class="search-box">
			<span>⌕</span>
			<input id="search" class="input" type="search" placeholder="Cari nama, email, atau ID...">
		</label>
		<div class="filters">
			<select class="select" id="roleFilter" aria-label="Filter peran">
				<option value="">Semua Peran</option>
				<option>Admin</option>
				<option>Guru</option>
				<option>Siswa</option>
			</select>
			<select class="select" id="statusFilter" aria-label="Filter status">
				<option value="">Semua Status</option>
				<option>Aktif</option>
				<option>Nonaktif</option>
				<option>Menunggu</option>
			</select>
		</div>
	</div>

	<div class="table-wrap">
		<table>
			<thead>
				<tr>
					<th>Pengguna</th>
					<th>ID Pengguna</th>
					<th>Peran</th>
					<th>Kelas / Unit</th>
					<th>Status</th>
					<th>Terakhir Aktif</th>
					<th>Aksi</th>
				</tr>
			</thead>
			<tbody id="rows"></tbody>
		</table>
	</div>

	<div class="table-foot">
		<span id="count">Memuat pengguna...</span>
	</div>
</section>

<div class="overlay" id="backdrop" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
	<form class="modal" id="userForm">
		<input type="hidden" name="id" value="">
		<div class="modal-head">
			<h2 id="modalTitle">Tambah Pengguna</h2>
			<button type="button" class="modal-close" id="close" aria-label="Tutup">×</button>
		</div>
		<div class="form-grid">
			<div class="field full">
				<label for="name">Nama lengkap</label>
				<input id="name" name="name" required placeholder="Contoh: Andi Pratama">
			</div>
			<div class="field full">
				<label for="email">Alamat email</label>
				<input id="email" name="email" type="email" required placeholder="nama@sekolah.sch.id">
			</div>
			<div class="field">
				<label for="role">Peran</label>
				<select id="role" name="role">
					<option>Admin</option>
					<option>Guru</option>
					<option selected>Siswa</option>
				</select>
			</div>
			<div class="field">
				<label for="status">Status</label>
				<select id="status" name="status">
					<option>Aktif</option>
					<option>Nonaktif</option>
					<option>Menunggu</option>
				</select>
			</div>
			<div class="field full">
				<label for="unit">Kelas / Unit</label>
				<input id="unit" name="unit" placeholder="Contoh: XII IPA 1 atau Matematika">
			</div>
		</div>
		<div class="modal-actions">
			<button type="button" class="btn" id="cancel">Batal</button>
			<button class="btn btn-primary" type="submit">Simpan Pengguna</button>
		</div>
	</form>
</div>

<script>
window.USER_MGMT_CONFIG = {
	users: <?= json_encode($users, JSON_UNESCAPED_UNICODE) ?>,
	saveUrl: <?= json_encode(route_url('admin/api/users/save')) ?>,
	deleteUrl: <?= json_encode(route_url('admin/api/users/delete')) ?>
};
</script>
