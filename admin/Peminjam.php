<?php
$conn = new mysqli("localhost", "root", "", "bpn_db");
if ($conn->connect_error) {
  die("Koneksi gagal: " . $conn->connect_error);
}

// Proses konfirmasi pengembalian
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['konfirmasi_id'])) {
  $konfirmasi_id = intval($_POST['konfirmasi_id']);
  $tanggal_hari_ini = date('Y-m-d');
  $conn->query("UPDATE peminjaman SET status = 'Dikembalikan', tanggal_pengembalian = '$tanggal_hari_ini' WHERE id = $konfirmasi_id");
  echo json_encode(['success' => true]);
  exit;
}

// Proses pencarian, filter & pagination
$cari = $_GET['cari'] ?? '';
$tanggal_filter = $_GET['tanggal'] ?? '';

$page = max(1, intval($_GET['page'] ?? 1));
$limit = 20;
$offset = ($page - 1) * $limit;
$sql_base = "FROM peminjaman WHERE (
  dokumen LIKE '%$cari%' OR
  nama_peminjam LIKE '%$cari%' OR
  status LIKE '%$cari%' OR
  bidang LIKE '%$cari%' OR
  alasan LIKE '%$cari%' OR
  arsip LIKE '%$cari%' OR
  jenis LIKE '%$cari%'
)";


if (!empty($tanggal_filter)) {
  $sql_base .= " AND tanggal = '$tanggal_filter'";
}

$count_result = $conn->query("SELECT COUNT(*) as total $sql_base")->fetch_assoc();
$total_rows = $count_result['total'];
$total_pages = ceil($total_rows / $limit);

