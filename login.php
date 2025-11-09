<?php
include "config.php";
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"]; // TANPA hashing

    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role'];

        if ($row['role'] == 'admin') {
          header("Location: admin/Dashboard-admin.php");
            } elseif ($row['role'] == 'analis') {
          header("Location: analis/LaporanAnalis.php");
            } else {
          header("Location: user/Home-User.php");
  }

        exit();
    } else {
        echo "<script>alert('Username atau password salah');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans&display=swap');

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'DM Sans', sans-serif;
    }

    html, body {
      height: 100vh;
      width: 100vw;
      display: flex;
      overflow: hidden;
    }

    .container {
      display: flex;
      width: 100%;
      height: 100%;
    }

    .kiri, .kanan {
      width: 50%;
      height: 100%;
      opacity: 0;
      transition: opacity 1s ease;
    }

    .kiri {
      background: url('asset/bg2.png') no-repeat center center;
      background-size: cover;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
    }

    .kiri h1 {
      color: #003E69;
      font-size: 38px;
      font-weight: bold;
      margin-bottom: 40px;
    }

    form {
      width: 80%;
      max-width: 400px;
    }

    label {
      display: block;
      font-size: 16px;
      margin-bottom: 8px;
      color: #003E69;
    }

    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 12px;
      margin-bottom: 20px;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      transition: box-shadow 0.3s ease;
    }

    input[type="text"]:focus,
    input[type="password"]:focus {
      outline: none;
      box-shadow: 0 0 8px #FFE200;
    }

    .btn {
      width: 100%;
      padding: 14px;
      font-weight: bold;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
      transition: transform 0.1s, opacity 0.3s;
      text-align: center;
      display: block;
    }

    .btn-login {
      background-color: #FFE200;
      color: #003E69;
    }

    .btn-batal {
      background-color: #003E69;
      color: #FFFFFF;
      margin-top: 12px;
      text-decoration: none;
    }

    .btn:hover {
      opacity: 0.9;
    }

    .btn:active {
      transform: scale(0.97);
    }

    .kanan {
      background-color: white;
      display: flex;
      justify-content: center;
      align-items: center;
      overflow: hidden;
    }

    .kanan img {
      width: 88%;
      height: auto;
      object-fit: contain;
      max-height: 90%;
    }

    @media (max-width: 900px) {
      .container {
        flex-direction: column;
      }

      .kiri, .kanan {
        width: 100%;
        height: 50%;
      }

      .kanan img {
        width: 80%;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="kiri">
      <h1>MASUK</h1>
      <form method="post">
        <label for="username">Username :</label>
        <input type="text" id="username" name="username" required>

        <label for="password">Password :</label>
        <input type="password" id="password" name="password" required>

        <button type="submit" class="btn btn-login">MASUK</button>
        <a href="index.php" class="btn btn-batal">BATAL</a>
      </form>
    </div>

    <div class="kanan">
      <img src="asset/illustrasi1.png" alt="Ilustrasi">
    </div>
  </div>

  <script>
    window.addEventListener('DOMContentLoaded', () => {
      document.querySelector('.kiri').style.opacity = '1';
      document.querySelector('.kanan').style.opacity = '1';
    });
  </script>
</body>
</html>
