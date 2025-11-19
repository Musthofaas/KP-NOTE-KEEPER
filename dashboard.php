<?php
session_start();
$fullname = $_SESSION['fullname'] ?? 'Sobat notekeeper';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard | notekeeper</title>
  <link rel="website icon" type="image/svg+xml" href="note.svg">
  <style>
    :root {
      --primary: #0046ff;
      --primary-dark: #0035c4;
      --accent: #4d79ff;
      --neutral-bg: #f5f7ff;
      --card-bg: #ffffff;
      --text-dark: #0f172a;
      --text-muted: #475569;
    }

    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: var(--neutral-bg);
      color: var(--text-dark);
    }

    header {
      background: linear-gradient(135deg, var(--primary), var(--accent));
      color: #fff;
      padding: 36px 24px 48px;
      border-bottom-left-radius: 32px;
      border-bottom-right-radius: 32px;
      text-align: center;
      box-shadow: 0 15px 35px rgba(0, 70, 255, 0.28);
    }

    header h1 {
      margin: 0;
      font-size: 2.4rem;
      font-weight: 700;
      letter-spacing: 0.6px;
    }

    header p {
      margin: 12px auto 0;
      max-width: 540px;
      font-size: 1rem;
      line-height: 1.6;
      color: rgba(255, 255, 255, 0.9);
    }

    .container {
      max-width: 1100px;
      margin: -70px auto 50px;
      padding: 0 20px;
    }

    .welcome-card {
      background-color: var(--card-bg);
      border-radius: 22px;
      padding: 32px;
      box-shadow: 0 18px 45px rgba(15, 23, 42, 0.12);
      margin-bottom: 28px;
      text-align: center;
    }

    .welcome-card h2 {
      margin: 0 0 12px;
      font-size: 1.9rem;
      color: var(--text-dark);
    }

    .welcome-card p {
      margin: 0 auto 18px;
      max-width: 640px;
      color: var(--text-muted);
      line-height: 1.6;
    }

    .feature-grid {
      display: grid;
      gap: 22px;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      margin: 0 0 36px;
    }

    .feature-card {
      background-color: var(--card-bg);
      padding: 28px 24px;
      border-radius: 20px;
      box-shadow: 0 12px 32px rgba(15, 23, 42, 0.1);
      display: flex;
      flex-direction: column;
      gap: 14px;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .feature-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 20px 40px rgba(0, 70, 255, 0.18);
    }

    .feature-card h3 {
      margin: 0;
      font-size: 1.25rem;
      color: var(--primary);
    }

    .feature-card p {
      margin: 0;
      color: var(--text-muted);
      line-height: 1.6;
    }

    .cta {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 14px;
      background-color: var(--card-bg);
      padding: 24px;
      border-radius: 20px;
      box-shadow: 0 15px 38px rgba(0, 70, 255, 0.14);
      text-align: center;
    }

    .cta p {
      margin: 0;
      color: var(--text-muted);
      font-size: 0.95rem;
    }

    .cta-actions {
      display: flex;
      gap: 16px;
      flex-wrap: wrap;
      justify-content: center;
    }

    .cta-actions a {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 14px 28px;
      border-radius: 999px;
      font-weight: 600;
      text-decoration: none;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .cta-actions a.primary {
      background-color: var(--primary);
      color: #fff;
      box-shadow: 0 16px 32px rgba(0, 70, 255, 0.2);
    }

    .cta-actions a.secondary {
      border: 2px solid var(--primary);
      color: var(--primary);
      background-color: rgba(0, 70, 255, 0.05);
    }

    .cta-actions a:hover {
      transform: translateY(-3px);
      box-shadow: 0 20px 44px rgba(0, 70, 255, 0.22);
    }

    footer {
      margin-top: 36px;
      text-align: center;
      color: var(--text-muted);
      font-size: 0.85rem;
    }

    @media (max-width: 640px) {
      header {
        padding: 30px 18px 44px;
      }

      header h1 {
        font-size: 2.1rem;
      }

      .feature-card {
        padding: 24px 20px;
      }
    }
  </style>
</head>
<body>
  <header>
    <h1>Halo, <?= htmlspecialchars($fullname, ENT_QUOTES, 'UTF-8'); ?>! 👋</h1>
    <p>
      Selamat datang di ruang utama notekeeper. Kami bantu kamu menghadirkan semua fitur penting pencatatan keuangan dalam satu aplikasi yang simpel, rapi, dan mudah dipahami.
    </p>
  </header>

  <main class="container">
    <section class="welcome-card">
      <h2>notekeeper, sahabat finansial harianmu</h2>
      <p>
        Catat setiap pemasukan dan pengeluaran, lihat tren keuanganmu, dan temukan cara terbaik mengelola uang tanpa ribet.
        Semua fitur dirancang agar kamu bisa fokus pada apa yang penting: mencapai tujuan finansialmu.
      </p>
    </section>

    <section class="feature-grid">
      <article class="feature-card">
        <h3>Catatan Keuangan Harian</h3>
        <p>
          Simpan pemasukan dan pengeluaran dengan cepat, lengkap dengan kategori dan deskripsi, sehingga kamu tahu ke mana uangmu pergi.
        </p>
      </article>
      <article class="feature-card">
        <h3>Grafik & Analitik</h3>
        <p>
          Visualisasikan tren pengeluaran dan pemasukan kamu per hari, minggu, bulan, hingga tahunan untuk pengambilan keputusan yang lebih baik.
        </p>
      </article>
      <article class="feature-card">
        <h3>Pencarian Pintar</h3>
        <p>
          Temukan transaksi tertentu hanya dengan beberapa klik. Filter berdasarkan kategori, tanggal, maupun kata kunci.
        </p>
      </article>
      <article class="feature-card">
        <h3>Pusat Bantuan Interaktif</h3>
        <p>
          Panduan langkah demi langkah, tips mengatur keuangan, dan jawaban atas pertanyaan yang sering kamu butuhkan tersedia kapan saja.
        </p>
      </article>
    </section>

    <section class="cta">
      <p>Pilih langkahmu untuk mulai menggunakan notekeeper sekarang.</p>
      <div class="cta-actions">
        <a href="Registrasi.php" class="primary">Saya baru, daftar sekarang</a>
        <a href="login.php" class="secondary">Saya sudah punya akun, masuk</a>
      </div>
    </section>

    <footer>
      © <?= date('Y'); ?> notekeeper. Siap menemani perjalanan finansialmu setiap hari.
    </footer>
  </main>
</body>
</html>

