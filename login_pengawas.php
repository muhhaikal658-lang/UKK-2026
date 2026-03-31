<?php
session_start();
include 'koneksi.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$username = mysqli_real_escape_string($conn, $_POST['username']);
	$password = md5(mysqli_real_escape_string($conn, $_POST['password']));
	$sql = "SELECT * FROM tb_admin WHERE username='$username' AND password='$password'";
	$result = mysqli_query($conn, $sql);
	if (mysqli_num_rows($result) > 0) {
		$_SESSION['admin'] = $username;
		header('Location: pengawas.php');
		exit;
	} else {
		$error = 'Username atau password salah!';
	}
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Login Admin/Pengawas</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<div class="app">
		<div class="topbar">
			<div class="brand">
				<p class="brand-title">Panel Pengawas</p>
				<p class="brand-subtitle">Masuk untuk mengelola aspirasi dan kategori</p>
			</div>
			<div class="topbar-actions"></div>
			<a href="index.php" class="btn btn-ghost">Kembali ke Beranda</a>
		</div>

		<div class="card" style="max-width:520px;margin:0 auto;">
			<h2 class="section-title">Login</h2>
			<p class="section-subtitle">Masukkan username dan password untuk mengakses panel.</p>
			<?php if($error): ?><div class="notice notice-danger" style="margin-bottom:14px;"> <?= $error ?> </div><?php endif; ?>
			<form method="post" autocomplete="off">
				<label for="username">Username</label>
				<input type="text" name="username" id="username" required placeholder="Masukkan username">
				<label for="password">Password</label>
				<input type="password" name="password" id="password" required placeholder="Masukkan password">
				<button class="btn btn-block" type="submit">Login</button>
			</form>
		</div>
	</div>
</body>
</html>
