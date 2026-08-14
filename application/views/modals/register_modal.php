<!-- REGISTER MODAL -->
<div id="registerModal" class="modal">
	<div class="modal-overlay"></div>
	<div class="modal-content modal-auth">
		<button class="modal-close" onclick="closeRegisterModal()">
			<i class="fas fa-times"></i>
		</button>

		<div class="modal-auth-container">
			<!-- Left Section -->
			<div class="modal-auth-left">
				<div class="modal-auth-logo">
					<div class="modal-logo-icon">🔨</div>
					<h3>Omera Lelang</h3>
				</div>
				<h2>Bergabung Sekarang!</h2>
				<p>Buat akun dan mulai berjalan di platform lelang kami</p>
				<div class="modal-features">
					<div class="feature">
						<i class="fas fa-rocket"></i>
						<span>Proses Cepat & Mudah</span>
					</div>
					<div class="feature">
						<i class="fas fa-shopping-cart"></i>
						<span>Beli & Jual Barang</span>
					</div>
					<div class="feature">
						<i class="fas fa-star"></i>
						<span>Fitur Premium Gratis</span>
					</div>
				</div>
			</div>

			<!-- Right Section -->
			<div class="modal-auth-right">
				<div class="modal-form-header">
					<h3>Buat Akun Baru</h3>
				</div>

				<?php if (validation_errors()): ?>
					<div class="alert alert-error">
						<i class="fas fa-exclamation-circle"></i>
						<?= validation_errors() ?>
					</div>
				<?php endif; ?>

				<?= form_open('register', ['class' => 'modal-form', 'id' => 'registerForm']) ?>
					<div class="modal-form-group">
						<label><i class="fas fa-user"></i> Nama Lengkap</label>
						<input 
							type="text" 
							name="nama" 
							placeholder="Nama lengkap Anda"
							value="<?= set_value('nama') ?>"
							required
						>
					</div>

					<div class="modal-form-group">
						<label><i class="fas fa-envelope"></i> Email</label>
						<input 
							type="email" 
							name="email" 
							placeholder="nama@email.com"
							value="<?= set_value('email') ?>"
							required
						>
					</div>

					<div class="modal-form-group">
						<label><i class="fas fa-phone"></i> No. HP</label>
						<input 
							type="text" 
							name="no_hp" 
							placeholder="08xxxxxxxxxx"
							value="<?= set_value('no_hp') ?>"
						>
					</div>

					<div class="modal-form-group">
						<label><i class="fas fa-lock"></i> Password</label>
						<input 
							type="password" 
							name="password" 
							placeholder="Minimal 6 karakter"
							required
						>
					</div>

					<div class="modal-form-group">
						<label><i class="fas fa-briefcase"></i> Daftar Sebagai</label>
						<select name="role" required>
							<option value="">-- Pilih Peran --</option>
							<option value="pembeli">Pembeli</option>
							<option value="penjual">Penjual</option>
						</select>
					</div>

					<button type="submit" class="modal-btn-primary">
						<i class="fas fa-user-plus"></i> Daftar Akun
					</button>
				<?= form_close() ?>

				<div class="modal-divider">
					<span>atau</span>
				</div>

				<div class="modal-footer-text">
					<p>Sudah punya akun? 
						<a href="javascript:void(0)" onclick="switchToLogin()" class="modal-link">Masuk di sini</a>
					</p>
				</div>
			</div>
		</div>
	</div>
</div>
