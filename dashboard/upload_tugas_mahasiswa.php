<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'mahasiswa') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user']['id'];
$course_id = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;
$tugas_id = isset($_GET['tugas_id']) ? (int)$_GET['tugas_id'] : 0;

// Validasi tugas dan course
$tugas_check = $conn->prepare("SELECT * FROM tugas WHERE id = ? AND course_id = ?");
$tugas_check->bind_param("ii", $tugas_id, $course_id);
$tugas_check->execute();
$tugas_result = $tugas_check->get_result();
if ($tugas_result->num_rows === 0) {
    die("ID tugas atau course tidak valid.");
}
$tugas_check->close();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $keterangan = $_POST['keterangan'] ?? '';
    $submitted_at = date('Y-m-d H:i:s');

    if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $original_name = basename($_FILES['file']['name']);
        $file_ext = pathinfo($original_name, PATHINFO_EXTENSION);
        $safe_name = time() . "_user" . $user_id . "_" . preg_replace('/[^a-zA-Z0-9\-_\.]/', '_', $original_name);
        $destination = '../uploads/' . $safe_name;

        // Maks 10MB
        if ($_FILES['file']['size'] > 10 * 1024 * 1024) {
            $error = "Ukuran file terlalu besar. Maksimum 10MB.";
        } else {
            if (move_uploaded_file($_FILES['file']['tmp_name'], $destination)) {
                $stmt = $conn->prepare("INSERT INTO pengumpulan_tugas (user_id, tugas_id, file, keterangan, submitted_at) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("iisss", $user_id, $tugas_id, $safe_name, $keterangan, $submitted_at);
                $stmt->execute();
                header("Location: course_detail.php?id=$course_id&status=tugas_success");
                exit();
            } else {
                $error = "Gagal menyimpan file ke server.";
            }
        }
    } else {
        $error = "Tidak ada file yang diunggah atau terjadi kesalahan.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Upload Tugas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0">📝 Upload Tugas Anda</h4>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="file" class="form-label">Pilih File Tugas <span class="text-danger">*</span></label>
                    <input type="file" name="file" class="form-control" required>
                    <small class="text-muted">Format: PDF, DOCX, ZIP. Max 10MB.</small>
                </div>
                <div class="mb-3">
                    <label for="keterangan" class="form-label">Keterangan (opsional)</label>
                    <textarea name="keterangan" class="form-control" rows="3" placeholder="Contoh: Ini revisi tugas sebelumnya..."></textarea>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="course_detail.php?id=<?= $course_id ?>" class="btn btn-secondary">← Kembali</a>
                    <button type="submit" class="btn btn-success">📤 Kirim Tugas</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
