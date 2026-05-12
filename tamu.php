<?php
require_once "koneksi.php";

$sql = "SELECT * FROM tamu";
$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>D3IF-49-03 607062500033 Farrel Althaf An-Nasai</title>
    <script>
        function confirmationDelete(id) {
            if (confirm("Apakah anda yakin?")) {
                window.location.href = "delete_tamu.php?id=" + id;
            }
        }
    </script>
</head>
<body>
    <h1>Data Tamu</h1>
    <a href="index.php">Home</a>
    <a href="create_tamu.php">Tambah Tamu</a>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>No KTP</th>
                <th>No HP</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $nomor = 0;
            while ($row = mysqli_fetch_assoc($result)) {
                $nomor++;
            ?>
                <tr>
                    <td><?= $nomor ?></td>
                    <td><?= $row['nama'] ?></td>
                    <td><?= $row['no_ktp'] ?></td>
                    <td><?= $row['no_hp'] ?></td>
                    <td><?= $row['alamat'] ?></td>
                    <td><a href="edit_tamu.php?id=<?= $row['id'] ?>">Edit</a>|<a href="#" onclick="confirmationDelete(<?= $row['id'] ?>)">Hapus</a></td>
                <?php } ?>
                </tr>
        </tbody>
    </table>
</body>
</html>