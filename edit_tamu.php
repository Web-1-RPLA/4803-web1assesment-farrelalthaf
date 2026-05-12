<?php
require_once "koneksi.php";
$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM tamu WHERE id = '$id'");
$result = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>D3IF-49-03 607062500033 Farrel Althaf An-Nasai</title>
</head>

<body>
    <h2>Form Edit Tamu</h2>
    <form action="proses_edit_Tamu.php?id=<?= $id ?>" method="post">
        <label for="nama">Input Nama Tamu : </label>
        <input type="text" name="nama" id="" value="<?= $result['nama'] ?>"><br>
        <label for="no_ktp">Input No KTP : </label>
        <input type="text" name="no_ktp" id="" value="<?= $result['no_ktp'] ?>"><br>
        <label for="no_hp">Input No HP : </label>
        <input type="text" name="no_hp" id="" value="<?= $result['no_hp'] ?>"><br>
        <label for="alamat">Input Alamat : </label>
        <input type="text" name="alamat" id="" value="<?= $result['alamat'] ?>"><br>
        <input type="submit" value="Simpan">
    </form>
</body>

</html>