<?php
// =====================================================
// TEST KONEKSI DATABASE
// =====================================================

echo "<h2>Test Koneksi Database Mutu Saranaku</h2>";
echo "<hr>";

$host = 'localhost';
$username = 'root';
$password = '';
$db_name = 'db_mutusaranaku';

// Test 1: Koneksi ke MySQL
echo "<h3>1. Test Koneksi ke MySQL...</h3>";
$conn = new mysqli($host, $username, $password);

if ($conn->connect_error) {
    echo "<span style='color: red;'><strong>❌ GAGAL:</strong> " . $conn->connect_error . "</span><br>";
    echo "<p>💡 Pastikan MySQL sudah berjalan di XAMPP/WAMP</p>";
    die();
} else {
    echo "<span style='color: green;'><strong>✓ BERHASIL</strong></span> Terhubung ke MySQL<br>";
}

// Test 2: Cek Database
echo "<h3>2. Cek Database '{$db_name}'...</h3>";
$database_exists = $conn->select_db($db_name);

if (!$database_exists) {
    echo "<span style='color: orange;'><strong>⚠ DATABASE BELUM ADA</strong></span><br>";
    echo "<p>💡 Jalankan langkah setup berikut:</p>";
    echo "<ol>";
    echo "<li>Buka PhpMyAdmin: http://localhost/phpmyadmin</li>";
    echo "<li>Buat database baru atau import file <code>db_mutusaranaku.sql</code></li>";
    echo "<li>Refresh halaman ini</li>";
    echo "</ol>";
} else {
    echo "<span style='color: green;'><strong>✓ BERHASIL</strong></span> Database ditemukan<br>";
    
    // Test 3: Cek Tabel
    echo "<h3>3. Cek Table di Database...</h3>";
    
    $tables = ['users', 'kategori', 'aspirasi', 'progres'];
    foreach ($tables as $table) {
        $result = $conn->query("SHOW TABLES LIKE '{$table}'");
        if ($result->num_rows > 0) {
            echo "<span style='color: green;'>✓</span> Tabel <code>{$table}</code> ada<br>";
        } else {
            echo "<span style='color: red;'>❌</span> Tabel <code>{$table}</code> TIDAK ADA<br>";
        }
    }
    
    // Test 4: Cek Data User
    echo "<h3>4. Cek Data User...</h3>";
    $result = $conn->query("SELECT COUNT(*) as jumlah FROM users");
    $data = $result->fetch_assoc();
    echo "Total user: <strong>" . $data['jumlah'] . "</strong><br>";
    
    if ($data['jumlah'] > 0) {
        echo "<p>Daftar User:</p>";
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>NIS</th><th>Nama</th><th>Role</th></tr>";
        $result = $conn->query("SELECT nis, nama_lengkap, role FROM users");
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['nis'] . "</td>";
            echo "<td>" . $row['nama_lengkap'] . "</td>";
            echo "<td>" . $row['role'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
}

$conn->close();

echo "<hr>";
echo "<p><strong>Status Checklist:</strong></p>";
echo "<ul>";
echo "<li>✓ PHP terinstall</li>";
echo "<li>✓ MySQL terinstall</li>";
echo "<li>? Database siap (cek di atas)</li>";
echo "<li>? Aplikasi siap dijalankan</li>";
echo "</ul>";
?>

<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial; padding: 20px; background: #f5f5f5; }
        h2, h3 { color: #333; }
        table { background: white; border-collapse: collapse; }
        code { background: #f0f0f0; padding: 2px 5px; border-radius: 3px; }
    </style>
</head>
<body>
</body>
</html>
