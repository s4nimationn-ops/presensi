<?php
include "conn.php";
include "phpqrcode/qrlib.php";

$sql = "SELECT nim, nama FROM presensi"; // ganti sesuai tabel
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Folder QR code
    $path = "qrcodes/";
    if (!file_exists($path)) {
        mkdir($path, 0777, true);
    }

    // Hapus file lama supaya tidak dobel
    array_map('unlink', glob("$path*.png"));

    while($row = $result->fetch_assoc()) {
        $nim  = $row['nim'];
        $nama = preg_replace('/[^A-Za-z0-9_\-]/', '_', $row['nama']); // aman untuk nama file

        $fileName = $path . $nim . "_" . $nama . ".png"; 

        // Generate QR (isi QR tetap NIM saja)
        QRcode::png($nim, $fileName, QR_ECLEVEL_L, 10);

        echo "QR untuk $nim - $nama berhasil dibuat.<br>";
    }

    echo '<br><a href="download_qr.php">Download Semua QR</a>';
} else {
    echo "Tidak ada data.";
}
?>
