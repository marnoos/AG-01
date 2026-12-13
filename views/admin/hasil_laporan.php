<?php
$scripts = ['admin-reports.js'];
use Core\Auth;
?>
<section class="page-head">
	<div>
		<div class="eyebrow">Analitik &amp; Nilai</div>
		<h1>Hasil &amp; Laporan</h1>
		<p>Pantau performa ujian secara real-time termasuk hasil pengerjaan dari Portal Siswa.</p>
	</div>
	<div class="head-actions">
		<button class="btn" id="printBtn" type="button">▧ &nbsp;Cetak Halaman</button>
		<button class="btn btn-primary" id="exportBtn" type="button">⇩ &nbsp;Ekspor CSV</button>
	</div>
</section>

<section class="panel" style="padding:14px 16px;margin-bottom:18px;display:flex;align-items:center;gap:10px;flex-wrap:wrap">
	<label style="font-size:12px;color:var(--muted);font-weight:650">Filter laporan:</label>
	<select class="select" id="examFilter">
		<option value="all">Semua ujian</option>
		<?php foreach ($exams as $ex): ?>
			<option value="<?= e($ex['name']) ?>"><?= e($ex['name']) ?></option>
		<?php endforeach; ?>
	</select>
	<select class="select" id="classFilter">
		<option value="all">Semua kelas</option>
		<option>X IPA 1</option>
		<option>X IPA 3</option>
		<option>XI IPA 1</option>
		<option>XI IPS 1</option>
		<option>XII IPA 1</option>
		<option>XII IPA 2</option>
	</select>
	<input class="input filter-date" type="date" aria-label="Tanggal mulai">
	<span style="color:var(--muted)">—</span>
	<input class="input filter-date" type="date" aria-label="Tanggal akhir">
	<button class="btn btn-sm" id="resetBtn" type="button" style="margin-left:auto">↻ Reset Filter</button>
</section>

<section class="stats">
	<article class="stat stat-flex">
		<div>
			<div class="stat-head">Total Hasil Ujian</div>
			<div class="stat-value"><?= count($results) ?></div>
			<div class="stat-foot"><span class="up">● Live</span> terhubung dengan CBT</div>
		</div>
		<div class="stat-icon">♙</div>
	</article>
	<article class="stat stat-flex">
		<div>
			<div class="stat-head">Rata-rata Nilai</div>
			<div class="stat-value"><?= number_format((float) $averageScore, 1, ',', '.') ?></div>
			<div class="stat-foot">Skala 0 – 100</div>
		</div>
		<div class="stat-icon green">▥</div>
	</article>
	<article class="stat stat-flex">
		<div>
			<div class="stat-head">Tingkat Kelulusan</div>
			<div class="stat-value"><?= number_format((float) $passRate, 1, ',', '.') ?>%</div>
			<div class="stat-foot">KKM: <?= (int) ($settings['default_pass_score'] ?? 75) ?></div>
		</div>
		<div class="stat-icon orange">✓</div>
	</article>
	<article class="stat stat-flex">
		<div>
			<div class="stat-head">Ujian Selesai</div>
			<div class="stat-value"><?= (int) $finishedExams ?></div>
			<div class="stat-foot">Dari <?= (int) $totalExams ?> ujian terdaftar</div>
		</div>
		<div class="stat-icon purple">▣</div>
	</article>
</section>

<section class="content-grid">
	<article class="card panel-pad">
		<div class="panel-head" style="padding:0 0 12px;border:0">
			<div>
				<h2>Tren Hasil Ujian</h2>
				<p>Perbandingan rata-rata nilai dan partisipasi</p>
			</div>
		</div>
		<div class="legend" style="margin-bottom:10px">
			<span><i class="key"></i> Rata-rata nilai</span>
			<span><i class="key green"></i> Partisipasi</span>
		</div>
		<div class="chart-area" style="height:190px;padding-left:34px">
			<div class="chart-labels"><span>100</span><span>80</span><span>60</span><span>40</span><span>20</span></div>
			<svg viewBox="0 0 640 160" preserveAspectRatio="none">
				<defs>
					<linearGradient id="areaFill" x1="0" x2="0" y1="0" y2="1">
						<stop offset="0" stop-color="#7565ed" stop-opacity=".19" />
						<stop offset="1" stop-color="#7565ed" stop-opacity="0" />
					</linearGradient>
				</defs>
				<path class="chart-grid" d="M0 10H640M0 48H640M0 86H640M0 124H640M0 155H640" />
				<path fill="url(#areaFill)" d="M10 81 L110 67 L210 78 L310 47 L410 56 L510 32 L630 41 L630 155 L10 155 Z" />
				<path fill="none" stroke="#6c5ce7" stroke-width="3" d="M10 81 L110 67 L210 78 L310 47 L410 56 L510 32 L630 41" />
				<path fill="none" stroke="#55bea0" stroke-width="2.5" d="M10 123 L110 109 L210 116 L310 91 L410 98 L510 77 L630 84" />
			</svg>
			<div class="months"><span>Jan</span><span>Feb</span><span>Mar</span><span>Apr</span><span>Mei</span><span>Jun</span><span>Jul</span></div>
		</div>
	</article>

	<article class="card panel-pad">
		<div class="panel-head" style="padding:0 0 12px;border:0">
			<div>
				<h2>Distribusi Nilai</h2>
				<p>Persentase hasil seluruh peserta</p>
			</div>
		</div>
		<div class="donut-wrap">
			<div class="donut">
				<div class="donut-center">
					<strong><?= count($results) ?></strong>
					<span>hasil</span>
				</div>
			</div>
			<div class="legend-list">
				<div><i class="legend-dot blue-dot"></i><span>Sangat baik</span><strong>48%</strong></div>
				<div><i class="legend-dot green-dot"></i><span>Baik</span><strong>31%</strong></div>
				<div><i class="legend-dot orange-dot"></i><span>Cukup</span><strong>15%</strong></div>
				<div><i class="legend-dot gray-dot"></i><span>Remedial</span><strong>6%</strong></div>
			</div>
		</div>
	</article>
