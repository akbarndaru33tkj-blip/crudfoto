<?php
// konfigurasi database
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "db_modcrud";

// koneksi
$koneksi = new mysqli($host, $user, $pass, $dbname);
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// fungsi untuk membersihkan input
function clean($str) {
    global $koneksi;
    return htmlspecialchars($koneksi->real_escape_string($str));
}
?>
