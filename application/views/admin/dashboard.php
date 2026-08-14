<section style="padding: 30px 0;">
	<div class="container">
		<div class="admin-shell">
			<aside class="admin-sidebar">
				<div class="admin-sidebar-title">Menu Admin</div>
				<nav class="admin-nav">
					<a href="<?= base_url('admin') ?>" class="active"><i class="fas fa-chart-pie"></i> Dashboard</a>
					<a href="<?= base_url('admin/barang') ?>"><i class="fas fa-box"></i> Barang Saya</a>
					<a href="<?= base_url('admin/barang/tambah') ?>"><i class="fas fa-plus-circle"></i> Tambah Barang</a>
					<a href="<?= base_url('notifikasi') ?>"><i class="fas fa-bell"></i> Notifikasi</a>
				</nav>
			</aside>

			<div class="admin-content">
				<div class="admin-panel dashboard-panel">
					<div class="admin-header">
						<div>
							<h2><i class="fas fa-chart-line"></i> Dashboard Admin</h2>
							<p>Ringkasan aktivitas dan status lelang saat ini.</p>
						</div>
						<a href="<?= base_url('admin/barang/tambah') ?>" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Barang</a>
					</div>

					<div class="stat-grid">
						<div class="stat-card" style="background: linear-gradient(135deg, #1F4E79, #2E6DA4);">
							<div class="label">Total Barang</div>
							<div class="value"><?= $total_barang ?></div>
							<div class="badge"><i class="fas fa-box"></i></div>
						</div>

						<div class="stat-card" style="background: linear-gradient(135deg, #27AE60, #2ECC71);">
							<div class="label">Berjalan</div>
							<div class="value"><?= $barang_berjalan ?></div>
							<div class="badge"><i class="fas fa-play-circle"></i></div>
						</div>

						<div class="stat-card" style="background: linear-gradient(135deg, #E67E22, #F39C12);">
							<div class="label">Draft</div>
							<div class="value"><?= $barang_draft ?></div>
							<div class="badge"><i class="fas fa-file-alt"></i></div>
						</div>

						<div class="stat-card" style="background: linear-gradient(135deg, #7F8C8D, #95A5A6);">
							<div class="label">Selesai</div>
							<div class="value"><?= $barang_selesai ?></div>
							<div class="badge"><i class="fas fa-check-circle"></i></div>
						</div>
					</div>
				</div>

				<div class="quick-grid">
					<div class="admin-panel dashboard-panel">
						<h3><i class="fas fa-bolt"></i> Akses Cepat</h3>
						<div class="quick-actions">
							<a href="<?= base_url('admin/barang') ?>" class="btn btn-primary" style="width: 100%; text-align: center;">
								<i class="fas fa-box"></i> Kelola Barang Saya
							</a>
							<a href="<?= base_url('admin/barang/tambah') ?>" class="btn btn-secondary" style="width: 100%; text-align: center;">
								<i class="fas fa-plus"></i> Tambah Barang Baru
							</a>
							<a href="<?= base_url('notifikasi') ?>" class="btn btn-outline" style="width: 100%; text-align: center; color: var(--primary-color); border-color: var(--primary-color);">
								<i class="fas fa-bell"></i> Lihat Notifikasi
							</a>
						</div>
					</div>

					<div class="admin-panel dashboard-panel">
						<h3><i class="fas fa-history"></i> Barang Terbaru</h3>
						<?php if (empty($barang_terbaru)): ?>
							<p style="margin-top: 18px; color: var(--text-light);">Belum ada barang yang dibuat.</p>
						<?php else: ?>
							<div class="list-stack" style="margin-top: 18px;">
								<?php foreach ($barang_terbaru as $item): ?>
									<div class="list-item">
										<div>
											<div class="title"><?= htmlspecialchars($item->judul) ?></div>
											<div class="meta">Estimasi: <?= rupiah($item->harga_saat_ini) ?></div>
										</div>
										<span class="status-pill status-<?= htmlspecialchars($item->status) ?>"><?= htmlspecialchars($item->status) ?></span>
									</div>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
