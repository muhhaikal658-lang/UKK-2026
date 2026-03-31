<?php
include 'koneksi.php';

// Ambil kategori dari database
$kategori = [];
$q = mysqli_query($conn, "SELECT * FROM tb_kategori");
while ($row = mysqli_fetch_assoc($q)) {
	$kategori[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Kirim Aspirasi</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<div class="app">
		<div class="topbar">
			<div class="brand">
				<p class="brand-title">Suara Siswa</p>
				<p class="brand-subtitle">Sampaikan aspirasimu untuk sekolah yang lebih baik</p>
			</div>
			<div class="topbar-actions">
				<a class="btn btn-ghost" href="index.php">Beranda</a>
				<a class="btn btn-ghost" href="feedback.php">Cek Status</a>
			</div>
		</div>

		<div class="card" style="max-width:760px;margin:0 auto;">
			<div class="tabs">
				<a class="active" href="kirim_aspirasi.php">Kirim Aspirasi</a>
				<a href="feedback.php">Cek Status</a>
			</div>

			<h2 class="section-title">Kirim Aspirasi</h2>
			<p class="section-subtitle">Lengkapi data berikut dengan benar.</p>

			<form action="proses_aspirasi.php" method="post">
				<div class="form-row">
					<div>
						<label for="nis">NISN / NIS</label>
						<input type="text" name="nis" id="nis" required placeholder="Masukkan nomor identitas siswa">
					</div>
					<div>
						<label for="kelas">Kelas</label>
						<input type="text" name="kelas" id="kelas" required placeholder="Contoh: XII-RPL 1">
					</div>
				</div>
				<label for="id_kategori">Kategori Masalah</label>
				<select name="id_kategori" id="id_kategori" required>
					<option value="">-- Pilih Kategori --</option>
					<?php foreach($kategori as $k): ?>
						<option value="<?= $k['id_kategori'] ?>"><?= $k['ket_kategori'] ?></option>
					<?php endforeach; ?>
				</select>
				<label for="lokasi">Lokasi</label>
				<input type="text" name="lokasi" id="lokasi" required placeholder="Contoh: SMKN 5 Telkom Banda Aceh">
				<label for="ket">Isi Aspirasi</label>
				<textarea name="ket" id="ket" required placeholder="Ceritakan detail aspirasi atau keluhanmu..."></textarea>
				<button class="btn btn-block" type="submit">Kirim Aspirasi</button>
			</form>
		</div>
	</div>
</body>
</html>
