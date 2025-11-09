<?php
$conn = new mysqli("localhost", "root", "", "bpn_db");
if ($conn->connect_error) die("Koneksi gagal: " . $conn->connect_error);

$tahun_awal = $_GET['tahun_awal'] ?? date('Y') - 1;
$tahun_akhir = $_GET['tahun_akhir'] ?? date('Y');
$bulan_awal = $_GET['bulan_awal'] ?? 1;
$bulan_akhir = $_GET['bulan_akhir'] ?? 12;
$bidang_filter = $_GET['bidang'] ?? '';

$where = "WHERE YEAR(tanggal) BETWEEN $tahun_awal AND $tahun_akhir AND MONTH(tanggal) BETWEEN $bulan_awal AND $bulan_akhir";
if (!empty($bidang_filter)) $where .= " AND bidang = '" . $conn->real_escape_string($bidang_filter) . "'";

$result_bidang = $conn->query("SELECT bidang, COUNT(*) AS total FROM peminjaman $where GROUP BY bidang");
$bidang_data = [];
while ($row = $result_bidang->fetch_assoc()) {
  $bidang_data[] = $row;
}

$data_pengembalian = $conn->query("SELECT bidang, SUM(status = 'Dikembalikan') AS dikembalikan, COUNT(*) AS total FROM peminjaman $where GROUP BY bidang");
$data_peminjam = $conn->query("SELECT *, DATEDIFF(CURDATE(), tanggal) AS lama_pinjam FROM peminjaman $where ORDER BY tanggal DESC");
$semua_bidang = $conn->query("SELECT DISTINCT bidang FROM peminjaman ORDER BY bidang");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Aktivitas Peminjaman</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans&display=swap');
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'DM Sans', sans-serif; }
    html, body {
      width: 100vw; min-height: 100vh;
      background: url('../asset/bg3-user.png') no-repeat center center fixed;
      background-size: cover;
    }
    .container {
      padding: 40px;
      background-color: rgba(255, 255, 255, 0.95);
    }
    h1 {
      font-size: 36px;
      color: #003E69;
      text-align: center;
      margin-bottom: 30px;
    }
    .filter-form {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
      margin-bottom: 30px;
      justify-content: center;
    }
    .filter-form input, .filter-form select, .filter-form button, .filter-form a {
      padding: 8px 12px;
      border-radius: 4px;
      border: 1px solid #ccc;
      font-size: 14px;
    }
    .chart-row {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 30px;
      margin-bottom: 40px;
    }
    .chart-container {
      width: 500px;
      background: white;
      border-radius: 12px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      padding: 20px;
    }
    canvas {
      width: 100% !important;
      height: 350px !important;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
      background: white;
      border-radius: 12px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      overflow: hidden;
    }
    th, td {
      padding: 14px;
      text-align: left;
      border-bottom: 1px solid #eee;
    }
    th {
      background-color: #003E69;
      color: white;
    }
    tr:last-child td { border-bottom: none; }
    .logout-btn {
      position: absolute;
      top: 20px;
      right: 40px;
      background: #f44336;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
      text-decoration: none;
    }
    .logout-btn:hover {
      background: #d32f2f;
    }
  </style>
</head>
<body>
  <a href="../Logout.php" class="logout-btn">Logout</a>
  <div class="container" id="laporan-area">
    <h1>Laporan Aktivitas Peminjaman</h1>
    <form class="filter-form" method="GET">
      <label>Tahun:</label>
      <input type="number" name="tahun_awal" value="<?= $tahun_awal ?>"> -
      <input type="number" name="tahun_akhir" value="<?= $tahun_akhir ?>">
      <label>Bulan:</label>
      <input type="number" name="bulan_awal" min="1" max="12" value="<?= $bulan_awal ?>"> -
      <input type="number" name="bulan_akhir" min="1" max="12" value="<?= $bulan_akhir ?>">
      <label>Bidang:</label>
      <select name="bidang">
        <option value="">-- Semua Bidang --</option>
        <?php while($b = $semua_bidang->fetch_assoc()): ?>
          <option value="<?= $b['bidang'] ?>" <?= $bidang_filter == $b['bidang'] ? 'selected' : '' ?>><?= $b['bidang'] ?></option>
        <?php endwhile; ?>
      </select>
      <button type="submit">Filter</button>
      <a href="<?= strtok($_SERVER["REQUEST_URI"], '?') ?>">Reset</a>
      <button type="button" onclick="cetakPDF()">Export PDF</button>
    </form>

    <div class="chart-row">
      <div class="chart-container">
        <canvas id="pieChart"></canvas>
      </div>
      <div class="chart-container">
        <canvas id="barChart"></canvas>
      </div>
    </div>

    <table>
      <thead>
        <tr>
          <th>No</th>
          <th>Nama Peminjam</th>
          <th>Bidang</th>
          <th>Dokumen</th>
          <th>Lama Peminjaman (hari)</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php $no = 1; while($row = $data_peminjam->fetch_assoc()): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nama_peminjam']) ?></td>
            <td><?= htmlspecialchars($row['bidang']) ?></td>
            <td><?= htmlspecialchars($row['dokumen']) ?></td>
            <td><?= $row['lama_pinjam'] ?></td>
            <td><?= htmlspecialchars($row['status']) ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

  <script>
    const pieLabels = [<?php foreach ($bidang_data as $row) echo "'{$row['bidang']}',"; ?>];
    const pieValues = [<?php foreach ($bidang_data as $row) echo "{$row['total']},"; ?>];

    new Chart(document.getElementById('pieChart'), {
      type: 'pie',
      data: {
        labels: pieLabels,
        datasets: [{
          label: 'Jumlah Peminjaman per Bidang',
          data: pieValues,
          backgroundColor: [ '#FF6384', '#36A2EB', '#FFCE56', '#00cc99', '#9966FF', '#FF9F40' ]
        }]
      },
      options: { responsive: true, plugins: { legend: { position: 'top' } } }
    });

    const barLabels = [];
    const barTotal = [];
    const barReturn = [];
    <?php $data_pengembalian->data_seek(0); while ($row = $data_pengembalian->fetch_assoc()): ?>
      barLabels.push('<?= $row['bidang'] ?>');
      barReturn.push(<?= $row['dikembalikan'] ?>);
      barTotal.push(<?= $row['total'] ?>);
    <?php endwhile; ?>

    new Chart(document.getElementById('barChart'), {
      type: 'bar',
      data: {
        labels: barLabels,
        datasets: [
          { label: 'Sudah Dikembalikan', data: barReturn, backgroundColor: '#4CAF50' },
          { label: 'Total Peminjaman', data: barTotal, backgroundColor: '#f44336' }
        ]
      },
      options: {
        responsive: true,
        plugins: { legend: { position: 'top' } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
      }
    });

    async function cetakPDF() {
      const { jsPDF } = window.jspdf;
      const doc = new jsPDF('p', 'mm', 'a4');
      const laporan = document.getElementById('laporan-area');

      await html2canvas(laporan, { scale: 2 }).then(canvas => {
        const imgData = canvas.toDataURL('image/png');
        const imgProps = doc.getImageProperties(imgData);
        const pdfWidth = doc.internal.pageSize.getWidth();
        const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;
        doc.addImage(imgData, 'PNG', 10, 10, pdfWidth - 20, pdfHeight);
        doc.save('laporan-analis.pdf');
      });
    }
  </script>
</body>
</html>
