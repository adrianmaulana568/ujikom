<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}
include '../config/db.php';

 $sql = "
    SELECT 
        a.id, a.judul, a.tanggal_submit,
        u.nis, u.nama_lengkap,
        k.nama_kategori,
        (SELECT p.status FROM progres p WHERE p.id_aspirasi = a.id ORDER BY p.tanggal_progres DESC LIMIT 1) AS current_status
    FROM aspirasi a
    JOIN users u ON a.id_user = u.id
    JOIN kategori k ON a.id_kategori = k.id
    ORDER BY a.tanggal_submit DESC
";
 $result = $conn->query($sql);
 $conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Aspirasi - Mutu Saranaku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style> /* Salin style dari dashboard untuk konsistensi */ 
        :root { --bg-color: #f4f7f6; --primary-color: #1a2b47; }
        body { font-family: 'Poppins', sans-serif; background-color: var(--bg-color); }
        .navbar-custom { background-color: var(--primary-color); padding: 1rem 2rem; }
        .navbar-brand { font-weight: 600; font-size: 1.5rem; color: white !important; }
        .profile-img { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; vertical-align: middle; margin-left: 10px; }
        .main-content { padding: 2rem; }
        .table-container { background: white; border-radius: 10px; padding: 1.5rem; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .badge-status { padding: 0.4em 0.8em; font-size: 0.8em; font-weight: 500; border-radius: 5px; }
        .badge-diproses { background-color: #fd7e14; } .badge-selesai { background-color: #20c997; }
        .badge-menunggu { background-color: #ffc107; color: #212529; } .badge-ditolak { background-color: #dc3545; }
        .action-icons a { color: #6c757d; text-decoration: none; margin: 0 5px; font-size: 1.1rem; }
        .action-icons a:hover { color: var(--primary-color); }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php"><i class="bi bi-mortarboard-fill"></i> Mutu Saranaku</a>
            <div class="d-flex ms-auto">
                <a href="../logout.php" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Daftar Semua Aspirasi</h2>
            </div>
            <div class="table-container">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>No</th><th>Tanggal Submit</th><th>NIS</th><th>Nama Siswa</th>
                                <th>Kategori</th><th>Aspirasi</th><th>Status</th><th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; if ($result->num_rows > 0): ?>
                                <?php while($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo date('d-m-Y', strtotime($row['tanggal_submit'])); ?></td>
                                    <td><?php echo htmlspecialchars($row['nis']); ?></td>
                                    <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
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
                                <tr><td colspan="8" class="text-center">Belum ada data aspirasi.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</body>
</html>