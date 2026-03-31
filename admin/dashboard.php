<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}
include '../config/db.php';

// Query untuk Statistik
 $total_siswa_result = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'siswa'");
 $total_siswa = $total_siswa_result->fetch_assoc()['count'];

 $total_aspirasi_result = $conn->query("SELECT COUNT(*) as count FROM aspirasi");
 $total_aspirasi = $total_aspirasi_result->fetch_assoc()['count'];

// Query untuk status terakhir
 $diproses_result = $conn->query("
    SELECT COUNT(*) as count FROM progres p1
    JOIN (SELECT id_aspirasi, MAX(tanggal_progres) as max_date FROM progres GROUP BY id_aspirasi) p2
    ON p1.id_aspirasi = p2.id_aspirasi AND p1.tanggal_progres = p2.max_date
    WHERE p1.status = 'Diproses'
");
 $diproses = $diproses_result->fetch_assoc()['count'];

 $selesai_result = $conn->query("
    SELECT COUNT(*) as count FROM progres p1
    JOIN (SELECT id_aspirasi, MAX(tanggal_progres) as max_date FROM progres GROUP BY id_aspirasi) p2
    ON p1.id_aspirasi = p2.id_aspirasi AND p1.tanggal_progres = p2.max_date
    WHERE p1.status = 'Selesai'
");
 $selesai = $selesai_result->fetch_assoc()['count'];

// Query untuk Tabel Data Aspirasi Terbaru
 $sql_aspirasi_terbaru = "
    SELECT a.id, a.judul, a.tanggal_submit, u.nis, u.nama_lengkap, u.kelas, k.nama_kategori,
           (SELECT p.status FROM progres p WHERE p.id_aspirasi = a.id ORDER BY p.tanggal_progres DESC LIMIT 1) AS current_status
    FROM aspirasi a
    JOIN users u ON a.id_user = u.id
    JOIN kategori k ON a.id_kategori = k.id
    ORDER BY a.tanggal_submit DESC
    LIMIT 5
";
 $result_aspirasi_terbaru = $conn->query($sql_aspirasi_terbaru);
 $conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Mutu Saranaku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --bg-color: #f7fbff; --primary-color: #0d6efd; --card-shadow: 0 6px 18px rgba(13,110,253,0.14); --text-color: #1e314f; }
        body { font-family: 'Poppins', sans-serif; background-color: var(--bg-color); margin: 0; padding: 0; color: var(--text-color); }
        .navbar-custom { background-color: #ffffff; border-bottom: 1px solid #dbe4f6; padding: 0.9rem 1.5rem; }
        .navbar-brand { font-weight: 700; font-size: 1.5rem; color: var(--primary-color) !important; }
        .main-content { padding: 1.8rem; }
        .welcome-text { font-size: 1.6rem; font-weight: 600; color: #0f2b55; }
        .stat-card { background: white; border-radius: 10px; padding: 1.4rem; box-shadow: var(--card-shadow); display: flex; align-items: center; justify-content: space-between; transition: transform 0.2s ease, box-shadow 0.2s ease; }
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(13,110,253,0.2); }
        .stat-card-icon { font-size: 2.2rem; width: 50px; text-align: center; }
        .stat-card-info h3 { margin: 0; font-size: 1.9rem; font-weight: 700; color: #0d6efd; }
        .stat-card-info p { margin: 0; color: #6b778d; }
        .stat-card-trend { font-size: 0.95rem; }
        .trend-up { color: #198754; } .trend-down { color: #dc3545; }
        .table-container { background: white; border-radius: 10px; padding: 1.4rem; box-shadow: var(--card-shadow); margin-top: 1.6rem; }
        .table-container h5 { font-weight: 700; margin-bottom: 1rem; color: #0d6efd; }
        .badge-status { padding: 0.4em 0.8em; font-size: 0.8em; font-weight: 500; border-radius: 6px; }
        .badge-diproses { background-color: #0d6efd; color: white; } .badge-selesai { background-color: #20c997; color: white; }
        .badge-menunggu { background-color: #ffc107; color: #212529; } .badge-ditolak { background-color: #dc3545; color: white; }
        .action-icons a { color: #0d6efd; text-decoration: none; margin: 0 5px; font-size: 1.1rem; }
        .action-icons a:hover { color: #0a58ca; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand" href="#"><i class="bi bi-mortarboard-fill"></i> Mutu Saranaku</a>
            <div class="d-flex ms-auto align-items-center">
                <a href="aspirasi_list.php" class="btn btn-outline-primary btn-sm me-2">Daftar Aspirasi</a>
                <a href="manage_kategori.php" class="btn btn-outline-primary btn-sm me-2">Kelola Kategori</a>
                <a href="manage_user.php" class="btn btn-outline-primary btn-sm me-2">Kelola User</a>
                <a href="../logout.php" class="btn btn-primary btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <div class="container-fluid">
            <h1 class="welcome-text">Selamat Datang, Admin Mutu</h1>
            <div class="row mt-4">
                <div class="col-md-3 mb-3"><div class="stat-card card-siswa"><div class="stat-card-info"><h3><?php echo $total_siswa; ?></h3><p>Siswa</p><span class="stat-card-trend trend-up"><i class="bi bi-arrow-up"></i> +2%</span></div><div class="stat-card-icon"><i class="bi bi-people-fill"></i></div></div></div>
                <div class="col-md-3 mb-3"><div class="stat-card card-aspirasi"><div class="stat-card-info"><h3><?php echo $total_aspirasi; ?></h3><p>Aspirasi</p><span class="stat-card-trend trend-up"><i class="bi bi-arrow-up"></i> +5%</span></div><div class="stat-card-icon"><i class="bi bi-chat-dots-fill"></i></div></div></div>
                <div class="col-md-3 mb-3"><div class="stat-card card-diproses"><div class="stat-card-info"><h3><?php echo $diproses; ?></h3><p>Diproses</p><span class="stat-card-trend trend-down"><i class="bi bi-arrow-down"></i> -1%</span></div><div class="stat-card-icon"><i class="bi bi-gear-fill"></i></div></div></div>
                <div class="col-md-3 mb-3"><div class="stat-card card-selesai"><div class="stat-card-info"><h3><?php echo $selesai; ?></h3><p>Selesai</p><span class="stat-card-trend trend-up"><i class="bi bi-arrow-up"></i> +10%</span></div><div class="stat-card-icon"><i class="bi bi-check-circle-fill"></i></div></div></div>
            </div>
            <div class="table-container">
                <h5>Data Aspirasi Terbaru</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead><tr><th>No</th><th>NIS</th><th>Nama Siswa</th><th>Kelas</th><th>Kategori</th><th>Aspirasi</th><th>Status</th><th>Aksi</th></tr></thead>
                        <tbody>
                            <?php $no = 1; if ($result_aspirasi_terbaru->num_rows > 0): ?>
                                <?php while($row = $result_aspirasi_terbaru->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo htmlspecialchars($row['nis']); ?></td>
                                    <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                                    <td><?php echo htmlspecialchars($row['kelas'] ?? '-'); ?></td>
                                    <td><?php echo htmlspecialchars($row['nama_kategori']); ?></td>
                                    <td><?php echo htmlspecialchars($row['judul']); ?></td>
                                    <td>
                                        <?php 
                                        $status = $row['current_status'] ?? 'Menunggu';
                                        $badge_class = 'badge-menunggu';
                                        if ($status == 'Diproses') $badge_class = 'badge-diproses';
                                        elseif ($status == 'Selesai') $badge_class = 'badge-selesai';
                                        elseif ($status == 'Ditolak') $badge_class = 'badge-ditolak';
                                        ?>
                                        <span class="badge-status <?php echo $badge_class; ?>"><?php echo $status; ?></span>
                                    </td>
                                    <td class="action-icons">
                                        <a href="aspirasi_action.php?id=<?php echo $row['id']; ?>" title="Lihat Detail"><i class="bi bi-eye-fill"></i></a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="7" class="text-center">Belum ada data aspirasi.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="text-end mt-3"><a href="aspirasi_list.php" class="btn btn-sm btn-primary">Lihat Semua <i class="bi bi-arrow-right"></i></a></div>
            </div>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>