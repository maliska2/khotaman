<?php
include 'koneksi.php'; session_start();
if (!isset($_SESSION['user'])) header("Location: login.php");
?>
<div style="max-width:600px; margin:auto; font-family:sans-serif;">
    <h3>📜 Riwayat Tilawah</h3>
    <a href="index.php">⬅️ Kembali</a><br><br>
    <table border="1" style="width:100%; border-collapse:collapse; font-size:12px;">
        <tr style="background:#eee;"><th>Tgl Reset</th><th>Nama Guru</th><th>Juz</th><th>Waktu Lapor</th></tr>
        <?php
        $q = mysqli_query($conn, "SELECT * FROM riwayat_tilawah ORDER BY id_riwayat DESC");
        while($r = mysqli_fetch_assoc($q)) echo "<tr><td>{$r['tgl_arsip']}</td><td>{$r['nama_guru']}</td><td>{$r['juz']}</td><td>{$r['waktu_lapor']}</td></tr>";
        ?>
    </table>
</div>
