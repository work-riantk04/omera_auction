<section style="padding: 30px 0;">
	<div class="container">
		<div class="admin-shell">
			<aside class="admin-sidebar">
				<div class="admin-sidebar-title">Menu Admin</div>
				<nav class="admin-nav">
					<a href="<?= base_url('admin') ?>"><i class="fas fa-chart-pie"></i> Dashboard</a>
					<a href="<?= base_url('admin/barang') ?>" class="active"><i class="fas fa-box"></i> Barang Saya</a>
					<a href="<?= base_url('admin/barang/tambah') ?>"><i class="fas fa-plus-circle"></i> Tambah Barang</a>
					<a href="<?= base_url('notifikasi') ?>"><i class="fas fa-bell"></i> Notifikasi</a>
				</nav>
			</aside>

			<div class="admin-content">
				<div class="admin-panel">
					<div class="admin-header">
						<div>
							<h2><i class="fas fa-box-open"></i> Kelola Barang Lelang</h2>
							<p>Daftar semua barang yang Anda kelola dan statusnya.</p>
						</div>
						<a class="btn btn-primary" href="<?= base_url('admin/barang/tambah') ?>"><i class="fas fa-plus"></i> Tambah Barang</a>
					</div>

					<div style="overflow-x:auto;">
						<table>
							<thead>
								<tr>
									<th>Judul</th>
									<th>Status</th>
									<th>Harga Saat Ini</th>
									<th>Selesai</th>
									<th>Aksi</th>
								</tr>
							</thead>
							<tbody>
								<?php if (empty($barang)): ?>
									<tr><td colspan="5">Belum ada barang lelang.</td></tr>
								<?php else: ?>
									<?php foreach ($barang as $b): ?>
										<tr>
											<td><?= htmlspecialchars($b->judul) ?></td>
											<td><?= htmlspecialchars($b->status) ?></td>
											<td><?= rupiah($b->harga_saat_ini) ?></td>
											<td><?= date('d M Y H:i', strtotime($b->waktu_selesai)) ?></td>
											<td>
												<a href="<?= base_url('admin/barang/edit/' . $b->id) ?>" class="btn btn-sm btn-secondary" style="padding: 7px 12px; margin-right:6px;">Edit</a>
												<a href="<?= base_url('admin/barang/hapus/' . $b->id) ?>" class="btn btn-sm btn-outline" style="padding: 7px 12px; color: var(--error-color); border-color: var(--error-color);" onclick="return confirm('Hapus barang ini?')">Hapus</a>
											</td>
										</tr>
									<?php endforeach; ?>
								<?php endif; ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
