<?php
include 'koneksi.php';
$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM data_udangan WHERE id ='$id'");
$item = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
    <h1>Edit Data</h1>
    <form method="POST">
        <input type="text" name="nama" value="<?= $item['nama'];?>">
        <input type="text" name="kelompok" value="<?= $item['kelompok'];?>">
        <input type="text" name="waktu" value="<?=$item['waktu'];?>">
        <button type="submit" name="update">Upadate</button>
    </form>
    </div>
</body>
</html>
<?php
if(isset($_POST['update'])){
    mysqli_query($conn, "UPDATE data_udangan SET
        nama='{$_POST['nama']}',
        kelompok='{$_POST['kelompok']}',
        waktu='{$_POST['waktu']}'
        WHERE id='$id'
    ") or die(mysqli_error($conn));

    header("Location:index.php");
}
?>