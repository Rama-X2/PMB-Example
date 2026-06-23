<?php
session_start();
session_destroy();
header("Location: login.php?tab=mahasiswa");
exit;
?>
