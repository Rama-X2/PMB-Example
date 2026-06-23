<?php
session_start();
if(!isset($_SESSION['mhs_login'])){
    header("Location: login.php?tab=mahasiswa");
    exit;
}
?>
