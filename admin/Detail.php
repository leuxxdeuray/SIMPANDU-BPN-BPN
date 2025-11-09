<?php
$conn = new mysqli("localhost", "root", "", "bpn_db");
if ($conn->connect_error) {
  die("Koneksi gagal: " . $conn->connect_error);
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$type = $_GET['type'] ?? '';

if ($type !== 'file') {
  die("Hanya file yang bisa dilihat detailnya.");
}

$file = $conn->query("SELECT * FROM files WHERE id = $id")->fetch_assoc();
if (!$file) {
  die("File tidak ditemukan.");
}

$folder_id = $file['folder_id'];
$nama_lama = $file['nama_file_upload'];
$nama_lama_tampil = $file['nama_file'];

$pesan = "";
$nama_baru = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file_baru'])) {
  $fileBaru = $_FILES['file_baru'];
  $namaBaru = basename($fileBaru['name']);
  $targetPath = "../uploads/" . $namaBaru;

  if (move_uploaded_file($fileBaru['tmp_name'], $targetPath)) {
    if (file_exists("../uploads/" . $nama_lama)) {
      unlink("../uploads/" . $nama_lama);
    }
    $conn->query("UPDATE files SET nama_file_upload = '$namaBaru' WHERE id = $id");
    $file['nama_file_upload'] = $namaBaru;
    $pesan = "File berhasil diganti.";
    $nama_baru = $namaBaru;
  } else {
    $pesan = "Gagal mengunggah file baru.";
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Detail File</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans&display=swap');
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'DM Sans', sans-serif; }
    html, body { width: 100vw; height: 100vh; display: flex; overflow: hidden; }

    .sidebar {
      width: 300px;
      background: url('../asset/bg3.png') no-repeat center center;
      background-size: cover;
      color: #003E69;
      padding: 30px 20px;
      display: flex;
      flex-direction: column;
    }

    .sidebar img.logo { width: 129px; margin-bottom: 20px; }
    .sidebar h2 { font-size: 32px; font-weight: bold; margin-bottom: 20px; }
    .nav-link { margin: 10px 0; font-size: 16px; font-weight: 700; color: #003E69; text-decoration: none; }

    .main {
      flex: 1;
      background-color: #fff;
      padding: 40px;
      overflow-y: auto;
    }

    .main h1 {
      font-size: 40px;
      color: #003E69;
      font-weight: bold;
      margin-bottom: 10px;
    }

    .breadcrumb {
      font-size: 16px;
      color: #666;
      margin-bottom: 20px;
    }

    .info-box {
      background-color: #ddd;
      padding: 20px;
      border-radius: 16px;
      margin-bottom: 30px;
      max-width: 600px;
    }

    .info-box p {
      font-size: 16px;
      margin: 10px 0;
    }

    .label {
      font-weight: bold;
      display: inline-block;
      width: 180px;
    }

    .upload-section {
      margin-top: 10px;
      display: flex;
      align-items: center;
      gap: 20px;
      flex-wrap: wrap;
    }

    .btn {
      background-color: #003E69;
      color: white;
      padding: 8px 20px;
      border-radius: 20px;
      border: none;
      font-weight: bold;
      cursor: pointer;
      text-decoration: none;
    }

    .btn:hover {
      background-color: #00508a;
    }

    .file-name {
      font-size: 16px;
      font-weight: 600;
      color: #333;
    }

    .message {
      margin-top: 10px;
      color: green;
    }
  </style>
</head>
<body>
  <div class="sidebar">
    <img src="../asset/Logo.png" class="logo" alt="Logo">
    <h2>DASHBOARD</h2>
    <a href="Dashboard-admin.php" class="nav-link">Dokumen Saya</a>
    <a href="Peminjam.php" class="nav-link">Daftar Peminjam</a>
    <a href="TambahPeminjam.php" class="nav-link">Tambah Peminjam</a>
  </div>

  <div class="main">
    <h1>Dokumen Saya</h1>
    <div class="breadcrumb">Dokumen Saya &gt; FILE : <?php echo htmlspecialchars($file['nama_file']); ?></div>

    <div class="info-box">
      <p><span class="label">Nama</span>: <?php echo htmlspecialchars($file['nama_file']); ?></p>
      <p><span class="label">Tanggal Di Tambahkan</span>: <?php echo htmlspecialchars($file['tanggal']); ?></p>
      <p><span class="label">Ditambahkan Oleh</span>: <?php echo htmlspecialchars($file['penambah']); ?></p>
    </div>

    <form method="POST" enctype="multipart/form-data">
      <div class="upload-section">
        <label class="btn">
          Pilih File Baru
          <input type="file" name="file_baru" hidden required>
        </label>
        <button type="submit" class="btn">Simpan</button>
        <a href="folder.php?id=<?php echo $folder_id; ?>" class="btn">Kembali</a>
      </div>
    </form>

    <div style="margin-top: 20px;">
      <p class="file-name">📄 File Sebelumnya: <strong><?php echo htmlspecialchars($nama_lama); ?></strong></p>
      <?php if ($nama_baru): ?>
        <p class="file-name">✅ File Baru: <strong><?php echo htmlspecialchars($nama_baru); ?></strong></p>
      <?php endif; ?>
      <?php if ($pesan): ?>
        <p class="message"><?php echo $pesan; ?></p>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>
