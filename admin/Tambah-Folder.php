<?php
// File: C:\xampp\htdocs\SIMSU-BPN\admin\Tambahkan-Folder.php

// Koneksi ke database
$conn = new mysqli("localhost", "root", "", "bpn_db");
if ($conn->connect_error) {
  die("Koneksi gagal: " . $conn->connect_error);
}

// Tanggal hari ini (tidak bisa diubah)
$tanggal = date('Y-m-d');

// Simpan data jika form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_folder = $_POST['nama_folder'];
    $nama_penambah = $_POST['nama_penambah'];
    $parent_id = !empty($_POST['parent_id']) ? intval($_POST['parent_id']) : null;

    $stmt = $conn->prepare("INSERT INTO folders (nama_folder, nama_penambah, tanggal, parent_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $nama_folder, $nama_penambah, $tanggal, $parent_id);
    $stmt->execute();
    $stmt->close();

    // Jika folder ditambahkan di dalam folder, redirect ke halaman folder tsb
    if ($parent_id) {
        header("Location: folder.php?id=" . $parent_id);
    } else {
        header("Location: Dashboard-admin.php");
    }
    exit();
}
?>
<?php include 'TombolLogOut.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambahkan Folder</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans&display=swap');
    * {margin: 0; padding: 0; box-sizing: border-box; font-family: 'DM Sans', sans-serif;}
    html, body {width: 100vw; height: 100vh; display: flex; overflow: hidden;}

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
    .sidebar img.logo { width: 129px; margin-right: 30px; }
    .sidebar h2 { font-size: 32px; font-weight: bold; margin: 30px 0 20px 0; }
    .nav-link {
      margin: 10px 0; font-size: 16px; font-weight: 700;
      text-decoration: none; color: #003E69; transition: 0.3s;
    }
    .nav-link:hover { text-decoration: underline; }

    .main {
      flex: 1;
      background-color: #fff;
      padding: 40px;
      display: flex;
      flex-direction: column;
      overflow-y: auto;
      height: 100vh;
    }

    .main h1 { color: #003E69; font-size: 48px; margin-bottom: 10px; font-weight: bold; }
    .breadcrumb {
      font-size: 16px; font-weight: 500; color: #888; margin-bottom: 30px;
    }
    .breadcrumb a {
      color: #888; text-decoration: none;
    }
    .breadcrumb a:hover {
      text-decoration: underline;
    }

    form label {
      display: block; margin: 15px 0 5px;
      font-weight: bold; color: #222;
    }
    form input {
      width: 400px; padding: 10px;
      font-size: 16px; border-radius: 6px; border: 1px solid #888;
    }

    .actions {
      margin-top: 40px; display: flex; justify-content: flex-end;
      gap: 20px;
    }
    .actions button {
      padding: 10px 30px; font-size: 16px; border: none; border-radius: 12px; cursor: pointer;
    }
    .batal { background-color: #003E69; color: white; }
    .simpan { background-color: #FFE200; color: #003E69; font-weight: bold; }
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
    <div class="breadcrumb">
      <a href="Dashboard-admin.php">Dokumen Saya</a> &gt; <a href="Tambah-Dokumen.php">Tambahkan</a> &gt; Tambahkan Folder
    </div>

    <h2 style="margin-bottom: 20px">Tambahkan Folder</h2>

    <form method="post">
      <label>Nama Folder</label>
      <input type="text" name="nama_folder" required>

      <label>Nama Penambah</label>
      <input type="text" name="nama_penambah" required>

      <label>Tanggal Hari ini</label>
      <input type="text" value="<?php echo date('l, j F Y', strtotime($tanggal)); ?>" disabled>

      <label>Letakkan di Dalam Folder (Opsional)</label>
      <select name="parent_id" style="width: 400px; padding: 10px; font-size: 16px; border-radius: 6px; border: 1px solid #888;">
        <option value="">-- Root (Tidak di dalam folder mana pun) --</option>
        <?php
          // Ambil semua folder untuk pilihan induk
          $result = $conn->query("SELECT id, nama_folder FROM folders ORDER BY nama_folder ASC");
          while ($row = $result->fetch_assoc()) {
              echo "<option value='{$row['id']}'>{$row['nama_folder']}</option>";
          }
        ?>
      </select>

      <div class="actions">
        <button type="button" class="batal" onclick="window.location.href='Tambah-Dokumen.php'">Batal</button>
        <button type="submit" class="simpan">Simpan</button>
      </div>
    </form>
  </div>
</body>
</html>
