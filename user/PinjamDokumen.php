<?php
$conn = new mysqli("localhost", "root", "", "bpn_db");
if ($conn->connect_error) {
  die("Koneksi gagal: " . $conn->connect_error);
}

session_start();
$username = $_SESSION['username'] ?? '';
$user = $conn->query("SELECT * FROM users WHERE username = '$username'")->fetch_assoc();
$bidang_user = $user['bidang'] ?? '';

$arsip_tersedia = ['Warkah', 'SK', 'PBT'];
$current_page = 'pinjam';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama_peminjam = $_POST['nama_peminjam'] ?? '';
  $tanggal = date('Y-m-d');
  $bidang = $_POST['bidang'] ?? '';
  $alasan = $_POST['alasan'] ?? '';
  $jenis_array = $_POST['jenis_list'] ?? [];
  $jenis = implode(', ', $jenis_array);
  $status = 'Dipinjam';

  $dokumen = '';
  if (isset($_FILES['file_dasar']) && $_FILES['file_dasar']['error'] == 0) {
    $namaFile = basename($_FILES['file_dasar']['name']);
    $tujuan = '../uploads/' . $namaFile;
    if (move_uploaded_file($_FILES['file_dasar']['tmp_name'], $tujuan)) {
      $dokumen = $namaFile;
    }
  }

  $arsip_dummy = "-";
  $stmt = $conn->prepare("INSERT INTO peminjaman (nama_peminjam, dokumen, tanggal, bidang, alasan, arsip, jenis, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("ssssssss", $nama_peminjam, $dokumen, $tanggal, $bidang, $alasan, $arsip_dummy, $jenis, $status);
  $stmt->execute();
  $stmt->close();

  header("Location: PinjamanSaya.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pinjam Dokumen</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans&display=swap');
    * { margin: 0; padding: 0; font-family: 'DM Sans', sans-serif; box-sizing: border-box; }
    body {
      background: url('../asset/bg3-user.png') no-repeat center center fixed;
      background-size: cover;
      min-height: 100vh;
      padding: 40px;
      color: #003E69;
    }

    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 40px;
    }

    .logo { display: flex; gap: 20px; }

    nav {
      display: flex;
      gap: 20px;
    }

    nav a {
      padding: 8px 18px;
      border-radius: 20px;
      font-weight: bold;
      color: #003E69;
      text-decoration: none;
      transition: background 0.3s;
    }

    nav a.active {
      background-color: #ffffff;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.15);
    }

    h1 {
      font-size: 40px;
      font-weight: 800;
      margin-bottom: 10px;
    }

    h2 {
      font-size: 22px;
      font-weight: bold;
      margin-bottom: 30px;
    }

    form {
      width: 100%;
      max-width: 1100px;
      background: rgba(255, 255, 255, 0.95);
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    label {
      display: block;
      font-weight: 600;
      margin-bottom: 8px;
    }

    input[type="text"], select, textarea {
      width: 100%;
      padding: 12px;
      border: 1px solid #aaa;
      border-radius: 6px;
      margin-bottom: 20px;
      font-size: 16px;
    }

    input[type="file"] {
      margin-top: 10px;
      margin-bottom: 20px;
    }

    textarea {
      resize: vertical;
      height: 100px;
    }

    .arsip-row {
      display: flex;
      gap: 12px;
      margin-bottom: 20px;
    }

    .arsip-row select,
    .arsip-row input[type="text"] {
      flex: 1;
    }

    .arsip-row button {
      background-color: #003E69;
      color: white;
      border: none;
      padding: 10px 16px;
      border-radius: 8px;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.3s;
    }

    .arsip-row button:hover {
      background-color: #00284a;
    }

    .submit-btn {
      background-color: #FFE200;
      color: #003E69;
      border: none;
      padding: 14px 30px;
      border-radius: 12px;
      font-weight: bold;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s;
    }

    .submit-btn:hover { opacity: 0.9; }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 20px;
    }

    table, th, td {
      border: 1px solid #ccc;
    }

    th, td {
      padding: 10px;
      text-align: left;
    }

    th {
      background-color: #003E69;
      color: white;
    }

    button.hapus-btn {
      background: red;
      color: white;
      border: none;
      padding: 5px 10px;
      border-radius: 6px;
      cursor: pointer;
    }

    @media (max-width: 768px) {
      .arsip-row { flex-direction: column; }
      header { flex-direction: column; gap: 20px; }
      form { padding: 20px; }
    }
  </style>
</head>
<body>

<header>
  <div class="logo">
    <img src="../asset/Logo2.png" alt="Logo" style="height: 60px;">
  </div>
  <nav>
    <a href="Home-User.php" class="<?= ($current_page === 'home') ? 'active' : '' ?>">Home</a>
    <a href="PinjamDokumen.php" class="<?= ($current_page === 'pinjam') ? 'active' : '' ?>">Pinjam Dokumen</a>
    <a href="PinjamanSaya.php" class="<?= ($current_page === 'saya') ? 'active' : '' ?>">Pinjaman Saya</a>
  </nav>
</header>

<main>
  <h1>Pinjam Dokumen</h1>
  <h2>Form Pengisian Data Peminjam Warkah</h2>

  <form method="POST" enctype="multipart/form-data">
    <label>Nama Peminjam</label>
    <input type="text" name="nama_peminjam" required>

    <label>File Dasar Peminjaman</label>
    <input type="file" name="file_dasar" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" required>

    <label>Tanggal Peminjam</label>
    <input type="text" value="<?= date('l, j F Y'); ?>" disabled>

    <label>Bidang Peminjam</label>
    <input type="text" name="bidang" value="<?= htmlspecialchars($bidang_user); ?>" readonly>

    <label>Alasan Peminjaman</label>
    <textarea name="alasan" required></textarea>

    <label>Arsip & Nomor Dokumen</label>
    <div class="arsip-row">
      <select id="arsipSelect">
        <option value="">Pilih Arsip</option>
        <?php foreach($arsip_tersedia as $arsip): ?>
          <option value="<?= $arsip ?>"><?= $arsip ?></option>
        <?php endforeach; ?>
      </select>
      <input type="text" id="nomorInput" placeholder="Nama/Nomor Dokumen">
      <button type="button" onclick="tambahJenis()">Tambah</button>
    </div>

    <table id="jenisTable">
      <thead><tr><th>Jenis Dokumen</th><th>Aksi</th></tr></thead>
      <tbody></tbody>
    </table>

    <div id="jenisInputs"></div>

    <button type="submit" class="submit-btn">Simpan</button>
  </form>
</main>

<script>
function tambahJenis() {
  const arsip = document.getElementById('arsipSelect').value;
  const nomor = document.getElementById('nomorInput').value;
  if (!arsip || !nomor) return alert('Harap isi arsip dan nomor dokumen');
  const jenis = arsip + ' - ' + nomor;
  const row = document.createElement('tr');
  row.innerHTML = `
    <td>${jenis}</td>
    <td><button type="button" class="hapus-btn" onclick="hapusRow(this)">Hapus</button></td>
  `;
  document.querySelector('#jenisTable tbody').appendChild(row);
  const hiddenInput = document.createElement('input');
  hiddenInput.type = 'hidden';
  hiddenInput.name = 'jenis_list[]';
  hiddenInput.value = jenis;
  document.getElementById('jenisInputs').appendChild(hiddenInput);
  document.getElementById('nomorInput').value = '';
}
function hapusRow(button) {
  const row = button.closest('tr');
  const jenisText = row.querySelector('td').innerText;
  document.querySelectorAll('input[name="jenis_list[]"]').forEach(input => {
    if (input.value === jenisText) input.remove();
  });
  row.remove();
}
</script>

</body>
</html>
