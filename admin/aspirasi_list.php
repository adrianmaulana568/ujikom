<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}
include '../config/db.php';

// Filter parameters
$nama_filter = isset($_GET['nama']) ? $_GET['nama'] : '';
$bulan_filter = isset($_GET['bulan']) ? $_GET['bulan'] : '';
$tahun_filter = isset($_GET['tahun']) ? $_GET['tahun'] : '';
$kategori_filter = isset($_GET['kategori']) ? $_GET['kategori'] : '';

$sql = "
    SELECT 
        a.id, a.judul, a.tanggal_submit,
        u.nis, u.nama_lengkap, u.kelas,
        k.nama_kategori,
        (SELECT p.status FROM progres p WHERE p.id_aspirasi = a.id ORDER BY p.tanggal_progres DESC LIMIT 1) AS current_status
    FROM aspirasi a
    JOIN users u ON a.id_user = u.id
    JOIN kategori k ON a.id_kategori = k.id
    WHERE 1=1
";

$params = [];
$types = '';

if (!empty($nama_filter)) {
    $sql .= " AND u.nama_lengkap LIKE ?";
    $params[] = '%' . $nama_filter . '%';
    $types .= 's';
}

if (!empty($bulan_filter) && !empty($tahun_filter)) {
    $sql .= " AND MONTH(a.tanggal_submit) = ? AND YEAR(a.tanggal_submit) = ?";
    $params[] = $bulan_filter;
    $params[] = $tahun_filter;
    $types .= 'ii';
} elseif (!empty($tahun_filter)) {
    $sql .= " AND YEAR(a.tanggal_submit) = ?";
    $params[] = $tahun_filter;
    $types .= 'i';
}

if (!empty($kategori_filter)) {
    $sql .= " AND a.id_kategori = ?";
    $params[] = $kategori_filter;
    $types .= 'i';
}

$sql .= " ORDER BY a.tanggal_submit DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// Get kategori for filter
$kategori_list = [];
$result_kategori = $conn->query("SELECT id, nama_kategori FROM kategori");
if ($result_kategori->num_rows > 0) {
    while($row = $result_kategori->fetch_assoc()) {
        $kategori_list[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Aspirasi - Mutu Saranaku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --bg-color: #f7fbff; --primary-color: #0d6efd; --card-shadow: 0 6px 18px rgba(13,110,253,0.14); --text-color: #1e314f; }
        body { font-family: 'Poppins', sans-serif; background-color: var(--bg-color); color: var(--text-color); }
        .navbar-custom { background-color: #ffffff; border-bottom: 1px solid #dbe4f6; padding: 0.9rem 1.5rem; }
        .navbar-brand { font-weight: 700; font-size: 1.5rem; color: var(--primary-color) !important; }
        .main-content { padding: 1.8rem; }
        .table-container { background: white; border-radius: 10px; padding: 1.4rem; box-shadow: var(--card-shadow); }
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
                <a href="manage_kategori.php" class="btn btn-primary">Kelola Kategori</a>
            </div>
            
            <!-- Filter Form -->
            <div class="table-container mb-4">
                <form method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label for="nama" class="form-label">Nama Siswa</label>
                        <input type="text" class="form-control" id="nama" name="nama" value="<?php echo htmlspecialchars($nama_filter); ?>" placeholder="Cari nama siswa">
                    </div>
                    <div class="col-md-2">
                        <label for="bulan" class="form-label">Bulan</label>
                        <select class="form-select" id="bulan" name="bulan">
                            <option value="">Semua</option>
                            <?php for($i=1; $i<=12; $i++): ?>
                                <option value="<?php echo $i; ?>" <?php echo ($bulan_filter == $i) ? 'selected' : ''; ?>><?php echo date('F', mktime(0,0,0,$i,1)); ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="tahun" class="form-label">Tahun</label>
                        <input type="number" class="form-control" id="tahun" name="tahun" value="<?php echo htmlspecialchars($tahun_filter); ?>" placeholder="Tahun">
                    </div>
                    <div class="col-md-3">
                        <label for="kategori" class="form-label">Kategori</label>
                        <select class="form-select" id="kategori" name="kategori">
                            <option value="">Semua Kategori</option>
                            <?php foreach($kategori_list as $kat): ?>
                                <option value="<?php echo $kat['id']; ?>" <?php echo ($kategori_filter == $kat['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($kat['nama_kategori']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-secondary me-2">Filter</button>
                        <a href="aspirasi_list.php" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </form>
            </div>
            
            <div class="table-container">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>No</th><th>Tanggal Submit</th><th>NIS</th><th>Nama Siswa</th><th>Kelas</th>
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
                                <tr><td colspan="9" class="text-center">Belum ada data aspirasi.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</body>
</html>