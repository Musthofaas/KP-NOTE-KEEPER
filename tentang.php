<?php
session_start();
include 'config.php';

// pastikan user login
if (!isset($_SESSION['user_id'])) {
  header("Location: Login.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Tentang - Note Keeper</title>
  <link rel="website icon" type="image/svg+xml" href="note.svg">
  <link rel="stylesheet" href="home.css">
  <link rel="stylesheet" href="tentang.css">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="tentang.js" defer></script>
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
        <li><a href="grafik.php">Grafik</a></li>
        <li><a href="bantuan.php">Bantuan</a></li>
        <li><a href="tentang.php" class="active">Tentang</a></li>
      </ul>
    </aside>

    <div class="content-area">
      <!-- Tentang Content -->
      <div class="page-content active">
        <header class="header">
          <h1>TENTANG</h1>
        </header>
        
        <div class="row">
          <div class="col-md-8">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">📱 Note Keeper</h5>
                <p class="card-text">Aplikasi manajemen keuangan pribadi yang membantu Anda melacak pemasukan dan pengeluaran dengan mudah.</p>
                
                <h6>Fitur Utama:</h6>
                <ul>
                  <li>📊 Pencatatan transaksi harian, mingguan, bulanan, dan tahunan</li>
                  <li>📈 Grafik visualisasi keuangan</li>
                  <li>🔍 Pencarian dan filter transaksi</li>
                  <li>📱 Interface yang user-friendly</li>
                </ul>
                
                <h6>Versi:</h6>
                <p>v1.0.0 - Release Date: 2024</p>
              </div>
            </div>
          </div>
          
          <div class="col-md-4">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">👨‍💻 Pengembang</h5>
                <p class="card-text">Dibuat dengan ❤️ untuk membantu mengelola keuangan pribadi.</p>
                <p><strong>Tech Stack:</strong></p>
                <ul class="list-unstyled">
                  <li>• PHP & MySQL</li>
                  <li>• Bootstrap 5</li>
                  <li>• Chart.js</li>
                  <li>• JavaScript ES6</li>
                </ul>
              </div>
            </div>
          </div>
        </div>

        <!-- Features Section -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">🚀 Fitur Unggulan</h5>
                <div class="row">
                  <div class="col-md-4">
                    <div class="feature-item">
                      <div class="feature-icon">📊</div>
                      <h6>Dashboard Interaktif</h6>
                      <p>Visualisasi data keuangan yang mudah dipahami dengan grafik dan chart yang informatif.</p>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="feature-item">
                      <div class="feature-icon">🔍</div>
                      <h6>Pencarian Cerdas</h6>
                      <p>Temukan transaksi dengan cepat menggunakan kata kunci atau filter periode.</p>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="feature-item">
                      <div class="feature-icon">📱</div>
                      <h6>Responsive Design</h6>
                      <p>Akses aplikasi dari berbagai perangkat dengan tampilan yang optimal.</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Statistics Section -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">📈 Statistik Penggunaan</h5>
                <div class="row text-center">
                  <div class="col-md-3">
                    <div class="stat-item">
                      <div class="stat-number">1000+</div>
                      <div class="stat-label">Transaksi Tercatat</div>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="stat-item">
                      <div class="stat-number">50+</div>
                      <div class="stat-label">Pengguna Aktif</div>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="stat-item">
                      <div class="stat-number">99.9%</div>
                      <div class="stat-label">Uptime</div>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="stat-item">
                      <div class="stat-number">24/7</div>
                      <div class="stat-label">Support</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Include sidebar toggle functionality
    let sidebarOpen = false;

    function toggleSidebar() {
      const sidebar = document.querySelector('.sidebar');
      const contentArea = document.querySelector('.content-area');

      sidebarOpen = !sidebarOpen;

      if (sidebarOpen) {
        sidebar.classList.add('open');
        contentArea.classList.add('sidebar-open');
      } else {
        sidebar.classList.remove('open');
        contentArea.classList.remove('sidebar-open');
      }
    }
  </script>
</body>

</html>
