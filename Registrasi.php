<?php
include 'config.php'; // koneksi ke keuangan_pribadi

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $fullname = trim($_POST['fullname'] ?? '');
  $lastname = trim($_POST['lastname'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';
  $confirmPassword = $_POST['confirmPassword'] ?? '';
  $errors = [];

  if ($fullname === '' || $lastname === '') {
    $errors[] = 'Nama lengkap dan nama belakang wajib diisi.';
  }

  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Email tidak valid.';
  }

  if (strlen($password) < 8) {
    $errors[] = 'Password minimal 8 karakter.';
  }

  if ($password !== $confirmPassword) {
    $errors[] = 'Password dan konfirmasi tidak sama.';
  }

  if (empty($errors)) {
    // cek apakah email sudah terdaftar
    $checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    if ($checkStmt === false) {
      $errors[] = 'Terjadi kesalahan pada server. Silakan coba lagi.';
    } else {
      $checkStmt->bind_param("s", $email);
      $checkStmt->execute();
      $checkStmt->store_result();

      if ($checkStmt->num_rows > 0) {
        $errors[] = 'Email sudah terdaftar, silakan gunakan email lain.';
      }

      $checkStmt->close();
    }
  }

  if (empty($errors)) {
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (fullname, lastname, email, password) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
      $errors[] = 'Terjadi kesalahan saat menyimpan data. Silakan coba lagi.';
    } else {
      $stmt->bind_param("ssss", $fullname, $lastname, $email, $hashedPassword);

      if ($stmt->execute()) {
        header("Location: login.php?success=1");
        exit;
      }

      $errors[] = 'Gagal menyimpan data: ' . htmlspecialchars($stmt->error, ENT_QUOTES, 'UTF-8');
      $stmt->close();
    }
  }

  if (!empty($errors)) {
    echo "<script>alert('" . implode("\\n", $errors) . "');</script>";
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sign Up</title>
  <link rel="stylesheet" href="registrasi.css" />
</head>

<body>
  <h1>notekeeper</h1>

  <div class="sign-user">
    <div class="logo-detail">
      <img src="note.svg" alt="logo" />
      <h4 class="logo-title">notekeeper</h4>
    </div>

    <form id="signupForm" method="POST">
      <h3>Sign Up</h3>
      <p>Create your account.</p>

      <div class="form-group">
        <input name="fullname" id="fullname" class="form-control" type="text" placeholder="Full name" required />
      </div>

      <div class="form-group">
        <input name="lastname" id="lastname" class="form-control" type="text" placeholder="Last name" required />
      </div>

      <div class="form-group">
        <input name="email" id="email" class="form-control" type="email" placeholder="Email" required />
        <small id="email-error" style="color: red; display: none;">Email wajib diisi dan harus valid</small>
      </div>

      <div class="form-group">
        <input name="password" id="password" class="form-control" type="password" placeholder="Password" required />
        <small id="password-error" style="color: red; display: none;">Password wajib diisi dan minimal 8
          karakter</small>
      </div>

      <div class="form-group">
        <input name="confirmPassword" id="confirmPassword" class="form-control" type="password"
          placeholder="Confirm Password" required />
        <small id="confirm-password-error" style="color: red; display: none;">Konfirmasi password wajib diisi dan harus sama</small>
      </div>

      <div class="form-group custom-control">
        <input type="checkbox" class="custom-control-input" id="customCheck1" />
        <label class="custom-control-label" for="customCheck1">I agree with the terms of use</label>
      </div>

      <div class="form-group">
        <button type="submit" class="btn">Sign Up</button>
      </div>

      <p class="mt-3 mb-0">
        Already have an Account?
        <a href="login.php" class="text-primary"><b>Sign In</b></a>
      </p>
    </form>
  </div>
</body>

</html>