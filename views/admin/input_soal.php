<?php
$scripts = ['admin-questions.js'];
$q = $editingQuestion ?? null;
?>
<section class="page-head">
	<div>
		<div class="eyebrow">Bank Soal</div>
		<h1><?= $q ? 'Edit Soal' : 'Input Soal Baru' ?></h1>
		<p>Buat soal untuk ujian secara lengkap atau impor beberapa soal sekaligus dari CSV.</p>
	</div>
	<div class="head-actions">
		<a class="btn" href="<?= e(route_url('admin/bank-soal')) ?>">← Kembali ke Bank Soal</a>
		<button class="btn btn-primary" id="showImport" type="button">⇧ &nbsp;Import Soal CSV</button>
	</div>
</section>

<section class="section-card" id="importCard" hidden>
	<div class="panel-head" style="padding:0 0 14px;margin-bottom:14px">
		<div>
			<h2>Import soal dari file CSV</h2>
			<p>Unggah file CSV untuk menambahkan soal ke Bank Soal secara massal.</p>
		</div>
		<button class="btn btn-sm" id="hideImport" type="button" aria-label="Tutup">✕</button>
	</div>
	<div class="import-box">
		<div class="upload-icon">⇧</div>
		<div style="flex:1;min-width:0">
			<strong style="display:block;font-size:13px">Pilih file CSV</strong>
			<span style="color:var(--muted);font-size:12px">Format kolom: pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci (A/B/C/D), mapel, poin.</span>
		</div>
		<input id="importFile" hidden type="file" accept=".csv,text/csv">
		<button class="btn btn-sm" type="button" id="chooseFile">Pilih file</button>
	</div>
	<p style="margin:10px 0 0;color:var(--muted);font-size:11px" id="fileName">Format CSV. Baris pertama dianggap header kolom.</p>
</section>

<section class="section-card">
	<div class="panel-head" style="padding:0 0 16px;margin-bottom:18px">
		<div>
			<h2>Detail Soal</h2>
			<p>Lengkapi informasi, pertanyaan, dan tandai kunci jawaban yang benar.</p>
		</div>
		<span class="badge info"><?= $q ? e($q['code']) : 'SOAL #' . str_pad((string) ($totalQuestions + 1), 2, '0', STR_PAD_LEFT) ?></span>
	</div>

	<form id="questionForm">
		<div class="form-grid" style="padding:0;grid-template-columns:repeat(3,1fr)">
			<div class="field">
				<label for="exam">Pilih ujian</label>
				<select id="exam" required>
					<option value="">Pilih ujian</option>
					<?php foreach ($exams as $ex): ?>
						<option value="<?= e($ex['id']) ?>" <?= ($selectedExamId ?? '') === $ex['id'] ? 'selected' : '' ?>>
							<?= e($ex['name']) ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="field">
				<label for="subject">Mata pelajaran</label>
				<select id="subject" required>
					<option value="">Pilih mata pelajaran</option>
					<?php foreach (['Matematika', 'Bahasa Indonesia', 'Bahasa Inggris', 'IPA', 'Fisika', 'Kimia', 'Sejarah', 'Umum'] as $subj): ?>
						<option <?= ($q['subject'] ?? '') === $subj ? 'selected' : '' ?>><?= e($subj) ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="field">
				<label for="topic">Kategori / bab</label>
				<input id="topic" type="text" value="<?= e($q['topic'] ?? '') ?>" placeholder="Contoh: Aljabar">
			</div>
		</div>

		<div class="field" style="margin-top:16px">
			<label for="question">Pertanyaan</label>
			<textarea id="question" style="min-height:110px" placeholder="Ketik pertanyaan soal di sini..." required><?= e($q['text'] ?? '') ?></textarea>
		</div>

		<div style="display:flex;justify-content:space-between;align-items:center;margin-top:18px">
			<strong style="font-size:13px">Pilihan jawaban</strong>
			<div style="display:flex;align-items:center;gap:8px">
				<label for="choiceCount" style="font-size:12px;color:var(--muted)">Jumlah pilihan</label>
				<select class="select" id="choiceCount">
					<option value="4">4 pilihan (A–D)</option>
					<option value="5">5 pilihan (A–E)</option>
				</select>
			</div>
		</div>

		<div id="optionList" class="option-list"></div>
		<p style="font-size:11px;color:var(--muted);margin:10px 0 0">Klik tombol centang (✓) di sebelah kanan untuk menentukan kunci jawaban.</p>

		<div class="form-grid" style="padding:0;margin-top:18px">
			<div class="field">
				<label for="points">Bobot nilai</label>
				<input id="points" type="number" min="1" value="<?= (int) ($q['points'] ?? 10) ?>" required>
			</div>
			<div class="field">
				<label for="difficulty">Tingkat kesulitan</label>
				<select id="difficulty">
					<?php foreach (['Mudah', 'Sedang', 'Sulit'] as $lvl): ?>
						<option <?= ($q['level'] ?? 'Sedang') === $lvl ? 'selected' : '' ?>><?= e($lvl) ?></option>
					<?php endforeach; ?>
				</select>
			</div>
		</div>

		<div style="display:flex;justify-content:space-between;align-items:center;margin-top:20px;padding-top:16px;border-top:1px solid var(--line)">
			<button class="btn" type="reset">Bersihkan form</button>
			<div style="display:flex;gap:8px">
				<button class="btn" type="button" id="saveDraft">Simpan Draft</button>
				<button class="btn btn-primary" type="submit">Simpan Soal &nbsp;→</button>
			</div>
		</div>
	</form>
</section>

<script>
window.INPUT_SOAL_CONFIG = {
	editingQuestion: <?= json_encode($q, JSON_UNESCAPED_UNICODE) ?>,
	saveUrl: <?= json_encode(route_url('admin/api/questions/save')) ?>,
	importUrl: <?= json_encode(route_url('admin/api/questions/import')) ?>
};
</script>
