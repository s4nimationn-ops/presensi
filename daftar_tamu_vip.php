<?php
include "conn.php";
$query = mysqli_query($conn, "SELECT * FROM tamu_vip ORDER BY nama ASC");
$total = mysqli_num_rows($query);
$hadir = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tamu_vip WHERE status_hadir=1"));
$belum = $total - $hadir;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Presensi - Universitas Teknologi Digital Indonesia</title>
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
        
        .stats-card {
            background: linear-gradient(135deg, rgba(248, 249, 250, 0.9) 0%, rgba(233, 236, 239, 0.9) 100%);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 20px;
            margin: 20px 0;
            border: none;
        }
        
        .stat-item {
            text-align: center;
            padding: 10px;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #6c757d;
            font-weight: 500;
            font-size: 0.9rem;
        }
        
        .stat-total {
            color: #4a6cf7;
        }
        
        .stat-hadir {
            color: #28a745;
        }
        
        .stat-belum {
            color: #dc3545;
        }
        
        .table-responsive {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .table {
            margin-bottom: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        
        .table thead th {
            background: linear-gradient(135deg,  #1e3c72 0%, #2a5298 100%);
            color: white;
            border: none;
            font-weight: 600;
            padding: 15px;
        }
        
        .table tbody tr {
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
        }
        
        .table tbody tr:hover {
            background: rgba(74, 108, 247, 0.1);
        }
        
        .table tbody td {
            padding: 12px 15px;
            vertical-align: middle;
        }
        
        .badge {
            font-size: 0.8rem;
            padding: 6px 12px;
            border-radius: 20px;
        }
        
        .btn-export {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-export:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(40, 167, 69, 0.3);
            color: white;
        }
        
        .list-icon {
            font-size: 3rem;
            color: white;
            margin-bottom: 15px;
            position: relative;
            z-index: 2;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #6c757d;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 15px;
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.5;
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
        <div class="card main-card">
            <div class="header-section">
                <i class="fas fa-clipboard-list list-icon"></i>
                <h2>Daftar Presensi</h2>
                <p>Monitoring kehadiran tamu vip secara real-time</p>
            </div>

            <div class="card-body p-4">
                <!-- Statistics Cards -->
                <div class="stats-card">
                    <div class="row">
                        <div class="col-md-4 stat-item">
                            <div class="stat-number stat-total"><?= $total ?></div>
                            <div class="stat-label">
                                <i class="fas fa-users me-1"></i>Total Tamu
                            </div>
                        </div>
                        <div class="col-md-4 stat-item">
                            <div class="stat-number stat-hadir"><?= $hadir ?></div>
                            <div class="stat-label">
                                <i class="fas fa-check-circle me-1"></i>Hadir
                            </div>
                        </div>
                        <div class="col-md-4 stat-item">
                            <div class="stat-number stat-belum"><?= $belum ?></div>
                            <div class="stat-label">
                                <i class="fas fa-clock me-1"></i>Belum Hadir
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Export Button -->
                <div class="d-flex justify-content-end mb-3">
                    <a href="export_presensi.php" class="btn btn-export">
                        <i class="fas fa-file-excel me-2"></i>Export ke Excel
                    </a>
                </div>

                <!-- Data Table -->
                <?php if ($total > 0): ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th style="width: 60px;">No</th>
                                <th>Nama</th>
                                <th style="width: 120px;">Kode QR</th>
                                <th style="width: 120px;">Status</th>
                                <th>Waktu Presensi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php 
                        $no = 1;
                        mysqli_data_seek($query, 0); // Reset pointer
                        while($row = mysqli_fetch_assoc($query)){
                            $status = $row['status_hadir'] ? 
                                "<span class='badge bg-success'><i class='fas fa-check me-1'></i>Hadir</span>" : 
                                "<span class='badge bg-danger'><i class='fas fa-times me-1'></i>Belum Hadir</span>";
                            
                            echo "<tr>
                                    <td><strong>$no</strong></td>
                                    <td><strong>{$row['nama']}</strong></td>
                                    <td><code>{$row['qr_code']}</code></td>
                                    <td>$status</td>
                                    <td>".($row['waktu_presensi'] ? date('d/m/Y H:i:s', strtotime($row['waktu_presensi'])) : '<span class="text-muted">-</span>')."</td>
                                  </tr>";
                            $no++;
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-users-slash"></i>
                    <h5>Belum Ada Data Tamu Vip</h5>
                    <p class="text-muted">Silakan tambah tamu terlebih dahulu melalui menu "Tambah Tamu Vip"</p>
                    <a href="admin_add.php" class="btn btn-primary">
                        <i class="fas fa-user-plus me-2"></i>Tambah Tamu Vip
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>