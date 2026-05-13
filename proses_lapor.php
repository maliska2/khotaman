<?php
include 'koneksi.php'; session_start();
if (isset($_POST['j'])) {
    $j = $_POST['j']; $uid = $_SESSION['user']['id'];
    $wkt = format_waktu_lengkap(date('Y-m-d H:i:s'));
    mysqli_query($conn, "UPDATE data_tilawah SET status_selesai=1, waktu_laporan='$wkt' WHERE juz_urut=$j AND user_id=$uid");
}
header("Location: index.php");
