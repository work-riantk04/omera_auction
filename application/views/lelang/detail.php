<section style="padding: 40px 0;">
	<div class="container">
		<!-- BREADCRUMB -->
		<div style="display: flex; align-items: center; gap: 8px; margin-bottom: 30px; font-size: 14px; color: var(--text-light);">
			<a href="<?= base_url('lelang') ?>" style="color: var(--primary-color); text-decoration: none;"><i class="fas fa-home"></i> Lelang</a>
			<i class="fas fa-chevron-right" style="opacity: 0.5;"></i>
			<span><?= htmlspecialchars($barang->nama_kategori) ?></span>
		</div>

		<div style="margin-bottom: 20px;">
			<h1 style="font-size: 36px; font-weight: 700; color: var(--text-dark); margin-bottom: 8px;">
				<?= htmlspecialchars($barang->judul) ?>
			</h1>
		</div>

		<div class="detail-grid">
			<!-- LEFT: PRODUCT IMAGE & INFO -->
			<div class="detail-left">
				<div class="detail-image-container">
					<div class="detail-image" style="background: linear-gradient(135deg, var(--primary-light), var(--accent-color));">
						<div style="font-size: 120px;">📦</div>
					</div>
					<div class="detail-image-badge" id="status_lelang_badge"><?= htmlspecialchars($barang->status) ?></div>
				</div>

				<!-- QUICK INFO GRID -->
				<div class="detail-quick-grid">
					<div class="detail-info-card">
						<div class="detail-info-label"><i class="fas fa-tag"></i> Kategori</div>
						<div class="detail-info-value"><?= htmlspecialchars($barang->nama_kategori) ?></div>
					</div>
					<div class="detail-info-card">
						<div class="detail-info-label"><i class="fas fa-clock"></i> Sisa Waktu</div>
						<div class="detail-info-value" id="sisa_waktu">Menghitung...</div>
					</div>
					<div class="detail-info-card">
						<div class="detail-info-label"><i class="fas fa-layer-group"></i> Total Bid</div>
						<div class="detail-info-value"><?= count($bids) ?></div>
					</div>
					<div class="detail-info-card">
						<div class="detail-info-label"><i class="fas fa-user-circle"></i> Penjual</div>
						<div class="detail-info-value"><?= htmlspecialchars(substr($barang->nama_penjual, 0, 15)) ?></div>
					</div>
				</div>

				<!-- DESCRIPTION -->
				<div class="detail-panel">
					<h3 style="margin-bottom: 15px; font-size: 18px; color: var(--text-dark);">
						<i class="fas fa-align-left"></i> Deskripsi Produk
					</h3>
					<div style="color: var(--text-light); line-height: 1.8; font-size: 14px;">
						<?= nl2br(htmlspecialchars($barang->deskripsi)) ?>
					</div>
				</div>
			</div>

			<!-- RIGHT: BIDDING & PRICE -->
			<div class="detail-right">
				<!-- PRICE SECTION -->
				<div class="detail-panel" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); color: white; border: none;">
					<div style="font-size: 13px; opacity: 0.85; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 8px;">
						<i class="fas fa-chart-line"></i> Harga Tertinggi Saat Ini
					</div>
					<div style="font-size: 48px; font-weight: 700; margin-bottom: 20px;" id="harga_saat_ini">
						<?= rupiah($barang->harga_saat_ini) ?>
					</div>

					<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; padding-top: 16px; border-top: 1px solid rgba(255,255,255,0.15); margin-bottom: 18px;">
						<div>
							<div style="font-size: 11px; opacity: 0.75;">Kelipatan Bid</div>
							<div style="font-size: 16px; font-weight: 700; margin-top: 4px;"><?= rupiah($barang->kelipatan_bid) ?></div>
						</div>
						<div>
							<div style="font-size: 11px; opacity: 0.75;">Bid Minimum</div>
							<div style="font-size: 16px; font-weight: 700; margin-top: 4px;"><?= rupiah($barang->harga_saat_ini + $barang->kelipatan_bid) ?></div>
						</div>
					</div>
				</div>

				<!-- BID FORM -->
				<?php if ($barang->status === 'berjalan'): ?>
					<?php if (is_logged_in()): ?>
						<div class="detail-panel" style="border: 2px solid var(--accent-color); background: linear-gradient(135deg, rgba(243, 156, 18, 0.04), rgba(243, 156, 18, 0.02));">
							<h3 style="margin-bottom: 18px; font-size: 18px; color: var(--text-dark);">
								<i class="fas fa-gavel" style="color: var(--accent-color);"></i> Pasang Penawaran Anda
							</h3>

							<form id="form-bid">
								<div class="form-group">
									<label style="font-size: 13px; color: var(--text-light);">
										<i class="fas fa-info-circle" style="color: var(--info-color);"></i> Nominal Bid Anda
									</label>
									<input 
										type="number" 
										step="1" 
										name="nominal_bid" 
										id="nominal_bid" 
										placeholder="<?= rupiah($barang->harga_saat_ini + $barang->kelipatan_bid) ?>"
										min="<?= $barang->harga_saat_ini + $barang->kelipatan_bid ?>"
										required
										style="font-size: 16px; padding: 14px 16px; font-weight: 600;"
									>
								</div>
								<button type="submit" class="btn btn-primary" style="font-size: 16px; padding: 14px 20px; font-weight: 700; width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px;">
									<i class="fas fa-check-circle"></i> Pasang Bid Sekarang
								</button>
								<p id="bid_message" style="margin-top: 14px; text-align: center; font-weight: 600; min-height: 20px;"></p>
							</form>
						</div>
					<?php else: ?>
						<div class="alert alert-info">
							<i class="fas fa-lock"></i>
							<strong>Silakan login untuk memasang bid</strong>
							<div style="margin-top: 10px; display: flex; gap: 10px;">
								<button class="btn btn-primary btn-sm" onclick="openLoginModal()" style="width: 100%; font-weight: 700;">
									<i class="fas fa-sign-in-alt"></i> Masuk
								</button>
								<button class="btn btn-secondary btn-sm" onclick="openRegisterModal()" style="width: 100%; font-weight: 700;">
									<i class="fas fa-user-plus"></i> Daftar
								</button>
							</div>
						</div>
					<?php endif; ?>
				<?php else: ?>
					<div class="alert alert-warning">
						<i class="fas fa-hourglass-end"></i>
						<strong>Lelang Tidak Aktif</strong>
						<p style="margin-top: 6px; margin-bottom: 0;">Lelang ini sudah berakhir dan tidak menerima penawaran baru.</p>
					</div>
				<?php endif; ?>

				<!-- BID HISTORY -->
				<div class="detail-panel">
					<h3 style="margin-bottom: 18px; font-size: 18px; color: var(--text-dark);">
						<i class="fas fa-history" style="color: var(--primary-color);"></i> Riwayat Penawaran
						<span style="font-size: 14px; color: var(--text-light); font-weight: 400; margin-left: 8px;">(<?= count($bids) ?> penawaran)</span>
					</h3>

					<?php if (empty($bids)): ?>
						<div class="empty-state" style="padding: 40px 20px; background: var(--light-bg);">
							<div class="empty-state-icon" style="font-size: 40px; opacity: 0.6;">📭</div>
							<p style="color: var(--text-light);">Belum ada penawaran untuk barang ini.<br><small>Jadilah penawaran pertama!</small></p>
						</div>
					<?php else: ?>
						<div class="bid-history-list">
							<?php foreach ($bids as $i => $b): ?>
								<div class="bid-history-item <?= $i === 0 ? 'highest' : '' ?>">
									<?php if ($i === 0): ?>
										<div class="bid-history-badge"><i class="fas fa-crown"></i> TERTINGGI</div>
									<?php endif; ?>
									<div class="bid-history-content">
										<div class="bid-history-header">
											<div>
												<div class="bid-history-bidder"><?= htmlspecialchars($b->nama_bidder) ?></div>
												<div class="bid-history-time"><?= date('d M Y • H:i', strtotime($b->waktu_bid)) ?></div>
											</div>
											<div class="bid-history-price"><?= rupiah($b->nominal_bid) ?></div>
										</div>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</section>