</section>

<section class="panel">
	<div class="panel-head">
		<div>
			<h2>Hasil Ujian Peserta</h2>
			<p>Daftar nilai ujian peserta didik</p>
		</div>
		<div class="head-actions">
			<input class="input" id="searchInput" type="search" placeholder="⌕ Cari nama atau NIS..." style="width:210px">
			<button class="btn btn-sm" id="tableExport" type="button">⇩ Unduh CSV</button>
		</div>
	</div>

	<div class="table-wrap">
		<table id="resultsTable">
			<thead>
				<tr>
					<th>Peserta</th>
					<th>NIS</th>
					<th>Kelas</th>
					<th>Nama Ujian</th>
					<th>Tanggal</th>
					<th>Nilai</th>
					<th>Status</th>
					<th>Aksi</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($results as $r): ?>
					<?php
					$badge = match ($r['status'] ?? '') {
					    'Lulus' => 'pass',
					    'Remedial' => 'review',
					    default => 'fail',
					};
					?>
					<tr data-class="<?= e($r['class'] ?? '') ?>" data-exam="<?= e($r['exam_name'] ?? '') ?>">
						<td>
							<div class="person-cell">
								<span class="person-avatar"><?= e(Auth::initials((string) ($r['student_name'] ?? 'S'))) ?></span>
								<b><?= e($r['student_name'] ?? '-') ?></b>
							</div>
						</td>
						<td><?= e($r['nis'] ?? '-') ?></td>
						<td><?= e($r['class'] ?? '-') ?></td>
						<td><?= e($r['exam_name'] ?? '-') ?></td>
						<td><?= e($r['date'] ?? '-') ?></td>
						<td><b style="color:var(--ink)"><?= (int) ($r['score'] ?? 0) ?></b></td>
						<td><span class="badge <?= $badge ?>"><?= e($r['status'] ?? '-') ?></span></td>
						<td>
							<button class="icon-action action-link" type="button" data-detail="<?= e(json_encode($r, JSON_UNESCAPED_UNICODE)) ?>">Detail ↗</button>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<div class="empty-state" id="emptyState">Tidak ada data yang cocok dengan pencarian.</div>
	</div>

	<div class="table-foot">
		<span id="resultCount">Menampilkan <?= count($results) ?> hasil</span>
	</div>
</section>

<div class="overlay" id="detailModal" role="dialog" aria-modal="true" aria-labelledby="detailTitle">
	<div class="modal" style="max-width:430px">
		<div class="modal-head">
			<h2 id="detailTitle">Detail Hasil Ujian</h2>
			<button class="modal-close" type="button" id="closeDetailModal" aria-label="Tutup">×</button>
		</div>
		<div style="padding:20px;display:grid;gap:12px">
			<div class="summary-item" style="border-top:0;padding-top:0"><span>Peserta</span><strong id="detailStudent">-</strong></div>
			<div class="summary-item"><span>Nama Ujian</span><strong id="detailExam">-</strong></div>
			<div class="summary-item"><span>Nilai Akhir</span><strong id="detailScore" style="color:var(--blue)">-</strong></div>
			<div class="summary-item"><span>Rincian Jawaban</span><strong id="detailBreakdown">-</strong></div>
			<div class="summary-item"><span>Status Kelulusan</span><strong id="detailStatus">-</strong></div>
		</div>
		<div class="modal-actions">
			<button class="btn btn-primary" type="button" id="okDetailBtn">Tutup</button>
		</div>
	</div>
</div>
