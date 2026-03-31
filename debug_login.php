<?php
// Script debug login - jalankan di browser
include 'config/db.php';

echo "<h2>Debug Login</h2>";

$nis_input = isset($_GET['nis']) ? $_GET['nis'] : 'admin123'; // Ganti dengan NIS yang dicoba
$password_input = isset($_GET['pw']) ? $_GET['pw'] : 'admin123'; // Ganti dengan password yang dicoba

echo "<p>Mencoba login dengan:</p>";
echo "<ul>";
echo "<li>NIS: <strong>$nis_input</strong></li>";
echo "<li>Password: <strong>$password_input</strong></li>";
echo "</ul>";

$sql = "SELECT * FROM users WHERE nis = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $nis_input);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    echo "<h3>User ditemukan:</h3>";
    echo "<ul>";
    echo "<li>ID: " . $user['id'] . "</li>";
    echo "<li>NIS: " . $user['nis'] . "</li>";
    echo "<li>Nama: " . $user['nama_lengkap'] . "</li>";
    echo "<li>Kelas: " . ($user['kelas'] ?? 'NULL') . "</li>";
    echo "<li>Role: " . $user['role'] . "</li>";
    echo "<li>Password Hash: <small>" . $user['password'] . "</small></li>";
    echo "</ul>";

    // Test password verify
    echo "<h3>Test Password Verify:</h3>";
    if (password_verify($password_input, $user['password'])) {
        echo "<span style='color: green; font-weight: bold;'>✓ PASSWORD BENAR (hash) - Login seharusnya berhasil</span>";
    } elseif ($password_input == $user['password']) {
        echo "<span style='color: orange; font-weight: bold;'>⚠ PASSWORD BENAR (plain text) - Perlu di-hash ulang untuk keamanan</span>";
    } else {
        echo "<span style='color: red; font-weight: bold;'>❌ PASSWORD SALAH</span>";

        // Coba generate hash baru untuk comparison
        $new_hash = password_hash($password_input, PASSWORD_DEFAULT);
        echo "<br><small>New hash yang seharusnya: $new_hash</small>";
    }
} else {
    echo "<span style='color: red; font-weight: bold;'>❌ USER TIDAK DITEMUKAN</span>";
}

$conn->close();

echo "<hr>";
echo "<p><a href='index.php'>Kembali ke Login</a> | <a href='reset_password.php'>Reset Password</a></p>";
?>