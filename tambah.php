<?php
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
    <h1>Tambah Data</h1>
    <form method="POST">
        <input type="text" name="nama"placeholder="Nama">
        <input type="text" name="kelompok"placeholder="kelompok">
        <input type="text" name="waktu"placeholder="waktu">
        <button type="submit"name="simpan">Simpan</button>
    </form>
    </div>
</body>
</html>
<?PHP
if(isset($_POST['simpan'])){
    mysqli_query($conn, "INSERT INTO data_udangan (nama,kelompok,waktu) VALUES(
    '$_POST[nama]',
    '$_POST[kelompok]',
    '$_POST[waktu]'
    )");
    header("Location:index.php");
}
?>