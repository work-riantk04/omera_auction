<footer>
	<div class="container">
		<div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 40px;">
			<div>
				<h4 style="color: white; margin-bottom: 15px; font-size: 18px;">
					<i class="fas fa-gavel"></i> Omera Lelang
				</h4>
				<p>Platform lelang online terpercaya dengan sistem transparan dan aman untuk semua kalangan.</p>
			</div>
			<div>
				<h4 style="color: white; margin-bottom: 15px; font-size: 16px;">Navigasi</h4>
				<ul style="list-style: none; padding: 0;">
					<li style="margin-bottom: 8px;"><a href="<?= base_url('lelang') ?>" style="color: rgba(255,255,255,0.8); text-decoration: none; transition: var(--transition);" onmouseover="this.style.color='#F39C12'" onmouseout="this.style.color='rgba(255,255,255,0.8)'">Lelang Aktif</a></li>
					<?php if (is_logged_in()): ?>
						<li style="margin-bottom: 8px;"><a href="<?= base_url('admin/barang') ?>" style="color: rgba(255,255,255,0.8); text-decoration: none;">Barang Saya</a></li>
						<li style="margin-bottom: 8px;"><a href="<?= base_url('notifikasi') ?>" style="color: rgba(255,255,255,0.8); text-decoration: none;">Notifikasi</a></li>
					<?php else: ?>
						<li style="margin-bottom: 8px;"><a href="javascript:void(0)" onclick="openLoginModal()" style="color: rgba(255,255,255,0.8); text-decoration: none; cursor: pointer;">Masuk</a></li>
						<li style="margin-bottom: 8px;"><a href="javascript:void(0)" onclick="openRegisterModal()" style="color: rgba(255,255,255,0.8); text-decoration: none; cursor: pointer;">Daftar</a></li>
					<?php endif; ?>
				</ul>
			</div>
			<div>
				<h4 style="color: white; margin-bottom: 15px; font-size: 16px;">Informasi</h4>
				<ul style="list-style: none; padding: 0;">
					<li style="margin-bottom: 8px;"><a href="#" style="color: rgba(255,255,255,0.8); text-decoration: none;">Tentang Kami</a></li>
					<li style="margin-bottom: 8px;"><a href="#" style="color: rgba(255,255,255,0.8); text-decoration: none;">Kebijakan Privasi</a></li>
					<li style="margin-bottom: 8px;"><a href="#" style="color: rgba(255,255,255,0.8); text-decoration: none;">Syarat & Ketentuan</a></li>
					<li style="margin-bottom: 8px;"><a href="#" style="color: rgba(255,255,255,0.8); text-decoration: none;">Hubungi Kami</a></li>
				</ul>
			</div>
		</div>
		<div class="footer-bottom">
			<p>&copy; <?= date('Y') ?> Omera Lelang. Semua Hak Dilindungi. Dibuat dengan <i class="fas fa-heart" style="color: #E74C3C;"></i> untuk memberikan pengalaman lelang terbaik.</p>
		</div>
	</div>
</footer>

<?php if (!is_logged_in()): ?>
	<!-- AUTH MODALS -->
	<?php $this->load->view('modals/login_modal'); ?>
	<?php $this->load->view('modals/register_modal'); ?>
	<link rel="stylesheet" href="<?= base_url('public/css/auth.css') ?>">
<?php endif; ?>

<script src="<?= base_url('public/js/script.js') ?>"></script>
</body>
</html>
