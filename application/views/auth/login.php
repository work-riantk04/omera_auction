<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Masuk - Omera Lelang</title>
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
				<h2>Selamat Datang Kembali!</h2>
				<p>Bergabunglah dengan jutaan pengguna yang mempercayai platform lelang online terpercaya kami.</p>
				
				<div class="auth-features">
					<div class="auth-feature-item">
						<div class="auth-feature-icon">🔒</div>
						<div>
							<h4>Aman & Terpercaya</h4>
							<p>Sistem keamanan berlapis untuk melindungi akun Anda</p>
						</div>
					</div>
					<div class="auth-feature-item">
						<div class="auth-feature-icon">⚡</div>
						<div>
							<h4>Cepat & Mudah</h4>
							<p>Proses login yang simpel dan cepat</p>
						</div>
					</div>
					<div class="auth-feature-item">
						<div class="auth-feature-icon">🎯</div>
						<div>
							<h4>Akses Penuh</h4>
							<p>Nikmati semua fitur lelang premium</p>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Right Section: Login Form -->
		<div class="auth-right">
			<div class="auth-form-wrapper">
				<div class="auth-form-header">
					<h2>Masuk ke Akun Anda</h2>
					<p>Gunakan email dan password yang terdaftar</p>
				</div>

				<?php if (validation_errors()): ?>
					<div class="alert alert-error">
						<i class="fas fa-exclamation-circle"></i>
						<?= validation_errors() ?>
					</div>
				<?php endif; ?>

				<?= form_open('login', ['class' => 'auth-form']) ?>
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

					<div class="form-group">
						<label for="password">
							<i class="fas fa-lock"></i> Password
						</label>
						<input 
							type="password" 
							id="password"
							name="password" 
							placeholder="••••••••"
							required
							class="form-control"
						>
					</div>

					<div class="form-options">
						<label class="checkbox-label">
							<input type="checkbox" name="remember" value="1">
							<span>Ingat saya</span>
						</label>
						<a href="#" class="link-forgot">Lupa password?</a>
					</div>

					<button type="submit" class="btn btn-primary btn-auth">
						<i class="fas fa-sign-in-alt"></i> Masuk
					</button>
				<?= form_close() ?>

				<div class="auth-divider">
					<span>atau</span>
				</div>

				<div class="auth-social">
					<button class="btn-social" title="Masuk dengan Google">
						<i class="fab fa-google"></i>
					</button>
					<button class="btn-social" title="Masuk dengan Facebook">
						<i class="fab fa-facebook"></i>
					</button>
				</div>

				<div class="auth-footer">
					<p>Belum punya akun? 
						<a href="<?= base_url('register') ?>" class="link-primary">
							Daftar di sini
						</a>
					</p>
				</div>
			</div>
		</div>
	</div>

	<script src="<?= base_url('public/js/script.js') ?>"></script>
</body>
</html>

