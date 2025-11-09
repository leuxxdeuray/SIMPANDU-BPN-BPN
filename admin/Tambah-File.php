<?php
// File: C:\xampp\htdocs\SIMSU-BPN\admin\Tambah-File.php

$conn = new mysqli("localhost", "root", "", "bpn_db");
if ($conn->connect_error) {
  die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil folder
$folderResult = $conn->query("SELECT id, nama_folder FROM folders ORDER BY nama_folder ASC");

// Tanggal hari ini
$tanggal = strftime("%A, %e %B %Y", time());
?>
<?php include 'TombolLogOut.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambahkan File</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans&display=swap');

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'DM Sans', sans-serif;
    }

    html, body {
      width: 100vw;
      height: 100vh;
      display: flex;
      overflow: hidden;
    }

    .sidebar {
      width: 300px;
      background: url('../asset/bg3.png') no-repeat center center;
      background-size: cover;
      color: #003E69;
      padding: 30px 20px;
      display: flex;
      flex-direction: column;
      align-items: flex-start;
      flex-shrink: 0;
    }

    .sidebar img.logo {
      width: 129px;
      margin-right: 30px;
    }

    .sidebar h2 {
      font-size: 32px;
      font-weight: bold;
      margin: 30px 0 20px 0;
    }

    .nav-link {
      margin: 10px 0;
      font-size: 16px;
      font-weight: 700;
      text-decoration: none;
      color: #003E69;
      transition: 0.3s;
    }

    .nav-link:hover {
      text-decoration: underline;
    }

    .main {
      flex: 1;
      background-color: #fff;
      padding: 40px;
      overflow-y: auto;
    }

    .main h1 {
      color: #003E69;
      font-size: 48px;
      margin-bottom: 10px;
      font-weight: bold;
    }

    .breadcrumb {
      font-size: 16px;
      font-weight: 500;
      color: #888;
      margin-bottom: 20px;
    }

    form label {
      display: block;
      margin: 10px 0 5px;
      font-weight: bold;
    }

    input[type="text"], select {
      width: 400px;
      padding: 10px;
      font-size: 16px;
      border-radius: 6px;
      border: 1px solid #888;
    }

    .date-box {
      font-size: 16px;
      padding: 8px;
      margin-bottom: 10px;
      display: inline-block;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    .btn-container {
      margin-top: 20px;
      display: flex;
      gap: 20px;
      justify-content: flex-end;
    }

    .btn {
      padding: 10px 20px;
      border-radius: 8px;
      font-weight: bold;
      cursor: pointer;
      border: none;
    }

    .btn-primary {
      background-color: #FFE200;
      color: #003E69;
    }

    .btn-secondary {
      background-color: #003E69;
      color: #fff;
    }

    .unggah-button {
      display: inline-block;
      background-color: #003E69;
      color: white;
      padding: 10px 24px;
      font-weight: bold;
      border-radius: 20px;
      cursor: pointer;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      margin-top: 8px;
    }

    .file-name {
      display: block;
      margin-top: 10px;
      color: #003E69;
      font-weight: 600;
      font-size: 14px;
    }
  </style>
</head>
<body>

  <div class="sidebar">
    <div style="display: flex;">
      <img src="../asset/Logo.png" class="logo" alt="Logo" />
    </div>
    <h2>Dashboard</h2>
    <a href="Dashboard-admin.php" class="nav-link">Dokumen Saya</a>
    <a href="Peminjam.php" class="nav-link">Daftar Peminjam</a>
    <a href="TambahPeminjam.php" class="nav-link">Tambah Peminjam</a>
  </div>

  <div class="main">
    <h1>Dokumen Saya</h1>
    <div class="breadcrumb">Dokumen Saya &gt; Tambahkan &gt; Tambahkan File</div>

    <h2 style="margin: 20px 0;">Tambahkan File</h2>

    <form action="Proses-Tambah-File.php" method="post" enctype="multipart/form-data">
      <label for="nama_file">Nama File</label>
      <input type="text" id="nama_file" name="nama_file" required>

      <label for="penambah">Nama Penambah</label>
      <input type="text" id="penambah" name="penambah" required>

      <label for="folder">Lokasi Folder</label>
      <select id="folder" name="folder_id" required>
        <option value="" disabled selected>Pilih Folder</option>
        <?php while($f = $folderResult->fetch_assoc()): ?>
          <option value="<?php echo $f['id']; ?>"><?php echo htmlspecialchars($f['nama_folder']); ?></option>
        <?php endwhile; ?>
      </select>

      <label>Tanggal Hari Ini</label>
      <div class="date-box"><?php echo $tanggal; ?></div>

      <input type="file" id="file" name="file" style="display: none;" onchange="tampilkanNamaFile(this)">
      <label for="file" class="unggah-button">Unggah</label>
      <span id="nama-file" class="file-name">Belum ada file dipilih</span>

      <div class="btn-container">
        <button type="button" class="btn btn-secondary" onclick="window.location.href='Tambah-Dokumen.php'">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>

  <script>
    function tampilkanNamaFile(input) {
      const fileName = input.files[0]?.name || "Belum ada file dipilih";
      document.getElementById('nama-file').textContent = fileName;
    }
  </script>
</body>
</html>
