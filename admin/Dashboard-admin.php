<?php
// File: C:\xampp\htdocs\SIMSU-BPN\admin\Dashboard-admin.php

// Koneksi ke database
$conn = new mysqli("localhost", "root", "", "bpn_db");
if ($conn->connect_error) {
  die("Koneksi gagal: " . $conn->connect_error);
}

$search = $_GET['search'] ?? '';
$searchResult = [];
$searching = false;

if (!empty($search)) {
  $searching = true;
  // Ambil semua folder dan file dengan nama mirip
  $stmt = $conn->prepare("SELECT id, nama_folder FROM folders WHERE nama_folder LIKE CONCAT('%', ?, '%')");
  $stmt->bind_param("s", $search);
  $stmt->execute();
  $searchFolders = $stmt->get_result();

  $stmt = $conn->prepare("SELECT id, nama_file FROM files WHERE nama_file LIKE CONCAT('%', ?, '%')");
  $stmt->bind_param("s", $search);
  $stmt->execute();
  $searchFiles = $stmt->get_result();

  if ($searchFolders->num_rows > 0 || $searchFiles->num_rows > 0) {
    while ($row = $searchFolders->fetch_assoc()) {
      $searchResult[] = [
        'type' => 'folder',
        'id' => $row['id'],
        'name' => $row['nama_folder']
      ];
    }
    while ($row = $searchFiles->fetch_assoc()) {
      $searchResult[] = [
        'type' => 'file',
        'id' => $row['id'],
        'name' => $row['nama_file']
      ];
    }
  }
}

if (!$searching) {
  // Tampilkan folder root saja jika tidak mencari
  $result = $conn->query("SELECT * FROM folders WHERE parent_id IS NULL ORDER BY id DESC");
}
?>
<?php include 'TombolLogOut.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin</title>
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
      flex-shrink: 0;
    }
    .sidebar img.logo { width: 129px; margin-right: 30px; }
    .sidebar h2 { font-size: 32px; font-weight: bold; margin: 30px 0 20px 0; }
    .nav-link {
      margin: 10px 0;
      font-size: 16px;
      font-weight: 700;
      text-decoration: none;
      color: #003E69;
      transition: 0.3s;
    }
    .nav-link:hover { text-decoration: underline; }

    .main {
      flex: 1;
      background-color: #fff;
      padding: 40px;
      position: relative;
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

    .search-bar {
      margin-bottom: 20px;
    }

    .search-bar input {
      padding: 6px 10px;
      border-radius: 4px;
      border: 1px solid #ccc;
      font-size: 16px;
    }

    .search-bar button {
      padding: 6px 12px;
      border-radius: 4px;
      background-color: #003E69;
      color: white;
      font-weight: bold;
      border: none;
      cursor: pointer;
      margin-left: 8px;
    }

    .add-button {
      position: absolute;
      top: 100px;
      right: 40px;
      background: url('../asset/add.png') no-repeat center center;
      background-size: cover;
      width: 41px;
      height: 41px;
      display: inline-block;
      cursor: pointer;
      text-decoration: none;
    }

    .folder-list {
      margin-top: 20px;
      padding: 10px;
      font-weight: bold;
      color: #555;
      display: flex;
      flex-wrap: wrap;
      gap: 30px;
    }

    .folder-card {
      background-color: white;
      border-radius: 12px;
      width: 172px;
      text-align: center;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      padding: 10px;
    }

    .folder-card img {
      width: 150px;
      height: 150px;
      object-fit: contain;
      margin-bottom: 10px;
    }

    .folder-card span {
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
    <h1>Dokumen Saya</h1>
    <div class="breadcrumb">Dashboard &gt; Dokumen Saya</div>

    <form class="search-bar" method="GET">
      <input type="text" name="search" placeholder="Cari folder atau file..." value="<?= htmlspecialchars($search) ?>">
      <button type="submit">Cari</button>
      <?php if ($searching): ?>
        <a href="Dashboard-admin.php" style="margin-left: 10px; font-size: 14px; text-decoration: underline; color: #888;">Batalkan Pencarian</a>
      <?php endif; ?>
    </form>

    <a href="Tambah-Dokumen.php" class="add-button" title="Tambah Dokumen"></a>

    <div class="folder-list">
      <?php if ($searching): ?>
        <?php if (empty($searchResult)): ?>
          <p style="color: red; font-weight: bold;">Folder atau file tidak ditemukan.</p>
        <?php else: ?>
          <?php foreach ($searchResult as $item): ?>
            <?php if ($item['type'] === 'folder'): ?>
              <a href="folder.php?id=<?= $item['id'] ?>" style="text-decoration: none;">
                <div class="folder-card">
                  <img src="../asset/Folder.png" alt="Folder">
                  <span><?= htmlspecialchars($item['name']) ?></span>
                </div>
              </a>
            <?php else: ?>
              <a href="file.php?id=<?= $item['id'] ?>" style="text-decoration: none;">
                <div class="folder-card">
                  <img src="../asset/File.png" alt="File">
                  <span><?= htmlspecialchars($item['name']) ?></span>
                </div>
              </a>
            <?php endif; ?>
          <?php endforeach; ?>
        <?php endif; ?>
      <?php else: ?>
        <?php while($row = $result->fetch_assoc()): ?>
          <a href="folder.php?id=<?php echo $row['id']; ?>" style="text-decoration: none;">
            <div class="folder-card" data-id="<?php echo $row['id']; ?>" data-type="folder">
              <img src="../asset/Folder.png" alt="Folder">
              <span><?php echo htmlspecialchars($row['nama_folder']); ?></span>
            </div>
          </a>
        <?php endwhile; ?>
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

    document.querySelectorAll('.folder-card').forEach(card => {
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
