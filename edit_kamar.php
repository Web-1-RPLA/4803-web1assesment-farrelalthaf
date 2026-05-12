<?php
require_once "koneksi.php";
$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM kamar WHERE id = '$id'");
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
    <h2>Form Edit Kamar</h2>
    <form action="proses_edit_Kamar.php?id=<?= $id ?>" method="post">
        <label for="nomor_kamar">Input Nomor Kamar : </label>
        <input type="text" name="nomor_kamar" id="" value="<?= $result['nomor_kamar'] ?>"><br>
        <label for="tipe_kamar">Input Tipe Kamar : </label>
        <input type="text" name="tipe_kamar" id="" value="<?= $result['tipe_kamar'] ?>"><br>
        <label for="harga_per_malam">Input Harga/Malam : </label>
        <input type="number" name="harga_per_malam" id="" value="<?= $result['harga_per_malam'] ?>"><br>
        <label for="status">Input Status : </label>
        <input type="text" name="status" id="" value="<?= $result['status'] ?>"><br>
        <input type="submit" value="Simpan">
    </form>
</body>

</html>