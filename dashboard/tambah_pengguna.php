<?php
session_start();
include('../includes/auth.php');
include('../config/db.php');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = $_POST['role'];
    $fullname = trim($_POST['fullname']);

    if ($username && $password && $role) {
        $stmt = $conn->prepare("INSERT INTO users (username, password, role, fullname) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $username, $password, $role, $fullname);
        if ($stmt->execute()) {
            $success = "✅ Pengguna berhasil ditambahkan.";
        } else {
            $error = "❌ Gagal menambahkan pengguna.";
        }
    } else {
        $error = "⚠️ Semua kolom wajib diisi.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pengguna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .btn-primary {
            background: linear-gradient(135deg, #007bff, #0056b3);
            border: none;
            transition: 0.3s ease-in-out;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #0056b3, #003f7f);
        }

        .btn-secondary {
            background-color: #6c757d;
            transition: 0.3s ease-in-out;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
        }

        .form-container {
            max-width: 600px;
            margin: 50px auto;
        }
    </style>
</head>
<body>
<div class="container form-container">
    <h3 class="mb-4 text-primary fw-bold">➕ Tambah Pengguna Baru</h3>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST" class="card p-4 shadow">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="text" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Role</label>
            <select name="role" class="form-select" required>
                <option value="">-- Pilih Role --</option>
                <option value="admin">Admin</option>
                <option value="dosen">Dosen</option>
                <option value="mahasiswa">Mahasiswa</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="fullname" class="form-control">
        </div>

        <div class="d-grid gap-2 d-md-flex justify-content-md-between mt-4">
            <a href="admin.php" class="btn btn-secondary px-4">← Kembali</a>
            <button type="submit" class="btn btn-primary px-4">Simpan</button>
        </div>
    </form>
</div>
</body>
</html>
