<?php
session_start();
// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['user_id'])) {
  header('Location: dashboard.php');
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Loading...</title>
  <style>
    body, html {
      margin: 0;
      padding: 0;
      height: 100%;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      overflow: hidden;
    }

    .opening-animation {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100vh;
      background: #ffffff;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      z-index: 9999;
    }

    .logo-container {
      width: 120px;
      height: 120px;
      margin-bottom: 25px;
      animation: bounceIn 1s ease-out;
    }

    .logo {
      width: 100%;
      height: 100%;
    }

    .opening-text {
      font-size: 2.5rem;
      color: #0046FF;
      margin: 0;
      opacity: 0;
      animation: fadeInUp 0.8s ease-out 0.5s forwards;
      font-weight: 600;
      letter-spacing: 1px;
    }

    .subtext {
      font-size: 1.1rem;
      color: #666666;
      margin-top: 15px;
      opacity: 0;
      animation: fadeInUp 0.8s ease-out 1s forwards;
    }

    .progress-bar {
      width: 200px;
      height: 4px;
      background: #e0e0e0;
      margin-top: 30px;
      border-radius: 2px;
      overflow: hidden;
    }

    .progress {
      height: 100%;
      width: 0;
      background: #0046FF;
      animation: progress 2.5s ease-out forwards;
    }

    @keyframes bounceIn {
      0% { transform: scale(0.5); opacity: 0; }
      70% { transform: scale(1.1); }
      100% { transform: scale(1); opacity: 1; }
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes progress {
      0% { width: 0; }
      100% { width: 100%; }
    }
  </style>
</head>
<body>
  <div class="opening-animation">
    <div class="logo-container">
      <img src="note.svg" alt="Logo" class="logo">
    </div>
    <h1 class="opening-text">FinansialKu</h1>
    <p class="subtext">Mengelola Keuangan dengan Damai</p>
    <div class="progress-bar">
      <div class="progress"></div>
    </div>
  </div>
  <script>
    // Redirect ke dashboard setelah animasi selesai
    setTimeout(function() {
      window.location.href = 'dashboard.php';
    }, 3000); // 3 detik
  </script>
</body>
</html>

