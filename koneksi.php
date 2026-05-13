<?php
$host = "localhost"; $user = "root"; $pass = ""; $db = "db_tilawah_final";
$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) { die("Koneksi gagal: " . mysqli_connect_error()); }

date_default_timezone_set('Asia/Jakarta');

function format_waktu_lengkap($timestamp) {
    $hari = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];
    $idx = date('w', strtotime($timestamp));
    return $hari[$idx] . ", " . date('d-m-Y H:i', strtotime($timestamp));
}
?>
