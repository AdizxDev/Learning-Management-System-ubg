<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'dosen') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_id = $_POST['course_id'];
    $tanggal = $_POST['tanggal'];

    if ($course_id && $tanggal) {
        $stmt = $conn->prepare("INSERT INTO absensi (course_id, tanggal) VALUES (?, ?)");
        $stmt->bind_param("is", $course_id, $tanggal);
        if ($stmt->execute()) {
            header("Location: dosen.php?setup=absensi_success");
            exit();
        } else {
            echo "Gagal Menyimpan absensi.";
        }
    } else {
        echo "Semua kolom harus diisi.";
    }
}
?>
