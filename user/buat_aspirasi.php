<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'siswa') {
    header("Location: ../index.php");
    exit();
}
include '../config/db.php';

 $kategori_list = [];
 $result_kategori = $conn->query("SELECT id, nama_kategori FROM kategori");
if ($result_kategori->num_rows > 0) {
    while($row = $result_kategori->fetch_assoc()) {
        $kategori_list[] = $row;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = $conn->real_escape_string($_POST['judul']);
    $isi_aspirasi = $conn->real_escape_string($_POST['isi_aspirasi']);
    $id_kategori = $_POST['id_kategori'];
    $id_user = $_SESSION['user_id'];

    $sql = "INSERT INTO aspirasi (id_user, id_kategori, judul, isi_aspirasi, tanggal_submit) VALUES (?, ?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiss", $id_user, $id_kategori, $judul, $isi_aspirasi);
    
    if ($stmt->execute()) {
        $new_aspirasi_id = $stmt->insert_id;
        // Tambahkan status awal 'Menunggu' ke tabel progres
        $sql_progres = "INSERT INTO progres (id_aspirasi, status, keterangan, tanggal_progres) VALUES (?, 'Menunggu', 'Aspirasi telah diajukan dan menunggu tinjauan.', NOW())";
        $stmt_progres = $conn->prepare($sql_progres);
        $stmt_progres->bind_param("i", $new_aspirasi_id);
        $stmt_progres->execute();
        $stmt_progres->close();

        header("Location: aspirasi_saya.php?status=success");
        exit();
    } else {
        $error_message = "Terjadi kesalahan. Silakan coba lagi.";
    }
    $stmt->close();
}
 $conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buat Aspirasi - Mutu Saranaku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --bg-color: #f7fbff; --primary-color: #0d6efd; --card-shadow: 0 6px 18px rgba(13,110,253,0.14); --text-color: #1e314f; }
        body { background-color: var(--bg-color); color: var(--text-color); }
        .form-container { max-width: 900px; margin: 40px auto; }
        .card { border-radius: 10px; box-shadow: var(--card-shadow); }
        .card-header { background-color: white; border-bottom: 1px solid #dbe4f6; color: var(--primary-color); }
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

    <div class="container form-container">
        <div class="card">
            <div class="card-header">
                <h4>Buat Aspirasi Baru</h4>
            </div>
            <div class="card-body">
                <?php if (isset($error_message)): ?>
                    <div class="alert alert-danger"><?php echo $error_message; ?></div>
                <?php endif; ?>
                <form action="buat_aspirasi.php" method="POST">
                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul Aspirasi</label>
                        <input type="text" class="form-control" id="judul" name="judul" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_kategori" class="form-label">Kategori</label>
                        <select name="id_kategori" id="id_kategori" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($kategori_list as $kategori): ?>
                                <option value="<?php echo $kategori['id']; ?>"><?php echo htmlspecialchars($kategori['nama_kategori']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="isi_aspirasi" class="form-label">Isi Aspirasi</label>
                        <textarea class="form-control" id="isi_aspirasi" name="isi_aspirasi" rows="6" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Kirim Aspirasi</button>
                    <a href="dashboard.php" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>