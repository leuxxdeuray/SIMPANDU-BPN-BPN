<?php
// File: admin/Hapus.php
$conn = new mysqli("localhost", "root", "", "bpn_db");

if ($conn->connect_error) {
  die("Koneksi gagal: " . $conn->connect_error);
}

$id = intval($_GET['id']);
$type = $_GET['type'];

if ($type === 'file') {
  // Hanya hapus file
  $stmt = $conn->prepare("DELETE FROM files WHERE id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $stmt->close();
} elseif ($type === 'folder') {
  // Hapus semua file dalam folder ini dulu
  $stmt1 = $conn->prepare("DELETE FROM files WHERE folder_id = ?");
  $stmt1->bind_param("i", $id);
  $stmt1->execute();
  $stmt1->close();

  // Lalu hapus folder-nya
  $stmt2 = $conn->prepare("DELETE FROM folders WHERE id = ?");
  $stmt2->bind_param("i", $id);
  $stmt2->execute();
  $stmt2->close();
}

$conn->close();
header("Location: Dashboard-admin.php");
exit;
?>
