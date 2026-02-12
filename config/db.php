<?php
 $host = 'localhost';
 $username = 'root'; // Ganti dengan username MySQL Anda
 $password = '';     // Ganti dengan password MySQL Anda
 $db_name = 'db_mutusaranaku';

// Membuat koneksi
 $conn = new mysqli($host, $username, $password, $db_name);

// Mengecek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>