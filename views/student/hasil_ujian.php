<section class="page-head">
	<div>
		<div class="eyebrow">Riwayat Evaluasi</div>
		<h1>Hasil Ujian</h1>
		<p>Lihat seluruh nilai dan rincian pengerjaan ujian yang telah Anda kumpulkan.</p>
	</div>
	<a class="btn btn-primary" href="<?= e(route_url('siswa/ujian')) ?>">▶ Kerjakan Ujian Lainnya</a>
</section>

<section class="panel">
	<div class="panel-head">
		<div>
			<h2>Daftar Nilai Saya</h2>
			<p>Menampilkan <?= count($myResults) ?> riwayat pengerjaan ujian</p>
		</div>
	</div>
	<div class="table-wrap">
		<table>
			<thead>
				<tr>
					<th>Nama Ujian</th>
					<th>Tanggal</th>
					<th>Benar</th>
					<th>Salah</th>
					<th>Kosong</th>
					<th>Nilai</th>
					<th>Status</th>
				</tr>
			</thead>
			<tbody>
				<?php if (empty($myResults)): ?>
					<tr>
						<td colspan="7" class="empty-state" style="display:table-cell">
							Belum ada riwayat hasil ujian. Silakan kerjakan salah satu ujian di menu <b>Ujian Saya</b>.
						</td>
					</tr>
				<?php else: ?>
					<?php foreach ($myResults as $r): ?>
						<?php $badge = ($r['status'] ?? '') === 'Lulus' ? 'pass' : (($r['status'] ?? '') === 'Remedial' ? 'review' : 'fail'); ?>
						<tr>
							<td>
								<div class="item-title"><?= e($r['exam_name']) ?></div>
								<div class="item-sub"><?= e($r['id']) ?></div>
							</td>
							<td><?= e($r['date']) ?></td>
							<td><?= (int) ($r['correct'] ?? 0) ?></td>
							<td><?= (int) ($r['wrong'] ?? 0) ?></td>
							<td><?= (int) ($r['unanswered'] ?? 0) ?></td>
							<td><b style="color:var(--blue);font-size:14px"><?= (int) ($r['score'] ?? 0) ?></b></td>
							<td><span class="badge <?= $badge ?>"><?= e($r['status']) ?></span></td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
</section>
