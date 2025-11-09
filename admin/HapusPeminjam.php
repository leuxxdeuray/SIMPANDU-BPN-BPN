<?php
$conn = new mysqli("localhost", "root", "", "bpn_db");
if ($conn->connect_error) {
  die("Koneksi gagal: " . $conn->connect_error);
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
  $conn->query("DELETE FROM peminjaman WHERE id = $id");
}

header("Location: Peminjam.php");
exit;
?>
