<?php
session_start();
if (!isset($_SESSION['admin'])) {
	header('Location: login_pengawas.php');
	exit;
}
include 'koneksi.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$q = mysqli_query($conn, "SELECT * FROM input_aspirasi WHERE id_pelaporan=$id");
$data = mysqli_fetch_assoc($q);
$q2 = mysqli_query($conn, "SELECT * FROM tb_aspirasi WHERE id_pelaporan=$id");
$data2 = mysqli_fetch_assoc($q2);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$status = mysqli_real_escape_string($conn, $_POST['status']);
	$feedback = mysqli_real_escape_string($conn, $_POST['feedback']);
	if ($data2) {
		$sql = "UPDATE tb_aspirasi SET status='$status', feedback='$feedback' WHERE id_pelaporan=$id";
	} else {
		$sql = "INSERT INTO tb_aspirasi (id_pelaporan, status, feedback) VALUES ($id, '$status', '$feedback')";
	}
	if (mysqli_query($conn, $sql)) {
		echo '<script>alert("Aspirasi diperbarui."); window.location="pengawas.php";</script>';
	} else {
		echo '<script>alert("Gagal memperbarui."); window.location="edit_aspirasi.php?id='.$id.'";</script>';
	}
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Edit Aspirasi</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<div class="app">
		<div class="topbar">
			<div class="brand">
				<p class="brand-title">Edit Aspirasi</p>
				<p class="brand-subtitle">Perbarui status dan feedback untuk laporan ini</p>
			</div>
			<div class="topbar-actions">
				<a class="btn btn-ghost" href="pengawas.php">Kembali</a>
			</div>
		</div>

		<div class="card" style="max-width:640px;margin:0 auto;">
			<form method="post">
				<label>Status</label>
				<select name="status" required>
					<option value="Menunggu" <?= (isset($data2['status']) && $data2['status']=='Menunggu')?'selected':'' ?>>Menunggu</option>
					<option value="Proses" <?= (isset($data2['status']) && $data2['status']=='Proses')?'selected':'' ?>>Proses</option>
					<option value="Selesai" <?= (isset($data2['status']) && $data2['status']=='Selesai')?'selected':'' ?>>Selesai</option>
				</select>
				<label>Feedback</label>
				<textarea name="feedback" required style="min-height:110px;max-height:240px;"><?= isset($data2['feedback']) ? $data2['feedback'] : '' ?></textarea>
				<button class="btn btn-block" type="submit">Simpan Perubahan</button>
			</form>
		</div>
	</div>
</body>
</html>
