<?php
/*
File Konfigurasi Database
*/

// Pengaturan Database
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root'); // Ganti jika username database Anda berbeda
define('DB_PASSWORD', ''); // Ganti jika password database Anda berbeda
define('DB_NAME', 'tokoonline2');

// Membuat koneksi ke database
$mysqli = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Cek koneksi
if($mysqli === false){
    die("ERROR: Could not connect. " . $mysqli->connect_error);
}

// Mulai session untuk manajemen keranjang dan login
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Base URL untuk kemudahan navigasi
define('BASE_URL', 'http://localhost/tokoonline2/');

?>
