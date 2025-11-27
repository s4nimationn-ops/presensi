<?php
// Hapus semua output buffer dan matikan output buffering
while (ob_get_level() > 0) {
    ob_end_clean();
}

// Set headers SSE
header('Content-Type: text/event-stream');
header('Cache-Control: no-cache');
header('Connection: keep-alive');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: *');

// Include koneksi database
include "conn.php";

// Ignore user abort - biarkan script tetap berjalan
ignore_user_abort(true);
// Set timeout unlimited
set_time_limit(0);

function sendSSEData($data, $event = 'message') {
    echo "event: {$event}\n";
    echo "data: " . json_encode($data) . "\n\n";
    
    // Flush output
    if (ob_get_level() > 0) {
        ob_flush();
    }
    flush();
}

// Variabel untuk melacak data terakhir
$last_count = 0;
$last_hash = '';

try {
    // Loop utama untuk menjaga koneksi tetap terbuka
    while (true) {
        // Cek apakah client masih terhubung
        if (connection_aborted()) {
            break;
        }
        
        // Query untuk menghitung total peserta
        $count_query = "SELECT COUNT(*) as total_count 
                        FROM presensi 
                        WHERE DATE(waktu_presensi) = CURDATE()";
        $count_result = mysqli_query($conn, $count_query);
        $total_count = 0;
        
        if ($count_result && $count_row = mysqli_fetch_assoc($count_result)) {
            $total_count = (int)$count_row['total_count'];
        }
        
        // Query untuk mengambil 5 peserta terbaru
        $query = "SELECT nama, nim, waktu_presensi
                  FROM presensi 
                  WHERE DATE(waktu_presensi) = CURDATE() 
                  ORDER BY waktu_presensi DESC 
                  LIMIT 5";
        
        $result = mysqli_query($conn, $query);
        
        $html_output = '';
        $current_data = [];
        
        if (mysqli_num_rows($result) > 0) {
            $no = 1;
            while ($row = mysqli_fetch_assoc($result)) {
                $nama = htmlspecialchars($row['nama']);
                $nim = htmlspecialchars($row['nim']);
                $waktu = date('H:i:s', strtotime($row['waktu_presensi']));
                
                // Simpan data untuk perbandingan
                $current_data[] = $nama . $nim . $waktu;
                
                $html_output .= '<div class="person-card" style="animation-delay: ' . (($no - 1) * 0.05) . 's;">';
                $html_output .= '    <div class="person-number">' . $no . '</div>';
                $html_output .= '    <div class="person-info">';
                $html_output .= '        <div>';
                $html_output .= '            <div class="person-name">' . $nama . '</div>';
                $html_output .= '            <div class="person-nim">' . $nim . '</div>';
                $html_output .= '        </div>';
                $html_output .= '        <div class="person-time">';
                $html_output .= '            <i class="fas fa-clock"></i>';
                $html_output .= '            ' . $waktu;
                $html_output .= '        </div>';
                $html_output .= '        <div>';
                $html_output .= '            <span class="person-status">';
                $html_output .= '                <i class="fas fa-check"></i> Hadir';
                $html_output .= '            </span>';
                $html_output .= '        </div>';
                $html_output .= '    </div>';
                $html_output .= '</div>';
                $no++;
            }
        } else {
            $html_output = '<div class="empty-state">';
            $html_output .= '    <i class="fas fa-users"></i>';
            $html_output .= '    <h4>Belum Ada Peserta Yang Melakukan Presensi</h4>';
            $html_output .= '    <p>Para peserta wisuda dapat melakukan presensi dengan memindai QR Code yang tersedia</p>';
            $html_output .= '</div>';
        }
        
        // Buat hash dari data saat ini untuk mendeteksi perubahan
        $current_hash = md5(implode('', $current_data) . $total_count);
        
        // Hanya kirim data jika ada perubahan atau untuk keep-alive
        if ($current_hash !== $last_hash || $total_count !== $last_count) {
            $response = array(
                'html' => $html_output,
                'total_count' => $total_count,
                'displayed_count' => min($total_count, 5),
                'timestamp' => date('Y-m-d H:i:s')
            );
            
            sendSSEData($response);
            
            // Update data terakhir
            $last_hash = $current_hash;
            $last_count = $total_count;
        } else {
            // Kirim ping untuk menjaga koneksi
            sendSSEData(['type' => 'ping'], 'ping');
        }
        
        // Tunggu 3 detik sebelum cek lagi
        sleep(3);
    }

} catch (Exception $e) {
    $error_response = array(
        'error' => true,
        'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
    );
    sendSSEData($error_response, 'error');
}

// Tutup koneksi
mysqli_close($conn);
exit();
?>