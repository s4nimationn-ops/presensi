<?php
include "conn.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Welcome Presensi Wisuda</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f8f9fa;
            font-family: 'Inter', sans-serif;
            color: #2c3e50;
            height: 100vh;
            overflow: hidden; /* Mencegah scroll pada body */
            display: flex;
            flex-direction: column;
        }

        /* Header Section - Dikecilkan */
        .header-section {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 15px 0; /* Dikurangi dari 30px */
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            flex-shrink: 0; /* Tidak mengecil */
        }

        .logo-container {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px; /* Dikurangi dari 20px */
        }

        .logo-img {
            width: 50px; /* Dikurangi dari 80px */
            height: 50px; /* Dikurangi dari 80px */
            object-fit: contain;
            margin-right: 15px; /* Dikurangi dari 20px */
            background: rgba(255,255,255,0.1);
            padding: 8px; /* Dikurangi dari 10px */
            border-radius: 12px; /* Dikurangi dari 15px */
            border: 2px solid rgba(255,255,255,0.2);
        }

        .university-info h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 1.8rem; /* Dikurangi dari 2.5rem */
            font-weight: 700;
            margin-bottom: 5px;
            letter-spacing: -0.5px;
        }

        .university-info p {
            font-size: 0.95rem; /* Dikurangi dari 1.1rem */
            opacity: 0.9;
            font-weight: 300;
        }

        .event-info {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-radius: 12px; /* Dikurangi dari 15px */
            padding: 15px; /* Dikurangi dari 25px */
            margin-top: 15px; /* Dikurangi dari 25px */
        }

        .event-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem; /* Dikurangi dari 1.8rem */
            font-weight: 600;
            text-align: center;
            margin-bottom: 10px; /* Dikurangi dari 15px */
        }

        .event-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); /* Dikurangi dari 200px */
            gap: 15px; /* Dikurangi dari 20px */
            text-align: center;
        }

        .event-detail-item {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .event-detail-item i {
            font-size: 1.2rem; /* Dikurangi dari 1.5rem */
            margin-bottom: 6px; /* Dikurangi dari 8px */
            opacity: 0.8;
        }

        .event-detail-label {
            font-size: 0.8rem; /* Dikurangi dari 0.9rem */
            opacity: 0.8;
            margin-bottom: 4px;
        }

        .event-detail-value {
            font-size: 0.95rem; /* Dikurangi dari 1.1rem */
            font-weight: 600;
        }

        /* Main Content Area */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            padding: 20px;
            gap: 20px;
        }

        /* Stats Section */
        .stats-section {
            background: white;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            border-radius: 15px;
            padding: 20px; /* Dikurangi dari 25px */
            flex-shrink: 0;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 20px;
        }

        .stat-card {
            text-align: center;
            padding: 15px; /* Dikurangi dari 20px */
            background: #f8f9fa;
            border-radius: 12px;
            border-left: 4px solid #1e3c72;
        }

        .stat-number {
            font-size: 1.8rem; /* Dikurangi dari 2.2rem */
            font-weight: 700;
            color: #1e3c72;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 0.9rem; /* Dikurangi dari 0.95rem */
            color: #666;
            font-weight: 500;
        }

        /* Participants Section */
        .participants-section {
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            overflow: hidden;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .section-header {
            background: #f8f9fa;
            padding: 15px 20px; /* Dikurangi padding */
            border-bottom: 1px solid #e9ecef;
            flex-shrink: 0;
        }

        .section-title {
            font-size: 1.2rem; /* Dikurangi dari 1.4rem */
            font-weight: 600;
            color: #2c3e50;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .participants-list {
            flex: 1;
            overflow-y: auto;
            padding: 10px 0; /* Dikurangi dari 20px */
        }

        /* Person Card */
        .person-card {
            display: flex;
            align-items: center;
            padding: 15px 20px; /* Dikurangi dari 20px 30px */
            border-bottom: 1px solid #f1f3f4;
            transition: all 0.3s ease;
            animation: slideInRight 0.6s ease forwards;
            opacity: 0;
            transform: translateX(30px);
        }

        .person-card:hover {
            background: #f8f9fa;
        }

        .person-card:last-child {
            border-bottom: none;
        }

        @keyframes slideInRight {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .person-number {
            background: #1e3c72;
            color: white;
            width: 35px; /* Dikurangi dari 40px */
            height: 35px; /* Dikurangi dari 40px */
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.8rem; /* Dikurangi dari 0.9rem */
            margin-right: 15px; /* Dikurangi dari 20px */
            flex-shrink: 0;
        }

        .person-info {
            flex: 1;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 15px; /* Dikurangi dari 20px */
            align-items: center;
        }

        .person-name {
            font-size: 1rem; /* Dikurangi dari 1.1rem */
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 4px;
        }

        .person-nim {
            font-size: 0.85rem; /* Dikurangi dari 0.9rem */
            color: #666;
        }

        .person-time {
            font-size: 0.85rem; /* Dikurangi dari 0.9rem */
            color: #28a745;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .person-status {
            background: #d4edda;
            color: #155724;
            padding: 5px 10px; /* Dikurangi dari 6px 12px */
            border-radius: 20px;
            font-size: 0.75rem; /* Dikurangi dari 0.8rem */
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px 30px; /* Dikurangi dari 60px */
            color: #666;
        }

        .empty-state i {
            font-size: 3rem; /* Dikurangi dari 4rem */
            margin-bottom: 15px; /* Dikurangi dari 20px */
            opacity: 0.3;
        }

        .empty-state h4 {
            margin-bottom: 10px;
            color: #495057;
        }

        /* Loading State */
        .loading-state {
            text-align: center;
            padding: 30px; /* Dikurangi dari 40px */
        }

        .loading-spinner {
            width: 30px; /* Dikurangi dari 40px */
            height: 30px; /* Dikurangi dari 40px */
            border: 3px solid #f3f3f3;
            border-top: 3px solid #1e3c72;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 15px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 10px; /* Dikurangi dari 30px */
            color: #666;
            font-size: 0.8rem; /* Dikurangi dari 0.9rem */
            flex-shrink: 0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .university-info h1 {
                font-size: 1.5rem; /* Dikurangi dari 2rem */
            }
            
            .event-details {
                grid-template-columns: 1fr;
                gap: 10px; /* Dikurangi dari 15px */
            }
            
            .person-info {
                grid-template-columns: 1fr;
                gap: 6px; /* Dikurangi dari 8px */
                text-align: left;
            }
            
            .main-content {
                padding: 10px; /* Dikurangi dari 15px */
            }
        }

        /* Scrollbar Styling */
        .participants-list::-webkit-scrollbar {
            width: 4px; /* Dikurangi dari 6px */
        }

        .participants-list::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .participants-list::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }

        .participants-list::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
    </style>
    <script>
let participantCount = 0;
let eventSource = null;
let reconnectAttempts = 0;
const maxReconnectAttempts = 5;

function updateClock() {
    const now = new Date();
    const timeOptions = { 
        timeZone: 'Asia/Jakarta',
        hour: '2-digit', 
        minute: '2-digit', 
        second: '2-digit',
        hour12: false
    };
    const dateOptions = { 
        timeZone: 'Asia/Jakarta',
        weekday: 'long', 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric' 
    };
    
    document.getElementById('current-time').textContent = now.toLocaleTimeString('id-ID', timeOptions);
    document.getElementById('current-date').textContent = now.toLocaleDateString('id-ID', dateOptions);
}

function updateStats(totalCount = null) {
    if (totalCount !== null) {
        document.getElementById('participant-count').textContent = totalCount;
        participantCount = totalCount;
    } else {
        const cards = document.querySelectorAll('.person-card').length;
        document.getElementById('participant-count').textContent = cards;
        participantCount = cards;
    }
}

function initializeSSE() {
    const container = document.getElementById("participants-container");
    
    // Tampilkan loading state hanya jika pertama kali
    if (reconnectAttempts === 0) {
        container.innerHTML = `
            <div class="loading-state">
                <div class="loading-spinner"></div>
                <p>Memuat data peserta wisuda...</p>
            </div>
        `;
    }

    // Tutup koneksi SSE sebelumnya jika ada
    if (eventSource) {
        eventSource.close();
    }

    // Buat koneksi SSE baru
    eventSource = new EventSource('sse_presensi.php');

    eventSource.onopen = function(event) {
        console.log('SSE Connection opened');
        reconnectAttempts = 0; // Reset reconnect attempts
    };

    eventSource.addEventListener('message', function(event) {
        try {
            const data = JSON.parse(event.data);
            
            // Abaikan ping messages
            if (data.type === 'ping') {
                console.log('SSE Ping received');
                return;
            }
            
            if (data.error) {
                container.innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-exclamation-triangle"></i>
                        <h4>Terjadi Kesalahan</h4>
                        <p>${data.message}</p>
                    </div>
                `;
                return;
            }

            // Update tampilan dengan data baru
            container.innerHTML = data.html;
            updateStats(data.total_count);
            
            // Add staggered animation untuk kartu baru
            const cards = container.querySelectorAll('.person-card');
            cards.forEach((card, index) => {
                card.style.animationDelay = (index * 0.1) + 's';
            });

            console.log('Data updated at:', data.timestamp);

        } catch (e) {
            console.error('Error parsing SSE data:', e);
        }
    });

    eventSource.addEventListener('ping', function(event) {
        console.log('SSE Ping received - connection alive');
    });

    eventSource.onerror = function(event) {
        console.error('SSE Error:', event);
        
        if (eventSource.readyState === EventSource.CLOSED) {
            reconnectAttempts++;
            
            if (reconnectAttempts <= maxReconnectAttempts) {
                console.log(`Attempting to reconnect... (${reconnectAttempts}/${maxReconnectAttempts})`);
                
                container.innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-wifi"></i>
                        <h4>Menyambungkan ulang...</h4>
                        <p>Percobaan ${reconnectAttempts} dari ${maxReconnectAttempts}</p>
                    </div>
                `;
                
                // Coba reconnect setelah delay
                setTimeout(() => {
                    initializeSSE();
                }, 3000);
            } else {
                container.innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-exclamation-triangle"></i>
                        <h4>Koneksi Terputus</h4>
                        <p>Silakan refresh halaman untuk mencoba kembali</p>
                    </div>
                `;
            }
        }
    };
}

// Handle page visibility change
document.addEventListener('visibilitychange', function() {
    if (document.hidden) {
        // Page tidak terlihat, hentikan SSE sementara
        if (eventSource) {
            eventSource.close();
        }
    } else {
        // Page terlihat lagi, restart SSE
        initializeSSE();
    }
});

// Update clock every second
setInterval(updateClock, 1000);

// Initialize on page load
window.onload = function() {
    updateClock();
    initializeSSE();
};

// Cleanup ketika page di-unload
window.addEventListener('beforeunload', function() {
    if (eventSource) {
        eventSource.close();
    }
});
</script>
</head>
<body>
    <!-- Header Section -->
    <div class="header-section">
        <div class="container">
            <div class="logo-container">
                <img src="logo.png" class="logo-img">
                <div class="university-info">
                    <h1>Universitas Teknologi Digital Indonesia</h1>
                </div>
            </div>
            
            <div class="event-info">
                <div class="event-title">
                    <i class="fas fa-graduation-cap"></i>
                    Selamat Datang di Acara Wisuda
                </div>
                <div class="event-details">
                    <div class="event-detail-item">
                        <i class="fas fa-calendar-alt"></i>
                        <div class="event-detail-label">Tanggal</div>
                        <div class="event-detail-value" id="current-date"></div>
                    </div>
                    <div class="event-detail-item">
                        <i class="fas fa-clock"></i>
                        <div class="event-detail-label">Waktu</div>
                        <div class="event-detail-value" id="current-time"></div>
                    </div>
                    <div class="event-detail-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div class="event-detail-label">Tempat</div>
                        <div class="event-detail-value">BALE LATIP</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="main-content">
        <!-- Stats Section -->
        <div class="stats-section">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number" id="participant-count">0</div>
                    <div class="stat-label">Tamu Hadir</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">195</div>
                    <div class="stat-label">Total Tamu</div>
                </div>
            </div>
        </div>

        <!-- Participants Section -->
        <div class="participants-section">
            <div class="section-header">
                <h3 class="section-title">
                    <i class="fas fa-list-ul"></i>
                    Daftar Hadir
                </h3>
            </div>
            <div class="participants-list" id="participants-container">
                <!-- Data akan dimuat via AJAX -->
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>&copy; 2025 Universitas Teknologi Digital Indonesia. Sistem Presensi Digital Wisuda.</p>
    </div>
</body>
</html>