<?php
session_start();
include('../includes/auth.php');
include('../config/db.php');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$user = $_SESSION['user'];
$display_name = $user['fullname'] ?: $user['username'];

$total_courses = $conn->query("SELECT COUNT(*) as total FROM courses")->fetch_assoc()['total'];
$total_dosen = $conn->query("SELECT COUNT(*) as total FROM users WHERE role = 'dosen'")->fetch_assoc()['total'];
$total_mahasiswa = $conn->query("SELECT COUNT(*) as total FROM users WHERE role = 'mahasiswa'")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - LMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }
        body {
            background-color: #f1f3f5;
        }
        .sidebar {
            height: 100vh;
            background-color: #0d6efd;
            color: white;
            position: fixed;
            width: 250px;
            display: flex;
            flex-direction: column;
        }
        .sidebar h4 {
            font-weight: bold;
            text-align: center;
            margin: 20px 0;
        }
        .sidebar a {
            color: white;
            display: block;
            padding: 15px 20px;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
        }
        .sidebar a:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }
        .main-content {
            margin-left: 250px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .dashboard-cards {
            flex: 1;
            padding: 40px;
        }
        .card {
            border-radius: 12px;
            border: none;
            transition: all 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        }
        .welcome-card {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 25px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .footer {
            background-color: #0d6efd;
            color: white;
            text-align: center;
            padding: 15px 0;
            margin-top: auto;
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h4>📚 LMS Admin</h4>
    <hr class="text-light">
    <a href="#"><i class="bi bi-house-fill me-2"></i> Dashboard</a>
    <a href="admin_mhs.php"><i class="bi bi-mortarboard-fill me-2"></i> Mahasiswa</a>
    <a href="admin_dsn.php"><i class="bi bi-person-badge-fill me-2"></i> Dosen</a>
    <a href="admin_courses.php"><i class="bi bi-journal-bookmark-fill me-2"></i> Mata Kuliah</a>
    <a href="../logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
</div>

<!-- Navbar -->
<nav class="navbar navbar-light bg-white shadow-sm px-4" style="margin-left: 250px;">
    <div class="container-fluid justify-content-end">
        <span class="navbar-text fw-bold">
            <i class="bi bi-person-circle me-2 text-primary" style="font-size: 1.8rem;"></i><?= htmlspecialchars($display_name) ?>
        </span>
    </div>
</nav>

<!-- Main Content -->
<div class="main-content d-flex flex-column">
    <div class="dashboard-cards">
        <h2 class="fw-bold mb-4"><i class="bi bi-speedometer2 text-primary"></i> Dashboard Admin</h2>
        <div class="row dashboard-cards g-4">
            <div class="col-md-4">
                <div class="card shadow-sm p-4 bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="fw-bold text-primary">Mata Kuliah</h5>
                            <h2><?= $total_courses ?></h2>
                        </div>
                        <i class="bi bi-journal-richtext text-primary" style="font-size: 3rem;"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm p-4 bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="fw-bold text-success">Dosen</h5>
                            <h2><?= $total_dosen ?></h2>
                        </div>
                        <i class="bi bi-person-video3 text-success" style="font-size: 3rem;"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm p-4 bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="fw-bold text-warning">Mahasiswa</h5>
                            <h2><?= $total_mahasiswa ?></h2>
                        </div>
                        <i class="bi bi-people-fill text-warning" style="font-size: 3rem;"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="welcome-card mt-5">
            <div>
                <h4 class="fw-bold mb-2">Selamat datang, <?= htmlspecialchars($display_name) ?>!</h4>
                <p class="mb-1">Gunakan menu di sidebar kiri untuk mengelola data Mahasiswa, Dosen, dan Mata Kuliah.</p>
                <p class="mb-0 text-muted">Tips:</p>
                <ul class="mb-0 text-muted">
                    <li>✅ Cek total data terbaru langsung di dashboard</li>
                    <li>✅ Tambah, edit, hapus data dengan aman melalui masing-masing menu</li>
                    <li>✅ Logout setelah selesai menggunakan sistem untuk menjaga keamanan akun</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
