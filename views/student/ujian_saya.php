<section class="page-head">
	<div>
		<div class="eyebrow">Daftar Ujian</div>
		<h1>Ujian Saya</h1>
		<p>Pilih ujian yang tersedia untuk mulai mengerjakan atau melihat status penyelesaian.</p>
	</div>
	<a class="btn" href="<?= e(route_url('siswa/hasil')) ?>">▥ Lihat Hasil Saya</a>
</section>

<section class="panel">
	<div class="panel-head">
		<div>
			<h2>Semua Ujian Tersedia</h2>
			<p>Total <?= count($exams) ?> ujian aktif/terjadwal</p>
		</div>
	</div>
	<div class="exam-list">
		<?php foreach ($exams as $exam): ?>
			<?php
			$done = in_array($exam['id'], $completedExamIds ?? [], true);
			$isLive = ($exam['status'] ?? '') === 'Berlangsung';
			$badgeClass = $done ? 'pass' : ($isLive ? 'live' : 'soon');
			$label = $done ? 'Sudah Dikerjakan' : ($exam['status'] ?? 'Terjadwal');
			?>
			<article class="exam-item">
				<div class="exam-info">
					<span class="subject-badge"><?= e(strtoupper(substr((string) ($exam['subject'] ?? 'U'), 0, 1))) ?></span>
					<div>
						<h3><?= e($exam['name']) ?></h3>
						<p><?= e(($exam['subject'] ?? 'Umum') . ' · ' . ($exam['date_label'] ?? '') . ' · ' . ($exam['time_range'] ?? '') . ' · ' . ($exam['duration'] ?? 60) . ' menit') ?></p>
					</div>
				</div>
				<div class="exam-meta">
					<span class="badge <?= $badgeClass ?>"><?= e($label) ?></span>
					<a class="btn btn-sm btn-primary" href="<?= e(route_url('siswa/kerjakan', ['exam_id' => $exam['id']])) ?>">
						<?= $done ? 'Kerjakan Ulang' : 'Mulai Ujian →' ?>
					</a>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
</section>
