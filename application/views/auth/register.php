<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Daftar Akun - Omera Lelang</title>
	<link rel="stylesheet" href="<?= base_url('public/css/style.css') ?>">
	<link rel="stylesheet" href="<?= base_url('public/css/auth.css') ?>">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="auth-page">
	<div class="auth-container">
		<!-- Left Section: Welcome Message -->
		<div class="auth-left">
			<div class="auth-left-content">
				<div class="auth-logo">
					<div class="auth-logo-icon">🔨</div>
					<h1>Omera Lelang</h1>
				</div>
				<h2>Bergabunglah Sekarang!</h2>
				<p>Buat akun baru dan mulai berjalan di platform lelang online terpercaya kami.</p>
				
				<div class="auth-features">
					<div class="auth-feature-item">
						<div class="auth-feature-icon">📝</div>
						<div>
							<h4>Pendaftaran Mudah</h4>
							<p>Proses cepat hanya dalam beberapa langkah</p>
						</div>
					</div>
					<div class="auth-feature-item">
						<div class="auth-feature-icon">🛍️</div>
						<div>
							<h4>Mulai Berbelanja</h4>
							<p>Akses ribuan lelang menarik segera</p>
						</div>
					</div>
					<div class="auth-feature-item">
						<div class="auth-feature-icon">💰</div>
						<div>
							<h4>Jual atau Beli</h4>
							<p>Jadilah pembeli atau penjual profesional</p>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Right Section: Register Form -->
		<div class="auth-right">
			<div class="auth-form-wrapper">
				<div class="auth-form-header">
					<h2>Buat Akun Baru</h2>
					<p>Isi data di bawah untuk membuat akun</p>
				</div>

				<?php if (validation_errors()): ?>
					<div class="alert alert-error">
						<i class="fas fa-exclamation-circle"></i>
						<?= validation_errors() ?>
					</div>
				<?php endif; ?>

				<?= form_open('register', ['class' => 'auth-form']) ?>
					<div class="form-row">
						<div class="form-group">
							<label for="nama">
								<i class="fas fa-user"></i> Nama Lengkap
							</label>
							<input 
								type="text" 
								id="nama"
								name="nama" 
								value="<?= set_value('nama') ?>" 
								placeholder="Nama lengkap Anda"
								required
								class="form-control"
							>
						</div>
					</div>

					<div class="form-row">
						<div class="form-group">
							<label for="email">
								<i class="fas fa-envelope"></i> Email
							</label>
							<input 
								type="email" 
								id="email"
								name="email" 
								value="<?= set_value('email') ?>" 
								placeholder="nama@email.com"
								required
								class="form-control"
							>
						</div>
					</div>

					<div class="form-row">
						<div class="form-group">
							<label for="no_hp">
								<i class="fas fa-phone"></i> No. Handphone
							</label>
							<input 
								type="text" 
								id="no_hp"
								name="no_hp" 
								value="<?= set_value('no_hp') ?>" 
								placeholder="08xxxxxxxxxx"
								class="form-control"
							>
						</div>
					</div>

					<div class="form-row">
						<div class="form-group">
							<label for="password">
								<i class="fas fa-lock"></i> Password
							</label>
							<input 
								type="password" 
								id="password"
								name="password" 
								placeholder="Minimal 6 karakter"
								required
								class="form-control"
							>
						</div>
					</div>

					<div class="form-row">
						<div class="form-group">
							<label for="role">
								<i class="fas fa-briefcase"></i> Daftar Sebagai
							</label>
							<select name="role" id="role" required class="form-control">
								<option value="">-- Pilih Peran --</option>
								<option value="pembeli">Pembeli</option>
								<option value="penjual">Penjual</option>
							</select>
						</div>
					</div>

					<div class="form-options">
						<label class="checkbox-label">
							<input type="checkbox" name="agree" value="1" required>
							<span>Saya setuju dengan <a href="#" class="link-footer">Syarat & Ketentuan</a></span>
						</label>
					</div>

					<button type="submit" class="btn btn-primary btn-auth">
						<i class="fas fa-user-plus"></i> Daftar Akun
					</button>
				<?= form_close() ?>

				<div class="auth-divider">
					<span>atau</span>
				</div>

				<div class="auth-social">
					<button class="btn-social" title="Daftar dengan Google">
						<i class="fab fa-google"></i>
					</button>
					<button class="btn-social" title="Daftar dengan Facebook">
						<i class="fab fa-facebook"></i>
					</button>
				</div>

				<div class="auth-footer">
					<p>Sudah punya akun? 
						<a href="<?= base_url('login') ?>" class="link-primary">
							Masuk di sini
						</a>
					</p>
				</div>
			</div>
		</div>
	</div>

	<script src="<?= base_url('public/js/script.js') ?>"></script>
</body>
</html>

