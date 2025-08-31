<?php
session_start();
include('../config/db.php');

// Pastikan user login dan berperan mahasiswa
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'mahasiswa') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user']['id'];
$absen_id = isset($_GET['absen_id']) ? (int)$_GET['absen_id'] : 0;
$course_id = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;

if ($absen_id === 0 || $course_id === 0) {
    echo "Data absen tidak valid.";
    exit();
}

// Cek apakah user sudah pernah absen
$check_stmt = $conn->prepare("SELECT * FROM absensi_mahasiswa WHERE absen_id = ? AND user_id = ?");
$check_stmt->bind_param("ii", $absen_id, $user_id);
$check_stmt->execute();
$already_absen = $check_stmt->get_result()->num_rows > 0;
$check_stmt->close();

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$already_absen) {
    $status = $_POST['status'];
    $tanggal = date('Y-m-d H:i:s');

    $insert_stmt = $conn->prepare("INSERT INTO absensi_mahasiswa (absen_id, user_id, status, tanggal) VALUES (?, ?, ?, ?)");
    $insert_stmt->bind_param("iiss", $absen_id, $user_id, $status, $tanggal);

    if ($insert_stmt->execute()) {
        $success = "Absen berhasil dikirim.";
    } else {
        $error = "Gagal menyimpan absen.";
    }
    $insert_stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Isi Absen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <a href="course_detail.php?id=<?= $course_id ?>" class="btn btn-secondary mb-3">← Kembali ke Detail Mata Kuliah</a>

    <div class="card">
        <div class="card-header bg-success text-white">
            <h5>📅 Isi Absen</h5>
        </div>
        <div class="card-body">
            <?php if ($already_absen): ?>
                <div class="alert alert-info">Anda sudah mengisi absen untuk jadwal ini.</div>
            <?php elseif ($success): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php else: ?>
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Status Kehadiran</label>
                        <select name="status" class="form-select" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="Hadir">Hadir</option>
                            <option value="Izin">Izin</option>
                            <option value="Sakit">Sakit</option>
                            <option value="Alpha">Alpha</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success">Kirim Absen</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
