<section style="padding: 30px 0;">
	<div class="container">
		<div class="admin-shell">
			<aside class="admin-sidebar">
				<div class="admin-sidebar-title">Menu Admin</div>
				<nav class="admin-nav">
					<a href="<?= base_url('admin') ?>"><i class="fas fa-chart-pie"></i> Dashboard</a>
					<a href="<?= base_url('admin/barang') ?>"><i class="fas fa-box"></i> Barang Saya</a>
					<a href="<?= base_url('admin/barang/tambah') ?>"><i class="fas fa-plus-circle"></i> Tambah Barang</a>
					<a href="<?= base_url('notifikasi') ?>" class="active"><i class="fas fa-bell"></i> Notifikasi</a>
				</nav>
			</aside>

			<div class="admin-content">
				<div class="admin-panel">
					<div class="admin-header">
						<div>
							<h2><i class="fas fa-bell"></i> Notifikasi</h2>
							<p>Informasi terbaru dan aktivitas pada akun Anda.</p>
						</div>
					</div>

					<?php if (empty($notifikasi)): ?>
						<div class="empty-state">
							<div class="empty-state-icon"><i class="fas fa-inbox"></i></div>
							<h3>Belum ada notifikasi</h3>
							<p>Aktivitas terbaru akan muncul di sini.</p>
						</div>
					<?php else: ?>
						<div class="notification-list">
							<?php foreach ($notifikasi as $n): ?>
								<div class="notification-item <?= !$n->dibaca ? 'unread' : '' ?>">
									<div>
										<h4><?= htmlspecialchars($n->judul) ?></h4>
										<p><?= htmlspecialchars($n->pesan) ?></p>
										<time><?= date('d M Y H:i', strtotime($n->created_at)) ?></time>
									</div>
									<?php if (!$n->dibaca): ?>
										<a href="<?= base_url('notifikasi/baca/' . $n->id) ?>" class="btn btn-secondary btn-sm mark-read">Tandai dibaca</a>
									<?php endif; ?>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</section>
