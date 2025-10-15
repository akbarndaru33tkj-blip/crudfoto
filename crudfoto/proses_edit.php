<?php
include "config.php";

$id = intval($_POST['id']);
$nama = clean($_POST['nama']);
$kelas = clean($_POST['kelas']);

if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    // user mengunggah foto baru
    $allowed = ['jpg','jpeg','png','gif'];
    $nama_file = $_FILES['foto']['name'];
    $ukuran = $_FILES['foto']['size'];
    $ext = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        die("Format file tidak diizinkan.");
    }
    if ($ukuran > 2 * 1024 * 1024) {
        die("Ukuran file terlalu besar.");
    }

    $nama_baru = uniqid() . "." . $ext;
    $target = "uploads/" . $nama_baru;

    if (!move_uploaded_file($_FILES['foto']['tmp_name'], $target)) {
        die("Gagal upload foto.");
    }

    // hapus foto lama
    $qold = $koneksi->prepare("SELECT foto FROM siswa WHERE id = ?");
    $qold->bind_param("i", $id);
    $qold->execute();
    $resold = $qold->get_result();
    $rowold = $resold->fetch_assoc();
    if (file_exists("uploads/" . $rowold['foto'])) {
        unlink("uploads/" . $rowold['foto']);
    }

    // update termasuk foto baru
    $stmt = $koneksi->prepare("UPDATE siswa SET nama = ?, kelas = ?, foto = ? WHERE id = ?");
    $stmt->bind_param("sssi", $nama, $kelas, $nama_baru, $id);
} else {
    // tidak ganti foto
    $stmt = $koneksi->prepare("UPDATE siswa SET nama = ?, kelas = ? WHERE id = ?");
    $stmt->bind_param("ssi", $nama, $kelas, $id);
}

if ($stmt->execute()) {
    header("Location: index.php");
    exit;
} else {
    echo "Gagal update data: " . $stmt->error;
}
?>
