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
  <title>Bantuan - Note Keeper</title>
  <link rel="website icon" type="image/svg+xml" href="note.svg">
  <link rel="stylesheet" href="home.css">
  <link rel="stylesheet" href="bantuan.css">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="bantuan.js" defer></script>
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
        <li><a href="bantuan.php" class="active">Bantuan</a></li>
        <li><a href="tentang.php">Tentang</a></li>
      </ul>
    </aside>

    <div class="content-area">
      <!-- Bantuan Content -->
      <div class="page-content active">
        <header class="header">
          <h1>BANTUAN</h1>
        </header>

        <div class="row">
          <div class="col-md-6">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">❓ FAQ</h5>
                <div class="accordion" id="faqAccordion">
                  <div class="accordion-item">
                    <h2 class="accordion-header">
                      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                        Bagaimana cara menambah transaksi?
                      </button>
                    </h2>
                    <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                      <div class="accordion-body">
                        Klik tombol "+" di pojok kanan bawah, lalu isi form yang muncul.
                      </div>
                    </div>
                  </div>
                  <div class="accordion-item">
                    <h2 class="accordion-header">
                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#faq2">
                        Bagaimana melihat grafik keuangan?
                      </button>
                    </h2>
                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                      <div class="accordion-body">
                        Klik menu "Grafik" di sidebar untuk melihat visualisasi data keuangan.
                      </div>
                    </div>
                  </div>
                  <div class="accordion-item">
                    <h2 class="accordion-header">
                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#faq3">
                        Bagaimana cara mencari transaksi?
                      </button>
                    </h2>
                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                      <div class="accordion-body">
                        Gunakan menu "Pencarian" untuk mencari transaksi berdasarkan kata kunci atau filter periode.
                      </div>
                    </div>
                  </div>
                  <div class="accordion-item">
                    <h2 class="accordion-header">
                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#faq4">
                        Bagaimana cara mengubah data transaksi?
                      </button>
                    </h2>
                    <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                      <div class="accordion-body">
                        Fitur edit transaksi akan tersedia dalam versi mendatang. Saat ini Anda dapat menghapus dan
                        menambah ulang transaksi.
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">📞 Kontak Support</h5>
                <p class="card-text">Butuh bantuan lebih lanjut? Hubungi kami:</p>
                <ul class="list-unstyled">
                  <li>📧 Email: support@jamsbond139.com</li>
                  <li>📱 WhatsApp: +62 821-2575-1831</li>
                  <li>🕒 Jam Kerja: Senin-Jumat 09:00-17:00</li>
                </ul>

                <div class="mt-4">
                  <h6>💡 Tips Penggunaan</h6>
                  <ul class="list-unstyled">
                    <li>• Catat transaksi secara rutin untuk akurasi data</li>
                    <li>• Gunakan kategori yang konsisten</li>
                    <li>• Periksa grafik secara berkala untuk analisis keuangan</li>
                    <li>• Backup data penting secara teratur</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Video Tutorial Section -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">🎥 Video Tutorial</h5>
                <p class="card-text">Pelajari cara menggunakan aplikasi dengan mudah melalui video tutorial:</p>
                <div class="row">
                  <div class="col-md-4">
                    <div class="tutorial-item">
                      <div class="tutorial-icon">📝</div>
                      <video id="" controls>
                        <source src="tutorial_add_transaction.mp4" type="video/mp4">
                      </video>
                      <h6>Menambah Transaksi</h6>
                      <p class="text-muted">Cara menambah transaksi baru</p>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="tutorial-item">
                      <div class="tutorial-icon">📊</div>
                      <h6>Melihat Grafik</h6>
                      <p class="text-muted">Cara membaca grafik keuangan</p>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="tutorial-item">
                      <div class="tutorial-icon">🔍</div>
                      <h6>Pencarian Data</h6>
                      <p class="text-muted">Cara mencari transaksi</p>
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