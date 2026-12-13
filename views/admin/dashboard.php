<?php
$userName = $currentUser['name'] ?? 'Admin';
$firstName = explode(' ', trim((string) $userName))[0] ?: 'Admin';
$totalExams = max(1, (int) ($stats['totalExams'] ?? 1));
$donePct = (int) round((($stats['finishedExams'] ?? 0) / $totalExams) * 100);
$livePct = (int) round((($stats['activeExams'] ?? 0) / $totalExams) * 100);
$soonPct = (int) round((($stats['scheduledExams'] ?? 0) / $totalExams) * 100);
$draftPct = max(0, 100 - $donePct - $livePct - $soonPct);
?>
<section class="page-head">
	<div>
		<div class="eyebrow">Ringkasan Sistem</div>
		<h1>Selamat datang, <?= e($firstName) ?> 👋</h1>
		<p>Berikut ringkasan aktivitas sistem CBT <?= e($settings['school_name'] ?? 'Sekolah') ?> hari ini.</p>
	</div>
	<div class="head-actions">
		<span class="btn" style="cursor:default">▣ &nbsp; <?= e(date('d M Y')) ?></span>
		<a class="btn btn-primary" href="<?= e(route_url('admin/manajemen-ujian')) ?>">＋ Kelola Ujian</a>
	</div>
</section>

<section class="stats" aria-label="Ringkasan statistik">
	<article class="stat">
		<div class="stat-head">Total Peserta <span class="stat-icon">♙</span></div>
		<div class="stat-value"><?= number_format((int) ($stats['totalParticipants'] ?? 0), 0, ',', '.') ?></div>
		<div class="stat-foot"><span class="up">● Terdaftar</span> di database peserta</div>
	</article>
	<article class="stat">
		<div class="stat-head">Ujian Aktif <span class="stat-icon green">▤</span></div>
		<div class="stat-value"><?= (int) ($stats['activeExams'] ?? 0) ?></div>
		<div class="stat-foot"><span class="up">● Live</span> dari <?= (int) ($stats['totalExams'] ?? 0) ?> total ujian</div>
	</article>
	<article class="stat">
		<div class="stat-head">Soal Terdaftar <span class="stat-icon orange">▧</span></div>
		<div class="stat-value"><?= number_format((int) ($stats['totalQuestions'] ?? 0), 0, ',', '.') ?></div>
		<div class="stat-foot"><a href="<?= e(route_url('admin/bank-soal')) ?>" style="color:var(--blue);font-weight:650;text-decoration:none">Buka Bank Soal →</a></div>
	</article>
	<article class="stat">
		<div class="stat-head">Rata-rata Nilai <span class="stat-icon purple">◉</span></div>
		<div class="stat-value"><?= number_format((float) ($stats['averageScore'] ?? 0), 1, ',', '.') ?></div>
		<div class="stat-foot">Tingkat kelulusan <b><?= number_format((float) ($stats['passRate'] ?? 0), 1, ',', '.') ?>%</b></div>
	</article>
</section>

<section class="content-grid">
	<article class="card panel-pad">
		<div class="panel-head" style="padding:0 0 12px;border:0">
			<div>
				<h2>Aktivitas Ujian</h2>
				<p>Statistik peserta ujian dalam periode berjalan</p>
			</div>
			<a class="btn btn-sm" href="<?= e(route_url('admin/hasil-laporan')) ?>">Lihat Laporan →</a>
		</div>
		<div class="chart-area">
			<div class="chart-labels"><span>500</span><span>375</span><span>250</span><span>125</span><span>0</span></div>
			<svg viewBox="0 0 600 155" preserveAspectRatio="none" role="img" aria-label="Grafik peserta ujian">
				<defs>
					<linearGradient id="fillA" x1="0" x2="0" y1="0" y2="1">
						<stop offset="0" stop-color="#5874f5" stop-opacity=".18" />
						<stop offset="1" stop-color="#5874f5" stop-opacity="0" />
					</linearGradient>
				</defs>
				<path class="chart-grid" d="M0 5H600M0 41H600M0 77H600M0 113H600M0 149H600" />
				<path d="M0 109 C35 101 45 89 83 92 S130 104 167 78 S215 85 250 64 S300 76 334 52 S379 61 418 40 S466 57 500 31 S560 43 600 14 L600 155 L0 155Z" fill="url(#fillA)" />
				<path d="M0 109 C35 101 45 89 83 92 S130 104 167 78 S215 85 250 64 S300 76 334 52 S379 61 418 40 S466 57 500 31 S560 43 600 14" fill="none" stroke="#5572f5" stroke-width="3" stroke-linecap="round" />
				<path d="M0 130 C37 123 48 116 83 120 S132 121 167 111 S215 119 250 101 S300 108 334 93 S380 101 418 82 S464 92 500 73 S559 81 600 62" fill="none" stroke="#bac5ff" stroke-width="2" stroke-linecap="round" stroke-dasharray="4 5" />
			</svg>
			<div class="months"><span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span></div>
		</div>
		<div class="legend">
			<span><i class="key"></i>Peserta ujian</span>
			<span><i class="key light"></i>Peserta terdaftar</span>
		</div>
		<div class="activity">
			<div class="activity-item"><span>Ujian berlangsung</span><strong><?= str_pad((string) ($stats['activeExams'] ?? 0), 2, '0', STR_PAD_LEFT) ?></strong></div>
			<div class="activity-item"><span>Total hasil tersimpan</span><strong><?= (int) ($resultsCount ?? 0) ?></strong></div>
		</div>
	</article>

	<article class="card panel-pad">
		<div class="panel-head" style="padding:0 0 12px;border:0">
			<div>
				<h2>Status Ujian</h2>
				<p>Distribusi ujian berdasarkan status</p>
			</div>
			<a class="btn btn-sm" href="<?= e(route_url('admin/jadwal-ujian')) ?>">Jadwal</a>
		</div>
		<div class="donut-wrap">
			<div class="donut" style="background:conic-gradient(#4c68f5 0 <?= $donePct ?>%, #23b889 <?= $donePct ?>% <?= $donePct + $livePct ?>%, #f4ae52 <?= $donePct + $livePct ?>% <?= $donePct + $livePct + $soonPct ?>%, #e8ebf3 <?= $donePct + $livePct + $soonPct ?>%)">
				<div class="donut-center">
					<strong><?= (int) ($stats['totalExams'] ?? 0) ?></strong>
					<span>Total ujian</span>
				</div>
			</div>
			<div class="legend-list">
				<div><i class="legend-dot blue-dot"></i><span>Selesai</span><strong><?= $donePct ?>%</strong></div>
				<div><i class="legend-dot green-dot"></i><span>Berlangsung</span><strong><?= $livePct ?>%</strong></div>
				<div><i class="legend-dot orange-dot"></i><span>Akan Datang</span><strong><?= $soonPct ?>%</strong></div>
				<div><i class="legend-dot gray-dot"></i><span>Draft</span><strong><?= $draftPct ?>%</strong></div>
			</div>
		</div>
		<div class="activity">
			<div class="activity-item"><span>Tingkat kelulusan</span><strong><?= number_format((float) ($stats['passRate'] ?? 0), 0) ?>%</strong></div>
			<div class="activity-item"><span>Durasi bawaan</span><strong><?= (int) ($settings['default_duration'] ?? 90) ?> mnt</strong></div>
		</div>
	</article>
