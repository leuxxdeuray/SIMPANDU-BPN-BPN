<?php
$conn = new mysqli("localhost", "root", "", "bpn_db");
if ($conn->connect_error) die("Koneksi gagal: " . $conn->connect_error);

session_start();
$username = $_SESSION['username'] ?? '';
$user = $conn->query("SELECT * FROM users WHERE username = '$username'")->fetch_assoc();
$bidang = $user['bidang'] ?? '';

// PROSES SAAT TOMBOL SIMPAN DITEKAN
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kembalikan_id'])) {
  $id = $_POST['kembalikan_id'];
  $nama_pengembali = $_POST['nama_pengembali'] ?? '';
  $file_pengembalian = '';

  if (isset($_FILES['file_pengembalian']) && $_FILES['file_pengembalian']['error'] == 0) {
    $namaFile = basename($_FILES['file_pengembalian']['name']);
    $tujuan = '../uploads/' . $namaFile;
    if (move_uploaded_file($_FILES['file_pengembalian']['tmp_name'], $tujuan)) {
      $file_pengembalian = $namaFile;
    }
  }

  $stmt = $conn->prepare("UPDATE peminjaman SET status = 'Menunggu Konfirmasi', nama_pengembali = ?, dasar_pengembalian = ? WHERE id = ?");
  $stmt->bind_param("ssi", $nama_pengembali, $file_pengembalian, $id);
  $stmt->execute();
  $stmt->close();

  header("Location: PinjamanSaya.php");
  exit;
}

// PAGINASI & QUERY
$tanggalFilter = $_GET['tanggal'] ?? '';
$page = max((int)($_GET['page'] ?? 1), 1);
$limit = 20;
$offset = ($page - 1) * $limit;
$filterQuery = $tanggalFilter ? "AND tanggal = '$tanggalFilter'" : "";

