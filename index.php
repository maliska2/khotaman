<?php
include 'koneksi.php'; session_start();
if (!isset($_SESSION['user'])) header("Location: login.php");
$u = $_SESSION['user'];
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tilawah Online</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; margin: 0; padding: 10px; }
        .container { max-width: 700px; margin: auto; background: white; padding: 15px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .info { display: flex; justify-content: space-between; background: #e8f5e9; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 13px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #1b5e20; color: white; padding: 10px; font-size: 12px; }
        td { padding: 10px; border-bottom: 1px solid #eee; text-align: center; font-size: 13px; }
        .btn-adm { border: none; padding: 8px; color: white; border-radius: 4px; cursor: pointer; font-weight: bold; margin: 2px; width: 100%; font-size: 12px; }
        .btn-lapor { background: #1b5e20; color: white; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer; }
    </style>
</head>
<body>
<div class="container">
    <h3 style="text-align:center; color:#1b5e20;">TILAWAH MA AL-IHSAN</h3>
    <div class="info">
        <span>👤 <b><?= $u['nama_lengkap'] ?></b></span>
        <a href="logout.php" style="color:red; text-decoration:none;">Logout 🚪</a>
    </div>

    <?php if ($u['role'] == 'admin'): ?>
        <div style="border: 1px solid #ddd; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
            <form action="proses_admin.php" method="POST">
                <button name="reset_putar" class="btn-adm" style="background:#2e7d32;" onclick="return confirm('Putar urutan?')">🔄 Putar Urutan (Minggu Baru)</button>
                <button name="bersihkan" class="btn-adm" style="background:#f9a825; color:black;" onclick="return confirm('Hapus centang saja?')">🧹 Bersihkan Laporan (Tetap)</button>
                <button name="hapus_riwayat" class="btn-adm" style="background:#c62828;" onclick="return confirm('Hapus semua arsip?')">🗑️ Kosongkan Riwayat</button>
            </form>
            <a href="riwayat.php" style="display:block; text-align:center; padding:8px; background:#1565c0; color:white; border-radius:4px; text-decoration:none; margin-top:5px; font-size:12px;">📅 Lihat Riwayat</a>
        </div>
    <?php endif; ?>

    <table border="0">
        <thead><tr><th>Juz</th><th style="text-align:left">Nama</th><th>Status</th></tr></thead>
        <tbody>
            <?php
            $q = mysqli_query($conn, "SELECT t.*, u.nama_lengkap FROM data_tilawah t JOIN users u ON t.user_id = u.id ORDER BY t.juz_urut ASC");
            while ($r = mysqli_fetch_assoc($q)): ?>
            <tr>
                <td width="10%"><b><?= str_pad($r['juz_urut'], 2, "0", STR_PAD_LEFT) ?></b></td>
                <td style="text-align:left"><?= $r['nama_lengkap'] ?><br><small style="color:blue; font-size:10px"><?= $r['waktu_laporan'] ?></small></td>
                <td width="20%">
                    <?php if ($r['status_selesai'] == 1): ?> ✅
                    <?php elseif ($r['user_id'] == $u['id']): ?>
                        <form action="proses_lapor.php" method="POST">
                            <input type="hidden" name="j" value="<?= $r['juz_urut'] ?>">
                            <input type="checkbox" required> <button type="submit" class="btn-lapor">Kirim</button>
                        </form>
                    <?php else: ?> <span style="color:#ccc">...</span> <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
