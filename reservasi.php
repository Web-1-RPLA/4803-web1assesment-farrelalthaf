<?php
require_once "koneksi.php";

$sql = "SELECT * FROM reservasi";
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
    <h1>Data Reservasi</h1>
    <a href="index.php">Home</a>
    <a href="create_reservasi.php">Tambah Reservasi</a>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tamu</th>
                <th>Kamar</th>
                <th>Tipe</th>
                <th>Check-in</th>
                <th>Check-out</th>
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
                    <td><?= $row['id_tamu'] ?></td>
                    <td><?= $row['id_kamar'] ?></td>
                    <td><?= $row['tanggal_checkin'] ?></td>
                    <td><?= $row['tanggal_checkout'] ?></td>
                    <td><?= $row['status'] ?></td>
                    <td><a href="edit_reservasi.php?id=<?= $row['id'] ?>">Edit</a>|<a href="#" onclick="confirmationDelete(<?= $row['id'] ?>)">Hapus</a></td>
                <?php } ?>
                </tr>
        </tbody>
    </table>
</body>
</html>