$query = "SELECT * FROM peminjaman WHERE bidang = '$bidang' $filterQuery ORDER BY tanggal DESC LIMIT $limit OFFSET $offset";
$data = $conn->query($query);
$countQuery = "SELECT COUNT(*) as total FROM peminjaman WHERE bidang = '$bidang' $filterQuery";
$totalData = $conn->query($countQuery)->fetch_assoc()['total'];
$totalPages = ceil($totalData / $limit);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pinjaman Saya</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans&display=swap');
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'DM Sans', sans-serif; }

    body {
      background: url('../asset/bg3-user.png') no-repeat center center fixed;
      background-size: cover;
      padding: 40px;
      color: #003E69;
    }

    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 40px;
    }

    nav {
      display: flex;
      gap: 20px;
    }

    nav a {
      padding: 8px 16px;
      border-radius: 20px;
      font-weight: bold;
      color: #003E69;
      text-decoration: none;
    }

    nav a.active {
      background-color: white;
      box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }

    h1 {
      font-size: 36px;
      font-weight: bold;
      margin-bottom: 20px;
    }

    .search-bar {
      margin-bottom: 30px;
    }

    .search-bar input[type="date"] {
      padding: 10px;
      border-radius: 6px;
      border: 1px solid #ccc;
      margin-right: 10px;
    }

    .search-bar button {
      padding: 10px 20px;
      border-radius: 6px;
      background-color: #003E69;
      color: #fff;
      border: none;
      cursor: pointer;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    th, td {
      padding: 16px;
      text-align: left;
    }

    th {
      background: #000;
      color: #fff;
    }

    tr:nth-child(even) {
      background: #f5f5f5;
    }

    .btn-detail {
      background-color: #FFD700;
      padding: 10px;
      border-radius: 8px;
      cursor: pointer;
      display: inline-block;
    }

    .aksi-icon {
      width: 18px;
      height: 18px;
      vertical-align: middle;
    }

    .pagination {
      margin-top: 20px;
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
    }

    .pagination a {
      padding: 8px 16px;
      background-color: white;
      border: 1px solid #003E69;
      color: #003E69;
      border-radius: 6px;
      text-decoration: none;
    }

    .pagination a.active {
      background-color: #003E69;
      color: white;
    }

    .popup-overlay {
      display: none;
      position: fixed;
      top: 0; left: 0;
      width: 100vw; height: 100vh;
      background: rgba(0,0,0,0.4);
      justify-content: center;
      align-items: center;
      z-index: 999;
    }

    .popup-box {
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      width: 400px;
      max-width: 90%;
      box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    }

    .popup-box h3 {
      margin-bottom: 20px;
      color: #003E69;
    }

    .popup-box p {
      margin: 10px 0;
      font-size: 15px;
    }

    .close-btn {
      margin-top: 20px;
      background: #003E69;
      color: #fff;
      border: none;
      padding: 10px 20px;
      border-radius: 6px;
      cursor: pointer;
    }
  </style>
</head>
<body>

<header>
  <img src="../asset/Logo2.png" style="height: 60px;" alt="Logo">
  <nav>
    <a href="Home-User.php">Home</a>
    <a href="PinjamDokumen.php">Pinjam Dokumen</a>
    <a href="PinjamanSaya.php" class="active">Pinjaman Saya</a>
  </nav>
</header>

<a href="../Logout.php" style="
  position: fixed;
  bottom: 20px;
  left: 20px;
  background-color: #003E69;
  color: white;
  padding: 10px 20px;
  border-radius: 8px;
  text-decoration: none;
  font-weight: bold;
  z-index: 1000;
  box-shadow: 0 2px 6px rgba(0,0,0,0.3);
">
  Logout
</a>


<h1>Daftar Pinjaman Saya</h1>

<div class="search-bar">
  <form method="get">
    <input type="date" name="tanggal" value="<?= htmlspecialchars($tanggalFilter) ?>">
    <button type="submit">Cari</button>
  </form>
</div>

<table>
  <tr>
    <th>No</th>
    <th>Nama Peminjam</th>
    <th>Tanggal Peminjaman</th>
    <th>Status</th>
    <th>Detail</th>
  </tr>
  <?php
  $no = $offset + 1;
  $data->data_seek(0);
  while ($row = $data->fetch_assoc()):
  ?>
  <tr>
    <td><?= $no++ ?></td>
    <td><strong><?= htmlspecialchars($row['nama_peminjam']) ?></strong></td>
    <td><?= date('d-m-Y', strtotime($row['tanggal'])) ?></td>
    <td>
      <?php if ($row['status'] == 'Menunggu Konfirmasi'): ?>
        <span style="color:red; font-style:italic;">Menunggu Konfirmasi</span>
      <?php else: ?>
        <?= htmlspecialchars($row['status']) ?>
      <?php endif; ?>
    </td>
    <td>
      <span class="btn-detail" onclick='showDetail(<?= json_encode($row) ?>)'>
        <img src="../asset/detail.png" class="aksi-icon"> Detail
      </span>
      <?php if ($row['status'] == 'Dipinjam'): ?>
        <span class="btn-detail" style="background-color:#00C853" onclick="showReturnPopup(<?= $row['id'] ?>)">
          Kembalikan
        </span>
      <?php endif; ?>
    </td>
  </tr>
  <?php endwhile; ?>
</table>

<!-- Pagination -->
<div class="pagination">
  <?php for ($i = 1; $i <= $totalPages; $i++): ?>
    <a href="?page=<?= $i ?>&tanggal=<?= urlencode($tanggalFilter) ?>" class="<?= $i === $page ? 'active' : '' ?>">
      <?= $i ?>
    </a>
  <?php endfor; ?>
</div>

<!-- Popup -->
<div class="popup-overlay" id="popup">
  <div class="popup-box" id="popup-content">
    <h3>Detail Pinjaman</h3>
    <div id="detail-content"></div>
    <button class="close-btn" onclick="closePopup()">Tutup</button>
  </div>
</div>

<script>
function showDetail(data) {
  const isi = `
    <p><strong>Dokumen:</strong> ${data.dokumen}</p>
    <p><strong>Tanggal:</strong> ${data.tanggal}</p>
    <p><strong>Bidang:</strong> ${data.bidang}</p>
    <p><strong>Alasan:</strong> ${data.alasan}</p>
    <p><strong>Arsip:</strong> ${data.arsip}</p>
    <p><strong>Jenis:</strong> ${data.jenis}</p>
    <p><strong>Status:</strong> ${data.status}</p>
  `;
  document.getElementById('detail-content').innerHTML = isi;
  document.getElementById('popup').style.display = 'flex';
}

function closePopup() {
  document.getElementById('popup').style.display = 'none';
}

function showReturnPopup(id) {
  const formHtml = `
    <h3>Form Pengembalian</h3>
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="kembalikan_id" value="${id}">
      <label>Nama Pengembali:</label>
      <input type="text" name="nama_pengembali" required>
      <label><br>File Dasar Pengembalian:</label>
      <input type="file" name="file_pengembalian" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" required>
      <div style="margin-top: 20px; display: flex; gap: 10px;">
        <button type="submit" class="close-btn">Simpan</button>
        <a href="PinjamanSaya.php" class="close-btn" style="text-align:center; text-decoration:none;">Batal</a>
      </div>
    </form>
  `;
  document.getElementById('popup-content').innerHTML = formHtml;
  document.getElementById('popup').style.display = 'flex';
}
</script>

</body>
</html>