<script>
var idBarang = <?= (int) $barang->id ?>;
var csrfName = '<?= $this->security->get_csrf_token_name() ?>';
var csrfHash = '<?= $this->security->get_csrf_hash() ?>';

// Polling AJAX tiap 4 detik untuk update harga & sisa waktu
function refreshHarga() {
	fetch('<?= base_url('lelang/detail/' . $barang->id) ?>?ajax=1')
		.then(function (r) { return r.json(); })
		.then(function (data) {
			document.getElementById('harga_saat_ini').textContent = data.harga_format;
			document.getElementById('status_lelang_badge').textContent = data.status;

			var sisa = data.sisa_detik;
			var el = document.getElementById('sisa_waktu');
			if (sisa <= 0) {
				el.textContent = 'Selesai';
				el.style.color = 'var(--error-color)';
			} else {
				var jam = Math.floor(sisa / 3600);
				var menit = Math.floor((sisa % 3600) / 60);
				var detik = sisa % 60;
				el.textContent = jam + 'j ' + menit + 'm ' + detik + 'd';
				if (sisa < 3600) {
					el.style.color = 'var(--error-color)';
				}
			}
		});
}
refreshHarga();
setInterval(refreshHarga, 4000);

var formBid = document.getElementById('form-bid');
if (formBid) {
	formBid.addEventListener('submit', function (e) {
		e.preventDefault();
		var nominal = document.getElementById('nominal_bid').value;
		var body = new FormData();
		body.append('nominal_bid', nominal);
		body.append(csrfName, csrfHash);

		fetch('<?= base_url('lelang/bid/' . $barang->id) ?>', {
			method: 'POST',
			body: body,
			headers: { 'X-Requested-With': 'XMLHttpRequest' },
		})
		.then(function (r) { return r.json(); })
		.then(function (data) {
			var msgEl = document.getElementById('bid_message');
			msgEl.textContent = data.message;
			if (data.success) {
				msgEl.style.color = 'var(--success-color)';
				msgEl.innerHTML = '<i class="fas fa-check-circle"></i> ' + data.message;
				refreshHarga();
				document.getElementById('nominal_bid').value = '';
				setTimeout(function() {
					location.reload();
				}, 1500);
			} else {
				msgEl.style.color = 'var(--error-color)';
				msgEl.innerHTML = '<i class="fas fa-exclamation-circle"></i> ' + data.message;
			}
		});
	});
}
</script>

