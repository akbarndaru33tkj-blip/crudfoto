<?php
include "config.php";
$id = intval($_GET['id']);

// ambil nama file foto
$stmt = $koneksi->prepare("SELECT foto FROM siswa WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows !== 1) {
    die("Data tidak ditemukan");
}
$row = $res->fetch_assoc();
$foto = $row['foto'];

// hapus dari database
$stmt2 = $koneksi->prepare("DELETE FROM siswa WHERE id = ?");
$stmt2->bind_param("i", $id);
if ($stmt2->execute()) {
    // hapus file foto jika ada
    if (file_exists("uploads/" . $foto)) {
        unlink("uploads/" . $foto);
    }
    header("Location: index.php");
    exit;
} else {
    echo "Gagal hapus data: " . $stmt2->error;
}
?>
