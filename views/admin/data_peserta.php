<?php
$scripts = ['admin-participants.js'];
?>
<section class="page-head">
	<div>
		<div class="eyebrow">Manajemen CBT</div>
		<h1>Data Peserta</h1>
		<p>Kelola seluruh peserta yang terdaftar pada sistem ujian CBT.</p>
	</div>
	<button class="btn btn-primary" id="addBtn" type="button">＋ &nbsp;Tambah Peserta</button>
</section>

<section class="stats">
	<div class="stat stat-flex">
		<div>
			<div class="stat-head">Total Peserta</div>
			<div class="stat-value" id="totalStat"><?= count($participants) ?></div>
			<div class="stat-foot">Peserta terdaftar</div>
		</div>
		<div class="stat-icon">♙</div>
	</div>
	<div class="stat stat-flex">
		<div>
			<div class="stat-head">Peserta Aktif</div>
			<div class="stat-value" id="activeStat">0</div>
			<div class="stat-foot">Siap mengikuti ujian</div>
		</div>
		<div class="stat-icon green">✓</div>
	</div>
	<div class="stat stat-flex">
		<div>
			<div class="stat-head">Belum Diverifikasi</div>
			<div class="stat-value" id="pendingStat">0</div>
			<div class="stat-foot">Perlu ditinjau</div>
		</div>
		<div class="stat-icon orange">◷</div>
	</div>
	<div class="stat stat-flex">
		<div>
			<div class="stat-head">Nonaktif</div>
			<div class="stat-value" id="inactiveStat">0</div>
			<div class="stat-foot">Akun dinonaktifkan</div>
		</div>
		<div class="stat-icon purple">⊘</div>
	</div>
</section>

<section class="panel">
	<div class="panel-head">
		<div>
			<h2>Daftar Peserta</h2>
			<p>Informasi akun peserta ujian</p>
		</div>
		<button class="btn btn-sm" id="exportBtn" type="button">⇩ &nbsp;Export CSV</button>
	</div>

	<div class="tools">
		<label class="search-box">
			<span>⌕</span>
			<input class="input" id="searchInput" type="search" placeholder="Cari nama, email, atau nomor peserta...">
		</label>
		<div class="filters">
			<select class="select" id="classFilter" aria-label="Filter kelas">
				<option value="">Semua Kelas</option>
				<option>X IPA 1</option>
				<option>X IPA 2</option>
				<option>XI IPA 1</option>
				<option>XI IPS 1</option>
				<option>XII IPA 1</option>
				<option>XII IPA 2</option>
			</select>
			<select class="select" id="statusFilter" aria-label="Filter status">
				<option value="">Semua Status</option>
				<option value="Aktif">Aktif</option>
				<option value="Menunggu">Menunggu</option>
				<option value="Nonaktif">Nonaktif</option>
			</select>
		</div>
	</div>

	<div class="table-wrap">
		<table>
			<thead>
				<tr>
					<th>Peserta</th>
					<th>Kelas</th>
					<th>Email</th>
					<th>Terdaftar</th>
					<th>Status</th>
					<th>Aksi</th>
				</tr>
			</thead>
			<tbody id="participantRows"></tbody>
		</table>
	</div>

	<div class="table-foot">
		<span id="resultCount">Memuat peserta...</span>
	</div>
</section>

<div class="overlay" id="modalBackdrop" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
	<form class="modal" id="participantForm">
		<input type="hidden" name="editing_id" value="">
		<div class="modal-head">
			<h2 id="modalTitle">Tambah Peserta</h2>
			<button class="modal-close" type="button" id="closeModal" aria-label="Tutup">×</button>
		</div>
		<div class="form-grid">
			<div class="field full">
				<label for="nameInput">Nama lengkap</label>
				<input id="nameInput" name="name" required placeholder="Nama peserta">
			</div>
			<div class="field">
				<label for="idInput">Nomor peserta</label>
				<input id="idInput" name="id" placeholder="Otomatis jika kosong">
			</div>
			<div class="field">
				<label for="newClass">Kelas</label>
				<select id="newClass" name="class" required>
					<option>X IPA 1</option>
					<option>X IPA 2</option>
					<option>XI IPA 1</option>
					<option>XI IPS 1</option>
					<option>XII IPA 1</option>
					<option>XII IPA 2</option>
				</select>
			</div>
			<div class="field">
				<label for="emailInput">Email</label>
				<input id="emailInput" name="email" type="email" required placeholder="nama@email.com">
			</div>
			<div class="field">
				<label for="statusInput">Status</label>
				<select id="statusInput" name="status">
					<option>Aktif</option>
					<option>Menunggu</option>
					<option>Nonaktif</option>
				</select>
			</div>
		</div>
		<div class="modal-actions">
			<button type="button" class="btn" id="cancelBtn">Batal</button>
			<button type="submit" class="btn btn-primary">Simpan Peserta</button>
		</div>
	</form>
</div>

<script>
window.PARTICIPANT_CONFIG = {
	participants: <?= json_encode($participants, JSON_UNESCAPED_UNICODE) ?>,
	saveUrl: <?= json_encode(route_url('admin/api/participants/save')) ?>,
	deleteUrl: <?= json_encode(route_url('admin/api/participants/delete')) ?>
};
</script>
