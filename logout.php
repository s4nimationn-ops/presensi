<?php
session_start();       // mulai session
session_unset();       // hapus semua session
session_destroy();     // hancurkan session

// arahkan kembali ke halaman login
header("Location: login.php");
exit;
