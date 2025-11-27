<?php
include "conn.php";

$msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = mysqli_real_escape_string($conn, $_POST['kode_qr']);

    // Cari peserta berdasarkan QR code
    $query = mysqli_query($conn, "SELECT * FROM tamu_vip WHERE qr_code='$kode'");
    if (mysqli_num_rows($query) > 0) {
        $peserta = mysqli_fetch_assoc($query);

        if ($peserta['status_hadir'] == 1) {
            $msg = "<div class='alert alert-warning'><i class='fas fa-exclamation-triangle me-2'></i>{$peserta['nama']} sudah melakukan presensi sebelumnya.</div>";
        } else {
            // Update status hadir + waktu presensi + last_scan
            $update = mysqli_query($conn, 
                "UPDATE tamu_vip
                 SET status_hadir=1, waktu_presensi=NOW()
                 WHERE qr_code='$kode'"
            );
            if ($update) {
                $msg = "<div class='alert alert-success'><i class='fas fa-check-circle me-2'></i>Presensi berhasil: {$peserta['nama']}</div>";
            } else {
                $msg = "<div class='alert alert-danger'><i class='fas fa-times-circle me-2'></i>Gagal menyimpan presensi. Coba lagi!</div>";
            }
        }
    } else {
        $msg = "<div class='alert alert-danger'><i class='fas fa-times-circle me-2'></i>QR Code tidak ditemukan di database!</div>";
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
            background: linear-gradient(135deg,  #1e3c72 0%, #2a5298 100%);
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
        
        .qr-input {
            border: 3px solid #e9ecef;
            border-radius: 15px;
            padding: 15px 20px;
            font-size: 1.2rem;
            text-align: center;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
        }
        
        .qr-input:focus {
            border-color: #4a6cf7;
            box-shadow: 0 0 0 0.2rem rgba(74, 108, 247, 0.25);
            outline: none;
            background: rgba(255, 255, 255, 1);
        }
        
        .btn-submit {
            background: linear-gradient(135deg,  #1e3c72 0%, #2a5298 100%);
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
            position: relative;
            z-index: 2;
        }
        
        .alert {
            border-radius: 15px;
            border: none;
            padding: 15px 20px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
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
            <div class="col-md-6 col-lg-5">
                <div class="card main-card">
                    <div class="header-section">
                        <i class="fas fa-qrcode qr-icon"></i>
                        <h2>Presensi TAMU VIP</h2>
                        <p>Scan QR Code untuk melakukan presensi</p>
                    </div>
                    
                    <div class="card-body p-4">
                        <?php if (!empty($msg)) echo $msg; ?>
                        
                        <form method="POST">
                            <div class="mb-4">
                                <label for="kode_qr" class="form-label text-muted">Kode QR</label>
                                <input type="text" 
                                       name="kode_qr" 
                                       id="kode_qr"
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
                                Pastikan QR Code Anda sudah terdaftar di sistem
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