</section>

<section class="panel">
	<div class="panel-head">
		<div>
			<h2>Ujian Terbaru</h2>
			<p>Pantau ujian yang sedang berjalan dan kelola pengaturannya</p>
		</div>
		<div class="head-actions">
			<input class="input" id="dashSearch" type="search" placeholder="Cari ujian..." style="width:200px">
			<a class="btn btn-primary btn-sm" href="<?= e(route_url('admin/manajemen-ujian')) ?>">＋ Buat Ujian</a>
		</div>
	</div>
	<div class="table-wrap">
		<table>
			<thead>
				<tr>
					<th>Nama Ujian</th>
					<th>Jadwal</th>
					<th>Kelas</th>
					<th>Progres</th>
					<th>Status</th>
					<th>Aksi</th>
				</tr>
			</thead>
			<tbody id="dashExamRows">
				<?php foreach ($exams as $exam): ?>
					<?php
					$badgeClass = match ($exam['status'] ?? 'Draft') {
					    'Berlangsung' => 'live',
					    'Akan Datang', 'Terjadwal' => 'soon',
					    'Selesai' => 'done',
					    default => 'draft',
					};
					$prog = (int) ($exam['progress'] ?? 0);
					?>
					<tr>
						<td>
							<div class="item-title"><?= e($exam['name']) ?></div>
							<div class="item-sub"><?= e($exam['id']) ?> · <?= e($exam['subject']) ?></div>
						</td>
						<td><?= e(($exam['date_label'] ?? '') . ', ' . ($exam['time_start'] ?? '')) ?></td>
						<td><?= e($exam['kelas'] ?? '-') ?></td>
						<td>
							<span class="progress-inline"><i style="width:<?= $prog ?>%"></i></span><?= $prog ?>%
						</td>
						<td><span class="badge <?= $badgeClass ?>"><?= e($exam['status']) ?></span></td>
						<td>
							<div class="row-actions">
								<a class="icon-action" href="<?= e(route_url('admin/setting-ujian', ['id' => $exam['id']])) ?>" title="Setting Ujian">⚙ Setting</a>
								<a class="icon-action" href="<?= e(route_url('admin/input-soal', ['exam_id' => $exam['id']])) ?>" title="Input Soal">✎ Soal</a>
								<a class="icon-action" href="<?= e(route_url('siswa/kerjakan', ['exam_id' => $exam['id']])) ?>" title="Simulasi CBT">▶</a>
							</div>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<div class="table-foot">
		<span>Menampilkan <?= count($exams) ?> ujian terdaftar</span>
		<a class="btn btn-sm" href="<?= e(route_url('admin/manajemen-ujian')) ?>">Kelola Semua Ujian →</a>
	</div>
</section>

<script>
document.getElementById('dashSearch')?.addEventListener('input', (e) => {
	const q = e.target.value.trim().toLowerCase();
	document.querySelectorAll('#dashExamRows tr').forEach((row) => {
		row.hidden = !row.textContent.toLowerCase().includes(q);
	});
});
</script>
