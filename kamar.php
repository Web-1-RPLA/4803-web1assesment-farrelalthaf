<?php
require_once "koneksi.php";

$sql = "SELECT * FROM kamar";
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
                window.location.href = "delete_kamar.php?id=" + id;
            }
        }
    </script>
</head>
<body>
    <h1>Data Kamar</h1>
    <a href="index.php">Home</a>
    <a href="create_kamar.php">Tambah Kamar</a>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nomor Kamar</th>
                <th>Tipe</th>
                <th>Harga/Malam</th>
                <th>Status</th>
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
                    <td><?= $row['nomor_kamar'] ?></td>
                    <td><?= $row['tipe_kamar'] ?></td>
                    <td><?= $row['harga_per_malam'] ?></td>
                    <td><?= $row['status'] ?></td>
                    <td><a href="edit_kamar.php?id=<?= $row['id'] ?>">Edit</a>|<a href="#" onclick="confirmationDelete(<?= $row['id'] ?>)">Hapus</a></td>
                <?php } ?>
                </tr>
        </tbody>
    </table>
</body>
</html>