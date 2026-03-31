<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}
include '../config/db.php';

// Handle delete user
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $id) {
        $error_message = 'Tidak bisa menghapus akun admin yang sedang aktif.';
    } else {
        $check_sql = "SELECT role FROM users WHERE id = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("i", $id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        $user = $check_result->fetch_assoc();
        $check_stmt->close();

        if ($user) {
            $delete_sql = "DELETE FROM users WHERE id = ?";
            $delete_stmt = $conn->prepare($delete_sql);
            $delete_stmt->bind_param("i", $id);
            if ($delete_stmt->execute()) {
                $success_message = "User berhasil dihapus.";
            } else {
                $error_message = "Gagal menghapus user.";
            }
            $delete_stmt->close();
        } else {
            $error_message = "User tidak ditemukan.";
        }
    }
}

// Handle add user
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nis'], $_POST['nama_lengkap'], $_POST['password'], $_POST['role'])) {
    $nis = trim($_POST['nis']);
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $kelas = trim($_POST['kelas'] ?? '');
    $password = trim($_POST['password']);
    $role = trim($_POST['role']);

    if ($nis === '' || $nama_lengkap === '' || $password === '' || ($role !== 'admin' && $role !== 'siswa')) {
        $error_message = "Form harus diisi lengkap dan role valid.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $insert_sql = "INSERT INTO users (nis, nama_lengkap, kelas, password, role) VALUES (?, ?, ?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("sssss", $nis, $nama_lengkap, $kelas, $hash, $role);
        if ($insert_stmt->execute()) {
            $success_message = "User berhasil ditambahkan.";
        } else {
            if ($conn->errno == 1062) {
                $error_message = "NIS sudah terdaftar.";
            } else {
                $error_message = "Gagal menambahkan user.";
            }
        }
        $insert_stmt->close();
    }
}

// Fetch users
$has_created_at = false;
$col_check_sql = "SELECT COUNT(*) AS cnt FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'created_at'";
$col_check_res = $conn->query($col_check_sql);
if ($col_check_res) {
    $row_check = $col_check_res->fetch_assoc();
    $has_created_at = ((int)$row_check['cnt'] > 0);
    $col_check_res->free();
}

if ($has_created_at) {
    $sql = "SELECT id, nis, nama_lengkap, kelas, role, created_at FROM users ORDER BY created_at DESC";
} else {
    $sql = "SELECT id, nis, nama_lengkap, kelas, role FROM users ORDER BY id DESC";
}
$result = $conn->query($sql);
$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola User - Mutu Saranaku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --bg-color: #f7fbff; --primary-color: #0d6efd; --card-shadow: 0 6px 18px rgba(13,110,253,0.14); --text-color: #1e314f; }
        body { font-family: 'Poppins', sans-serif; background-color: var(--bg-color); color: var(--text-color); }
        .navbar-custom { background-color: #ffffff; border-bottom: 1px solid #dbe4f6; padding: 0.9rem 1.5rem; }
        .navbar-brand { font-weight: 700; font-size: 1.5rem; color: var(--primary-color) !important; }
        .main-content { padding: 1.8rem; }
        .table-container { background: white; border-radius: 10px; padding: 1.4rem; box-shadow: var(--card-shadow); }
        .action-icons a { color: #0d6efd; text-decoration: none; margin: 0 5px; font-size: 1.1rem; }
        .action-icons a:hover { color: #0a58ca; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php"><i class="bi bi-mortarboard-fill"></i> Mutu Saranaku</a>
            <div class="d-flex ms-auto">
                <a href="aspirasi_list.php" class="btn btn-outline-primary btn-sm me-2">Daftar Aspirasi</a>
                <a href="manage_kategori.php" class="btn btn-outline-primary btn-sm me-2">Kelola Kategori</a>
                <a href="manage_user.php" class="btn btn-outline-primary btn-sm me-2">Kelola User</a>
                <a href="../logout.php" class="btn btn-primary btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <div class="container-fluid">
            <h2>Kelola User</h2>

            <?php if (isset($success_message)): ?>
                <div class="alert alert-success"><?php echo $success_message; ?></div>
            <?php endif; ?>
            <?php if (isset($error_message)): ?>
                <div class="alert alert-danger"><?php echo $error_message; ?></div>
            <?php endif; ?>

            <div class="table-container mb-4">
                <h5>Tambah User</h5>
                <form method="POST" class="row g-3">
                    <div class="col-md-2"><input type="text" class="form-control" name="nis" placeholder="NIS" required></div>
                    <div class="col-md-3"><input type="text" class="form-control" name="nama_lengkap" placeholder="Nama Lengkap" required></div>
                    <div class="col-md-2"><input type="text" class="form-control" name="kelas" placeholder="Kelas"></div>
                    <div class="col-md-2"><input type="password" class="form-control" name="password" placeholder="Password" required></div>
                    <div class="col-md-2">
                        <select class="form-select" name="role" required>
                            <option value="siswa" selected>Siswa</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="col-md-1"><button type="submit" class="btn btn-primary w-100">Tambah</button></div>
                </form>
            </div>

            <div class="table-container">
                <h5>Daftar User</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIS</th>
                                <th>Nama</th>
                                <th>Kelas</th>
                                <th>Role</th>
                                <th>Terdaftar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; if ($result && $result->num_rows > 0): ?>
                                <?php while($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo htmlspecialchars($row['nis']); ?></td>
                                    <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                                    <td><?php echo htmlspecialchars($row['kelas'] ?: '-'); ?></td>
                                    <td><?php echo htmlspecialchars($row['role']); ?></td>
                                    <td><?php echo $has_created_at ? htmlspecialchars($row['created_at']) : '-'; ?></td>
                                    <td class="action-icons">
                                        <?php if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] != $row['id']): ?>
                                            <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus user ini?')" title="Hapus"><i class="bi bi-trash-fill"></i></a>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="7" class="text-center">Belum ada user.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>