<section class="page-head">
	<div>
		<div class="eyebrow">Agenda Akademik</div>
		<h1>Jadwal Ujian</h1>
		<p>Kalender dan rincian waktu pelaksanaan ujian CBT Anda.</p>
	</div>
	<a class="btn btn-primary" href="<?= e(route_url('siswa/ujian')) ?>">Daftar Ujian →</a>
</section>

<section class="panel">
	<div class="panel-head">
		<div>
			<h2>Jadwal Pelaksanaan</h2>
			<p>Pastikan hadir atau login 15 menit sebelum waktu ujian dimulai</p>
		</div>
	</div>
	<div class="table-wrap">
		<table>
			<thead>
				<tr>
					<th>Tanggal</th>
					<th>Nama Ujian</th>
					<th>Mata Pelajaran</th>
					<th>Waktu</th>
					<th>Ruangan</th>
					<th>Status</th>
					<th>Aksi</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($exams as $ex): ?>
					<?php $badge = ($ex['status'] ?? '') === 'Berlangsung' ? 'live' : (($ex['status'] ?? '') === 'Selesai' ? 'done' : 'soon'); ?>
					<tr>
						<td><b><?= e($ex['date_label'] ?? $ex['iso_date']) ?></b></td>
						<td><div class="item-title"><?= e($ex['name']) ?></div></td>
						<td><?= e($ex['subject']) ?></td>
						<td><?= e($ex['time_range'] ?? $ex['time_start']) ?> (<?= (int) ($ex['duration'] ?? 60) ?> mnt)</td>
						<td><?= e($ex['room'] ?? 'Online CBT') ?></td>
						<td><span class="badge <?= $badge ?>"><?= e($ex['status']) ?></span></td>
						<td><a class="btn btn-sm" href="<?= e(route_url('siswa/kerjakan', ['exam_id' => $ex['id']])) ?>">Buka →</a></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
</section>
