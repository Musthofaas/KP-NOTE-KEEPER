<?php
session_start();
include 'config.php';

// pastikan user login
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}
$user_id = intval($_SESSION['user_id']);

// ----- Backend API actions (AJAX) -----
if (isset($_GET['action'])) {
  $action = $_GET['action'];

  // ambil data transaksi untuk grafik
  if ($action === 'fetch') {
    $period = $_GET['period'] ?? 'month';
    if ($period === 'month') {
      $month = intval($_GET['month']);
      $year = intval($_GET['year']);
      $stmt = $conn->prepare("SELECT * FROM transaksi WHERE user_id=? AND MONTH(tanggal)=? AND YEAR(tanggal)=?");
      $stmt->bind_param("iii", $user_id, $month, $year);
    } elseif ($period === 'year') {
      $year = intval($_GET['year']);
      $stmt = $conn->prepare("SELECT * FROM transaksi WHERE user_id=? AND YEAR(tanggal)=?");
      $stmt->bind_param("ii", $user_id, $year);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $rows = [];
    while ($row = $result->fetch_assoc()) {
      $rows[] = $row;
    }
    echo json_encode($rows);
    exit;
  }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Grafik - Note Keeper</title>
  <link rel="website icon" type="image/svg+xml" href="note.svg">
  <link rel="stylesheet" href="home.css">
  <link rel="stylesheet" href="grafik.css">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="grafik.js" defer></script>
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
  <!-- Navbar -->
  <nav class="navbar">
    <button class="sidebar-toggle" onclick="toggleSidebar()">☰</button>
    <span class="brand">NOTE KEEPER</span>
  </nav>

  <div class="main-content">
    <!-- Sidebar -->
    <aside class="sidebar">
      <h2>Menu</h2>
      <ul>
        <li><a href="home.php">Home</a></li>
        <li><a href="search.php">Pencarian</a></li>
        <li><a href="grafik.php" class="active">Grafik</a></li>
        <li><a href="bantuan.php">Bantuan</a></li>
        <li><a href="tentang.php">Tentang</a></li>
      </ul>
    </aside>

    <div class="content-area">
      <!-- Grafik Content -->
      <div class="page-content active">
        <header class="header">
          <div class="top-bar">
            <div class="month-nav">
              <button class="nav-btn" onclick="changeMonth(-1)" title="Bulan Sebelumnya">◁</button>
              
              <div class="period-selector">
                <select id="monthSelect" class="form-select">
                  <option value="0">Januari</option>
                  <option value="1">Februari</option>
                  <option value="2">Maret</option>
                  <option value="3">April</option>
                  <option value="4">Mei</option>
                  <option value="5">Juni</option>
                  <option value="6">Juli</option>
                  <option value="7">Agustus</option>
                  <option value="8">September</option>
                  <option value="9">Oktober</option>
                  <option value="10">November</option>
                  <option value="11">Desember</option>
                </select>
                
                <select id="yearSelect" class="form-select">
                  <?php
                  $currentYear = date('Y');
                  for ($year = 2024; $year <= $currentYear + 1; $year++) {
                    $selected = $year == $currentYear ? ' selected' : '';
                    echo "<option value=\"$year\"$selected>$year</option>";
                  }
                  ?>
                </select>
              </div>
              
              <button class="nav-btn" onclick="changeMonth(1)" title="Bulan Selanjutnya">▷</button>
            </div>
          </div>
        </header>

        <!-- Tabs -->
        <div class="tabs-container">
          <div class="tabs">
            <button class="tab active" onclick="openTab('harian', event)">
              <i>📅</i> Harian
            </button>
            <button class="tab" onclick="openTab('mingguan', event)">
              <i>📊</i> Mingguan
            </button>
            <button class="tab" onclick="openTab('bulanan', event)">
              <i>📈</i> Bulanan
            </button>
            <button class="tab" onclick="openTab('tahunan', event)">
              <i>🏆</i> Tahunan
            </button>
          </div>
          <div class="tab-indicator"></div>
        </div>

        <!-- Summary Cards -->
        <div class="summary-cards">
          <div class="summary-card income">
            <div class="card-icon">💰</div>
            <div class="card-content">
              <h3>Total Pemasukan</h3>
              <p id="totalIncome">Rp 0</p>
              <div class="trend up">
                <i>↗</i> <span>0% dari bulan lalu</span>
              </div>
            </div>
          </div>
          <div class="summary-card expense">
            <div class="card-icon">💸</div>
            <div class="card-content">
              <h3>Total Pengeluaran</h3>
              <p id="totalExpense">Rp 0</p>
              <div class="trend down">
                <i>↘</i> <span>0% dari bulan lalu</span>
              </div>
            </div>
          </div>
          <div class="summary-card net">
            <div class="card-icon">📊</div>
            <div class="card-content">
              <h3>Saldo Bersih</h3>
              <p id="netBalance">Rp 0</p>
              <div class="trend up">
                <i>↗</i> <span>Stabil</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Main Chart Container -->
        <div class="chart-container">
          <div class="chart-header">
            <h2><i>📈</i> Ringkasan Keuangan</h2>
            <div class="chart-actions">
              <button class="btn btn-sm btn-outline-secondary" onclick="downloadChart()">
                <i>📥</i> Unduh
              </button>
            </div>
          </div>
          <div class="chart-wrapper">
            <canvas id="incomeExpenseChart"></canvas>
          </div>
        </div>

        <!-- Additional Charts Grid -->
        <div class="charts-grid">
          <div class="chart-box">
            <h3><i>🍕</i> Distribusi Pengeluaran</h3>
            <div class="chart-wrapper">
              <canvas id="expensePieChart"></canvas>
            </div>
          </div>
          <div class="chart-box">
            <h3><i>📉</i> Trend Keuangan</h3>
            <div class="chart-wrapper">
              <canvas id="trendChart"></canvas>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>