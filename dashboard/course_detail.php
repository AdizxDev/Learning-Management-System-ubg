<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'mahasiswa') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user']['id'];
$fullname = $_SESSION['user']['fullname'] ?? '';
$course_id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int) $_GET['id'] : 0;

$check_stmt = $conn->prepare("SELECT * FROM enrollments WHERE user_id = ? AND course_id = ?");
$check_stmt->bind_param("ii", $user_id, $course_id);
$check_stmt->execute();
$result = $check_stmt->get_result();
if ($result->num_rows === 0) {
    die("Anda tidak terdaftar dalam mata kuliah ini.");
}
$check_stmt->close();

$course_stmt = $conn->prepare("SELECT * FROM courses WHERE id = ?");
$course_stmt->bind_param("i", $course_id);
$course_stmt->execute();
$course = $course_stmt->get_result()->fetch_assoc();
$course_stmt->close();

$materi = $conn->query("SELECT * FROM materi WHERE course_id = $course_id")->fetch_all(MYSQLI_ASSOC);
$tugas = $conn->query("SELECT * FROM tugas WHERE course_id = $course_id")->fetch_all(MYSQLI_ASSOC);
$absensi = $conn->query("SELECT * FROM absensi WHERE course_id = $course_id")->fetch_all(MYSQLI_ASSOC);

$pengumpulan_stmt = $conn->prepare("SELECT tugas_id FROM pengumpulan_tugas WHERE user_id = ?");
$pengumpulan_stmt->bind_param("i", $user_id);
$pengumpulan_stmt->execute();
$pengumpulan_result = $pengumpulan_stmt->get_result();
$submitted_tugas_ids = [];
while ($row = $pengumpulan_result->fetch_assoc()) {
    $submitted_tugas_ids[] = $row['tugas_id'];
}
$pengumpulan_stmt->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($course['nama_matkul']) ?> - Detail Mata Kuliah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f2f5; /* Light gray background */
            font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        }
        .container {
            max-width: 1200px;
        }
        .header-card {
            background: linear-gradient(to right, #0056b3, #007bff); /* Blue gradient */
            color: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header-card h4 {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        .header-card small {
            font-size: 1.1rem;
            opacity: 0.9;
        }
        .section-card {
            border: none; /* Remove default border */
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            overflow: hidden; /* Ensures border-radius applies to children */
            margin-bottom: 20px;
        }
        .section-card .card-header {
            background-color: #e9ecef; /* Light gray for header */
            border-bottom: 1px solid #dee2e6;
            font-size: 1.15rem;
            font-weight: 600;
            padding: 15px 20px;
            display: flex;
            align-items: center;
        }
        .section-card .card-header i {
            margin-right: 10px;
            color: #007bff; /* Primary color for icons */
        }
        .section-card.border-primary .card-header i { color: #007bff; }
        .section-card.border-warning .card-header i { color: #ffc107; }
        .section-card.border-success .card-header i { color: #28a745; }

        .list-group-item {
            border-color: #e9ecef; /* Lighter border for list items */
            padding: 15px 20px;
            transition: background-color 0.2s ease;
        }
        .list-group-item:hover {
            background-color: #f8f9fa;
        }
        .btn-sm {
            padding: 0.4rem 0.9rem;
            font-size: 0.875rem;
            border-radius: 8px;
        }
        .alert {
            border-radius: 8px;
            font-weight: 500;
        }
        .badge {
            font-size: 0.85em;
            padding: 0.5em 0.8em;
            border-radius: 50rem;
        }
        .text-info-custom {
            color: #17a2b8 !important; /* Custom color for links */
        }
        .text-info-custom:hover {
            text-decoration: underline !important;
        }
    </style>
</head>
<body>
<div class="container py-5">
    <a href="mahasiswa.php" class="btn btn-outline-secondary mb-4">
        <i class="fas fa-arrow-circle-left me-2"></i> Kembali ke Beranda
    </a>

    <?php if (isset($_GET['status'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $_GET['status'] === 'tugas_success' ? '✅ Tugas berhasil dikumpulkan.' : '✅ Absen berhasil dikirim.' ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="header-card">
        <div>
            <h4><?= htmlspecialchars($course['nama_matkul']) ?></h4>
            <small>Semester <?= htmlspecialchars($course['semester']) ?></small>
        </div>
        </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card section-card border-primary">
                <div class="card-header">
                    <i class="fas fa-book"></i> Materi Kuliah
                </div>
                <ul class="list-group list-group-flush">
                    <?php if (!empty($materi)): ?>
                        <?php foreach ($materi as $m): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span><?= htmlspecialchars($m['judul']) ?></span>
                                <a href="../uploads/<?= htmlspecialchars($m['file']) ?>" target="_blank" class="btn btn-sm btn-primary">
                                    <i class="fas fa-download me-1"></i> Unduh
                                </a>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li class="list-group-item text-muted">Belum ada materi tersedia untuk mata kuliah ini.</li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card section-card border-warning">
                <div class="card-header">
                    <i class="fas fa-tasks"></i> Tugas
                </div>
                <ul class="list-group list-group-flush">
                    <?php if (!empty($tugas)): ?>
                        <?php foreach ($tugas as $t): ?>
                            <li class="list-group-item">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="me-2">
                                        <strong><?= htmlspecialchars($t['judul']) ?></strong><br>
                                        <small class="text-muted">Deadline: <?= htmlspecialchars($t['deadline']) ?></small><br>
                                        <?php if (!empty($t['file'])): ?>
                                            <a href="../uploads/<?= rawurlencode($t['file']) ?>" target="_blank" class="text-decoration-none text-info-custom">
                                                <i class="fas fa-paperclip me-1"></i> Unduh file tugas
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                    <?php if (in_array($t['id'], $submitted_tugas_ids)): ?>
                                        <span class="badge bg-success mt-2"><i class="fas fa-check-circle me-1"></i> Sudah Dikumpulkan</span>
                                    <?php else: ?>
                                        <a href="upload_tugas_mahasiswa.php?tugas_id=<?= $t['id'] ?>&course_id=<?= $course_id ?>" class="btn btn-sm btn-warning text-dark">
                                            <i class="fas fa-upload me-1"></i> Kumpulkan
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li class="list-group-item text-muted">Belum ada tugas untuk mata kuliah ini.</li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <div class="col-md-12">
            <div class="card section-card border-success">
                <div class="card-header">
                    <i class="fas fa-calendar-check"></i> Absensi
                </div>
                <ul class="list-group list-group-flush">
                    <?php if (!empty($absensi)): ?>
                        <?php foreach ($absensi as $a): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>Pertemuan Tanggal: <strong><?= htmlspecialchars($a['tanggal']) ?></strong></span>
                                <a href="isi_absen.php?absen_id=<?= $a['id'] ?>&course_id=<?= $course_id ?>" class="btn btn-sm btn-success">
                                    <i class="fas fa-clipboard-check me-1"></i> Isi Absen
                                </a>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li class="list-group-item text-muted">Tidak ada jadwal absensi untuk mata kuliah ini.</li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>