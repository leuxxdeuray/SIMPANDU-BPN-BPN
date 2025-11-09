<?php
$conn = new mysqli("localhost", "root", "", "bpn_db");
if ($conn->connect_error) {
  die("Koneksi gagal: " . $conn->connect_error);
}

$folder_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Ambil info folder sekarang
$folder = $conn->query("SELECT * FROM folders WHERE id = $folder_id")->fetch_assoc();
if (!$folder) {
  die("Folder tidak ditemukan.");
}

// Ambil subfolder dari folder ini
$subfolders = $conn->query("SELECT * FROM folders WHERE parent_id = $folder_id ORDER BY nama_folder ASC");

// Ambil file yang ada di folder ini
$files = $conn->query("SELECT * FROM files WHERE folder_id = $folder_id ORDER BY id DESC");
?>
<?php include 'TombolLogOut.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?php echo htmlspecialchars($folder['nama_folder']); ?></title>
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
      align-items: flex-start;
    }

    .sidebar img.logo { width: 129px; margin-right: 30px; }
    .sidebar h2 { font-size: 32px; font-weight: bold; margin: 30px 0 20px 0; }
    .nav-link { margin: 10px 0; font-size: 16px; font-weight: 700; color: #003E69; text-decoration: none; }

    .main {
      flex: 1;
      background-color: #fff;
      padding: 40px;
      overflow-y: auto;
    }

    .main h1 { color: #003E69; font-size: 40px; font-weight: bold; margin-bottom: 10px; }
    .breadcrumb { font-size: 16px; color: #888; margin-bottom: 20px; }

    .file-card {
      background-color: white;
      border-radius: 12px;
      width: 172px;
      text-align: center;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      padding: 10px;
      margin: 10px;
      display: inline-block;
    }

    .file-card img {
      width: 150px;
      height: 150px;
      object-fit: contain;
      margin-bottom: 10px;
    }

    .file-card span {
      display: block;
      font-weight: 600;
      font-size: 16px;
      color: #333;
    }

    .context-menu {
      position: absolute;
      display: none;
      z-index: 1000;
      background-color: white;
      border: 1px solid #aaa;
      border-radius: 8px;
      padding: 10px 0;
      width: 160px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.15);
    }

    .context-menu button {
      display: block;
      width: 100%;
      padding: 10px 20px;
      background: none;
      border: none;
      text-align: left;
      cursor: pointer;
      font-weight: 600;
      color: #003E69;
    }

    .context-menu button:hover {
      background-color: #eee;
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
    <h1><?php echo htmlspecialchars($folder['nama_folder']); ?></h1>
    <div class="breadcrumb"><a href="Dashboard-admin.php">Dokumen Saya</a> &gt; <?php echo htmlspecialchars($folder['nama_folder']); ?></div>

    <div class="file-list">
      <?php
      // Tampilkan semua subfolder dulu
      if ($subfolders->num_rows > 0):
        while($sub = $subfolders->fetch_assoc()):
      ?>
        <a href="folder.php?id=<?php echo $sub['id']; ?>" style="text-decoration: none;">
          <div class="file-card" data-id="<?php echo $sub['id']; ?>" data-type="folder">
            <img src="../asset/Folder.png" alt="Folder">
            <span><?php echo htmlspecialchars($sub['nama_folder']); ?></span>
          </div>
        </a>
      <?php endwhile; endif; ?>

      <?php
      // Lalu tampilkan semua file
      if ($files->num_rows > 0):
        while($file = $files->fetch_assoc()):
      ?>
        <a href="../uploads/<?php echo htmlspecialchars($file['nama_file_upload']); ?>" target="_blank" style="text-decoration: none;">
          <div class="file-card" data-id="<?php echo $file['id']; ?>" data-type="file">
            <img src="../asset/File.png" alt="File">
            <span><?php echo htmlspecialchars($file['nama_file']); ?></span>
          </div>
        </a>
      <?php endwhile; elseif ($subfolders->num_rows == 0): ?>
        <p>Tidak ada file atau folder di sini.</p>
      <?php endif; ?>
    </div>
  </div>

  <div id="context-menu" class="context-menu">
    <button onclick="lihatDetail()">Detail</button>
    <button onclick="pindahkan()">Pindahkan</button>
    <button onclick="hapus()">Hapus</button>
  </div>

  <script>
    let selectedId = null;
    let selectedType = null;

    document.querySelectorAll('.file-card').forEach(card => {
      card.addEventListener('contextmenu', e => {
        e.preventDefault();
        selectedId = card.dataset.id;
        selectedType = card.dataset.type;

        const menu = document.getElementById('context-menu');
        menu.style.top = e.pageY + 'px';
        menu.style.left = e.pageX + 'px';
        menu.style.display = 'block';
      });
    });

    window.addEventListener('click', () => {
      document.getElementById('context-menu').style.display = 'none';
    });

    function lihatDetail() {
      window.location.href = `Detail.php?type=${selectedType}&id=${selectedId}`;
    }

    function pindahkan() {
      window.location.href = `Pindah.php?type=${selectedType}&id=${selectedId}`;
    }

    function hapus() {
      if (confirm('Yakin ingin menghapus?')) {
        window.location.href = `Hapus.php?type=${selectedType}&id=${selectedId}`;
      }
    }
  </script>
</body>
</html>
