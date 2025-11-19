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
  header('Content-Type: application/json');
  $action = $_GET['action'];

  // Get distinct categories (meta)
  if ($action === 'meta') {
    $stmt = $conn->prepare("SELECT DISTINCT kategori FROM transaksi WHERE user_id=? AND kategori IS NOT NULL AND kategori <> '' ORDER BY kategori ASC");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $cats = [];
    while ($row = $res->fetch_assoc()) { $cats[] = $row['kategori']; }
    echo json_encode(["kategori" => $cats]);
    exit;
  }

  // Advanced search with optional filters
  if ($action === 'search') {
    $keyword = trim($_GET['keyword'] ?? '');
    $type = $_GET['type'] ?? ''; // income|expense|''
    $kategori = $_GET['kategori'] ?? '';
    $date_from = $_GET['date_from'] ?? '';
    $date_to = $_GET['date_to'] ?? '';
    $min_amount = $_GET['min_amount'] ?? '';
    $max_amount = $_GET['max_amount'] ?? '';
    $sort = $_GET['sort'] ?? 'date_desc'; // date_desc|date_asc|amount_desc|amount_asc

    $where = ["user_id = ?"]; 
    $types = 'i';
    $params = [$user_id];

    if ($keyword !== '') {
      $where[] = "(desc_transaksi LIKE ? OR kategori LIKE ?)";
      $types .= 'ss';
      $kw = "%$keyword%";
      $params[] = $kw; $params[] = $kw;
    }
    if ($type === 'income' || $type === 'expense') {
      $where[] = "type = ?";
      $types .= 's';
      $params[] = $type;
    }
    if ($kategori !== '') {
      $where[] = "kategori = ?";
      $types .= 's';
      $params[] = $kategori;
    }
    if ($date_from !== '') {
      $where[] = "tanggal >= ?";
      $types .= 's';
      $params[] = $date_from;
    }
    if ($date_to !== '') {
      $where[] = "tanggal <= ?";
      $types .= 's';
      $params[] = $date_to;
    }
    if ($min_amount !== '' && is_numeric($min_amount)) {
      $where[] = "amount >= ?";
      $types .= 'd';
      $params[] = floatval($min_amount);
    }
    if ($max_amount !== '' && is_numeric($max_amount)) {
      $where[] = "amount <= ?";
      $types .= 'd';
      $params[] = floatval($max_amount);
    }

    $order = "ORDER BY tanggal DESC";
    if ($sort === 'date_asc') $order = "ORDER BY tanggal ASC";
    if ($sort === 'amount_desc') $order = "ORDER BY amount DESC";
    if ($sort === 'amount_asc') $order = "ORDER BY amount ASC";

    $sql = "SELECT * FROM transaksi WHERE " . implode(' AND ', $where) . " $order";
    $stmt = $conn->prepare($sql);

    // bind dynamically
    $bind = [$stmt, $types];
    foreach ($params as $p) { $bind[] = &$p; }
    call_user_func_array('mysqli_stmt_bind_param', $bind);

    $stmt->execute();
    $result = $stmt->get_result();
    $rows = [];
    while ($row = $result->fetch_assoc()) { $rows[] = $row; }
    echo json_encode($rows);
    exit;
  }

  echo json_encode(["error" => "Unknown action"]);
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pencarian Canggih - Note Keeper</title>
  <link rel="website icon" type="image/svg+xml" href="note.svg">
  <link rel="stylesheet" href="home.css">
  <link rel="stylesheet" href="search.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="search.js" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
  <nav class="navbar">
    <button class="sidebar-toggle" onclick="toggleSidebar()">☰</button>
    <span class="brand">NOTE KEEPER</span>
  </nav>

  <div class="main-content">
    <aside class="sidebar">
      <h2>Menu</h2>
      <ul>
        <li><a href="home.php">Home</a></li>
        <li><a href="search.php" class="active">Pencarian</a></li>
        <li><a href="grafik.php">Grafik</a></li>
        <li><a href="bantuan.php">Bantuan</a></li>
        <li><a href="tentang.php">Tentang</a></li>
      </ul>
    </aside>

    <div class="content-area">
      <div class="page-content active">
        <header class="header">
          <h1>SEARCH</h1>
        </header>

        <div class="search-grid">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">🔎 Pencarian Cepat</h5>
              <input type="text" id="kw" class="form-control" placeholder="Kata kunci (deskripsi/kategori)" />
            </div>
          </div>

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">⚙️ Filter</h5>
              <div class="filters">
                <div class="row g-2">
                  <!-- Opsi Pencarian Mudah - Bulan & Tahun -->
                  <div class="col-md-6">
                    <label class="form-label">Bulan</label>
                    <select id="month" class="form-control">
                      <option value="">Semua Bulan</option>
                      <option value="01">Januari</option>
                      <option value="02">Februari</option>
                      <option value="03">Maret</option>
                      <option value="04">April</option>
                      <option value="05">Mei</option>
                      <option value="06">Juni</option>
                      <option value="07">Juli</option>
                      <option value="08">Agustus</option>
                      <option value="09">September</option>
                      <option value="10">Oktober</option>
                      <option value="11">November</option>
                      <option value="12">Desember</option>
                    </select>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Tahun</label>
                    <select id="year" class="form-control">
                      <option value="">Semua Tahun</option>
                      <?php
                      $current_year = date('Y');
                      for ($i = $current_year; $i >= $current_year - 5; $i--) {
                        echo "<option value=\"$i\">$i</option>";
                      }
                      ?>
                    </select>
                  </div>
                  
                  <!-- Opsi Pencarian Lanjutan (bisa disembunyikan) -->
                  <div class="col-12">
                    <button type="button" class="btn btn-sm btn-outline-secondary mb-2" onclick="toggleAdvancedSearch()">
                      🔧 Pencarian Lanjutan
                    </button>
                  </div>
                  
                  <div id="advancedSearch" style="display: none;">
                    <div class="col-md-6"><label class="form-label">Dari Tanggal</label><input type="date" id="date_from" class="form-control"></div>
                    <div class="col-md-6"><label class="form-label">Sampai Tanggal</label><input type="date" id="date_to" class="form-control"></div>
                    <div class="col-md-4"><label class="form-label">Jenis</label><select id="type" class="form-control"><option value="">Semua</option><option value="income">Pemasukan</option><option value="expense">Pengeluaran</option></select></div>
                    <div class="col-md-4"><label class="form-label">Kategori</label><select id="kategori" class="form-control"><option value="">Semua</option></select></div>
                    <div class="col-md-4"><label class="form-label">Urutkan</label><select id="sort" class="form-control"><option value="date_desc">Tanggal Terbaru</option><option value="date_asc">Tanggal Terlama</option><option value="amount_desc">Nominal Tertinggi</option><option value="amount_asc">Nominal Terendah</option></select></div>
                    <div class="col-md-6"><label class="form-label">Jumlah Minimal</label><input type="number" id="min_amount" class="form-control" placeholder="0"></div>
                    <div class="col-md-6"><label class="form-label">Jumlah Maksimal</label><input type="number" id="max_amount" class="form-control" placeholder="0"></div>
                  </div>
                </div>
                <div class="mt-3 d-flex gap-2">
                  <button id="applyBtn" class="btn btn-primary">Terapkan</button>
                  <button id="resetBtn" class="btn btn-secondary">Reset</button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div id="summary" class="summary mt-3" style="display:none">
          <div class="pill"><span id="sumCount">0</span> Transaksi</div>
          <div class="pill income">Pemasukan: <span id="sumIncome">Rp 0</span></div>
          <div class="pill expense">Pengeluaran: <span id="sumExpense">Rp 0</span></div>
          <div class="pill net">Saldo: <span id="sumNet">Rp 0</span></div>
        </div>

        <div id="results" class="results mt-3">
          <div class="empty">Mulai dengan mengetik kata kunci atau menerapkan filter.</div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>