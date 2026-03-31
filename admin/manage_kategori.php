<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}
include '../config/db.php';

// Handle delete kategori
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = $_GET['delete'];
    // Check if kategori is used in aspirasi
    $check_sql = "SELECT COUNT(*) as count FROM aspirasi WHERE id_kategori = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("i", $id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    $count = $check_result->fetch_assoc()['count'];
    $check_stmt->close();

    if ($count > 0) {
        $error_message = "Kategori tidak dapat dihapus karena masih digunakan dalam aspirasi.";
    } else {
        $delete_sql = "DELETE FROM kategori WHERE id = ?";
        $delete_stmt = $conn->prepare($delete_sql);
        $delete_stmt->bind_param("i", $id);
        if ($delete_stmt->execute()) {
            $success_message = "Kategori berhasil dihapus.";
        } else {
            $error_message = "Gagal menghapus kategori.";
        }
        $delete_stmt->close();
    }
}

// Handle add kategori
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nama_kategori'])) {
    $nama_kategori = trim($_POST['nama_kategori']);
    if (!empty($nama_kategori)) {
        $insert_sql = "INSERT INTO kategori (nama_kategori) VALUES (?)";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("s", $nama_kategori);
        if ($insert_stmt->execute()) {
            $success_message = "Kategori berhasil ditambahkan.";
        } else {
            $error_message = "Gagal menambahkan kategori. Mungkin nama sudah ada.";
        }
        $insert_stmt->close();
    } else {
        $error_message = "Nama kategori tidak boleh kosong.";
    }
}

// Get all kategori
$sql = "SELECT id, nama_kategori FROM kategori ORDER BY nama_kategori";
$result = $conn->query($sql);
$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Kategori - Mutu Saranaku</title>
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
                <a href="../logout.php" class="btn btn-primary btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <div class="container-fluid">
            <h2>Kelola Kategori Aspirasi</h2>
            
            <?php if (isset($success_message)): ?>
                <div class="alert alert-success"><?php echo $success_message; ?></div>
            <?php endif; ?>
            <?php if (isset($error_message)): ?>
                <div class="alert alert-danger"><?php echo $error_message; ?></div>
            <?php endif; ?>

            <!-- Add Kategori Form -->
            <div class="table-container mb-4">
                <h5>Tambah Kategori Baru</h5>
                <form method="POST" class="row g-3">
                    <div class="col-md-8">
                        <input type="text" class="form-control" name="nama_kategori" placeholder="Nama Kategori" required>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary">Tambah Kategori</button>
                    </div>
                </form>
            </div>

            <!-- Kategori List -->
            <div class="table-container">
                <h5>Daftar Kategori</h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Kategori</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; if ($result->num_rows > 0): ?>
                                <?php while($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo htmlspecialchars($row['nama_kategori']); ?></td>
                                    <td class="action-icons">
                                        <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus kategori ini?')" title="Hapus"><i class="bi bi-trash-fill"></i></a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="3" class="text-center">Belum ada kategori.</td></tr>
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