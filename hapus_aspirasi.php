<?php
session_start();
if (!isset($_SESSION['admin'])) {
	header('Location: login_pengawas.php');
	exit;
}
include 'koneksi.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id) {
	mysqli_query($conn, "DELETE FROM tb_aspirasi WHERE id_pelaporan=$id");
	mysqli_query($conn, "DELETE FROM input_aspirasi WHERE id_pelaporan=$id");
}
header('Location: pengawas.php');
exit;
