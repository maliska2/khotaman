<?php
include 'koneksi.php'; session_start();
if ($_SESSION['user']['role'] != 'admin') exit();

if (isset($_POST['reset_putar'])) {
    $tgl = date('d-m-Y');
    mysqli_query($conn, "INSERT INTO riwayat_tilawah (tgl_arsip, nama_guru, juz, waktu_lapor) 
                         SELECT '$tgl', u.nama_lengkap, t.juz_urut, t.waktu_laporan 
                         FROM data_tilawah t JOIN users u ON t.user_id = u.id");
    $res = mysqli_query($conn, "SELECT id_plot, juz_urut FROM data_tilawah");
    while ($row = mysqli_fetch_assoc($res)) {
        $new = ($row['juz_urut'] == 30) ? 1 : $row['juz_urut'] + 1;
        mysqli_query($conn, "UPDATE data_tilawah SET juz_urut=$new, status_selesai=0, waktu_laporan=NULL WHERE id_plot=".$row['id_plot']);
    }
}
if (isset($_POST['bersihkan'])) mysqli_query($conn, "UPDATE data_tilawah SET status_selesai=0, waktu_laporan=NULL");
if (isset($_POST['hapus_riwayat'])) mysqli_query($conn, "TRUNCATE TABLE riwayat_tilawah");
header("Location: index.php");
