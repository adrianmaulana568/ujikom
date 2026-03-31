<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}
include '../config/db.php';

 $aspirasi = null;
 $progres_history = null;

if (isset($_GET['id'])) {
    $aspirasi_id = $_GET['id'];
    
    // Ambil data aspirasi
    $sql_aspirasi = "
        SELECT a.id, a.judul, a.isi_aspirasi, a.tanggal_submit,
               u.nis, u.nama_lengkap, u.kelas,
               k.nama_kategori
        FROM aspirasi a
        JOIN users u ON a.id_user = u.id
        JOIN kategori k ON a.id_kategori = k.id
        WHERE a.id = $aspirasi_id
    ";
    $result_aspirasi = $conn->query($sql_aspirasi);
    if ($result_aspirasi->num_rows > 0) {
        $aspirasi = $result_aspirasi->fetch_assoc();
    }

    // Ambil riwayat progres
    $sql_progres = "SELECT status, keterangan, tanggal_progres FROM progres WHERE id_aspirasi = $aspirasi_id ORDER BY tanggal_progres DESC";
    $progres_history = $conn->query($sql_progres);
}

// Proses update status
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_aspirasi'])) {
    $id_aspirasi = $_POST['id_aspirasi'];
    $status = $_POST['status'];
    $keterangan = $_POST['keterangan'];

    $sql_update = "INSERT INTO progres (id_aspirasi, status, keterangan, tanggal_progres) VALUES (?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql_update);
    $stmt->bind_param("iss", $id_aspirasi, $status, $keterangan);
    
    if ($stmt->execute()) {
        $success_message = "Status berhasil diperbarui!";
        // Refresh data untuk menampilkan perubahan
        header("Location: aspirasi_action.php?id=$id_aspirasi&status=success");
        exit();
    } else {
        $error_message = "Gagal memperbarui status.";
    }
    $stmt->close();
}
 $conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Aspirasi - Mutu Saranaku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --bg-color: #f7fbff; --primary-color: #0d6efd; --card-shadow: 0 6px 18px rgba(13,110,253,0.14); --text-color: #1e314f; }
        body { font-family: 'Poppins', sans-serif; background-color: var(--bg-color); color: var(--text-color); }
        .navbar-custom { background-color: #ffffff; border-bottom: 1px solid #dbe4f6; padding: 0.9rem 1.5rem; }
        .navbar-brand { font-weight: 700; font-size: 1.5rem; color: var(--primary-color) !important; }
        .main-content { padding: 1.8rem; }
        .detail-container { background: white; border-radius: 10px; padding: 1.6rem; box-shadow: var(--card-shadow); }
        .form-label { font-weight: 600; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php"><i class="bi bi-mortarboard-fill"></i> Mutu Saranaku</a>
            <div class="d-flex ms-auto">
                <a href="aspirasi_list.php" class="btn btn-outline-light btn-sm me-2">Kembali</a>
                <a href="../logout.php" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <div class="container-fluid">
            <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    Status berhasil diperbarui!
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if ($aspirasi): ?>
            <div class="detail-container">
                <h2>Detail Aspirasi</h2>
                <hr>
                <div class="row mb-3">
                    <div class="col-md-4"><strong>NIS:</strong> <?php echo htmlspecialchars($aspirasi['nis']); ?></div>
                    <div class="col-md-4"><strong>Nama:</strong> <?php echo htmlspecialchars($aspirasi['nama_lengkap']); ?></div>
                    <div class="col-md-4"><strong>Kelas:</strong> <?php echo htmlspecialchars($aspirasi['kelas'] ?? '-'); ?></div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6"><strong>Tanggal Submit:</strong> <?php echo date('d-m-Y H:i', strtotime($aspirasi['tanggal_submit'])); ?></div>
                    <div class="col-md-6"><strong>Kategori:</strong> <?php echo htmlspecialchars($aspirasi['nama_kategori']); ?></div>
                </div>
                <div class="mb-3">
                    <strong>Judul:</strong>
                    <p><?php echo htmlspecialchars($aspirasi['judul']); ?></p>
                </div>
                <div class="mb-4">
                    <strong>Isi Aspirasi:</strong>
                    <p><?php echo nl2br(htmlspecialchars($aspirasi['isi_aspirasi'])); ?></p>
                </div>
                
                <hr>
                <h4>Ubah Status & Tindakan</h4>
                <form action="aspirasi_action.php" method="POST">
                    <input type="hidden" name="id_aspirasi" value="<?php echo $aspirasi['id']; ?>">
                    <div class="row">
                        <div class="col-md-4">
                            <label for="status" class="form-label">Status Baru</label>
                            <select name="status" id="status" class="form-select" required>
                                <option value="Menunggu">Menunggu</option>
                                <option value="Diproses">Diproses</option>
                                <option value="Selesai">Selesai</option>
                                <option value="Ditolak">Ditolak</option>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label for="keterangan" class="form-label">Keterangan / Tindakan</label>
                            <textarea name="keterangan" id="keterangan" class="form-control" rows="2" placeholder="Jelaskan alasan perubahan status atau tindakan yang diambil."></textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3">Perbarui Status</button>
                </form>

                <hr class="my-4">
                <h4>Riwayat Progres</h4>
                <?php if ($progres_history && $progres_history->num_rows > 0): ?>
                    <ul class="list-group">
                        <?php while($progres = $progres_history->fetch_assoc()): ?>
                            <li class="list-group-item">
                                <strong><?php echo htmlspecialchars($progres['status']); ?></strong>
                                <span class="float-end text-muted"><?php echo date('d-m-Y H:i', strtotime($progres['tanggal_progres'])); ?></span>
                                <p class="mb-0 mt-2"><?php echo nl2br(htmlspecialchars($progres['keterangan'])); ?></p>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted">Belum ada riwayat perubahan status.</p>
                <?php endif; ?>
            </div>
            <?php else: ?>
                <div class="alert alert-danger">Aspirasi tidak ditemukan.</div>
            <?php endif; ?>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>