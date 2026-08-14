<!-- LOGIN MODAL -->
<div id="loginModal" class="modal">
	<div class="modal-overlay"></div>
	<div class="modal-content modal-auth">
		<button class="modal-close" onclick="closeLoginModal()">
			<i class="fas fa-times"></i>
		</button>

		<div class="modal-auth-container">
			<!-- Left Section -->
			<div class="modal-auth-left">
				<div class="modal-auth-logo">
					<div class="modal-logo-icon">🔨</div>
					<h3>Omera Lelang</h3>
				</div>
				<h2>Selamat Datang!</h2>
				<p>Masuk untuk mengakses semua fitur lelang</p>
				<div class="modal-features">
					<div class="feature">
						<i class="fas fa-lock"></i>
						<span>Aman & Terpercaya</span>
					</div>
					<div class="feature">
						<i class="fas fa-gavel"></i>
						<span>Akses Semua Lelang</span>
					</div>
					<div class="feature">
						<i class="fas fa-bell"></i>
						<span>Notifikasi Real-time</span>
					</div>
				</div>
			</div>

			<!-- Right Section -->
			<div class="modal-auth-right">
				<div class="modal-form-header">
					<h3>Masuk ke Akun</h3>
				</div>

				<?php if (validation_errors()): ?>
					<div class="alert alert-error">
						<i class="fas fa-exclamation-circle"></i>
						<?= validation_errors() ?>
					</div>
				<?php endif; ?>

				<?= form_open('login', ['class' => 'modal-form', 'id' => 'loginForm']) ?>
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
						<label><i class="fas fa-lock"></i> Password</label>
						<input 
							type="password" 
							name="password" 
							placeholder="••••••••"
							required
						>
					</div>

					<button type="submit" class="modal-btn-primary">
						<i class="fas fa-sign-in-alt"></i> Masuk
					</button>
				<?= form_close() ?>

				<div class="modal-divider">
					<span>atau</span>
				</div>

				<div class="modal-footer-text">
					<p>Belum punya akun? 
						<a href="javascript:void(0)" onclick="switchToRegister()" class="modal-link">Daftar di sini</a>
					</p>
				</div>
			</div>
		</div>
	</div>
</div>
