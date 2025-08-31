<?php
session_start();
include('../config/db.php');

// Cek apakah user sudah login dan rolenya mahasiswa
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'mahasiswa') {
    header("Location: ../login.php");
    exit();
}

$username = $_SESSION['user']['username'];

// ✅ Ambil data lengkap dari tabel users (bukan 'user')
$sql = "SELECT * FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

$profile = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Mahasiswa</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f8f9fa;
        }
        .profile-container {
            max-width: 600px;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.1);
        }
        h2 {
            margin-bottom: 20px;
            text-align: center;
        }
        .info {
            margin-bottom: 15px;
        }
        .info label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }
        .info div {
            background: #f1f1f1;
            padding: 10px;
            border-radius: 6px;
        }
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        .back-link a {
            color: #007bff;
            text-decoration: none;
        }
        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="profile-container">
        <h2>Profil Mahasiswa</h2>

        <?php if ($profile): ?>
            <div class="info">
                <label>Nama Lengkap:</label>
                <div><?= htmlspecialchars($profile['fullname']) ?></div>
            </div>
            <div class="info">
                <label>Username:</label>
                <div><?= htmlspecialchars($profile['username']) ?></div>
            </div>
            <div class="info">
                <label>Role:</label>
                <div><?= htmlspecialchars($profile['role']) ?></div>
            </div>
        <?php else: ?>
            <p>Data profil tidak ditemukan.</p>
        <?php endif; ?>

        <div class="back-link">
            <a href="mahasiswa.php">← Kembali ke My Courses</a>
        </div>
    </div>
</body>
</html>
