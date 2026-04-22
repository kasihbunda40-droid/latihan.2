<?php
include 'koneksi.php'
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Undangan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Daftar Tamu Undangan</h1>
    <a href="tambah.php">Tambah Data</a>
    <table border="1" cellpadding="10">
        <tr>
            <th>Id</th>
            <th>Nama</th>
            <th>Kelompok</th>
            <th>Waktu</th>
            <th>Aksi</th>
        </tr>
        <?php
        $data = mysqli_query($conn,"SELECT * FROM data_udangan");
        while($item = mysqli_fetch_array($data)){
         ?>
         <tr>
            <td><?=$item['id'];?></td>
            <td><?=$item['nama'];?></td>
            <td><?=$item['kelompok'];?></td>
            <td><?=$item['waktu'];?></td>
            <td>
                <a href="edit.php?id=<?=$item['id'];?>">Edit</a>
                <a href="hapus.php?id=<?=$item['id'];?>">Hapus</a>
            </td>
         </tr> 
         <?php   
        }
        ?>
       
    </table>

</body>
</html>