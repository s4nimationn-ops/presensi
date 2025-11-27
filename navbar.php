<?php
// Get current page name
$current_page = basename($_SERVER['PHP_SELF']);
?>
<style>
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
</style>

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
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page == 'index.php') ? 'active' : '' ?>" href="index.php">
                        <i class="fas fa-qrcode me-1"></i>
                        Presensi
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page == 'admin_add.php') ? 'active' : '' ?>" href="admin_add.php">
                        <i class="fas fa-qrcode me-1"></i>
                        Tambah Data Tamu
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page == 'list_presensi.php') ? 'active' : '' ?>" href="list_presensi.php">
                        <i class="fas fa-list me-1"></i>
                        Daftar Presensi
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>