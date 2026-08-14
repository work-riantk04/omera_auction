<?php if (!is_logged_in()): ?>
	<!-- HERO SECTION -->
	<div class="hero">
		<div class="hero-content">
			<h1>🔨 Omera Lelang</h1>
			<p>Platform Lelang Online Terpercaya & Transparan</p>
			<p style="font-size: 16px; opacity: 0.9; margin-top: 10px;">Temukan barang impian Anda atau jual barang Anda kepada jutaan pembeli</p>
			<div class="hero-buttons">
				<a href="<?= base_url('lelang') ?>" class="btn btn-secondary btn-lg">
					<i class="fas fa-eye"></i> Jelajahi Lelang
				</a>
				<a href="javascript:void(0)" onclick="openRegisterModal()" class="btn btn-outline btn-lg">
					<i class="fas fa-user-plus"></i> Daftar Sekarang
				</a>
			</div>
		</div>
	</div>
<?php endif; ?>

<!-- LELANG SECTION -->
<section style="padding: 40px 0;">
	<div class="container">
		<div>
			<h2 class="section-title">
				<i class="fas fa-gavel"></i> Lelang Sedang Berjalan
			</h2>
			<p class="section-subtitle">Ikuti lelang terbaru dan dapatkan penawaran terbaik dari ribuan barang berkualitas</p>
		</div>

		<?php if (empty($barang)): ?>
			<div class="empty-state" style="margin-top: 40px;">
				<div class="empty-state-icon">📭</div>
				<h3>Belum Ada Lelang Aktif</h3>
				<p>Saat ini tidak ada lelang yang sedang berjalan. Silakan kembali lagi nanti atau cek notifikasi kami.</p>
				<a href="javascript:void(0)" onclick="openRegisterModal()" class="btn btn-primary" style="margin-top: 20px;">Daftar untuk Menerima Notifikasi</a>
			</div>
		<?php else: ?>
			<div class="grid grid-4">
				<?php foreach ($barang as $b): ?>
					<div class="card" data-barang-id="<?= $b->id ?>">
						<div class="card-image">
							<div class="card-image-placeholder">📦</div>
						</div>
						<div class="card-body">
							<div class="card-category">
								<i class="fas fa-tag"></i> <?= htmlspecialchars($b->nama_kategori) ?>
							</div>
							<h3 class="card-title">
								<a href="<?= base_url('lelang/detail/' . $b->id) ?>" style="color: var(--text-dark); text-decoration: none;">
									<?= htmlspecialchars($b->judul) ?>
								</a>
							</h3>
							<div class="card-price">
								<i class="fas fa-tag"></i> <?= rupiah($b->harga_saat_ini) ?>
							</div>
							<div class="card-countdown-display" data-end-time="<?= $b->waktu_selesai ?>" style="font-size: 13px; color: var(--text-light); margin-bottom: 12px; display: flex; align-items: center; gap: 5px;">
								<i class="fas fa-hourglass-half" style="color: var(--warning-color);"></i>
								<span class="countdown-value">Menghitung...</span>
							</div>
							<?php
								$sisa = strtotime($b->waktu_selesai) - time();
								$class = $sisa < 3600 ? 'card-countdown ending' : 'card-countdown';
							?>
							<div class="<?= $class ?>" data-end-time="<?= $b->waktu_selesai ?>">
								<i class="fas fa-clock"></i> 
								<span class="countdown-text">Menghitung waktu berakhir...</span>
							</div>
						</div>
						<div class="card-footer">
							<a href="<?= base_url('lelang/detail/' . $b->id) ?>" class="btn btn-primary" style="width: 100%; text-align: center; margin-bottom: 0;">
								<i class="fas fa-gavel"></i> Lihat & Tawar
							</a>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<!-- INFO SECTION -->
<?php if (!is_logged_in()): ?>
	<section style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); color: white;">
		<div class="container">
			<h2 class="section-title" style="color: white; margin-bottom: 40px;">
				<i class="fas fa-star"></i> Mengapa Memilih Omera Lelang?
			</h2>
			<div class="grid grid-3">
				<div style="text-align: center;">
					<div style="font-size: 48px; margin-bottom: 15px;">🔒</div>
					<h3 style="margin-bottom: 10px;">Aman & Terpercaya</h3>
					<p>Sistem enkripsi berlapis dan verifikasi pembeli-penjual untuk keamanan maksimal</p>
				</div>
				<div style="text-align: center;">
					<div style="font-size: 48px; margin-bottom: 15px;">⚡</div>
					<h3 style="margin-bottom: 10px;">Proses Cepat</h3>
					<p>Pendaftaran mudah, proses lelang real-time, dan settlement yang cepat</p>
				</div>
				<div style="text-align: center;">
					<div style="font-size: 48px; margin-bottom: 15px;">🎯</div>
					<h3 style="margin-bottom: 10px;">Transparan</h3>
					<p>Harga real-time, sejarah bid lengkap, dan laporan transaksi terperinci</p>
				</div>
			</div>
		</div>
	</section>

	<!-- CTA SECTION -->
	<section style="background: white; text-align: center;">
		<div class="container">
			<h2 class="section-title" style="margin-bottom: 20px;">Siap Memulai?</h2>
			<p class="section-subtitle" style="margin-bottom: 30px;">Bergabunglah dengan ribuan pengguna yang telah mempercayai Omera Lelang</p>
			<div class="hero-buttons">
				<a href="javascript:void(0)" onclick="openRegisterModal()" class="btn btn-primary btn-lg">
					<i class="fas fa-user-plus"></i> Buat Akun Gratis
				</a>
				<a href="javascript:void(0)" onclick="openLoginModal()" class="btn btn-outline" style="background: transparent; color: var(--primary-color); border: 2px solid var(--primary-color);">
					<i class="fas fa-sign-in-alt"></i> Sudah Punya Akun? Masuk
				</a>
			</div>
		</div>
	</section>
<?php endif; ?>
