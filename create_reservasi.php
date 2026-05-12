<?php
require_once "koneksi.php";

$result = mysqli_query($conn, "SELECT * FROM tamu ORDER BY nama");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h2>Form Tambah Reservasi Baru</h2>
    <form action="proses_create_reservasi.php" method="post">
        <label for="nama">Input Tamu : </label>
        <select name="tamu">
            <?php
            while ($opsi = mysqli_fetch_assoc($result)) {
            ?>
                <option value="<?= htmlspecialchars($opsi['id']) ?>"><?= htmlspecialchars($opsi['nama']) ?></option>
            <?php } ?>
        </select>
        <br>
        <label for="nomor_kamar">Input Kamar : </label>
        <input type="text" name="nomor_kamar" id=""><br>
        <label for="tipe_kamar">Input Tipe Kamar : </label>
        <input type="text" name="tipe_kamar" id=""><br>
        <label for="tanggal_checkin">Input Tanggal Check-in : </label>
        <input type="datetime-local" name="tanggal_checkin" id=""><br>
        <label for="tanggal_checkout">Input Tanggal Check-out : </label>
        <input type="datetime-local" name="tanggal_checkout" id=""><br>
        <input type="submit" value="Simpan">
    </form>
</body>

</html>