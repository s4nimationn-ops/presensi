<?php
include "conn.php";

try {
    // Query untuk menghitung total peserta yang sudah presensi hari ini
    $count_query = "SELECT COUNT(*) as total_count 
                    FROM presensi 
                    WHERE DATE(waktu_presensi) = CURDATE()";
    $count_result = mysqli_query($conn, $count_query);
    $total_count = 0;
    
    if ($count_result && $count_row = mysqli_fetch_assoc($count_result)) {
        $total_count = (int)$count_row['total_count'];
    }
    
    // Query untuk mengambil 5 peserta terbaru yang sudah presensi hari ini
    $query = "SELECT nama, nim, waktu_presensi
              FROM presensi 
              WHERE DATE(waktu_presensi) = CURDATE() 
              ORDER BY waktu_presensi DESC 
              LIMIT 5"; // Hanya 5 peserta terbaru untuk ditampilkan
    
    $result = mysqli_query($conn, $query);
    
    $html_output = '';
    
    if (mysqli_num_rows($result) > 0) {
        $no = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            $nama = htmlspecialchars($row['nama']);
            $nim = htmlspecialchars($row['nim']);
            $waktu = $row['waktu_presensi'];
            
            // Format waktu
            $waktu_formatted = date('H:i:s', strtotime($waktu));
            
            $html_output .= '<div class="person-card" style="animation-delay: ' . (($no - 1) * 0.05) . 's;">';
            $html_output .= '    <div class="person-number">' . $no . '</div>';
            $html_output .= '    <div class="person-info">';
            $html_output .= '        <div>';
            $html_output .= '            <div class="person-name">' . $nama . '</div>';
            $html_output .= '            <div class="person-nim">' . $nim . '</div>';
            $html_output .= '        </div>';
            $html_output .= '        <div class="person-time">';
            $html_output .= '            <i class="fas fa-clock"></i>';
            $html_output .= '            ' . $waktu_formatted;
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
        // Tampilan ketika belum ada peserta yang presensi
        $html_output = '<div class="empty-state">';
        $html_output .= '    <i class="fas fa-users"></i>';
        $html_output .= '    <h4>Belum Ada Peserta Yang Melakukan Presensi</h4>';
        $html_output .= '    <p>Para peserta wisuda dapat melakukan presensi dengan memindai QR Code yang tersedia</p>';
        $html_output .= '</div>';
    }
    
    // Return JSON response dengan HTML dan total count
    $response = array(
        'html' => $html_output,
        'total_count' => $total_count,
        'displayed_count' => min($total_count, 5) // Jumlah yang ditampilkan (maksimal 5)
    );
    
    header('Content-Type: application/json');
    echo json_encode($response);
    
} catch (Exception $e) {
    $error_html = '<div class="empty-state">';
    $error_html .= '    <i class="fas fa-exclamation-triangle"></i>';
    $error_html .= '    <h4>Terjadi Kesalahan Sistem</h4>';
    $error_html .= '    <p>Mohon hubungi administrator: ' . htmlspecialchars($e->getMessage()) . '</p>';
    $error_html .= '</div>';
    
    $error_response = array(
        'html' => $error_html,
        'total_count' => 0,
        'displayed_count' => 0
    );
    
    header('Content-Type: application/json');
    echo json_encode($error_response);
}

// Tutup koneksi
mysqli_close($conn);
?>