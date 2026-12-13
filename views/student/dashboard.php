<?php
$user = $currentUser ?? ['name' => 'Aulia Nabila'];
$firstName = explode(' ', trim((string) ($user['name'] ?? 'Siswa')))[0] ?: 'Siswa';
?>
<section class="page-head">
	<div>
		<div class="eyebrow">Portal Peserta</div>
		<h1>Selamat pagi, <?= e($firstName) ?>! 👋</h1>
		<p>Siap untuk belajar dan meraih hasil ujian terbaik hari ini?</p>
	</div>
	<span class="btn" style="cursor:default">▦ &nbsp; <?= e(date('d M Y')) ?></span>
</section>

<section class="stats" aria-label="Ringkasan aktivitas">
	<article class="stat">
		<div class="stat-head"><span>Total Ujian</span><span class="stat-icon">▤</span></div>
		<div class="stat-value"><?= count($exams) ?></div>
		<div class="stat-foot"><span class="up">● Aktif</span> tersedia untuk Anda</div>
	</article>
	<article class="stat">
		<div class="stat-head"><span>Ujian Selesai</span><span class="stat-icon green">✓</span></div>
		<div class="stat-value"><?= (int) $completedCount ?></div>
		<div class="stat-foot">Dari <?= count($exams) ?> ujian terdaftar</div>
	</article>
	<article class="stat">
		<div class="stat-head"><span>Rata-rata Nilai</span><span class="stat-icon orange">↗</span></div>
		<div class="stat-value"><?= number_format((float) $avgScore, 1, ',', '.') ?></div>
		<div class="stat-foot"><a href="<?= e(route_url('siswa/hasil')) ?>" style="color:var(--blue);font-weight:650;text-decoration:none">Lihat riwayat nilai →</a></div>
	</article>
	<article class="stat">
		<div class="stat-head"><span>Target Progres</span><span class="stat-icon purple">★</span></div>
		<div class="stat-value"><?= (int) $progressPct ?>%</div>
		<div class="stat-foot">Penyelesaian ujian</div>
	</article>
</section>

<div class="columns-aside">
	<section class="panel">
		<div class="panel-head">
			<div>
				<h2>Ujian Mendatang &amp; Aktif</h2>
				<p>Klik "Mulai Ujian" untuk langsung masuk ke ruang pengerjaan soal CBT</p>
			</div>
			<a class="btn btn-sm" href="<?= e(route_url('siswa/ujian')) ?>">Lihat semua →</a>
		</div>
		<div class="exam-list">
			<?php foreach (array_slice($exams, 0, 5) as $exam): ?>
				<?php
				$isLive = ($exam['status'] ?? '') === 'Berlangsung';
				$badgeClass = $isLive ? 'live' : (($exam['status'] ?? '') === 'Selesai' ? 'done' : 'soon');
				$symbol = match ($exam['subject'] ?? '') {
				    'Matematika' => '∑',
				    'Fisika' => '⚛',
				    'Bahasa Inggris' => 'A',
				    'IPA' => '⌬',
				    default => '▤',
				};
				?>
				<article class="exam-item">
					<div class="exam-info">
						<span class="subject-badge"><?= e($symbol) ?></span>
						<div>
							<h3><?= e($exam['name']) ?></h3>
							<p><?= e(($exam['date_label'] ?? '') . ', ' . ($exam['time_start'] ?? '') . ' WIB · ' . ($exam['duration'] ?? 60) . ' menit') ?></p>
						</div>
					</div>
					<div class="exam-meta">
						<span class="badge <?= $badgeClass ?>"><?= e($exam['status']) ?></span>
						<a class="btn btn-sm <?= $isLive ? 'btn-primary' : '' ?>" href="<?= e(route_url('siswa/kerjakan', ['exam_id' => $exam['id']])) ?>">
							<?= $isLive ? 'Mulai Ujian →' : 'Simulasi' ?>
						</a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</section>

	<div style="display:grid;gap:16px">
		<section class="panel" style="padding:18px">
			<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px">
				<div>
					<h2 style="margin:0;font-size:15px">Progres Belajar</h2>
					<p style="margin:3px 0 0;color:var(--muted);font-size:11px">Semester berjalan</p>
				</div>
				<div class="progress-ring" style="--pct:<?= (int) $progressPct ?>">
					<span><?= (int) $progressPct ?>%</span>
				</div>
			</div>
			<div class="track"><div class="fill" style="width:<?= (int) $progressPct ?>%"></div></div>
			<div style="display:flex;justify-content:space-between;margin-top:8px;color:var(--muted);font-size:11px">
				<span><?= (int) $completedCount ?> selesai</span>
				<span>Total <?= count($exams) ?> ujian</span>
			</div>
		</section>

		<section class="panel">
			<div class="panel-head">
				<div>
					<h2>Jadwal Terdekat</h2>
					<p>Agenda akademikmu</p>
				</div>
				<a class="btn btn-sm" href="<?= e(route_url('siswa/jadwal')) ?>">Kalender →</a>
			</div>
			<div class="schedule-list">
				<?php foreach (array_slice($exams, 0, 3) as $ex): ?>
					<?php
					$ts = strtotime((string) ($ex['iso_date'] ?? date('Y-m-d')));
					$day = $ts ? date('d', $ts) : date('d');
					$mon = $ts ? date('M', $ts) : date('M');
					?>
					<div class="schedule-event">
						<div class="date-box"><b><?= e($day) ?></b><span><?= e($mon) ?></span></div>
						<div>
							<strong style="display:block;font-size:12px"><?= e($ex['name']) ?></strong>
							<small style="color:var(--muted);font-size:11px"><?= e(($ex['time_range'] ?? '') . ' · ' . ($ex['room'] ?? 'Lab CBT')) ?></small>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</section>
	</div>
</div>

<aside class="notice-box">
	<span aria-hidden="true">📢</span>
	<div>
		<strong>Informasi penting</strong>
		<p>Pastikan koneksi internet stabil sebelum menekan tombol "Mulai Ujian". Jawaban Anda akan tersimpan dan dinilai otomatis oleh sistem MVC CBT.</p>
	</div>
</aside>
