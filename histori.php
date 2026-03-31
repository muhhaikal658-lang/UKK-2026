<?php
include 'koneksi.php';
$rows = [];
$q = mysqli_query($conn, "SELECT ia.*, tk.ket_kategori, ta.status, ta.feedback FROM input_aspirasi ia
        LEFT JOIN tb_kategori tk ON ia.id_kategori = tk.id_kategori
        LEFT JOIN tb_aspirasi ta ON ia.id_pelaporan = ta.id_pelaporan
        ORDER BY ia.tanggal_input DESC");
while ($row = mysqli_fetch_assoc($q)) {
    $rows[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Histori Aspirasi Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="app">
        <div class="topbar">
            <div class="brand">
                <p class="brand-title">Histori Aspirasi</p>
                <p class="brand-subtitle">Cek status dan feedback berdasarkan NIS</p>
            </div>
            <div class="topbar-actions">
                <a class="btn btn-ghost" href="index.php">Beranda</a>
                <a class="btn btn-ghost" href="feedback.php">Status Umum</a>
            </div>
        </div>

        <div class="card table-card">
            <div class="table-toolbar">
                <h2 class="section-title" style="margin:0;">Histori Aspirasi</h2>
                <p class="section-subtitle" style="margin:6px 0 0 0;">Semua aspirasi yang masuk, lengkap dengan status dan feedback.</p>
            </div>
            <div class="table-wrap">
                <?php if($rows): ?>
                <table class="modern">
                    <tr>
                        <th>NIS</th>
                        <th>Kelas</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                        <th>Feedback</th>
                        <th>Tanggal</th>
                    </tr>
                    <?php foreach($rows as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nis']) ?></td>
                        <td><?= htmlspecialchars($row['kelas']) ?></td>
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
                    <?php endforeach; ?>
                </table>
                <?php else: ?>
                    <div style="padding:16px;"></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
