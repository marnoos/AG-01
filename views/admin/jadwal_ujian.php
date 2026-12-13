<?php
$scripts = ['admin-exams.js'];
?>
<section class="page-head">
	<div>
		<div class="eyebrow">Manajemen Ujian</div>
		<h1>Jadwal Ujian</h1>
		<p>Atur dan pantau seluruh jadwal ujian berbasis komputer yang terhubung ke portal siswa.</p>
	</div>
	<button class="btn btn-primary" id="addExam" type="button">＋ Buat Jadwal</button>
</section>

<section class="stats">
	<article class="stat stat-flex">
		<div>
			<div class="stat-head">Total Jadwal</div>
			<div class="stat-value" id="totalStat"><?= count($exams) ?></div>
			<div class="stat-foot">Semua sesi ujian</div>
		</div>
		<div class="stat-icon">▦</div>
	</article>
	<article class="stat stat-flex">
		<div>
			<div class="stat-head">Akan Datang</div>
			<div class="stat-value" id="scheduledStat">0</div>
			<div class="stat-foot">Terjadwal</div>
		</div>
		<div class="stat-icon purple">◷</div>
	</article>
	<article class="stat stat-flex">
		<div>
			<div class="stat-head">Sedang Berlangsung</div>
			<div class="stat-value" id="activeStat">0</div>
			<div class="stat-foot">Ujian aktif saat ini</div>
		</div>
		<div class="stat-icon green">▶</div>
	</article>
	<article class="stat stat-flex">
		<div>
			<div class="stat-head">Selesai</div>
			<div class="stat-value" id="finishedStat">0</div>
			<div class="stat-foot">Telah dilaksanakan</div>
		</div>
		<div class="stat-icon orange">✓</div>
	</article>
</section>

<section class="panel">
	<div class="panel-head">
		<div>
			<h2>Daftar Jadwal Ujian</h2>
			<p>Kelola jadwal dan sesi ujian peserta</p>
		</div>
		<button class="btn btn-sm" id="exportBtn" type="button">⇩ Export CSV</button>
	</div>

	<div class="tools">
		<label class="search-box">
			<span>⌕</span>
			<input class="input" id="searchInput" type="search" placeholder="Cari nama ujian atau mata pelajaran...">
		</label>
		<div class="filters">
			<select class="select" id="statusFilter">
				<option value="">Semua Status</option>
				<option>Berlangsung</option>
				<option>Akan Datang</option>
				<option>Draft</option>
				<option>Selesai</option>
			</select>
			<select class="select" id="classFilter">
				<option value="">Semua Kelas</option>
				<option value="Kelas X">Kelas X</option>
				<option value="Kelas XI">Kelas XI</option>
				<option value="Kelas XII">Kelas XII</option>
				<option value="Semua kelas">Semua kelas</option>
			</select>
		</div>
	</div>

	<div class="table-wrap">
		<table>
			<thead>
				<tr>
					<th>Nama Ujian</th>
					<th>Mata Pelajaran</th>
					<th>Kelas</th>
					<th>Tanggal &amp; Waktu</th>
					<th>Peserta</th>
					<th>Status</th>
					<th>Aksi</th>
				</tr>
			</thead>
			<tbody id="examRows"></tbody>
		</table>
		<div class="empty-state" id="emptyState">Jadwal tidak ditemukan. Coba ubah kata kunci atau filter.</div>
	</div>

	<div class="table-foot">
		<span id="resultCount">Memuat jadwal...</span>
	</div>
</section>

<div class="overlay" id="examModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
	<div class="modal">
		<form id="examForm">
			<input type="hidden" name="id" value="">
			<div class="modal-head">
				<h2 id="modalTitle">Buat Jadwal Baru</h2>
				<button class="modal-close" type="button" id="closeModal" aria-label="Tutup">×</button>
			</div>
			<div class="form-grid">
				<div class="field full">
					<label for="examName">Nama ujian</label>
					<input id="examName" name="name" placeholder="Contoh: Penilaian Tengah Semester" required>
				</div>
				<div class="field">
					<label for="examSubject">Mata pelajaran</label>
					<select id="examSubject" name="subject" required>
						<option value="">Pilih mata pelajaran</option>
						<option>Matematika</option>
						<option>Bahasa Indonesia</option>
						<option>Bahasa Inggris</option>
						<option>IPA</option>
						<option>Fisika</option>
						<option>Umum</option>
					</select>
				</div>
				<div class="field">
					<label for="examClass">Kelas</label>
					<select id="examClass" name="kelas" required>
						<option value="Kelas X">Kelas X</option>
						<option value="Kelas XI">Kelas XI</option>
						<option value="Kelas XII">Kelas XII</option>
						<option value="Semua kelas">Semua kelas</option>
					</select>
				</div>
				<div class="field">
					<label for="examDate">Tanggal</label>
					<input type="date" id="examDate" name="iso_date" value="<?= e(date('Y-m-d')) ?>" required>
				</div>
				<div class="field">
					<label for="examTime">Waktu mulai</label>
					<input type="time" id="examTime" name="time_start" value="08:00" required>
				</div>
				<div class="field">
					<label for="examDuration">Durasi (menit)</label>
					<input type="number" id="examDuration" name="duration" min="1" value="90" required>
				</div>
				<div class="field">
					<label for="examRoom">Ruangan</label>
					<input id="examRoom" name="room" value="Lab Komputer 1">
				</div>
				<div class="field full">
					<label for="examStatus">Status</label>
					<select id="examStatus" name="status">
						<option>Akan Datang</option>
						<option>Berlangsung</option>
						<option>Draft</option>
						<option>Selesai</option>
					</select>
				</div>
			</div>
			<div class="modal-actions">
				<button class="btn" type="button" id="cancelModal">Batal</button>
				<button class="btn btn-primary" type="submit">Simpan Jadwal</button>
			</div>
		</form>
	</div>
</div>

<script>
window.EXAM_PAGE_CONFIG = {
	exams: <?= json_encode($exams, JSON_UNESCAPED_UNICODE) ?>,
	saveUrl: <?= json_encode(route_url('admin/api/exams/save')) ?>,
	deleteUrl: <?= json_encode(route_url('admin/api/exams/delete')) ?>,
	settingUrl: <?= json_encode(route_url('admin/setting-ujian')) ?>,
	inputQuestionUrl: <?= json_encode(route_url('admin/input-soal')) ?>
};
</script>
