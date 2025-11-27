<?php
include "conn.php";
require "phpqrcode/qrlib.php";

$message = "";
$qr_image = "";
$nama = "";
$nim = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nim = mysqli_real_escape_string($conn, $_POST['nim']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);

    // Generate kode unik untuk QR
    $nim = strtoupper(substr(md5(uniqid(rand(), true)), 0, 8));

    // Simpan ke database
    $sql = "INSERT INTO presensi (nim, nama) VALUES ('$nim', '$nama')";
    if (mysqli_query($conn, $sql)) {
        // Path folder QR
        $qrDir = "qrcodes/";
        if (!file_exists($qrDir)) {
            mkdir($qrDir, 0777, true);
        }
        $qrFile = $qrDir . $nim . ".png";

        // Buat QR Code
        QRcode::png($nim, $qrFile, QR_ECLEVEL_L, 5);

        $message = "Data berhasil disimpan dengan QR Code: $nim";
        $qr_image = $qrFile;
    } else {
        $message = "Gagal menyimpan: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Peserta Presensi - Universitas Teknologi Digital Indonesia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: url('bangunan.jpg') center/cover fixed;
            min-height: 100vh;
            position: relative;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(255,165,0,0.1) 0%, rgba(255,69,0,0.1) 100%);
            z-index: -1;
        }
        
        .main-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(15px);
            border-radius: 25px;
            border: 2px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15), 0 0 0 1px rgba(255,255,255,0.1);
        }
        
        .header-section {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 35px;
            border-radius: 25px 25px 0 0;
            text-align: center;
            backdrop-filter: blur(15px);
            position: relative;
            overflow: hidden;
        }
        
        .header-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translate(0px, 0px) rotate(0deg); }
            33% { transform: translate(30px, -30px) rotate(120deg); }
            66% { transform: translate(-20px, 20px) rotate(240deg); }
        }
        
        .header-section h2 {
            font-weight: 600;
            margin-bottom: 10px;
            position: relative;
            z-index: 2;
        }
        
        .header-section p {
            opacity: 0.9;
            margin: 0;
            position: relative;
            z-index: 2;
        }
        
        .form-control {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 12px 15px;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
        }
        
        .form-control:focus {
            border-color: #4a6cf7;
            box-shadow: 0 0 0 0.2rem rgba(74, 108, 247, 0.25);
            background: rgba(255, 255, 255, 1);
        }
        
        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 8px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(74, 108, 247, 0.3);
        }
        
        .btn-success {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(40, 167, 69, 0.3);
        }
        
        .qr-section {
            background: linear-gradient(135deg, rgba(248, 249, 250, 0.9) 0%, rgba(233, 236, 239, 0.9) 100%);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            margin: 20px 0;
        }
        
        .qr-section h5 {
            color: #4a6cf7;
            font-weight: 600;
            margin-bottom: 15px;
        }
        
        .qr-image {
            border: 3px solid #4a6cf7;
            border-radius: 10px;
            padding: 10px;
            background: rgba(255, 255, 255, 0.95);
            display: inline-block;
        }
        
        .alert {
            border-radius: 10px;
            border: none;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        
        .user-icon {
            font-size: 3rem;
            color: white;
            margin-bottom: 15px;
            position: relative;
            z-index: 2;
        }

        .card-body {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 0 0 25px 25px;
        }
    </style>
</head>
<body>
    <?php include "navbar.php"; ?>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card main-card">
                    <div class="header-section">
                        <i class="fas fa-user-plus user-icon"></i>
                        <h2>Tambah Peserta Presensi</h2>
                        <p>Daftarkan mahasiswa / tamu baru dan generate QR Code</p>
                    </div>

                    <div class="card-body p-4">
                        <?php if (!empty($message)): ?>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                <?= $message ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($qr_image)): ?>
                            <div class="qr-section">
                                <h5><i class="fas fa-qrcode me-2"></i>QR Code untuk <?= htmlspecialchars($nama) ?></h5>
                                <p class="text-muted mb-3">NIM: <?= htmlspecialchars($nim) ?></p>
                                <div class="qr-image">
                                    <img src="<?= $qr_image ?>" alt="QR Code" class="img-fluid" style="max-width:200px;">
                                </div>
                                <div class="mt-3">
                                    <a href="<?= $qr_image ?>" download class="btn btn-success">
                                        <i class="fas fa-download me-2"></i>Download QR Code
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>

                        <form method="post">
                            <div class="mb-3">
                            
                            <div class="mb-4">
                                <label for="nama" class="form-label">
                                    <i class="fas fa-user me-1"></i>Nama Lengkap
                                </label>
                                <input type="text" name="nama" id="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-plus-circle me-2"></i>Simpan & Buat QR Code
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>