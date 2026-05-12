<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>D3IF-49-03 607062500033 Farrel Althaf An-Nasai</title>
</head>

<body>
    <h2>Form Tambah Kamar Baru</h2>
    <form action="proses_create_kamar.php" method="post">
        <label for="nomor_kamar">Input Nomor Kamar : </label>
        <input type="text" name="nomor_kamar" id=""><br>
        <label for="tipe_kamar">Input Tipe Kamar : </label>
        <input type="text" name="tipe_kamar" id=""><br>
        <label for="harga_per_malam">Input Harga/Malam : </label>
        <input type="number" name="harga_per_malam" id=""><br>
        <label for="status">Input Status : </label>
        <input type="text" name="status" id=""><br>
        <input type="submit" value="Simpan">
    </form>
</body>

</html>