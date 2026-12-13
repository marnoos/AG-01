<?php
use Core\Auth;

$user = $currentUser ?? Auth::user() ?? ['id' => 'GUEST', 'name' => 'Peserta CBT'];
$initials = Auth::initials((string) ($user['name'] ?? 'PS'));
$duration = (int) ($examSetting['duration'] ?? $exam['duration'] ?? 60);
?>
<header class="topbar">
	<a class="brand" href="<?= e(route_url('siswa/dashboard')) ?>">
		<span class="brand-mark" aria-hidden="true">
			<svg viewBox="0 0 24 24" fill="none">
				<path d="M7 4.5h7l4 4v11H7a2 2 0 0 1-2-2v-11a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
				<path d="M14 4.8v4h4M8.5 13h7M8.5 16.5h7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
			</svg>
		</span>
		<span>Ruang<span style="color:var(--blue)">Ujian</span></span>
	</a>
	<span class="session-label">Sesi ujian sedang berlangsung</span>
	<div class="top-right">
		<a class="back-link" href="<?= e(route_url('siswa/dashboard')) ?>">← Dashboard</a>
		<div class="candidate">
			<span class="avatar"><?= e($initials) ?></span>
			<span class="candidate-name"><?= e($user['name'] ?? 'Peserta') ?></span>
		</div>
	</div>
</header>

<main>
	<section class="exam-head" aria-label="Informasi ujian">
		<div>
			<p class="eyebrow">Computer Based Test · <?= e($exam['subject'] ?? 'Umum') ?></p>
			<h1><?= e($exam['name'] ?? 'Ujian CBT') ?></h1>
			<p class="exam-subtitle"><?= e($examSetting['instructions'] ?? 'Pilih satu jawaban yang paling tepat.') ?></p>
		</div>
		<div class="timer" aria-live="polite">
			<span class="timer-icon" aria-hidden="true">
				<svg viewBox="0 0 24 24" fill="none">
					<circle cx="12" cy="13" r="8" stroke="currentColor" stroke-width="1.8" />
					<path d="M12 9v4l2.5 1.5M9 3h6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
				</svg>
			</span>
			<span><small>Sisa waktu</small><strong id="clock"><?= sprintf('%02d:00', $duration) ?></strong></span>
		</div>
	</section>

	<div class="layout">
		<section class="card question-card" aria-label="Area soal">
			<div class="question-top">
				<span class="q-count">Soal <strong id="question-number">1</strong> dari <span id="total-count"><?= count($questions) ?></span></span>
				<span class="tag" id="question-type">Pilihan Ganda</span>
			</div>
			<div id="question-content"></div>
			<div class="question-foot">
				<button class="btn btn-outline" id="prev-btn" type="button" aria-label="Soal sebelumnya">
					<svg viewBox="0 0 24 24" fill="none"><path d="m15 18-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
					Sebelumnya
				</button>
				<button class="btn flag-btn" id="flag-btn" type="button">
					<svg viewBox="0 0 24 24" fill="none"><path d="M5 21V5m0 0c5-4 9 4 14 0v11c-5 4-9-4-14 0" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" /></svg>
					<span>Tandai ragu-ragu</span>
				</button>
				<button class="btn btn-primary" id="next-btn" type="button">
					Selanjutnya
					<svg viewBox="0 0 24 24" fill="none"><path d="m9 18 6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
				</button>
			</div>
		</section>

		<aside class="card sidebar" aria-label="Navigasi soal">
			<h2 class="side-title">Navigasi Soal <span id="answered-label" style="color:var(--blue);font-size:11px">0/<?= count($questions) ?> terjawab</span></h2>
			<p class="side-sub">Klik nomor atau tekan tombol 1–4 untuk memilih</p>
			<div class="progress" aria-label="Progres pengerjaan"><span id="progress-bar"></span></div>
			<div class="legend">
				<span><i class="dot answered"></i> Terjawab</span>
				<span><i class="dot flagged"></i> Ragu-ragu</span>
				<span><i class="dot"></i> Belum</span>
			</div>
			<div class="number-grid" id="number-grid"></div>
			<button class="btn submit-btn" id="submit-btn" type="button">
				Selesaikan Ujian
				<svg viewBox="0 0 24 24" fill="none"><path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
			</button>
			<div class="tip">
				<svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8" /><path d="M12 11v5m0-8h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round" /></svg>
				<span>Jawaban tersimpan otomatis di sesi ini dan akan dinilai langsung oleh server PHP saat dikumpulkan.</span>
			</div>
		</aside>
	</div>
</main>

<div class="overlay" id="confirm-overlay" role="dialog" aria-modal="true" aria-labelledby="confirm-title">
	<div class="dialog">
		<h2 id="confirm-title">Selesaikan ujian?</h2>
		<p>Setelah dikumpulkan, jawaban Anda akan dikirim ke server untuk dinilai.</p>
		<div class="summary"><span>Soal terjawab</span><strong id="confirm-answered">0 dari <?= count($questions) ?></strong></div>
		<div class="dialog-actions">
			<button class="btn btn-outline" id="cancel-submit" type="button">Periksa lagi</button>
			<button class="btn btn-primary" id="confirm-submit" type="button">Ya, kumpulkan</button>
		</div>
	</div>
</div>

<div class="overlay" id="result-overlay" role="dialog" aria-modal="true" aria-labelledby="result-title">
	<div class="dialog">
		<div class="result-icon">✓</div>
		<h2 id="result-title">Ujian selesai</h2>
		<p>Jawaban Anda telah disimpan ke sistem. Berikut ringkasan hasil Anda:</p>
		<div class="result-score" id="result-score">0%</div>
		<div class="summary"><span>Jawaban benar</span><strong id="result-correct">-</strong></div>
		<div class="summary"><span>Jawaban salah</span><strong id="result-wrong">-</strong></div>
		<div class="summary"><span>Belum dijawab</span><strong id="result-unanswered">-</strong></div>
		<div class="dialog-actions" style="justify-content:stretch">
			<a class="btn btn-outline" style="flex:1" href="<?= e(route_url('siswa/dashboard')) ?>">Dashboard</a>
			<a class="btn btn-primary" style="flex:1" href="<?= e(route_url('siswa/hasil')) ?>">Lihat Hasil Ujian →</a>
		</div>
	</div>
</div>

<script>
window.EXAM_RUNNER_CONFIG = {
	examId: <?= json_encode($exam['id'] ?? 'UJ-2025-001') ?>,
	userId: <?= json_encode($user['id'] ?? 'GUEST') ?>,
	durationMinutes: <?= (int) $duration ?>,
	questions: <?= json_encode($questions, JSON_UNESCAPED_UNICODE) ?>,
	submitUrl: <?= json_encode(route_url('siswa/api/submit')) ?>
};
</script>
