<?php
session_start();
session_destroy(); // keluar dari sesi login
header("Location: index.php");
exit;
?>
