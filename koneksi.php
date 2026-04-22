<?php
$conn = mysqli_connect("localhost","root","","data_tamu_undangan");

if (!$conn){
    die("koneksi gagal:" . mysqli_connect_error());
}
?>