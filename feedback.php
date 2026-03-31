<?php
include 'koneksi.php';
$query = mysqli_query($conn, "SELECT ia.*, tk.ket_kategori, ta.status, ta.feedback FROM input_aspirasi ia
LEFT JOIN tb_kategori tk ON ia.id_kategori = tk.id_kategori
LEFT JOIN tb_aspirasi ta ON ia.id_pelaporan = ta.id_pelaporan
ORDER BY ia.tanggal_input DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Feedback Aspirasi</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<div class="app">
		<div class="topbar">
			<div class="brand">
				<p class="brand-title">Status & Feedback</p>
				<p class="brand-subtitle">Daftar aspirasi terbaru dan status penanganannya</p>
			</div>
			<div class="topbar-actions">
				<a class="btn btn-ghost" href="index.php">Beranda</a>
			</div>
		</div>

		<div class="card table-card">
			<div class="table-toolbar">
				<h2 class="section-title" style="margin:0;">Daftar Aspirasi</h2>
				<p class="section-subtitle" style="margin:6px 0 0 0;">Gunakan halaman histori jika ingin memfilter berdasarkan NIS.</p>
			</div>
			<div class="table-wrap">
				<table class="modern">
					<tr>
						<th>NIS</th>
						<th>Kategori</th>
						<th>Lokasi</th>
						<th>Keterangan</th>
						<th>Status</th>
						<th>Feedback</th>
						<th>Tanggal</th>
					</tr>
					<?php while($row = mysqli_fetch_assoc($query)): ?>
					<tr>
						<td><?= htmlspecialchars($row['nis']) ?></td>
						<td><?= htmlspecialchars($row['ket_kategori']) ?></td>
						<td><?= htmlspecialchars($row['lokasi']) ?></td>
						<td><?= htmlspecialchars($row['ket']) ?></td>
						<td>
							<?php $st = isset($row['status']) ? strtolower($row['status']) : 'menunggu'; ?>
							<?php $badge = ($st === 'selesai') ? 'badge-done' : (($st === 'proses') ? 'badge-progress' : 'badge-wait'); ?>
							<span class="badge <?= $badge ?>"><?= isset($row['status']) ? strtoupper($row['status']) : 'MENUNGGU' ?></span>
						</td>
						<td><?= isset($row['feedback']) ? $row['feedback'] : '-' ?></td>
						<td><?= htmlspecialchars($row['tanggal_input']) ?></td>
					</tr>
					<?php endwhile; ?>
				</table>
			</div>
		</div>
	</div>
</body>
</html>
