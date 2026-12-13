<?php
$scripts = ['admin-settings.js'];
?>
<section class="page-head">
	<div>
		<div class="eyebrow">Konfigurasi Ujian</div>
		<h1>Pengaturan Ujian</h1>
		<p>Atur jadwal, paket soal, dan kebijakan keamanan Safe Exam Browser (SEB).</p>
	</div>
	<div class="head-actions">
		<select class="select" id="selectExamId" data-base-url="<?= e(route_url('admin/setting-ujian')) ?>" aria-label="Pilih ujian untuk dikonfigurasi">
			<?php foreach ($exams as $ex): ?>
				<option value="<?= e($ex['id']) ?>" <?= $ex['id'] === $selectedExamId ? 'selected' : '' ?>>
					<?= e($ex['id'] . ' — ' . $ex['name']) ?>
				</option>
			<?php endforeach; ?>
		</select>
		<span class="badge active">Pengaturan aktif</span>
	</div>
</section>

<form id="examSettingForm" action="<?= e(route_url('admin/setting-ujian')) ?>" method="post">
	<input type="hidden" name="exam_id" value="<?= e($selectedExamId) ?>">
	<div class="columns-aside">
		<div>
			<section class="section-card">
				<h2><span class="section-icon">▣</span>Informasi Ujian</h2>
				<div class="form-grid" style="padding:0">
					<div class="field full">
						<label for="examName">Nama ujian</label>
						<input id="examName" name="examName" value="<?= e($examSetting['examName'] ?? '') ?>" placeholder="Contoh: Ujian Akhir Semester Ganjil">
					</div>
					<div class="field">
						<label for="subject">Mata pelajaran</label>
						<select id="subject" name="subject">
							<?php foreach (['Matematika', 'Bahasa Indonesia', 'Bahasa Inggris', 'IPA', 'Fisika', 'Kimia', 'Sejarah', 'Umum'] as $subj): ?>
								<option <?= ($examSetting['subject'] ?? '') === $subj ? 'selected' : '' ?>><?= e($subj) ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="field">
						<label for="class">Kelas / kelompok</label>
						<select id="class" name="class">
							<?php foreach (['Kelas X', 'Kelas XI', 'Kelas XII', 'Semua kelas'] as $cls): ?>
								<option <?= ($examSetting['class'] ?? '') === $cls ? 'selected' : '' ?>><?= e($cls) ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="field full">
						<label for="questionSet">Paket soal</label>
						<select id="questionSet" name="questionSet">
							<?php foreach (['Paket A — 40 soal', 'Paket B — 30 soal', 'Paket C — 50 soal', 'Paket Latihan'] as $ps): ?>
								<option <?= ($examSetting['questionSet'] ?? '') === $ps ? 'selected' : '' ?>><?= e($ps) ?></option>
							<?php endforeach; ?>
						</select>
					</div>
				</div>
			</section>

			<section class="section-card">
				<h2><span class="section-icon">◷</span>Jadwal &amp; Durasi</h2>
				<div class="form-grid" style="padding:0">
					<div class="field">
						<label for="startAt">Waktu mulai</label>
						<input id="startAt" name="startAt" type="datetime-local" value="<?= e($examSetting['startAt'] ?? '') ?>">
					</div>
					<div class="field">
						<label for="endAt">Waktu selesai</label>
						<input id="endAt" name="endAt" type="datetime-local" value="<?= e($examSetting['endAt'] ?? '') ?>">
					</div>
					<div class="field">
						<label for="duration">Durasi pengerjaan</label>
						<div class="unit-wrap">
							<input id="duration" name="duration" type="number" min="1" max="600" value="<?= (int) ($examSetting['duration'] ?? 90) ?>">
							<span class="unit">menit</span>
						</div>
					</div>
					<div class="field">
						<label for="attempts">Maksimal percobaan</label>
						<div class="unit-wrap">
							<input id="attempts" name="attempts" type="number" min="1" max="10" value="<?= (int) ($examSetting['attempts'] ?? 1) ?>">
							<span class="unit">kali</span>
						</div>
					</div>
				</div>
			</section>

			<section class="section-card">
				<h2><span class="section-icon">☷</span>Ketentuan &amp; Akses</h2>
				<div class="form-grid" style="padding:0;margin-bottom:16px">
					<div class="field">
						<label for="passScore">Nilai batas lulus</label>
						<div class="unit-wrap">
							<input id="passScore" name="passScore" type="number" min="0" max="100" value="<?= (int) ($examSetting['passScore'] ?? 75) ?>">
							<span class="unit">/ 100</span>
						</div>
					</div>
					<div class="field">
						<label for="lateAccess">Akses terlambat</label>
						<select id="lateAccess" name="lateAccess">
							<option <?= ($examSetting['lateAccess'] ?? '') === 'Izinkan masuk' ? 'selected' : '' ?>>Izinkan masuk</option>
							<option <?= ($examSetting['lateAccess'] ?? '') === 'Tutup sesuai jadwal' ? 'selected' : '' ?>>Tutup sesuai jadwal</option>
						</select>
					</div>
					<div class="field full">
						<label for="instructions">Petunjuk ujian</label>
						<textarea id="instructions" name="instructions"><?= e($examSetting['instructions'] ?? '') ?></textarea>
					</div>
				</div>

				<div class="switch-row">
					<div class="switch-copy">
						<strong>Acak urutan soal</strong>
						<small>Urutan soal berbeda untuk setiap peserta.</small>
					</div>
					<label class="switch">
						<input type="checkbox" name="shuffleQuestions" <?= !empty($examSetting['shuffleQuestions']) ? 'checked' : '' ?>>
						<span class="slider"></span>
					</label>
				</div>
				<div class="switch-row">
					<div class="switch-copy">
						<strong>Acak pilihan jawaban</strong>
						<small>Urutan opsi jawaban diacak otomatis.</small>
					</div>
					<label class="switch">
						<input type="checkbox" name="shuffleAnswers" <?= !empty($examSetting['shuffleAnswers']) ? 'checked' : '' ?>>
						<span class="slider"></span>
					</label>
				</div>
				<div class="switch-row">
					<div class="switch-copy">
						<strong>Tampilkan nilai setelah ujian</strong>
						<small>Peserta langsung melihat nilai setelah mengumpulkan di ruang ujian.</small>
					</div>
					<label class="switch">
						<input type="checkbox" name="showScore" <?= !empty($examSetting['showScore']) ? 'checked' : '' ?>>
						<span class="slider"></span>
					</label>
				</div>
			</section>

			<section class="section-card">
				<h2><span class="section-icon">▣</span>Keamanan Ujian (SEB)</h2>
				<div class="switch-row">
					<div class="switch-copy">
						<strong>Wajibkan Safe Exam Browser</strong>
						<small>Peserta harus membuka ujian menggunakan SEB dengan konfigurasi resmi.</small>
					</div>
					<label class="switch">
						<input type="checkbox" name="requireSeb" <?= !empty($examSetting['requireSeb']) ? 'checked' : '' ?>>
						<span class="slider"></span>
					</label>
				</div>
				<div class="switch-row">
					<div class="switch-copy">
						<strong>Pantau perpindahan tab</strong>
						<small>Catat saat halaman ujian kehilangan fokus.</small>
					</div>
					<label class="switch">
						<input type="checkbox" name="monitorTabs" <?= !empty($examSetting['monitorTabs']) ? 'checked' : '' ?>>
						<span class="slider"></span>
					</label>
				</div>
				<div class="switch-row">
					<div class="switch-copy">
						<strong>Batasi salin dan tempel</strong>
						<small>Membatasi clipboard saat berada di halaman ujian.</small>
					</div>
					<label class="switch">
						<input type="checkbox" name="restrictClipboard" <?= !empty($examSetting['restrictClipboard']) ? 'checked' : '' ?>>
						<span class="slider"></span>
					</label>
				</div>
				<div class="switch-row">
					<div class="switch-copy">
						<strong>Wajibkan layar penuh</strong>
						<small>Meminta mode layar penuh saat ujian dimulai.</small>
					</div>
					<label class="switch">
						<input type="checkbox" name="requireFullscreen" <?= !empty($examSetting['requireFullscreen']) ? 'checked' : '' ?>>
						<span class="slider"></span>
					</label>
				</div>
				<div class="tip-box">
					Pembatasan tingkat OS seperti Task Manager atau pintasan sistem memerlukan SEB / kebijakan kiosk oleh administrator.
				</div>
			</section>

			<div style="display:flex;justify-content:flex-end;gap:10px">
				<button class="btn" type="reset">Atur ulang</button>
				<button class="btn btn-primary" type="submit">Simpan Pengaturan</button>
			</div>
		</div>

		<aside class="card summary-box">
			<h2 style="margin:0 0 4px;font-size:16px">Ringkasan ujian</h2>
			<p style="margin:0 0 14px;color:var(--muted);font-size:12px">Pratinjau pengaturan saat ini</p>
			<div class="summary-item"><span>Nama ujian</span><strong id="sumName">—</strong></div>
			<div class="summary-item"><span>Mata pelajaran</span><strong id="sumSubject">—</strong></div>
			<div class="summary-item"><span>Peserta</span><strong id="sumClass">—</strong></div>
			<div class="summary-item"><span>Paket soal</span><strong id="sumQuestions">—</strong></div>
			<div class="summary-item"><span>Durasi</span><strong id="sumDuration">—</strong></div>
			<div class="summary-item"><span>Batas lulus</span><strong id="sumPass">—</strong></div>
			<div class="tip-box">Pastikan jadwal dan paket soal sudah sesuai sebelum memulai sesi ujian.</div>
			<a class="btn btn-primary" style="width:100%;margin-top:12px" href="<?= e(route_url('siswa/kerjakan', ['exam_id' => $selectedExamId])) ?>">▶ Uji Coba Soal Ini</a>
		</aside>
	</div>
</form>
