<?php
include "conn.php";
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Set header supaya browser download file .xls
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=daftar_presensi.xls");
header("Cache-Control: max-age=0");

// Buat table HTML yang akan dibaca Excel
echo "<table border='1'>";
echo "<tr>
        <th>No</th>
        <th>NIM</th>
        <th>Nama</th>
        <th>Status</th>
        <th>Waktu Presensi</th>
      </tr>";

$query = mysqli_query($conn, "SELECT * FROM presensi ORDER BY nama ASC");
$no = 1;
while ($row = mysqli_fetch_assoc($query)) {
    $status = $row['status_hadir'] == 1 ? "Hadir" : "Belum Hadir";
    echo "<tr>
            <td>".$no."</td>
            <td>".$row['nim']."</td>
            <td>".$row['nama']."</td>
            <td>".$status."</td>
            <td>".$row['waktu_presensi']."</td>
          </tr>";
    $no++;
}

echo "</table>";
exit;
?>
