<?php
session_start();
if (!isset($_SESSION['admin'])) {
	header('Location: login_pengawas.php');
	exit;
}
include 'koneksi.php';
// Tambah kategori
$msg_kat = '';
if (isset($_POST['tambah_kategori'])) {
	$nama_kat = trim(mysqli_real_escape_string($conn, $_POST['nama_kategori']));
	if ($nama_kat !== '') {
		mysqli_query($conn, "INSERT INTO tb_kategori (ket_kategori) VALUES ('$nama_kat')");
		$msg_kat = 'Kategori berhasil ditambah!';
	}
}
// Hapus kategori
if (isset($_GET['hapus_kat'])) {
	$id_kat = (int)$_GET['hapus_kat'];
	mysqli_query($conn, "DELETE FROM tb_kategori WHERE id_kategori=$id_kat");
	header('Location: pengawas.php');
	exit;
}
// Ambil kategori untuk filter dan daftar
$kategori = [];
$qkat = mysqli_query($conn, "SELECT * FROM tb_kategori ORDER BY id_kategori DESC");
while ($row = mysqli_fetch_assoc($qkat)) {
	$kategori[] = $row;
}
// Ambil filter
$where = [];
if (!empty($_GET['nis'])) {
	$nis = mysqli_real_escape_string($conn, $_GET['nis']);
	$where[] = "ia.nis='$nis'";
}
if (!empty($_GET['id_kategori'])) {
	$id_kategori = (int)$_GET['id_kategori'];
	$where[] = "ia.id_kategori=$id_kategori";
}
if (!empty($_GET['status'])) {
	$status = mysqli_real_escape_string($conn, $_GET['status']);
	$where[] = "ta.status='$status'";
}
if (!empty($_GET['bulan'])) {
	$bulan = (int)$_GET['bulan'];
	$where[] = "MONTH(ia.tanggal_input)=$bulan";
}
if (!empty($_GET['tahun'])) {
	$tahun = (int)$_GET['tahun'];
	$where[] = "YEAR(ia.tanggal_input)=$tahun";
}
$sql = "SELECT ia.*, tk.ket_kategori, ta.status, ta.feedback FROM input_aspirasi ia
LEFT JOIN tb_kategori tk ON ia.id_kategori = tk.id_kategori
LEFT JOIN tb_aspirasi ta ON ia.id_pelaporan = ta.id_pelaporan";
if ($where) {
	$sql .= " WHERE " . implode(' AND ', $where);
}
$sql .= " ORDER BY ia.tanggal_input DESC";
$query = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Panel Pengawas/Admin</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<div class="panel">
		<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;gap:16px;flex-wrap:wrap;">
			<div>
				<h1 style="margin-bottom:2px;font-size:clamp(1.5rem,4vw,2rem);">Panel Pengawas/Admin</h1>
				<div style="color:#b6e2c6;font-size:0.95rem;margin-top:0;">Kelola kategori, status, dan feedback aspirasi</div>
			</div>
			<a class="btn btn-danger" href="logout.php">Logout</a>
		</div>
		<div class="admin-flex-row">
			<div class="admin-card-kategori">
				<h3>Tambah Kategori</h3>
				<?php if($msg_kat): ?><div class="msg"> <?= $msg_kat ?> </div><?php endif; ?>
				<form method="post">
					<input type="text" id="nama_kategori" name="nama_kategori" placeholder="Contoh: Fasilitas" required>
					<button type="submit" name="tambah_kategori">Tambah</button>
				</form>
				<div style="margin-bottom:8px;font-weight:600;font-size:0.95rem;">Daftar Kategori</div>
				<ul>
					<?php foreach($kategori as $k): ?>
						<li>
							<span><?= htmlspecialchars($k['ket_kategori']) ?></span>
							<a class="btn btn-danger" style="padding:4px 10px;font-size:0.85rem;" href="?hapus_kat=<?= $k['id_kategori'] ?>" onclick="return confirm('Hapus kategori ini?')">Hapus</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
			<div class="admin-main-panel card">
				<div class="table-toolbar">
					<h2 style="margin:0 0 8px 0;font-size:1.1rem;color:#4be37a;">Daftar Aspirasi</h2>
					<div style="color:#b6e2c6;margin-bottom:12px;font-size:0.9rem;">Gunakan filter untuk mempersempit data.</div>
					<form method="get" class="filter-form">
						<div style="display:flex;gap:12px;flex-wrap:wrap;">
							<div style="flex:1;min-width:140px;">
								<label for="nis">NIS</label>
								<input type="text" name="nis" id="nis" value="<?= isset($_GET['nis']) ? htmlspecialchars($_GET['nis']) : '' ?>" placeholder="Cari NIS">
							</div>
							<div style="flex:1;min-width:140px;">
								<label for="id_kategori">Kategori</label>
								<select name="id_kategori" id="id_kategori">
									<option value="">Semua</option>
									<?php foreach($kategori as $k): ?>
										<option value="<?= $k['id_kategori'] ?>" <?= (isset($_GET['id_kategori']) && $_GET['id_kategori']==$k['id_kategori'])?'selected':'' ?>><?= $k['ket_kategori'] ?></option>
									<?php endforeach; ?>
								</select>
							</div>
							<div style="flex:1;min-width:140px;">
								<label for="status">Status</label>
								<select name="status" id="status">
									<option value="">Semua</option>
									<option value="Menunggu" <?= (isset($_GET['status']) && $_GET['status']=='Menunggu')?'selected':'' ?>>Menunggu</option>
									<option value="Proses" <?= (isset($_GET['status']) && $_GET['status']=='Proses')?'selected':'' ?>>Proses</option>
									<option value="Selesai" <?= (isset($_GET['status']) && $_GET['status']=='Selesai')?'selected':'' ?>>Selesai</option>
								</select>
							</div>
							<div style="flex:1;min-width:140px;">
								<label for="bulan">Bulan</label>
								<select name="bulan" id="bulan">
									<option value="">Semua</option>
									<?php for($b=1;$b<=12;$b++): ?>
										<option value="<?= $b ?>" <?= (isset($_GET['bulan']) && $_GET['bulan']==$b)?'selected':'' ?>><?= $b ?></option>
									<?php endfor; ?>
								</select>
							</div>
							<div style="flex:1;min-width:140px;">
								<label for="tahun">Tahun</label>
								<input type="number" name="tahun" id="tahun" value="<?= isset($_GET['tahun']) ? htmlspecialchars($_GET['tahun']) : '' ?>" placeholder="Tahun">
							</div>
							<div style="display:flex;gap:8px;align-items:flex-end;flex-wrap:wrap;">
								<button type="submit">Terapkan</button>
								<a class="btn btn-ghost" href="pengawas.php">Reset</a>
							</div>
						</div>
					</form>
				</div>
				<div class="table-wrap">
					<table>
						<thead>
							<tr>
								<th>NIS</th>
								<th>Kelas</th>
								<th>Kategori</th>
								<th>Lokasi</th>
								<th>Keterangan</th>
								<th>Status</th>
								<th>Feedback</th>
								<th>Tanggal</th>
								<th>Aksi</th>
							</tr>
						</thead>
						<tbody>
						<?php while($row = mysqli_fetch_assoc($query)): ?>
							<tr>
								<td><?= htmlspecialchars($row['nis']) ?></td>
								<td><?= htmlspecialchars($row['kelas']) ?></td>
								<td><?= htmlspecialchars($row['ket_kategori']) ?></td>
								<td><?= htmlspecialchars($row['lokasi']) ?></td>
								<td><?= htmlspecialchars($row['ket']) ?></td>
								<td>
									<?php $st = isset($row['status']) ? strtolower($row['status']) : 'menunggu'; ?>
									<?php $badge = ($st === 'selesai') ? 'status selesai' : (($st === 'proses') ? 'status proses' : 'status menunggu'); ?>
									<span class="<?= $badge ?>" style="padding:4px 10px;font-size:0.96em;"><?= isset($row['status']) ? strtoupper($row['status']) : 'MENUNGGU' ?></span>
								</td>
								<td><?= isset($row['feedback']) ? $row['feedback'] : '-' ?></td>
								<td><?= htmlspecialchars($row['tanggal_input']) ?></td>
								<td>
									<a class="btn btn-ghost" style="padding:5px 8px;margin-right:3px;font-size:0.95em;" href="edit_aspirasi.php?id=<?= $row['id_pelaporan'] ?>">Edit</a>
									<a class="btn btn-danger" style="padding:5px 8px;font-size:0.95em;" href="hapus_aspirasi.php?id=<?= $row['id_pelaporan'] ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
								</td>
							</tr>
						<?php endwhile; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</body>
</html>
