<?php
// File: C:\xampp\htdocs\SIMSU-BPN\index.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>SIMPEL - Sistem Informasi Peminjaman Surat Keluar</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans&display=swap');

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'DM Sans', sans-serif;
    }

    body {
      background-image: url('asset/bg.png');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: #003E69;
      position: relative;
      overflow: hidden;
    }

    .logo {
      width: 470px;
      height: 145px;
      object-fit: contain;
      margin-bottom: 20px;
    }

    h1 {
      font-size: 42px;
      font-weight: 700;
      margin-bottom: 10px;
    }

    h2 {
      font-size: 20px;
      font-weight: 500;
      margin-bottom: 15px;
    }

    .button {
      width: 260px;
      padding: 15px;
      font-size: 16px;
      font-weight: 600;
      margin: 10px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      transition: 0.3s;
    }

    .admin-btn {
      background-color: #FFE200;
      color: #003E69;
    }

    .peminjam-btn {
      background-color: #003E69;
      color: #FFE200;
    }

    .admin-btn:hover,
    .peminjam-btn:hover {
      opacity: 0.9;
    }

    footer {
      position: absolute;
      bottom: 20px;
      font-size: 14px;
      color: white;
    }

    /* Overlay Loading */
    #loading-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      background: rgba(0, 0, 0, 0.85);
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 999;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.4s ease-in-out;
    }

    #loading-overlay.active {
      opacity: 1;
      pointer-events: auto;
    }

    .loading-text {
      color: #FFE200;
      font-size: 28px;
      font-weight: bold;
      letter-spacing: 2px;
    }

    .dots::after {
      content: '';
      display: inline-block;
      animation: dotAnim 1.2s infinite steps(4);
    }

    @keyframes dotAnim {
      0% { content: ''; }
      25% { content: '.'; }
      50% { content: '..'; }
      75% { content: '...'; }
      100% { content: ''; }
    }
  </style>
</head>
<body>

  <img src="asset/Logo.png" alt="Logo" class="logo">

  <h1>SIMPANDU</h1>
  <h2>Sistem Informasi<br>Peminjaman Dokumen Bidang Dua</h2>

  <form onsubmit="return startLoading(this);" action="login.php" method="get">
    <button class="button peminjam-btn" type="submit">Masuk</button>
  </form>

  <footer>
    copyright PKL USU D3 Teknik Informatika 2025
  </footer>

  <!-- Overlay -->
  <div id="loading-overlay">
    <div class="loading-text">Memuat<span class="dots"></span></div>
  </div>

  <!-- Script -->
  <script>
    function startLoading(form) {
      const overlay = document.getElementById('loading-overlay');
      overlay.classList.add('active');

      setTimeout(() => {
        form.submit();
      }, 3000); // Loading 3 detik

      return false; // Cegah submit langsung
    }

    // Reset overlay saat kembali ke halaman
    window.addEventListener('pageshow', function () {
      const overlay = document.getElementById('loading-overlay');
      if (overlay) {
        overlay.classList.remove('active');
      }
    });
  </script>

</body>
</html>
