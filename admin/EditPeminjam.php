<?php
// Koneksi ke database
$conn = new mysqli("localhost", "root", "", "bpn_db");
if ($conn->connect_error) {
  die("Koneksi gagal: " . $conn->connect_error);
}

// Proses penyimpanan data hasil edit
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['id'])) {
  $id      = intval($_POST['id']);
  $dokumen = $conn->real_escape_string($_POST['dokumen']);
  $bidang  = $conn->real_escape_string($_POST['bidang']);
  $alasan  = $conn->real_escape_string($_POST['alasan']);
  $arsip   = $conn->real_escape_string($_POST['arsip']);
  $jenis   = $conn->real_escape_string($_POST['jenis']);

  // Update ke database
  $query = "UPDATE peminjaman SET dokumen='$dokumen', bidang='$bidang', alasan='$alasan', arsip='$arsip', jenis='$jenis' WHERE id=$id";
  if ($conn->query($query) === TRUE) {
    // Redirect kembali ke halaman Peminjam
    header("Location: Peminjam.php");
    exit;
  } else {
    echo "Gagal mengupdate data: " . $conn->error;
  }
} else {
  echo "Data tidak valid.";
}
?>
