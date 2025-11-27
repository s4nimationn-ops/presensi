<?php
session_start();

// --- Konfigurasi koneksi database ---
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "presensi";

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if ($username === '' || $password === '') {
        $error = "Username dan password wajib diisi.";
    } else {
        $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

        if ($conn->connect_error) {
            $error = "Koneksi database gagal: " . $conn->connect_error;
        } else {
            $sql = "SELECT id, username, password FROM users WHERE username = ? LIMIT 1";
            $stmt = $conn->prepare($sql);

            if ($stmt) {
                $stmt->bind_param("s", $username);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result && $result->num_rows === 1) {
                    $row = $result->fetch_assoc();
                    $db_pass = $row['password'];

                    // --- Cek password ---
                    if (
                        password_verify($password, $db_pass) || // jika tersimpan hash
                        $password === $db_pass                   // jika tersimpan plain
                    ) {
                        // Login berhasil
                        $_SESSION['user_id'] = $row['id'];
                        $_SESSION['username'] = $row['username'];

                        header("Location: index.php");
                        exit;
                    } else {
                        $error = "Password salah.";
                    }
                } else {
                    $error = "Username tidak ditemukan.";
                }

                $stmt->close();
            } else {
                $error = "Gagal menyiapkan query: " . $conn->error;
            }

            $conn->close();
        }
    }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Sistem Presensi Digital</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: url('bangunan.jpg') no-repeat center center fixed;
      background-size: cover;
    }
 .navbar-custom {
    background: linear-gradient(135deg,  #1e3c72 0%, #2a5298 100%);
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.navbar-brand {
    color: white !important;
    font-weight: 600;
    font-size: 1.2rem;
}

.nav-link {
    color: rgba(255,255,255,0.9) !important;
    font-weight: 500;
    transition: all 0.3s ease;
    margin: 0 5px;
    border-radius: 20px;
    padding: 8px 16px !important;
}

.nav-link:hover {
    color: white !important;
    background-color: rgba(255,255,255,0.1);
}

.nav-link.active {
    color: white !important;
    background-color: rgba(255,255,255,0.2);
}
    .login-box {
      background: white;
      border-radius: 15px;
      box-shadow: 0px 6px 15px rgba(0,0,0,0.2);
      padding: 30px;
      max-width: 380px;
      width: 100%;
    }
    .login-title {
      color: #1e3a8a;
      font-weight: bold;
      margin-bottom: 20px;
    }
    .btn-primary {
      background-color: #1e3a8a;
      border: none;
    }
    .btn-primary:hover {
      background-color: #0d1e5b;
    }
    .footer-text {
      margin-top: 15px;
      font-size: 0.9rem;
      color: #555;
    }
    .footer-text a {
      color: #1e3a8a;
      text-decoration: none;
      font-weight: 600;
    }
    .input-group-text {
      cursor: pointer;
    }
  </style>
</head>
<body>
  <!-- Navbar -->
 <nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container">
        <a class="navbar-brand" href="#">
            <i class="fas fa-graduation-cap me-2"></i>
            Sistem Presensi Digital
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
             
              
            </ul>
        </div>
    </div>
</nav>

  <!-- Login Box -->
  <div class="d-flex justify-content-center align-items-center" style="height: calc(100vh - 60px);">
    <div class="login-box text-center">
      <h2 class="login-title">Login</h2>

      <!-- Tampilkan pesan error jika ada -->
      <?php if (!empty($error)): ?>
        <div class="alert alert-danger alert-sm text-start" role="alert">
          <?php echo htmlspecialchars($error); ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($success)): ?>
        <div class="alert alert-success alert-sm text-start" role="alert">
          <?php echo htmlspecialchars($success); ?>
        </div>
      <?php endif; ?>

      <form action="" method="post" autocomplete="off">
        <div class="mb-3 text-start">
          <label for="username" class="form-label">Username</label>
          <input type="text" id="username" name="username" class="form-control" required
                 value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>">
        </div>
        <div class="mb-3 text-start">
          <label for="password" class="form-label">Password</label>
          <div class="input-group">
            <input type="password" id="password" name="password" class="form-control" required>
            <span class="input-group-text" id="togglePassword" title="Tampilkan / sembunyikan password">
              <i class="bi bi-eye-slash" id="iconToggle"></i>
            </span>
          </div>
        </div>
        <button type="submit" class="btn btn-primary w-100">Masuk</button>
      </form>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Toggle password visibility
    const togglePassword = document.getElementById("togglePassword");
    const passwordInput = document.getElementById("password");
    const iconToggle = document.getElementById("iconToggle");

    togglePassword.addEventListener("click", () => {
      const type = passwordInput.getAttribute("type") === "password" ? "text" : "password";
      passwordInput.setAttribute("type", type);

      // Ganti ikon mata
      if (type === "password") {
        iconToggle.classList.remove("bi-eye");
        iconToggle.classList.add("bi-eye-slash");
      } else {
        iconToggle.classList.remove("bi-eye-slash");
        iconToggle.classList.add("bi-eye");
      }
    });
  </script>
</body>
</html>
