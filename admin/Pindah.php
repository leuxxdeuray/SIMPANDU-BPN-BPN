<?php
$conn = new mysqli("localhost", "root", "", "bpn_db");
if ($conn->connect_error) {
  die("Koneksi gagal: " . $conn->connect_error);
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$type = $_GET['type'] ?? '';

if ($type !== 'file') {
  die("Hanya file yang bisa dipindahkan.");
}

$file = $conn->query("SELECT * FROM files WHERE id = $id")->fetch_assoc();
if (!$file) {
  die("File tidak ditemukan.");
}

$folder_asal_id = $file['folder_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $folder_tujuan = intval($_POST['folder_tujuan']);
  $conn->query("UPDATE files SET folder_id = $folder_tujuan WHERE id = $id");
  header("Location: folder.php?id=$folder_tujuan");
  exit;
}

$folders = $conn->query("SELECT * FROM folders WHERE id != $folder_asal_id ORDER BY nama_folder ASC");
?>
<?php include 'TombolLogOut.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pindahkan File</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans&display=swap');

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'DM Sans', sans-serif;
    }

    body {
      background-color: #f5f5f5;
      padding: 40px;
    }

    h2 {
      color: #003E69;
      font-size: 28px;
      margin-bottom: 10px;
    }

    p {
      font-size: 16px;
      color: #555;
      margin-bottom: 20px;
    }

    form {
      display: flex;
      flex-wrap: wrap;
      gap: 30px;
    }

    .folder-list {
      display: flex;
      flex-wrap: wrap;
      gap: 30px;
      margin-bottom: 30px;
    }

    .folder-card {
      all: unset;
      background-color: white;
      border-radius: 12px;
      width: 172px;
      text-align: center;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      padding: 10px;
      cursor: pointer;
      transition: transform 0.2s;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .folder-card:hover {
      transform: translateY(-5px);
    }

    .folder-card img {
      width: 150px;
      height: 150px;
      object-fit: contain;
      margin-bottom: 8px;
    }

    .folder-card span {
      font-weight: 600;
      font-size: 16px;
      color: #333;
      text-align: center;
      word-wrap: break-word;
      max-width: 100%;
    }

    .btn-kembali {
      display: inline-block;
      background-color: #003E69;
      color: white;
      padding: 10px 24px;
      border-radius: 24px;
      text-decoration: none;
      font-weight: bold;
      transition: background-color 0.2s;
    }

    .btn-kembali:hover {
      background-color: #00508a;
    }
  </style>
</head>
<body>

  <h2>Pindahkan File: <?php echo htmlspecialchars($file['nama_file']); ?></h2>
  <p>Pilih folder tujuan di bawah ini:</p>

  <form method="POST">
    <div class="folder-list">
      <?php while($folder = $folders->fetch_assoc()): ?>
        <button type="submit" name="folder_tujuan" value="<?php echo $folder['id']; ?>" class="folder-card" title="<?php echo htmlspecialchars($folder['nama_folder']); ?>">
          <img src="../asset/Folder.png" alt="Folder">
          <span><?php echo htmlspecialchars($folder['nama_folder']); ?></span>
        </button>
      <?php endwhile; ?>
    </div>
  </form>

  <a href="folder.php?id=<?php echo $folder_asal_id; ?>" class="btn-kembali">Kembali</a>

</body>
</html>
