<?php
session_start();
include 'config.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}
$user_id = intval($_SESSION['user_id']);

// Backend API actions (AJAX)
if (isset($_GET['action'])) {
  $action = $_GET['action'];

  // Fetch transaction data
  if ($action === 'fetch') {
    $period = $_GET['period'] ?? 'month';
    try {
      if ($period === 'month') {
        $month = intval($_GET['month']);
        $year = intval($_GET['year']);
        $stmt = $conn->prepare("SELECT * FROM transaksi WHERE user_id=? AND MONTH(tanggal)=? AND YEAR(tanggal)=? ORDER BY tanggal DESC");
        $stmt->bind_param("iii", $user_id, $month, $year);
      } elseif ($period === 'year') {
        $year = intval($_GET['year']);
        $stmt = $conn->prepare("SELECT * FROM transaksi WHERE user_id=? AND YEAR(tanggal)=? ORDER BY tanggal DESC");
        $stmt->bind_param("ii", $user_id, $year);
      }

      $stmt->execute();
      $result = $stmt->get_result();
      $rows = [];
      while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
      }
      echo json_encode(['success' => true, 'data' => $rows]);
    } catch (Exception $e) {
      echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
  }

  // Save new transaction
  if ($action === "save" && $_SERVER["REQUEST_METHOD"] === "POST") {
    $tanggal = $_POST['tanggal'] ?? '';
    $type = $_POST['type'] ?? '';
    $amount = floatval(str_replace(['.', ','], ['', '.'], $_POST['amount'] ?? '0'));
    $desc = trim($conn->real_escape_string($_POST['desc_transaksi'] ?? ''));
    $kategori = trim($conn->real_escape_string($_POST['kategori'] ?? ''));

    // Validation
    $errors = [];
    if (empty($tanggal)) $errors[] = "Tanggal tidak boleh kosong";
    if (empty($type)) $errors[] = "Jenis transaksi harus dipilih";
    if (empty($amount) || $amount <= 0) $errors[] = "Jumlah transaksi tidak valid";
    if (empty($kategori)) $errors[] = "Kategori tidak boleh kosong";
    if (strlen($kategori) > 255) $errors[] = "Nama kategori terlalu panjang (maks 255 karakter)";

    if (!empty($errors)) {
      echo json_encode(["success" => false, "error" => implode(", ", $errors)]);
      exit;
    }

    try {
      // First, check if the kategori table exists
      $tableCheck = $conn->query("SHOW TABLES LIKE 'kategori'");
      $kategoriTableExists = $tableCheck && $tableCheck->num_rows > 0;
      
      if ($kategoriTableExists) {
        // Check if the category exists in the database
        $checkStmt = $conn->prepare("SELECT COUNT(*) as count FROM kategori WHERE nama_kategori = ?");
        $checkStmt->bind_param("s", $kategori);
        $checkStmt->execute();
        $result = $checkStmt->get_result()->fetch_assoc();
        
        // If category doesn't exist, insert it
        if ($result['count'] == 0) {
          $insertCatStmt = $conn->prepare("INSERT INTO kategori (nama_kategori) VALUES (?)");
          $insertCatStmt->bind_param("s", $kategori);
          if (!$insertCatStmt->execute()) {
            // If there's an error, just log it but don't fail the transaction
            error_log("Gagal menambahkan kategori baru: " . $insertCatStmt->error);
          }
        }
      }

      // Now insert the transaction
      $stmt = $conn->prepare("
        INSERT INTO transaksi (user_id, tanggal, type, amount, desc_transaksi, kategori) 
        VALUES (?, ?, ?, ?, ?, ?)
      ");

      if (!$stmt) {
        throw new Exception($conn->error);
      }

      $stmt->bind_param("issdss", $user_id, $tanggal, $type, $amount, $desc, $kategori);

      if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Transaksi berhasil disimpan"]);
      } else {
        throw new Exception($stmt->error);
      }
    } catch (Exception $e) {
      echo json_encode(["success" => false, "error" => $e->getMessage()]);
    }
    exit;
  }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>    
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Financial Tracker-Note Keeper  </title>
  <link rel="website icon" type="image/svg+xml" href="note.svg">
  <link rel="stylesheet" href="home.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="home.js" defer></script>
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
        <li><a href="home.php" class="active">Home</a></li>
        <li><a href="search.php">Pencarian</a></li>
        <li><a href="grafik.php">Grafik</a></li>
        <li><a href="bantuan.php">Bantuan</a></li>
        <li><a href="tentang.php">Tentang</a></li>
      </ul>
    </aside>

    <div class="content-area">
      <!-- Home Content -->
      <div id="home-content" class="page-content active">
       <!-- Dalam header - pastikan struktur ini benar -->
<header class="header">
  <div class="top-bar">
    <div class="month-nav">
      <button class="nav-btn" onclick="changeMonth(-1)" title="Bulan Sebelumnya">◁</button>
      
      <!-- Ganti bagian ini di file HTML Anda -->
<div class="period-selector-container">
    <!-- Dropdown untuk Bulan & Tahun -->
    <div id="monthYearSelector" class="month-year-selector">
        <select id="monthSelect" class="form-select month-select no-border">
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
        
        <select id="yearSelect" class="form-select year-select no-border">
            <?php
            $currentYear = date('Y');
            for ($i = $currentYear; $i >= $currentYear - 5; $i--) {
                echo "<option value=\"$i\">$i</option>";
            }
            ?>
        </select>
    </div>
    
    <!-- Dropdown Tahun saja -->
    <div id="yearOnlySelector" class="year-only-selector" style="display: none;">
        <select id="yearOnlySelect" class="form-select year-only no-border">
            <?php
            $currentYear = date('Y');
            for ($i = $currentYear; $i >= 2020; $i--) {
                echo "<option value=\"$i\">$i</option>";
            }
            ?>
        </select>
    </div>
</div>
      
      <button class="nav-btn" onclick="changeMonth(1)" title="Bulan Selanjutnya">▷</button>
    </div>
  </div>
</header>

        <!-- Tabs -->
        <nav class="tabs">
          <button class="tab active" onclick="openTab('harian', event)">Harian</button>
          <button class="tab" onclick="openTab('mingguan', event)">Mingguan</button>
          <button class="tab" onclick="openTab('bulanan', event)">Bulanan</button>
          <button class="tab" onclick="openTab('tahunan', event)">Tahunan</button>
        </nav>

        <!-- Tab Contents -->
        <div id="harian" class="tab-content active">
          <div id="harianList" class="row g-3 mb-4"></div>
          <div class="summary-cards">
            <div class="summary-card income">
              <div class="card-icon">💰</div>
              <div class="card-content">
                <h3>Total Pemasukan Harian</h3>
                <p id="harian-income">Rp 0</p>
              </div>
            </div>
            <div class="summary-card expense">
              <div class="card-icon">💸</div>
              <div class="card-content">
                <h3>Total Pengeluaran Harian</h3>
                <p id="harian-expense">Rp 0</p>
              </div>
            </div>
          </div>
        </div>

        <div id="mingguan" class="tab-content">
          <div id="mingguanList" class="row g-3 mb-4"></div>
          <div class="summary-cards">
            <div class="summary-card income">
              <div class="card-icon">💰</div>
              <div class="card-content">
                <h3>Total Pemasukan Mingguan</h3>
                <p id="mingguan-income">Rp 0</p>
              </div>
            </div>
            <div class="summary-card expense">
              <div class="card-icon">💸</div>
              <div class="card-content">
                <h3>Total Pengeluaran Mingguan</h3>
                <p id="mingguan-expense">Rp 0</p>
              </div>
            </div>
          </div>
        </div>

        <div id="bulanan" class="tab-content">
          <div id="bulananList" class="row g-3 mb-4"></div>
          <div class="summary-cards">
            <div class="summary-card income">
              <div class="card-icon">💰</div>
              <div class="card-content">
                <h3>Total Pemasukan Bulanan</h3>
                <p id="bulanan-income">Rp 0</p>
              </div>
            </div>
            <div class="summary-card expense">
              <div class="card-icon">💸</div>
              <div class="card-content">
                <h3>Total Pengeluaran Bulanan</h3>
                <p id="bulanan-expense">Rp 0</p>
              </div>
            </div>
          </div>
        </div>

        <div id="tahunan" class="tab-content">
          <div id="tahunanList" class="row g-3 mb-4"></div>
          <div class="summary-cards">
            <div class="summary-card income">
              <div class="card-icon">💰</div>
              <div class="card-content">
                <h3>Total Pemasukan Tahunan</h3>
                <p id="tahunan-income">Rp 0</p>
              </div>
            </div>
            <div class="summary-card expense">
              <div class="card-icon">💸</div>
              <div class="card-content">
                <h3>Total Pengeluaran Tahunan</h3>
                <p id="tahunan-expense">Rp 0</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Add Transaction Button -->
  <button class="add-btn" onclick="openTransactionModal()" title="Tambah Transaksi Baru">
    <span>+</span>
  </button>

  <!-- Transaction Modal -->
  <div id="transactionModal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <h2>Tambah Transaksi</h2>
        <span class="close" onclick="closeTransactionModal()">&times;</span>
      </div>
      <form id="transactionForm">
        <div class="form-group">
          <label for="tanggal">Tanggal Transaksi</label>
          <input type="date" id="tanggal" name="tanggal" required>
        </div>
        <div class="form-group">
          <label for="type">Jenis Transaksi</label>
          <select name="type" id="type" required>
            <option value="income">Pemasukan</option>
            <option value="expense">Pengeluaran</option>
          </select>
        </div>
        <div class="form-group">
          <label for="amount">Jumlah (Rp)</label>
          <input type="number" name="amount" id="amount" placeholder="Masukkan jumlah" min="0" step="0.01" required>
        </div>
        <div class="form-group">
          <div class="category-group">
            <label for="kategori">Kategori</label>
            <div class="category-select-container">
              <select name="kategori" id="kategori" required>
                <option value="">Pilih Kategori</option>
                <option value="Makan">Makan</option>
                <option value="Baju">Baju</option>
              </select>
              <button type="button" class="add-category-btn" onclick="showAddCategory()">+</button>
            </div>
          </div>
          <div id="addCategoryContainer" style="display: none; margin-top: 10px;">
            <div class="add-category-form">
              <input type="text" id="newCategory" placeholder="Nama kategori baru" class="form-control">
              <button type="button" class="btn btn-sm btn-primary" onclick="addNewCategory()">Tambah</button>
              <button type="button" class="btn btn-sm btn-outline-secondary" onclick="cancelAddCategory()">Batal</button>
            </div>
          </div>
        </div>
        <div class="form-group">
          <label for="desc_transaksi">Deskripsi (Opsional)</label>
          <input type="text" name="desc_transaksi" id="desc_transaksi" placeholder="Deskripsi transaksi">
        </div>
        <button type="submit" class="submit-btn">Simpan Transaksi</button>
      </form>
    </div>
  </div>

  <!-- Loading Spinner -->
  <div id="loadingSpinner" class="loading-spinner" style="display: none;">
    <div class="spinner"></div>
    <p>Memuat data...</p>
  </div>
</body>

</html>