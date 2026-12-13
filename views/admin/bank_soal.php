<?php
$scripts = ['admin-questions.js'];
?>
<section class="page-head">
	<div>
		<div class="eyebrow">Manajemen Soal</div>
		<h1>Bank Soal</h1>
		<p>Kelola kumpulan soal untuk kebutuhan seluruh ujian CBT Anda.</p>
	</div>
	<div class="head-actions">
		<a class="btn" href="<?= e(route_url('admin/input-soal')) ?>">✎ Input Soal Lengkap</a>
		<button class="btn btn-primary" id="addBtn" type="button">＋ Tambah Soal Cepat</button>
	</div>
</section>

<section class="stats">
	<div class="stat stat-flex">
		<div>
			<div class="stat-head">Total Soal</div>
			<div class="stat-value" id="totalStat"><?= count($questions) ?></div>
		</div>
		<div class="stat-icon">▤</div>
	</div>
	<div class="stat stat-flex">
		<div>
			<div class="stat-head">Soal Aktif</div>
			<div class="stat-value" id="activeStat">0</div>
		</div>
		<div class="stat-icon green">✓</div>
	</div>
	<div class="stat stat-flex">
		<div>
			<div class="stat-head">Mata Pelajaran</div>
			<div class="stat-value"><?= count($subjects) ?></div>
		</div>
		<div class="stat-icon purple">▧</div>
	</div>
	<div class="stat stat-flex">
		<div>
			<div class="stat-head">Perlu Ditinjau / Draft</div>
			<div class="stat-value" id="draftStat">0</div>
		</div>
		<div class="stat-icon orange">◷</div>
	</div>
</section>

<section class="panel">
	<div class="panel-head">
		<div>
			<h2>Daftar Soal</h2>
			<p>Semua soal yang tersimpan di bank soal</p>
		</div>
		<button class="btn btn-sm" id="export" type="button">⇩ Ekspor CSV</button>
	</div>

	<div class="tools">
		<label class="search-box">
			<span>⌕</span>
			<input class="input" id="search" type="search" placeholder="Cari pertanyaan, kode, atau topik...">
		</label>
		<div class="filters">
			<select class="select" id="subject">
				<option value="">Semua Mapel</option>
				<?php foreach ($subjects as $s): ?>
					<option><?= e($s) ?></option>
				<?php endforeach; ?>
			</select>
			<select class="select" id="level">
				<option value="">Semua Tingkat</option>
				<option>Mudah</option>
				<option>Sedang</option>
				<option>Sulit</option>
			</select>
		</div>
	</div>

	<div class="table-wrap">
		<table>
			<thead>
				<tr>
					<th><input type="checkbox" id="all" aria-label="Pilih semua"></th>
					<th>Soal</th>
					<th>Mata Pelajaran</th>
					<th>Tingkat</th>
					<th>Jenis</th>
					<th>Status</th>
					<th>Aksi</th>
				</tr>
			</thead>
			<tbody id="rows"></tbody>
		</table>
	</div>

	<div class="table-foot">
		<span id="count">Memuat soal...</span>
		<a class="btn btn-sm" href="<?= e(route_url('admin/input-soal')) ?>">＋ Tambah dengan Editor Lengkap</a>
	</div>
</section>

<div class="overlay" id="backdrop" role="dialog" aria-modal="true" aria-labelledby="formTitle">
	<form class="modal" id="form">
		<input type="hidden" name="id" value="">
		<div class="modal-head">
			<h2 id="formTitle">Tambah Soal Cepat</h2>
			<button class="modal-close" type="button" id="close" aria-label="Tutup">×</button>
		</div>
		<div class="form-grid">
			<div class="field full">
				<label for="qText">Pertanyaan</label>
				<textarea id="qText" name="text" required placeholder="Tulis pertanyaan di sini..."></textarea>
			</div>
			<div class="field">
				<label for="qExam">Hubungkan ke Ujian</label>
				<select id="qExam" name="exam_id">
					<option value="">Umum (Semua ujian)</option>
					<?php foreach ($exams as $ex): ?>
						<option value="<?= e($ex['id']) ?>"><?= e($ex['name']) ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="field">
				<label for="qSubject">Mata Pelajaran</label>
				<select id="qSubject" name="subject" required>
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
				<label for="qLevel">Tingkat Kesulitan</label>
				<select id="qLevel" name="level">
					<option>Mudah</option>
					<option selected>Sedang</option>
					<option>Sulit</option>
				</select>
			</div>
			<div class="field">
				<label for="qType">Jenis Soal</label>
				<select id="qType" name="type">
					<option>Pilihan Ganda</option>
					<option>Benar / Salah</option>
					<option>Isian Singkat</option>
				</select>
			</div>
			<div class="field">
				<label for="opt_a">Opsi A</label>
				<input id="opt_a" name="opt_a" placeholder="Pilihan A" required>
			</div>
			<div class="field">
				<label for="opt_b">Opsi B</label>
				<input id="opt_b" name="opt_b" placeholder="Pilihan B" required>
			</div>
			<div class="field">
				<label for="opt_c">Opsi C</label>
				<input id="opt_c" name="opt_c" placeholder="Pilihan C" required>
			</div>
			<div class="field">
				<label for="opt_d">Opsi D</label>
				<input id="opt_d" name="opt_d" placeholder="Pilihan D" required>
			</div>
			<div class="field">
				<label for="qCorrect">Kunci Jawaban</label>
				<select id="qCorrect" name="correct">
					<option value="0">Opsi A</option>
					<option value="1">Opsi B</option>
					<option value="2">Opsi C</option>
					<option value="3">Opsi D</option>
				</select>
			</div>
			<div class="field">
				<label for="qStatus">Status</label>
				<select id="qStatus" name="status">
					<option>Aktif</option>
					<option>Draft</option>
				</select>
			</div>
		</div>
		<div class="modal-actions">
			<button type="button" class="btn" id="cancel">Batal</button>
			<button type="submit" class="btn btn-primary">Simpan Soal</button>
		</div>
	</form>
</div>

<script>
window.BANK_SOAL_CONFIG = {
	questions: <?= json_encode($questions, JSON_UNESCAPED_UNICODE) ?>,
	saveUrl: <?= json_encode(route_url('admin/api/questions/save')) ?>,
	deleteUrl: <?= json_encode(route_url('admin/api/questions/delete')) ?>,
	inputUrl: <?= json_encode(route_url('admin/input-soal')) ?>
};
</script>
