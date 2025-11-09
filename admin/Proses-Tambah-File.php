<?php
// File: C:\xampp\htdocs\SIMSU-BPN\admin\Proses-Tambah-File.php

$conn = new mysqli("localhost", "root", "", "bpn_db");
if ($conn->connect_error) {
  die("Koneksi gagal: " . $conn->connect_error);
}

// Tangkap input
$nama_file = $_POST['nama_file'];
$penambah = $_POST['penambah'];
$folder_id = $_POST['folder_id'];
$tanggal = date("Y-m-d");

// Upload file
$uploadDir = "../uploads/";
if (!is_dir($uploadDir)) {
  mkdir($uploadDir, 0777, true); 
}

$uploadedName = $_FILES['file']['name'];
$tmpName = $_FILES['file']['tmp_name'];
$uploadPath = $uploadDir . basename($uploadedName);

if (move_uploaded_file($tmpName, $uploadPath)) {
  // Simpan ke database
  $stmt = $conn->prepare("INSERT INTO files (nama_file, penambah, folder_id, tanggal, nama_file_upload) VALUES (?, ?, ?, ?, ?)");
  $stmt->bind_param("ssiss", $nama_file, $penambah, $folder_id, $tanggal, $uploadedName);

  if ($stmt->execute()) {
    header("Location: Dashboard-admin.php");
    exit;
  } else {
    echo "Gagal menyimpan data ke database: " . $stmt->error;
  }

  $stmt->close();
} else {
  echo "Upload file gagal.";
}

$conn->close();
?>
