<?php
session_start();
include "conn.php";

// 🔒 Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// --- Presensi Logic ---
$msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim = mysqli_real_escape_string($conn, $_POST['nim']);

    // Cari peserta berdasarkan QR code
    $query = mysqli_query($conn, "SELECT * FROM presensi WHERE nim='$nim'");
    if (mysqli_num_rows($query) > 0) {
        $peserta = mysqli_fetch_assoc($query);

        // Cek apakah VIP atau mahasiswa
        if ($peserta['jenis_tamu'] == 'Vip') {
            $alertClass = "alert-vip"; // custom class VIP
        } else {
            $alertClass = "alert"; // default mahasiswa
        }

        if ($peserta['status_hadir'] == 1) {
            $msg = "<div class='$alertClass alert-warning'><i class='fas fa-exclamation-triangle me-2'></i>{$peserta['nama']} ( Qode Qr: {$peserta['nim']}) sudah melakukan presensi sebelumnya.</div>";
        } else {
            $update = mysqli_query($conn, 
                "UPDATE presensi 
                 SET status_hadir=1, waktu_presensi=NOW()
                 WHERE nim='$nim'"
            );
            if ($update) {
                $msg = "<div class='$alertClass alert-success'><i class='fas fa-check-circle me-2'></i>Presensi berhasil: {$peserta['nama']} (Qode Qr: {$peserta['nim']})</div>";
            } else {
                $msg = "<div class='$alertClass alert-danger'><i class='fas fa-times-circle me-2'></i>Gagal menyimpan presensi. Coba lagi!</div>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Presensi QR Code - Universitas Teknologi Digital Indonesia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: url('bangunan.jpg') center/cover fixed;
            min-height: 100vh;
            position: relative;
        }
        .main-card {
            background: #ffffff;
            border-radius: 20px;
            border: 1px solid #e9ecef;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
        .header-section {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 30px;
            border-radius: 20px 20px 0 0;
            text-align: center;
        }
        .header-section h2 {
            font-weight: 600;
            margin-bottom: 10px;
        }
        .header-section p {
            opacity: 0.9;
            margin: 0;
        }
        .qr-input {
            border: 3px solid #e9ecef;
            border-radius: 15px;
            padding: 15px 20px;
            font-size: 1.2rem;
            text-align: center;
            transition: all 0.3s ease;
        }
        .qr-input:focus {
            border-color: #2a5298;
            box-shadow: 0 0 0 0.2rem rgba(74, 108, 247, 0.25);
            outline: none;
        }
        .btn-submit {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            border: none;
            border-radius: 15px;
            padding: 15px 30px;
            font-size: 1.1rem;
            font-weight: 600;
            color: white;
            transition: all 0.3s ease;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(74, 108, 247, 0.3);
            color: white;
        }
        .qr-icon {
            font-size: 4rem;
            color: #ffffffff;
            margin-bottom: 20px;
        }
        .alert {
            border-radius: 15px;
            border: none;
            padding: 15px 20px;
            font-weight: bold;
            font-size: 1.1rem;
        }
        .alert-vip {
            font-weight: 600;
            font-size: 1.2rem;
            background: linear-gradient(135deg, #FFD700, #FFA500);
            color: #111;
            border: none;
            border-left: 6px solid #ffbf00;
            border-radius: 15px;
            padding: 20px 25px;
            box-shadow: 0 8px 25px rgba(255, 165, 0, 0.4);
            display: flex;
            align-items: center;
            gap: 15px;
            animation: vipFade 0.6s ease;
        }
        .alert-vip i {
            font-size: 2rem;
            color: #d48806;
            flex-shrink: 0;
        }
        @keyframes vipFade {
            from { opacity: 0; transform: translateY(-10px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <?php include "navbar.php"; ?>
    
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card main-card">
                    <div class="header-section">
                        <i class="fas fa-qrcode qr-icon"></i>
                        <h2>Presensi Digital</h2>
                        <p>Scan QR Code untuk melakukan presensi</p>
                        <p class="mt-2">👤 Login sebagai: <b><?php echo htmlspecialchars($_SESSION['username']); ?></b></p>
                        <a href="logout.php" class="btn btn-sm btn-light mt-2">Logout</a>
                    </div>
                    
                    <div class="card-body p-4">
                        <?php if (!empty($msg)) echo $msg; ?>
                        
                        <form method="POST">
                            <div class="mb-4">
                                <label for="nim" class="form-label text-muted">Kode QR</label>
                                <input type="text" 
                                       name="nim" 
                                       id="nim"
                                       class="form-control qr-input" 
                                       placeholder="Arahkan scanner ke sini atau ketik kode" 
                                       autofocus 
                                       required>
                            </div>
                            
                            <button type="submit" class="btn btn-submit w-100">
                                <i class="fas fa-check me-2"></i>
                                Submit Presensi
                            </button>
                        </form>
                        
                        <div class="text-center mt-4">
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Pastikan QR Code sudah terdaftar di sistem
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
