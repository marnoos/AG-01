<?php
$scripts = ['admin-settings.js'];
?>
<section class="page-head">
	<div>
		<div class="eyebrow">Preferensi Sistem</div>
		<h1>Pengaturan</h1>
		<p>Kelola preferensi institusi dan konfigurasi bawaan platform ujian CBT.</p>
	</div>
	<div class="head-actions">
		<form action="<?= e(route_url('reset-demo')) ?>" method="post" onsubmit="return confirm('Reset semua data prototype ke data awal?')">
			<button class="btn" type="submit">↻ Reset Data Demo</button>
		</form>
		<button class="btn btn-primary save-system-btn" type="button">✓ &nbsp; Simpan Perubahan</button>
	</div>
</section>

<form id="systemSettingsForm" action="<?= e(route_url('admin/pengaturan')) ?>" method="post">
	<div class="settings-layout">
		<nav class="tabs-card" aria-label="Kategori pengaturan">
			<button type="button" class="active" data-section="umum">⚙ &nbsp; Umum</button>
			<button type="button" data-section="ujian">▤ &nbsp; Preferensi Ujian</button>
			<button type="button" data-section="notifikasi">♧ &nbsp; Notifikasi</button>
			<button type="button" data-section="keamanan">♙ &nbsp; Keamanan</button>
		</nav>

		<div>
			<section class="section-card" id="umum">
				<div class="panel-head" style="padding:0 0 14px;margin-bottom:16px">
					<div>
						<h2>Informasi Sekolah</h2>
						<p>Informasi ini ditampilkan pada halaman login dan header sistem.</p>
					</div>
					<span class="badge active">Sistem aktif</span>
				</div>
				<div class="form-grid" style="padding:0">
					<div class="field full">
						<label for="school">Nama sekolah / institusi</label>
						<input id="school" value="<?= e($settings['school_name'] ?? 'SMA Negeri 1 Nusantara') ?>">
					</div>
					<div class="field">
						<label for="email">Email administrator</label>
						<input id="email" type="email" value="<?= e($settings['admin_email'] ?? 'admin@sman1.sch.id') ?>">
					</div>
					<div class="field">
						<label for="phone">Nomor telepon</label>
						<input id="phone" value="<?= e($settings['phone'] ?? '(021) 555-0182') ?>">
					</div>
					<div class="field">
						<label for="timezone">Zona waktu</label>
						<select id="timezone">
							<?php foreach (['WIB — Jakarta (UTC+7)', 'WITA — Makassar (UTC+8)', 'WIT — Jayapura (UTC+9)'] as $tz): ?>
								<option <?= ($settings['timezone'] ?? '') === $tz ? 'selected' : '' ?>><?= e($tz) ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="field">
						<label for="language">Bahasa sistem</label>
						<select id="language">
							<option <?= ($settings['language'] ?? '') === 'Bahasa Indonesia' ? 'selected' : '' ?>>Bahasa Indonesia</option>
							<option <?= ($settings['language'] ?? '') === 'English' ? 'selected' : '' ?>>English</option>
						</select>
					</div>
				</div>
			</section>

			<section class="section-card" id="ujian">
				<div class="panel-head" style="padding:0 0 14px;margin-bottom:16px">
					<div>
						<h2>Preferensi Ujian</h2>
						<p>Pengaturan bawaan untuk setiap ujian baru.</p>
					</div>
				</div>
				<div class="form-grid" style="padding:0;margin-bottom:16px">
					<div class="field">
						<label for="duration">Durasi ujian bawaan (menit)</label>
						<input id="duration" type="number" min="1" value="<?= (int) ($settings['default_duration'] ?? 90) ?>">
					</div>
					<div class="field">
						<label for="pass">Nilai kelulusan (KKM)</label>
						<input id="pass" type="number" min="0" max="100" value="<?= (int) ($settings['default_pass_score'] ?? 75) ?>">
					</div>
					<div class="field">
						<label for="order">Urutan soal</label>
						<select id="order">
							<option <?= ($settings['default_order'] ?? '') === 'Berurutan' ? 'selected' : '' ?>>Berurutan</option>
							<option <?= ($settings['default_order'] ?? '') === 'Acak untuk setiap peserta' ? 'selected' : '' ?>>Acak untuk setiap peserta</option>
						</select>
					</div>
					<div class="field">
						<label for="attempt">Percobaan peserta</label>
						<select id="attempt">
							<option <?= ($settings['default_attempt'] ?? '') === '1 kali' ? 'selected' : '' ?>>1 kali</option>
							<option <?= ($settings['default_attempt'] ?? '') === '2 kali' ? 'selected' : '' ?>>2 kali</option>
							<option <?= ($settings['default_attempt'] ?? '') === 'Tidak terbatas' ? 'selected' : '' ?>>Tidak terbatas</option>
						</select>
					</div>
				</div>

				<div class="switch-row">
					<div class="switch-copy">
						<strong>Pengawasan layar penuh</strong>
						<small>Peserta diminta tetap berada di halaman ujian.</small>
					</div>
					<label class="switch">
						<input type="checkbox" id="swFullscreen" <?= !empty($settings['fullscreen_proctoring']) ? 'checked' : '' ?>>
						<span class="slider"></span>
					</label>
				</div>
				<div class="switch-row">
					<div class="switch-copy">
						<strong>Tampilkan hasil setelah ujian</strong>
						<small>Peserta dapat melihat nilai setelah mengirim jawaban.</small>
					</div>
					<label class="switch">
						<input type="checkbox" id="swShowResult" <?= !empty($settings['show_result_after']) ? 'checked' : '' ?>>
						<span class="slider"></span>
					</label>
				</div>
			</section>

			<section class="section-card" id="notifikasi">
				<div class="panel-head" style="padding:0 0 14px;margin-bottom:16px">
					<div>
						<h2>Notifikasi</h2>
						<p>Pilih pemberitahuan yang diterima administrator.</p>
					</div>
				</div>
				<div class="switch-row">
					<div class="switch-copy">
						<strong>Peserta menyelesaikan ujian</strong>
						<small>Notifikasi saat peserta mengirim jawaban.</small>
					</div>
					<label class="switch">
						<input type="checkbox" id="swNotifySubmit" <?= !empty($settings['notify_on_submit']) ? 'checked' : '' ?>>
						<span class="slider"></span>
					</label>
				</div>
				<div class="switch-row">
					<div class="switch-copy">
						<strong>Ringkasan aktivitas mingguan</strong>
						<small>Ringkasan aktivitas CBT melalui email.</small>
					</div>
					<label class="switch">
						<input type="checkbox" id="swWeekly" <?= !empty($settings['weekly_digest']) ? 'checked' : '' ?>>
						<span class="slider"></span>
					</label>
				</div>
			</section>

			<section class="section-card" id="keamanan">
				<div class="panel-head" style="padding:0 0 14px;margin-bottom:16px">
					<div>
						<h2>Keamanan Akun</h2>
						<p>Kelola akses dan keamanan administrator.</p>
					</div>
				</div>
				<div class="switch-row">
					<div class="switch-copy">
						<strong>Verifikasi dua langkah</strong>
						<small>Tambahkan lapisan keamanan saat masuk.</small>
					</div>
					<label class="switch">
						<input type="checkbox" id="swTwoFactor" <?= !empty($settings['two_factor']) ? 'checked' : '' ?>>
						<span class="slider"></span>
					</label>
				</div>
				<div class="switch-row">
					<div class="switch-copy">
						<strong>Sesi otomatis berakhir</strong>
						<small>Keluar otomatis setelah tidak aktif.</small>
					</div>
					<select class="select" id="sessionTimeout">
						<?php foreach (['30 menit', '1 jam', '2 jam'] as $st): ?>
							<option <?= ($settings['session_timeout'] ?? '') === $st ? 'selected' : '' ?>><?= e($st) ?></option>
						<?php endforeach; ?>
					</select>
				</div>
			</section>

			<div style="display:flex;justify-content:flex-end;gap:10px">
				<button class="btn" type="button" onclick="location.reload()">Batalkan</button>
				<button class="btn btn-primary" type="submit">Simpan Perubahan</button>
			</div>
		</div>
	</div>
</form>
