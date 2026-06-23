<?php
$conn = mysqli_connect("localhost","root","","pmb");
if(!$conn){
    die("Koneksi Gagal: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8");
?>
