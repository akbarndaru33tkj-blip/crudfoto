<?php
include "config.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <div class="container">
        <h2 class="mb-4">Daftar Siswa</h2>
        <a href="tambah.php" class="btn btn-primary mb-3">Tambah Siswa</a>
        <?php
        $sql = "SELECT * FROM siswa";
        $res = $koneksi->query($sql);
        if ($res->num_rows > 0) {
            echo "<table class='table table-bordered'>";
            echo "<thead><tr><th>ID</th><th>Nama</th><th>Kelas</th><th>Foto</th><th>Aksi</th></tr></thead><tbody>";
            while ($row = $res->fetch_assoc()) {
                echo "<tr>";
                echo "<td>". $row['id'] ."</td>";
                echo "<td>". htmlspecialchars($row['nama']) ."</td>";
                echo "<td>". htmlspecialchars($row['kelas']) ."</td>";
                echo "<td><img src='uploads/". htmlspecialchars($row['foto']) ."' width='80'></td>";
                echo "<td>
                        <a href='edit.php?id=".$row['id']."' class='btn btn-sm btn-warning'>Edit</a>
                        <a href='hapus.php?id=".$row['id']."' class='btn btn-sm btn-danger' onclick='return confirm(\"Yakin ingin hapus?\")'>Hapus</a>
                      </td>";
                echo "</tr>";
            }
            echo "</tbody></table>";
        } else {
            echo "<div class='alert alert-info'>Belum ada data siswa.</div>";
        }
        ?>
    </div>
</body>
</html>
