<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Beranda User - SIMPANDU</title>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;700&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'DM Sans', sans-serif;
    }

    body {
      background: url('../asset/bg3-user.png') no-repeat top center;
      background-size: cover;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: #002F4D;
      overflow: hidden;
      position: relative;
    }

    .container {
      z-index: 1;
    }

    .logo {
      width: 520px;
      height: 88px;
      object-fit: contain;
      margin-bottom: 20px;
    }

    h1 {
      font-size: 2.5em;
      margin-bottom: 0.3em;
      font-weight: 700;
    }

    h2 {
      font-size: 1.2em;
      font-weight: 400;
    }

    .buttons {
      display: flex;
      gap: 20px;
      margin: 30px 0;
      justify-content: center;
      flex-wrap: wrap;
    }

    .btn {
      padding: 15px 30px;
      font-size: 1.1em;
      border: none;
      border-radius: 8px;
      font-weight: bold;
      cursor: pointer;
      transition: all 0.3s ease;
      min-width: 200px;
    }

    .btn-yellow {
      background-color: #FFE200;
      color: #003E69;
    }

    .btn-yellow:hover {
      background-color: #ffdd00;
    }

    .btn-blue {
      background-color: #003E69;
      color: #FFE200;
    }

    .btn-blue:hover {
      background-color: #002B4F;
    }

    .logout {
      margin-top: 40px;
    }

    .logout a {
      text-decoration: none;
      color: #555;
      font-weight: bold;
      cursor: pointer;
    }

    .logout a:hover {
      color: #000;
    }

    /* Overlay animasi logout */
    .logout-overlay {
      position: fixed;
      top: 0;
      left: 100%;
      width: 100%;
      height: 100%;
      background-color: #FFE200;
      color: #003E69;
      display: flex;
      justify-content: center;
      align-items: center;
      font-size: 2em;
      font-weight: bold;
      z-index: 9999;
      transition: left 0.8s ease;
    }

    .logout-overlay.active {
      left: 0;
    }
  </style>
</head>
<body>

  <div class="container">
    <img src="../asset/Logo2.png" alt="Logo SIMPANDU" class="logo">
    <h1>Selamat Datang!</h1>
    <h2>SIMPANDU<br>Sistem Informasi Peminjaman Arsip Bidang Dua</h2>

    <div class="buttons">
      <a href="PinjamDokumen.php"><button class="btn btn-yellow">Pinjam Dokumen</button></a>
      <a href="PinjamanSaya.php"><button class="btn btn-blue">Pinjaman Saya</button></a>
    </div>

    <div class="logout">
      <a onclick="konfirmasiLogout()">Logout...</a>
    </div>
  </div>

  <!-- Overlay animasi logout -->
  <div class="logout-overlay" id="logoutOverlay">Logging Out...</div>

  <script>
    function konfirmasiLogout() {
      if (confirm("Apakah Anda yakin ingin keluar?")) {
        const overlay = document.getElementById('logoutOverlay');
        overlay.classList.add('active');
        setTimeout(() => {
          window.location.href = "../index.php";
        }, 2000);
      }
    }
  </script>

</body>
</html>
