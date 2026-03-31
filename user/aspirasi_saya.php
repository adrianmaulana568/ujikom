<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'siswa') {
    header("Location: ../index.php");
    exit();
}
include '../config/db.php';

 $user_id = $_SESSION['user_id'];
 $sql = "
    SELECT a.id, a.judul, a.tanggal_submit, k.nama_kategori,
           (SELECT p.status FROM progres p WHERE p.id_aspirasi = a.id ORDER BY p.tanggal_progres DESC LIMIT 1) AS current_status
    FROM aspirasi a
    JOIN kategori k ON a.id_kategori = k.id
    WHERE a.id_user = $user_id
    ORDER BY a.tanggal_submit DESC
";
 $result = $conn->query($sql);

// Ambil data untuk modal
 $aspirasi_details = [];
if ($result->num_rows > 0) {
    $aspirasi_ids = [];
    while($row = $result->fetch_assoc()) {
        $aspirasi_details[$row['id']] = $row;
        $aspirasi_ids[] = $row['id'];
    }
    // Ambil detail dan progres untuk setiap aspirasi
    foreach ($aspirasi_ids as $id) {
        $detail_sql = "SELECT a.isi_aspirasi, u.nama_lengkap, k.nama_kategori FROM aspirasi a JOIN users u ON a.id_user = u.id JOIN kategori k ON a.id_kategori = k.id WHERE a.id = $id";
        $detail_result = $conn->query($detail_sql);
        if ($detail_result->num_rows > 0) {
            $aspirasi_details[$id] = array_merge($aspirasi_details[$id], $detail_result->fetch_assoc());
        }
        
        $progres_sql = "SELECT status, keterangan, tanggal_progres FROM progres WHERE id_aspirasi = $id ORDER BY tanggal_progres DESC";
        $aspirasi_details[$id]['progres'] = $conn->query($progres_sql);
    }
}
 $conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aspirasi Saya - Mutu Saranaku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --bg-color: #f7fbff; --primary-color: #0d6efd; --card-shadow: 0 6px 18px rgba(13,110,253,0.14); --text-color: #1e314f; }
        body { background-color: var(--bg-color); color: var(--text-color); }
        .table-container { max-width: 900px; margin: 40px auto; }
        .card { border-radius: 10px; box-shadow: var(--card-shadow); }
        .card-header { background-color: white; border-bottom: 1px solid #dbe4f6; color: var(--primary-color); }
        .navbar-custom { background-color: #ffffff; border-bottom: 1px solid #dbe4f6; }
        .navbar-brand { color: var(--primary-color) !important; font-weight: 700; }
        .btn-primary { background-color: var(--primary-color); border-color: var(--primary-color); }
        .badge { border-radius: 0.5rem; padding: 0.4rem 0.7rem; }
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

    <div class="container table-container">
        <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Aspirasi Anda berhasil dikirim!
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h4>Daftar Aspirasi Saya</h4>
            </div>
            <div class="card-body">
                <?php if (!empty($aspirasi_details)): ?>
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($aspirasi_details as $aspirasi): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo date('d-m-Y', strtotime($aspirasi['tanggal_submit'])); ?></td>
                                <td><?php echo htmlspecialchars($aspirasi['judul']); ?></td>
                                <td><?php echo htmlspecialchars($aspirasi['nama_kategori']); ?></td>
                                <td>
                                    <?php 
                                    $status = $aspirasi['current_status'] ?? 'Menunggu';
                                    $badge_class = 'bg-warning';
                                    if ($status == 'Diproses') $badge_class = 'bg-info';
                                    elseif ($status == 'Selesai') $badge_class = 'bg-success';
                                    elseif ($status == 'Ditolak') $badge_class = 'bg-danger';
                                    ?>
                                    <span class="badge <?php echo $badge_class; ?>"><?php echo $status; ?></span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#detailModal<?php echo $aspirasi['id']; ?>">Lihat Detail</button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>Anda belum membuat aspirasi apapun. <a href="buat_aspirasi.php">Buat sekarang?</a></p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Modals untuk Detail -->
    <?php foreach ($aspirasi_details as $id => $aspirasi): ?>
    <div class="modal fade" id="detailModal<?php echo $id; ?>" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail: <?php echo htmlspecialchars($aspirasi['judul']); ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p><strong>Kategori:</strong> <?php echo htmlspecialchars($aspirasi['nama_kategori']); ?></p>
                    <p><strong>Tanggal Submit:</strong> <?php echo date('d-m-Y H:i', strtotime($aspirasi['tanggal_submit'])); ?></p>
                    <hr>
                    <p><strong>Isi Aspirasi:</strong></p>
                    <p><?php echo nl2br(htmlspecialchars($aspirasi['isi_aspirasi'])); ?></p>
                    <hr>
                    <p><strong>Riwayat Progres:</strong></p>
                    <?php if ($aspirasi['progres'] && $aspirasi['progres']->num_rows > 0): ?>
                        <ul class="list-group">
                            <?php while($progres = $aspirasi['progres']->fetch_assoc()): ?>
                                <li class="list-group-item">
                                    <strong><?php echo htmlspecialchars($progres['status']); ?></strong> - <small><?php echo date('d-m-Y H:i', strtotime($progres['tanggal_progres'])); ?></small>
                                    <p class="mb-0 mt-2"><?php echo nl2br(htmlspecialchars($progres['keterangan'])); ?></p>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    <?php else: ?>
                        <p class="text-muted">Belum ada perubahan status.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>