$peminjams = $conn->query("SELECT * $sql_base ORDER BY tanggal DESC LIMIT $limit OFFSET $offset");
?>
<?php include 'TombolLogOut.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Peminjam</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans&display=swap');
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'DM Sans', sans-serif; }
    html, body { height: 100vh; overflow: hidden; }
    .container { display: flex; height: 100vh; overflow: hidden; }
    .sidebar {
      width: 300px;
      background: url('../asset/bg3.png') no-repeat center center;
      background-size: cover;
      color: #003E69;
      padding: 30px 20px;
      display: flex;
      flex-direction: column;
      position: fixed;
      height: 100vh;
    }
    .sidebar img.logo { width: 129px; }
    .sidebar h2 { font-size: 32px; font-weight: bold; margin: 30px 0 20px; }
    .nav-link { margin: 10px 0; font-size: 16px; font-weight: 700; color: #003E69; text-decoration: none; }
    .main {
      margin-left: 300px;
      flex: 1;
      background-color: #fff;
      padding: 40px;
      height: 100vh;
      overflow-y: auto;
    }
    h1 { font-size: 40px; color: #003E69; margin-bottom: 30px; }
    .search-sort { display: flex; justify-content: space-between; margin-bottom: 20px; }
    .search-sort form { display: flex; gap: 10px; flex-wrap: wrap; }
    .search-sort input, .search-sort select, .search-sort button {
      padding: 6px 10px;
      border-radius: 4px;
      border: 1px solid #ccc;
    }
    table { width: 100%; border-collapse: collapse; }
    th, td { padding: 15px; text-align: left; }
    th { background-color: #003E69; color: white; }
    tr:nth-child(even) { background-color: #f2f2f2; }
    .aksi-card {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
    }
    .aksi-item {
      display: flex;
      flex-direction: column;
      align-items: center;
      background: #f9f9f9;
      padding: 5px;
      border-radius: 8px;
      cursor: pointer;
    }
    .aksi-item:hover { background: #e0e0e0; }
    .aksi-item img { width: 24px; height: 24px; }
    .aksi-item span { font-size: 11px; color: #444; margin-top: 4px; font-weight: 600; }
    .pagination { margin-top: 20px; display: flex; gap: 8px; flex-wrap: wrap; }
    .pagination a {
      padding: 6px 12px;
      background: #f0f0f0;
      border-radius: 4px;
      text-decoration: none;
      color: #003E69;
      font-weight: bold;
    }
    .pagination a.active { background: #003E69; color: white; }
    .popup-overlay {
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.4);
      display: none;
      justify-content: center;
      align-items: center;
      z-index: 999;
    }
    .popup {
      background: white;
      padding: 20px;
      border-radius: 10px;
      min-width: 400px;
    }
  </style>
</head>
<body>
<div class="container">
  <div class="sidebar">
    <img src="../asset/Logo.png" class="logo" alt="Logo">
    <h2>Dashboard</h2>
    <a href="Dashboard-admin.php" class="nav-link">Dokumen Saya</a>
    <a href="Peminjam.php" class="nav-link">Daftar Peminjam</a>
    <a href="TambahPeminjam.php" class="nav-link">Tambah Peminjam</a>
  </div>
  <div class="main">
    <h1>Daftar Peminjam</h1>
    <div class="search-sort">
      <form method="GET">
        <input type="text" name="cari" placeholder="Cari Peminjam..." value="<?= htmlspecialchars($cari) ?>">
        <input type="date" name="tanggal" value="<?= htmlspecialchars($tanggal_filter) ?>">
        <button type="submit">Filter</button>
      </form>
    </div>
    <table>
      <thead>
        <tr>
          <th>No</th>
          <th>Nama Peminjam</th>
          <th>Tanggal Peminjam</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no = $offset + 1; while($row = $peminjams->fetch_assoc()): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= htmlspecialchars($row['nama_peminjam']) ?></td>
          <td><?= date('l, j F Y', strtotime($row['tanggal'])) ?></td>
          <td><?= htmlspecialchars($row['status']) ?></td>
          <td>
            <div class="aksi-card">
              <div class="aksi-item" onclick='showDetail(<?= json_encode($row) ?>)'>
                <img src="../asset/detail.png" alt="Detail">
                <span>Detail</span>
              </div>
              <div class="aksi-item" onclick='showEdit(<?= json_encode($row) ?>)'>
                <img src="../asset/edit.png" alt="Edit">
                <span>Edit</span>
              </div>
              <div class="aksi-item" onclick='showKonfirmasi(<?= json_encode($row) ?>)'>
                <img src="../asset/konfirmasi.png" alt="Konfirmasi">
                <span>Konfirmasi</span>
              </div>
              <div class="aksi-item" onclick='hapusData(<?= $row['id'] ?>)'>
                <img src="../asset/hapus.png" alt="Hapus">
                <span>Hapus</span>
              </div>
            </div>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
    <div class="pagination">
      <?php for ($i = 1; $i <= $total_pages; $i++): ?>
        <a href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>" class="<?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
      <?php endfor; ?>
    </div>
  </div>
</div>
<!-- POPUP KONFIRMASI -->
<div class="popup-overlay" id="popup-konfirmasi">
  <div class="popup">
    <h3>Konfirmasi Pengembalian</h3>
    <div id="konfirmasi-content"></div>
    <div style="text-align: right; margin-top: 15px;">
      <button onclick="closePopup('popup-konfirmasi')">Batal</button>
      <button onclick="submitKonfirmasi()">Konfirmasi</button>
    </div>
  </div>
</div>
<!-- POPUP DETAIL -->
<div class="popup-overlay" id="popup-detail">
  <div class="popup">
    <h3>Detail Peminjam</h3>
    <div id="detail-content"></div>
    <div style="text-align: right; margin-top: 15px;">
      <button onclick="closePopup('popup-detail')">Tutup</button>
    </div>
  </div>
</div>
<!-- POPUP EDIT -->
<div class="popup-overlay" id="popup-edit">
  <div class="popup">
    <h3>Edit Peminjaman</h3>
    <form method="POST" action="EditPeminjam.php">
      <input type="hidden" name="id" id="edit-id">
      <input type="text" name="nama_peminjam" id="edit-nama" placeholder="Nama Peminjam" style="width: 100%; margin: 5px 0;">
      <input type="text" name="dokumen" id="edit-dokumen" placeholder="Dokumen" style="width: 100%; margin: 5px 0;">
      <input type="text" name="bidang" id="edit-bidang" placeholder="Bidang" style="width: 100%; margin: 5px 0;">
      <textarea name="alasan" id="edit-alasan" placeholder="Alasan" style="width: 100%; margin: 5px 0;"></textarea>
      <input type="text" name="arsip" id="edit-arsip" placeholder="Arsip" style="width: 100%; margin: 5px 0;">
      <input type="text" name="jenis" id="edit-jenis" placeholder="Jenis" style="width: 100%; margin: 5px 0;">
      <div style="text-align: right; margin-top: 15px;">
        <button type="button" onclick="closePopup('popup-edit')">Batal</button>
        <button type="submit">Simpan</button>
      </div>
    </form>
  </div>
</div>
<script>
let konfirmasiId = null;
function showKonfirmasi(data) {
  konfirmasiId = data.id;
  const fileLink = data.dokumen ? `<a href='../uploads/${data.dokumen}' target='_blank'>Lihat File</a>` : '-';
  document.getElementById('konfirmasi-content').innerHTML = `
    <p><strong>Nama Pengembali:</strong> ${data.nama_peminjam}</p>
    <p><strong>Dasar Peminjaman:</strong> ${fileLink}</p>
  `;
  document.getElementById('popup-konfirmasi').style.display = 'flex';
}
function submitKonfirmasi() {
  fetch('', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `konfirmasi_id=${konfirmasiId}`
  }).then(res => res.json()).then(data => {
    if (data.success) location.reload();
  });
}
function closePopup(id) {
  document.getElementById(id).style.display = 'none';
}
function showDetail(data) {
  const fileLink = data.dokumen ? `<a href='../uploads/${data.dokumen}' target='_blank'>Lihat File</a>` : '-';
  document.getElementById('detail-content').innerHTML = `
    <p><strong>Nama:</strong> ${data.nama_peminjam}</p>
    <p><strong>Dokumen:</strong> ${data.dokumen}</p>
    <p><strong>Tanggal:</strong> ${data.tanggal}</p>
    <p><strong>Bidang:</strong> ${data.bidang}</p>
    <p><strong>Alasan:</strong> ${data.alasan}</p>
    <p><strong>Arsip:</strong> ${data.arsip}</p>
    <p><strong>Jenis:</strong> ${data.jenis}</p>
    <p><strong>Status:</strong> ${data.status}</p>
    <p><strong>Tanggal Pengembalian:</strong> ${data.tanggal_pengembalian || '-'}</p>
    <p><strong>Dasar Peminjaman:</strong> ${fileLink}</p>
  `;
  document.getElementById('popup-detail').style.display = 'flex';
}
function showEdit(data) {
  document.getElementById('edit-id').value = data.id;
  document.getElementById('edit-nama').value = data.nama_peminjam;
  document.getElementById('edit-dokumen').value = data.dokumen;
  document.getElementById('edit-bidang').value = data.bidang;
  document.getElementById('edit-alasan').value = data.alasan;
  document.getElementById('edit-arsip').value = data.arsip;
  document.getElementById('edit-jenis').value = data.jenis;
  document.getElementById('popup-edit').style.display = 'flex';
}
function hapusData(id) {
  if (confirm("Yakin ingin menghapus data ini?")) {
    window.location.href = 'HapusPeminjam.php?id=' + id;
  }
}
</script>
</body>
</html>
