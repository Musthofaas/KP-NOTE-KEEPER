<?php
session_start();
include 'config.php'; // koneksi ke keuangan_pribadi

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!empty($email) && !empty($password)) {
        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();

            if (password_verify($password, $row['password'])) {
                $_SESSION['user_id'] = $row['Id'];
                $_SESSION['fullname'] = $row['Fullname'];
                $_SESSION['email'] = $row['email'];

                header("Location: home.php");
                exit;
            } else {
                echo "<script>alert('Password salah!');</script>";
            }
        } else {
            echo "<script>alert('Email tidak ditemukan!');</script>";
        }
    } else {
        echo "<script>alert('Email dan Password wajib diisi!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sign Up</title>
  <link rel="stylesheet" href="login.css" />
</head>
<body>
  <h1>notekeeper</h1>
  <div class="sign-user">
    <div class="logo-detail">
      <img src="note.svg" class="logo-img" alt="logo" />
      <h4 class="logo-title">notekeeper</h4>
    </div>

    <!-- ✅ Form Sign Up -->
    <form method="POST">
      <h3>Sign In</h3>
      <p></p>
      

      <div class="form-group">
        <input name="email" id="email" class="form-control" type="email" placeholder="Email" required />
        <small id="email-error" style="color: red; display: none;">Email wajib diisi dan harus valid</small>
      </div>

      <div class="form-group">
        <input name="password" id="password" class="form-control" type="password" placeholder="Password" required />
        <small id="password-error" style="color: red; display: none;">Password wajib diisi dan minimal 8 karakter</small>
      </div>

      <div class="form-group">
        <input type="submit" value="Sign In" class="btn-primary">
      </div>
      <p class="text-center">
        Already have an Account?
        <a href="registrasi.php" class="text-primary"><b>Sign Up</b></a>
      </p>
    </form>
  </div>
</body>
</html>
