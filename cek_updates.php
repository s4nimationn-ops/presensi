<?php
include "conn.php";

header('Content-Type: application/json');

try {
    $last_id = isset($_GET['last_id']) ? intval($_GET['last_id']) : 0;
    
    // Query untuk cek apakah ada data baru hari ini dengan ID lebih besar dari last_id
    $check_query = "SELECT MAX(id) as latest_id, COUNT(*) as count 
                    FROM presensi 
                    WHERE DATE(waktu_presensi) = CURDATE()";
    
    $result = mysqli_query($conn, $check_query);
    
    if ($result && $row = mysqli_fetch_assoc($result)) {
        $latest_id = intval($row['latest_id']);
        $count = intval($row['count']);
        
        // Jika ada data baru (ID terbaru lebih besar dari last_id yang dikirim)
        $has_update = ($latest_id > $last_id && $count > 0);
        
        $response = array(
            'has_update' => $has_update,
            'latest_id' => $latest_id,
            'total_count' => $count,
            'last_checked' => date('Y-m-d H:i:s')
        );
        
        echo json_encode($response);
    } else {
        // Jika query gagal
        echo json_encode(array(
            'has_update' => false,
            'latest_id' => $last_id,
            'total_count' => 0,
            'error' => 'Query failed'
        ));
    }
    
} catch (Exception $e) {
    echo json_encode(array(
        'has_update' => false,
        'latest_id' => 0,
        'total_count' => 0,
        'error' => $e->getMessage()
    ));
}

mysqli_close($conn);
?>