<?php
// File: C:\xampp\htdocs\SIMSU-BPN\admin\Tambah-Dokumen.php
?>
<?php include 'TombolLogOut.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Dokumen</title>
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
      position: relative;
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
      margin-bottom: 30px;
    }

    .breadcrumb a {
      color: #888;
      text-decoration: none;
    }

    .breadcrumb a:hover {
      text-decoration: underline;
    }

    .add-options {
      display: flex;
      gap: 40px;
    }

    .option-card {
      width: 172px;
      height: 172px;
      background-color: #ffffff;
      border-radius: 12px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      color: #000;
      font-weight: bold;
      font-size: 14px;
      transition: 0.2s ease;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .option-card:hover {
      background-color: #f9f9f9;
    }

    .option-card img {
      width: 100px;
      height: 100px;
      margin-bottom: 10px;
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
    <div class="breadcrumb">
      <a href="Dashboard-admin.php">Dokumen Saya</a> &gt; Tambahkan
    </div>

    <h2 style="margin-bottom: 30px;">Tambahkan Folder Atau File</h2>

    <div class="add-options">
      <a href="Tambah-Folder.php" class="option-card">
        <img src="../asset/Folder.png" alt="Folder">
        Tambahkan Folder
      </a>
      <a href="Tambah-File.php" class="option-card">
        <img src="../asset/File.png" alt="File">
        Tambahkan File
      </a>
    </div>

  </div>

</body>
</html>
