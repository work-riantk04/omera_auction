<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?= isset($title) ? $title . ' - ' : '' ?>Omera Lelang</title>
	<link rel="stylesheet" href="<?= base_url('public/css/style.css') ?>">
	<!-- Icons -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<header class="site-header">
	<div class="container">
		<div class="header-top">
			<a href="<?= base_url('lelang') ?>" class="logo" aria-label="Beranda Omera Lelang">
				<div class="logo-icon">🔨</div>
				<div class="logo-text">
					<span class="headline">Omera Lelang</span>
					<small>Live bidding terpercaya</small>
				</div>
			</a>

			<button class="nav-toggle" type="button" aria-label="Buka menu navigasi" aria-expanded="false">
				<span></span>
				<span></span>
				<span></span>
			</button>

			<nav class="main-nav" id="mainNav">
				<a href="<?= base_url('lelang') ?>"><i class="fas fa-gavel"></i> Lelang</a>
				<?php if (is_logged_in()): ?>
					<?php if (is_admin() || current_user_role() === 'penjual'): ?>
						<a href="<?= base_url('admin') ?>"><i class="fas fa-chart-pie"></i> Dashboard</a>
					<?php endif; ?>
					<a href="<?= base_url('notifikasi') ?>"><i class="fas fa-bell"></i> Notifikasi</a>
					<a href="<?= base_url('admin/barang') ?>"><i class="fas fa-box"></i> Barang Saya</a>
					<div class="user-info">
						<span class="user-name"><?= htmlspecialchars($this->session->userdata('nama')) ?></span>
						<a href="<?= base_url('logout') ?>" class="logout-link"><i class="fas fa-sign-out-alt"></i> Keluar</a>
					</div>
				<?php else: ?>
					<a href="javascript:void(0)" onclick="openLoginModal()"><i class="fas fa-sign-in-alt"></i> Masuk</a>
					<a href="javascript:void(0)" onclick="openRegisterModal()" class="btn btn-secondary btn-sm"><i class="fas fa-user-plus"></i> Daftar</a>
				<?php endif; ?>
			</nav>
		</div>
	</div>
</header>

<div class="container">
	<?php if ($this->session->flashdata('success')): ?>
		<div class="alert alert-success" style="margin-top: 20px;">
			<i class="fas fa-check-circle"></i>
			<?= htmlspecialchars($this->session->flashdata('success')) ?>
		</div>
	<?php endif; ?>
	<?php if ($this->session->flashdata('error')): ?>
		<div class="alert alert-error" style="margin-top: 20px;">
			<i class="fas fa-exclamation-circle"></i>
			<?= htmlspecialchars($this->session->flashdata('error')) ?>
		</div>
	<?php endif; ?>

