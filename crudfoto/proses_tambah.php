<?php
include "config.php";

$nama = clean($_POST['nama']);
$kelas = clean($_POST['kelas']);

// Validasi file foto
$allowed = ['jpg','jpeg','png','gif'];
$nama_file = $_FILES['foto']['name'];
$ukuran = $_FILES['foto']['size'];
$ext = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));

if (!in_array($ext, $allowed)) {
    die("Format file tidak diizinkan. Coba pilih file gambar.");
}
if ($ukuran > 2 * 1024 * 1024) {
    die("Ukuran file terlalu besar. Maksimal 2MB.");
}

// buat nama unik
$nama_baru = uniqid() . "." . $ext;
$target = "uploads/" . $nama_baru;

if (move_uploaded_file($_FILES['foto']['tmp_name'], $target)) {
    $stmt = $koneksi->prepare("INSERT INTO siswa (nama, kelas, foto) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nama, $kelas, $nama_baru);
    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menyimpan data: " . $stmt->error;
    }
} else {
    echo "Gagal mengupload foto.";
}
?>
