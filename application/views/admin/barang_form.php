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
				<div class="admin-panel form-panel">
					<div class="admin-header">
						<div>
							<h2><i class="fas fa-gavel"></i> <?= isset($barang) ? 'Edit Barang Lelang' : 'Tambah Barang Lelang' ?></h2>
							<p><?= isset($barang) ? 'Perbarui detail barang sebelum dipublikasikan kembali.' : 'Lengkapi detail barang agar calon pembeli mudah melihat dan menawar.' ?></p>
						</div>
						<a href="<?= base_url('admin/barang') ?>" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
					</div>

					<?php if (validation_errors()): ?>
						<div class="alert alert-error">
							<i class="fas fa-exclamation-circle"></i>
							<?= validation_errors('<div>', '</div>') ?>
						</div>
					<?php endif; ?>

					<?= form_open_multipart(current_url(), ['class' => 'auction-form']) ?>
						<div class="luxury-layout">
							<div class="form-main">
								<div class="form-section">
									<h3><i class="fas fa-box-open"></i> Informasi Produk</h3>

									<div class="form-group">
										<label for="judul">Judul Barang</label>
										<input type="text" id="judul" name="judul" value="<?= isset($barang) ? htmlspecialchars($barang->judul) : set_value('judul') ?>" placeholder="Contoh: Sepeda Gunung Merk X" required>
									</div>

									<div class="form-group">
										<label for="id_kategori">Kategori</label>
										<select id="id_kategori" name="id_kategori" required>
											<?php foreach ($kategori as $k): ?>
												<option value="<?= $k->id ?>" <?= (isset($barang) && $barang->id_kategori == $k->id) ? 'selected' : '' ?>>
													<?= htmlspecialchars($k->nama_kategori) ?>
												</option>
											<?php endforeach; ?>
										</select>
									</div>

									<div class="form-group">
										<label for="deskripsi">Deskripsi Barang</label>
										<textarea id="deskripsi" name="deskripsi" rows="6" placeholder="Jelaskan kondisi, keunggulan, dan detail barang..."><?= isset($barang) ? htmlspecialchars($barang->deskripsi) : set_value('deskripsi') ?></textarea>
									</div>

									<?php if (!isset($barang)): ?>
										<div class="form-group">
											<label for="foto_utama">Foto Utama</label>
											<input type="file" id="foto_utama" name="foto_utama" accept="image/*">
										</div>
									<?php endif; ?>
								</div>

								<div class="form-section">
									<h3><i class="fas fa-clock"></i> Detail Lelang</h3>

									<div class="form-grid-2">
										<div class="form-group">
											<label for="harga_awal">Harga Awal</label>
											<input type="number" id="harga_awal" name="harga_awal" value="<?= isset($barang) ? $barang->harga_awal : set_value('harga_awal') ?>" min="1" required>
										</div>

										<div class="form-group">
											<label for="kelipatan_bid">Kelipatan Bid</label>
											<input type="number" id="kelipatan_bid" name="kelipatan_bid" value="<?= isset($barang) ? $barang->kelipatan_bid : (set_value('kelipatan_bid') ?: 10000) ?>" min="1" required>
										</div>
									</div>

									<div class="form-grid-2">
										<div class="form-group">
											<label for="waktu_mulai">Waktu Mulai</label>
											<input type="datetime-local" id="waktu_mulai" name="waktu_mulai" value="<?= isset($barang) ? date('Y-m-d\TH:i', strtotime($barang->waktu_mulai)) : set_value('waktu_mulai') ?>" required>
										</div>

										<div class="form-group">
											<label for="waktu_selesai">Waktu Selesai</label>
											<input type="datetime-local" id="waktu_selesai" name="waktu_selesai" value="<?= isset($barang) ? date('Y-m-d\TH:i', strtotime($barang->waktu_selesai)) : set_value('waktu_selesai') ?>" required>
										</div>
									</div>

									<div class="info-box">
										<i class="fas fa-info-circle"></i>
										<span>Pastikan waktu mulai dan selesai sudah benar agar lelang dapat dimulai dan ditutup otomatis sesuai jadwal.</span>
									</div>
								</div>
							</div>

							<aside class="luxury-preview">
								<div class="preview-card">
									<div class="preview-topbar">
										<span class="status-badge status-draft" id="previewStatusBadge">Draft</span>
										<span class="mini-label">Auction Preview</span>
									</div>

									<div class="preview-image-wrap" id="previewImageWrap">
										<img id="previewImage" alt="Preview foto barang" hidden>
										<div class="preview-placeholder" id="previewPlaceholder"><i class="fas fa-camera"></i></div>
									</div>

									<div class="preview-body">
										<div class="eyebrow">Live listing</div>
										<h4 id="previewTitle">Judul Barang</h4>
										<div class="preview-meta">
											<span id="previewCategory">Kategori</span>
											<span id="previewStatus">Draft</span>
										</div>
										<div class="estimate-box">
											<small>Estimasi harga</small>
											<strong id="previewEstimate">Rp 0</strong>
										</div>
									</div>
								</div>
							</aside>
						</div>

						<div class="form-actions">
							<a href="<?= base_url('admin/barang') ?>" class="btn btn-outline btn-light"><i class="fas fa-times"></i> Batal</a>
							<button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> <?= isset($barang) ? 'Simpan Perubahan' : 'Simpan Barang' ?></button>
						</div>
					<?= form_close() ?>
				</div>
			</div>
		</div>
	</div>
</section>
