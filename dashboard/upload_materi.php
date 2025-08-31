<?php
session_start();
include('../config/db.php');

// Autentikasi dosen
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'dosen') {
    header("Location: ../login.php");
    exit();
}

// Folder upload
$uploadDir = '../uploads/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_id = intval($_POST['course_id']);
    $judul = trim($_POST['judul']);
    $isi = trim($_POST['isi']);
    $pertemuan = isset($_POST['pertemuan']) ? intval($_POST['pertemuan']) : null;
    $created_at = date('Y-m-d H:i:s');

    $error = '';

    if (empty($course_id) || empty($judul) || empty($isi)) {
        $error = "❌ Semua field wajib diisi.";
    } elseif (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        $error = "❌ File wajib diupload dan tidak boleh error.";
    } else {
        $originalName = basename($_FILES['file']['name']);
        $safeName = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $originalName);
        $file_destination = $uploadDir . $safeName;

        // Validasi ukuran maksimal 10MB
        if ($_FILES['file']['size'] > 10 * 1024 * 1024) {
            $error = "❌ Ukuran file melebihi 10MB.";
        } elseif (!move_uploaded_file($_FILES['file']['tmp_name'], $file_destination)) {
            $error = "❌ Gagal upload file.";
        } else {
            // Simpan ke database
            $stmt = $conn->prepare("INSERT INTO materi (course_id, judul, isi, file, created_at, pertemuan) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("issssi", $course_id, $judul, $isi, $safeName, $created_at, $pertemuan);

            if ($stmt->execute()) {
                header("Location: dosen.php?upload=materi_success");
                exit();
            } else {
                $error = "❌ Database Error: " . $stmt->error;
            }
        }
    }

    // Tampilkan error jika ada
    if ($error !== '') {
        echo "<div style='padding:20px;background:#f8d7da;color:#721c24;border:1px solid #f5c6cb;margin:20px;border-radius:5px;'>$error</div>";
        echo "<a href='dosen.php' style='margin:20px;' class='btn btn-secondary'>← Kembali</a>";
    }
}
?>
