<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$nis = mysqli_real_escape_string($conn, $_POST['nis']);
	$kelas = mysqli_real_escape_string($conn, $_POST['kelas']);
	$lokasi = mysqli_real_escape_string($conn, $_POST['lokasi']);
	$id_kategori = (int)$_POST['id_kategori'];
	$ket = mysqli_real_escape_string($conn, $_POST['ket']);

	$sql = "INSERT INTO input_aspirasi (nis, kelas, id_kategori, lokasi, ket) VALUES ('$nis', '$kelas', $id_kategori, '$lokasi', '$ket')";
	if (mysqli_query($conn, $sql)) {
		echo '<script>alert("Aspirasi berhasil dikirim!"); window.location="index.php";</script>';
	} else {
		echo '<script>alert("Gagal mengirim aspirasi."); window.location="kirim_aspirasi.php";</script>';
	}
} else {
	header('Location: kirim_aspirasi.php');
	exit;
}
?>
