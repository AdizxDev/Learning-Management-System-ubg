<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'dosen') {
    header("Location: ../login.php");
    exit();
}

// Ambil semua mahasiswa
$mahasiswa = [];
$result = $conn->query("SELECT id, fullname FROM users WHERE role = 'mahasiswa'");
while ($row = $result->fetch_assoc()) {
    $mahasiswa[] = $row;
}

// Ambil semua mata kuliah yang diajar oleh dosen
$dosen_username = $_SESSION['user']['username'];
$courses = [];
$stmt = $conn->prepare("SELECT * FROM courses WHERE username = ?");
$stmt->bind_param("s", $dosen_username);
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) {
    $courses[] = $row;
}
$stmt->close();

// Proses enroll
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_POST['user_id'];
    $course_id = $_POST['course_id'];

    $check = $conn->prepare("SELECT * FROM enrollments WHERE user_id = ? AND course_id = ?");
    $check->bind_param("ii", $user_id, $course_id);
    $check->execute();
    $checkRes = $check->get_result();

    if ($checkRes->num_rows === 0) {
        $enrolled_at = date('Y-m-d H:i:s');
        $insert = $conn->prepare("INSERT INTO enrollments (user_id, course_id, enrolled_at) VALUES (?, ?, ?)");
        $insert->bind_param("iis", $user_id, $course_id, $enrolled_at);
        if ($insert->execute()) {
            header("Location: dosen.php?enroll=success");
            exit();
        }
    } else {
        $already = true;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Enroll Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4>Enroll Mahasiswa ke Mata Kuliah</h4>
        </div>
        <div class="card-body">
            <?php if (!empty($already)): ?>
                <div class="alert alert-warning">⚠️ Mahasiswa sudah terdaftar di mata kuliah ini.</div>
            <?php endif; ?>

            <form method="post">
                <div class="mb-3">
                    <label for="user_id" class="form-label">Pilih Mahasiswa</label>
                    <select name="user_id" id="user_id" class="form-select" required>
                        <option value="">-- Pilih Mahasiswa --</option>
                        <?php foreach ($mahasiswa as $m): ?>
                            <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['fullname']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="course_id" class="form-label">Pilih Mata Kuliah</label>
                    <select name="course_id" id="course_id" class="form-select" required>
                        <option value="">-- Pilih Mata Kuliah --</option>
                        <?php foreach ($courses as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nama_matkul']) ?> (Semester <?= $c['semester'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Enroll Mahasiswa</button>
                <a href="dosen.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>