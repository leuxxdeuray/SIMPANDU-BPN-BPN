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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $tanggal = date('Y-m-d');
  $bidang = $_POST['bidang'] ?? '';
  $alasan = $_POST['alasan'] ?? '';
  $nama_peminjam = $_POST['nama_peminjam'] ?? '';

  $jenis_array = $_POST['jenis_list'] ?? [];

  // Gabungkan jenis menjadi satu string
  $jenis = implode(', ', $jenis_array);

  $status = 'Dipinjam';

  // Simpan file dasar peminjam
  $dokumen = '';
  if (isset($_FILES['dokumen']) && $_FILES['dokumen']['error'] == 0) {
    $namaFile = basename($_FILES['dokumen']['name']);
    $tujuan = '../uploads/' . $namaFile;
    if (move_uploaded_file($_FILES['dokumen']['tmp_name'], $tujuan)) {
      $dokumen = $namaFile;
    }
  }

  $stmt = $conn->prepare("INSERT INTO peminjaman (dokumen, tanggal, bidang, alasan, arsip, jenis, status, nama_peminjam) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
  $arsip_dummy = "-";
  $stmt->bind_param("ssssssss", $dokumen, $tanggal, $bidang, $alasan, $arsip_dummy, $jenis, $status, $nama_peminjam);
  $stmt->execute();
  $stmt->close();

  header("Location: Peminjam.php");
  exit;
}
?>

<?php include 'TombolLogOut.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Peminjam</title>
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

    h1 { font-size: 40px; color: #003E69; margin-bottom: 10px; }
    h3 { font-size: 20px; margin-bottom: 20px; }
    label { display: block; margin-bottom: 10px; font-weight: bold; }
    input[type="text"], select, textarea {
      width: 100%; padding: 10px; margin-bottom: 20px;
      border: 1px solid #ccc; border-radius: 6px;
    }

    textarea { resize: vertical; min-height: 80px; }
    .form-group { margin-bottom: 20px; }

    .submit-btn {
      background-color: #FFD700;
      border: none;
      padding: 10px 30px;
      border-radius: 20px;
      font-weight: bold;
      color: #000;
      cursor: pointer;
      box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }

    .row {
      display: flex;
      gap: 10px;
      margin-bottom: 10px;
    }

    .row input[type="text"]::placeholder {
      color: #888;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }

    table, th, td {
      border: 1px solid #ccc;
    }

    th, td {
      padding: 8px;
      text-align: left;
    }

    .add-btn {
      background: #003E69;
      color: #fff;
      padding: 10px 20px;
      border: none;
      border-radius: 10px;
      cursor: pointer;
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
    <h1>Tambah Peminjam</h1>
    <h3>Form Pengisian Data Peminjam Warkah</h3>

    <form method="POST" enctype="multipart/form-data" id="formPeminjam">
      <div class="form-group">
        <label>Dasar Peminjaman (Upload File)</label>
        <input type="file" name="dokumen" required>
      </div>

      <div class="form-group">
        <label>Nama Peminjam</label>
        <input type="text" name="nama_peminjam" required>
        </div>

      <div class="form-group">
        <label>Tanggal Peminjam</label>
        <input type="text" value="<?php echo date('l, j F Y'); ?>" disabled>
      </div>

      <div class="form-group">
        <label>Bidang Peminjam</label>
        <select name="bidang" required>
          <option value="">Pilih Bidang</option>
          <option value="BIDANG I - Survei dan Pemetaan">BIDANG I - Survei dan Pemetaan</option>
          <option value="BIDANG II - Penetapan Hak dan Pendaftaran">BIDANG II - Penetapan Hak dan Pendaftaran</option>
          <option value="BIDANG III - Penataan dan Pemberdayaan">BIDANG III - Penataan dan Pemberdayaan</option>
          <option value="BIDANG IV -  Bidang Pengadaan Tanah dan Pengembangan">BIDANG IV -  Bidang Pengadaan Tanah dan Pengembangan</option>
          <option value="BIDANG V - Pengendalian dan Penanganan Sengketa">BIDANG V - Pengendalian dan Penanganan Sengketa</option>
        </select>
      </div>

      <div class="form-group">
        <label>Alasan Peminjaman</label>
        <textarea name="alasan" required></textarea>
      </div>

      <div class="form-group">
        <label>Arsip & Nomor Dokumen</label>
        <div class="row">
          <select id="arsipSelect">
            <option value="">Pilih Arsip</option>
            <?php foreach($arsip_tersedia as $arsip): ?>
              <option value="<?php echo $arsip; ?>"><?php echo $arsip; ?></option>
            <?php endforeach; ?>
          </select>
          <input type="text" id="nomorInput" placeholder="Nama/Nomor Dokumen">
          <button type="button" class="add-btn" onclick="tambahJenis()">Tambah</button>
        </div>

        <table id="jenisTable">
          <thead>
            <tr>
              <th>Jenis Dokumen</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>

      <!-- Hidden inputs to submit jenis array -->
      <div id="jenisInputs"></div>

      <button type="submit" class="submit-btn">Simpan</button>
    </form>
  </div>
</div>

<script>
  function tambahJenis() {
    const arsip = document.getElementById('arsipSelect').value;
    const nomor = document.getElementById('nomorInput').value;
    if (!arsip || !nomor) return alert('Harap isi arsip dan nomor dokumen');

    const jenis = arsip + ' - ' + nomor;

    const table = document.getElementById('jenisTable').querySelector('tbody');
    const row = document.createElement('tr');

    row.innerHTML = `
      <td>${jenis}</td>
      <td><button type="button" onclick="hapusRow(this)">Hapus</button></td>
    `;
    table.appendChild(row);

    // Tambahkan hidden input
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

    // Hapus hidden input yang cocok
    document.querySelectorAll('input[name="jenis_list[]"]').forEach(input => {
      if (input.value === jenisText) input.remove();
    });

    row.remove();
  }
</script>
</body>
</html>
