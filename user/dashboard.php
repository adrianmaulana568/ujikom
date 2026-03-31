<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'siswa') {
    header("Location: ../index.php");
    exit();
}
include '../config/db.php';

 $user_id = $_SESSION['user_id'];

// Query statistik untuk user ini
 $total_aspirasi_result = $conn->query("SELECT COUNT(*) as count FROM aspirasi WHERE id_user = $user_id");
 $total_aspirasi = $total_aspirasi_result->fetch_assoc()['count'];

 $diproses_result = $conn->query("
    SELECT COUNT(*) as count FROM progres p1
    JOIN (SELECT id_aspirasi, MAX(tanggal_progres) as max_date FROM progres GROUP BY id_aspirasi) p2
    ON p1.id_aspirasi = p2.id_aspirasi AND p1.tanggal_progres = p2.max_date
    WHERE p1.status = 'Diproses' AND p1.id_aspirasi IN (SELECT id FROM aspirasi WHERE id_user = $user_id)
");
 $diproses = $diproses_result->fetch_assoc()['count'];

 $selesai_result = $conn->query("
    SELECT COUNT(*) as count FROM progres p1
    JOIN (SELECT id_aspirasi, MAX(tanggal_progres) as max_date FROM progres GROUP BY id_aspirasi) p2
    ON p1.id_aspirasi = p2.id_aspirasi AND p1.tanggal_progres = p2.max_date
    WHERE p1.status = 'Selesai' AND p1.id_aspirasi IN (SELECT id FROM aspirasi WHERE id_user = $user_id)
");
 $selesai = $selesai_result->fetch_assoc()['count'];

 $conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Siswa - Mutu Saranaku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --bg-color: #f7fbff; --primary-color: #0d6efd; --card-shadow: 0 6px 18px rgba(13,110,253,0.14); --text-color: #1e314f; }
        body { background-color: var(--bg-color); color: var(--text-color); }
        .dashboard-container { max-width: 900px; margin: 40px auto; }
        .card { border-radius: 10px; box-shadow: var(--card-shadow); border: none; }
        .card-header { background-color: white; color: var(--primary-color); border-radius: 10px 10px 0 0 !important; border-bottom: 1px solid #dbe4f6; }
        .stat-card { text-align: center; padding: 20px; }
        .stat-card h3 { font-size: 2.2rem; font-weight: bold; color: var(--primary-color); }
        .navbar-custom { background-color: #ffffff; border-bottom: 1px solid #dbe4f6; }
        .navbar-brand { color: var(--primary-color) !important; font-weight: 700; }
        .btn-primary { background-color: var(--primary-color); border-color: var(--primary-color); }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">Mutu Saranaku</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link text-primary" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link text-primary" href="buat_aspirasi.php">Buat Aspirasi</a></li>
                    <li class="nav-item"><a class="nav-link text-primary" href="aspirasi_saya.php">Aspirasi Saya</a></li>
                    <li class="nav-item"><span class="navbar-text me-3">Halo, <?php echo $_SESSION['nama_lengkap']; ?></span></li>
                    <li class="nav-item"><a class="btn btn-primary btn-sm" href="../logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container dashboard-container">
        <h2 class="mb-4">Dashboard Aspirasi Saya</h2>
        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="card stat-card">
                    <h3><?php echo $total_aspirasi; ?></h3>
                    <p class="text-muted">Total Aspirasi</p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card stat-card">
                    <h3><?php echo $diproses; ?></h3>
                    <p class="text-muted">Sedang Diproses</p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card stat-card">
                    <h3><?php echo $selesai; ?></h3>
                    <p class="text-muted">Selesai</p>
                </div>
            </div>
        </div>
        <div class="card mt-4">
            <div class="card-body">
                <h5 class="card-title">Apa yang ingin Anda lakukan?</h5>
                <a href="buat_aspirasi.php" class="btn btn-primary">Buat Aspirasi Baru</a>
                <a href="aspirasi_saya.php" class="btn btn-secondary">Lihat Semua Aspirasi Saya</a>
            </div>
        </div>
    </div>
</body>
</html>