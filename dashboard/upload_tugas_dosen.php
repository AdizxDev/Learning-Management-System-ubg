<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'dosen') {
    header("Location: ../login.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_id = isset($_POST['course_id']) ? (int) $_POST['course_id'] : 0;
    $judul = $_POST['judul'] ?? '';
    $deskripsi = $_POST['deskripsi'] ?? '';
    $deadline = $_POST['deadline'] ?? '';
    $file_name = '';

    if ($course_id === 0 || empty($judul) || empty($deskripsi) || empty($deadline)) {
        $error = "Semua field harus diisi.";
    } elseif (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $original = basename($_FILES['file']['name']);
        $extension = pathinfo($original, PATHINFO_EXTENSION);
        $file_name = time() . "_" . preg_replace('/[^a-zA-Z0-9\-_\.]/', '_', $original);
        $target_path = '../uploads/' . $file_name;

        // Maksimum file 10MB
        if ($_FILES['file']['size'] > 10 * 1024 * 1024) {
            $error = "Ukuran file terlalu besar. Maksimum 10MB.";
        } elseif (!move_uploaded_file($_FILES['file']['tmp_name'], $target_path)) {
            $error = "Gagal menyimpan file.";
        }
    } else {
        $error = "File tugas wajib diunggah.";
    }

    if (empty($error)) {
        $stmt = $conn->prepare("INSERT INTO tugas (course_id, judul, deskripsi, deadline, file) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issss", $course_id, $judul, $deskripsi, $deadline, $file_name);
        if ($stmt->execute()) {
            header("Location: dosen.php?upload=tugas_success");
            exit();
        } else {
            $error = "Gagal menyimpan ke database.";
        }
        $stmt->close();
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
            <h4 class="mb-0">📄 Upload Tugas</h4>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <a href="dosen.php" class="btn btn-secondary mb-3">← Kembali ke Dashboard</a>
        </div>
    </div>
</div>
</body>
</html>
