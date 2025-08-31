<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'dosen') {
    header("Location: ../login.php");
    exit();
}

$dosen_username = $_SESSION['user']['username'];
$dosen_fullname = $_SESSION['user']['fullname'];

$courses = [];
$stmt = $conn->prepare("SELECT * FROM courses WHERE username = ?");
$stmt->bind_param("s", $dosen_username);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) $courses[] = $row;
$stmt->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Dosen - LMS UBG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
        }
        .navbar {
            background-color: #0056b3 !important; /* Darker blue for a professional look */
            box-shadow: 0 2px 4px rgba(0,0,0,.1);
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }
        .container {
            padding-top: 30px;
            padding-bottom: 50px;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,.08);
            transition: all 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 16px rgba(0,0,0,.12);
        }
        .card-header {
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
            font-weight: bold;
            font-size: 1.15rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-color: #c3e6cb;
            border-radius: 8px;
        }
        .btn-outline-primary {
            border-width: 2px;
            font-weight: 600;
        }
        .form-select, .form-control {
            border-radius: 8px;
            padding: 10px 15px;
        }
        .table thead th {
            background-color: #e9ecef;
            color: #495057;
            font-weight: 600;
        }
        .table tbody tr:hover {
            background-color: #f8f9fa;
        }
        .bg-primary { background-color: #007bff !important; }
        .bg-success { background-color: #28a745 !important; }
        .bg-warning { background-color: #ffc107 !important; }
        .bg-info { background-color: #17a2b8 !important; }
        .bg-secondary { background-color: #6c757d !important; }
        footer {
            background-color: #343a40;
            color: white;
            padding: 20px 0;
            text-align: center;
            margin-top: 40px;
        }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary px-4">
    <a class="navbar-brand" href="#">LMS UBG - Dosen</a>
    <div class="ms-auto text-white d-flex align-items-center">
        <span class="me-3"><i class="fas fa-chalkboard-teacher"></i> Selamat Datang, <strong><?= htmlspecialchars($dosen_fullname) ?></strong></span>
        <a href="../logout.php" class="btn btn-sm btn-danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</nav>

<div class="container mt-5">
    <div class="p-4 bg-white rounded-3 shadow-sm mb-5 text-center">
        <h1 class="display-5 text-primary mb-3">Dashboard Dosen</h1>
        <p class="lead text-muted">Kelola materi, tugas, dan absensi mata kuliah Anda dengan mudah.</p>
    </div>

    <?php if (isset($_GET['upload']) || isset($_GET['setup']) || isset($_GET['enroll'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php
                if (isset($_GET['upload']) && $_GET['upload'] === 'materi_success') echo "🎉 Materi berhasil diunggah!";
                elseif (isset($_GET['upload']) && $_GET['upload'] === 'tugas_success') echo "📝 Tugas berhasil diunggah!";
                elseif (isset($_GET['setup']) && $_GET['setup'] === 'absensi_success') echo "🗓️ Absensi berhasil disiapkan!";
                elseif (isset($_GET['enroll']) && $_GET['enroll'] === 'success') echo "👥 Mahasiswa berhasil di-enroll ke mata kuliah!";
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="d-grid gap-2 d-md-flex justify-content-md-start mb-5">
        <a href="enroll_mahasiswa.php" class="btn btn-primary btn-lg shadow-sm">
            <i class="fas fa-user-plus me-2"></i> Enroll Mahasiswa Baru
        </a>
    </div>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <i class="fas fa-upload"></i> Upload Materi Kuliah
                </div>
                <div class="card-body">
                    <form action="upload_materi.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="course_id_materi" class="form-label">Mata Kuliah</label>
                            <select name="course_id" id="course_id_materi" class="form-select" required>
                                <option value="">-- Pilih Mata Kuliah --</option>
                                <?php foreach ($courses as $c): ?>
                                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nama_matkul']) ?> (Semester <?= htmlspecialchars($c['semester']) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="judul_materi" class="form-label">Judul Materi</label>
                            <input type="text" name="judul" id="judul_materi" class="form-control" placeholder="Contoh: Pengantar Algoritma" required>
                        </div>
                        <div class="mb-3">
                            <label for="isi_materi" class="form-label">Isi Materi</label>
                            <textarea name="isi" id="isi_materi" class="form-control" rows="4" placeholder="Jelaskan isi materi secara singkat..." required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="file_materi" class="form-label">File Materi (PDF, PPT, DOC, dll.)</label>
                            <input type="file" name="file" id="file_materi" class="form-control" required>
                        </div>
                        <button type="submit" name="submit" class="btn btn-success w-100">
                            <i class="fas fa-cloud-upload-alt me-2"></i> Unggah Materi
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <i class="fas fa-tasks"></i> Upload Tugas Kuliah
                </div>
                <div class="card-body">
                    <form action="upload_tugas_dosen.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="course_id_tugas" class="form-label">Mata Kuliah</label>
                            <select name="course_id" id="course_id_tugas" class="form-select" required>
                                <option value="">-- Pilih Mata Kuliah --</option>
                                <?php foreach ($courses as $c): ?>
                                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nama_matkul']) ?> (Semester <?= htmlspecialchars($c['semester']) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="judul_tugas" class="form-label">Judul Tugas</label>
                            <input type="text" name="judul" id="judul_tugas" class="form-control" placeholder="Contoh: Tugas Individu Bab 1" required>
                        </div>
                        <div class="mb-3">
                            <label for="deskripsi_tugas" class="form-label">Deskripsi Tugas</label>
                            <textarea name="deskripsi" id="deskripsi_tugas" class="form-control" rows="4" placeholder="Jelaskan instruksi tugas dan kriteria penilaian..." required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="deadline_tugas" class="form-label">Deadline Pengumpulan</label>
                            <input type="date" name="deadline" id="deadline_tugas" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="file_tugas" class="form-label">File Tugas (Jika Ada, Contoh: Soal Tugas)</label>
                            <input type="file" name="file" id="file_tugas" class="form-control">
                        </div>
                        <button type="submit" name="submit" class="btn btn-warning w-100">
                            <i class="fas fa-paper-plane me-2"></i> Unggah Tugas
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-5">
        <div class="card-header bg-info text-white">
            <i class="fas fa-calendar-alt"></i> Setup Absensi
        </div>
        <div class="card-body">
            <form action="setup_absen.php" method="POST">
                <div class="mb-3">
                    <label for="course_id_absensi" class="form-label">Mata Kuliah</label>
                    <select name="course_id" id="course_id_absensi" class="form-select" required>
                        <option value="">-- Pilih Mata Kuliah --</option>
                        <?php foreach ($courses as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nama_matkul']) ?> (Semester <?= htmlspecialchars($c['semester']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="tanggal_absensi" class="form-label">Tanggal Absensi</label>
                    <input type="date" name="tanggal" id="tanggal_absensi" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-info text-white w-100">
                    <i class="fas fa-check-circle me-2"></i> Buka Absensi
                </button>
            </form>
        </div>
    </div>

    <?php if (!empty($courses)): ?>
        <h3 class="mb-4 text-primary"><i class="fas fa-chart-bar me-2"></i> Data Mahasiswa Per Mata Kuliah</h3>
        <?php foreach ($courses as $c): ?>
            <div class="card mb-4">
                <div class="card-header bg-secondary text-white">
                    <i class="fas fa-book-open"></i> <?= htmlspecialchars($c['nama_matkul']) ?> (Semester <?= htmlspecialchars($c['semester']) ?>)
                </div>
                <div class="card-body">
                    <h5 class="mb-3 text-dark"><i class="fas fa-clipboard-check me-2"></i> Absensi Mahasiswa</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover align-middle">
                            <thead>
                                <tr class="table-light">
                                    <th>Nama Mahasiswa</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            $cid = $c['id'];
                            $absen = $conn->query("SELECT am.tanggal, am.status, u.fullname FROM absensi_mahasiswa am 
                                                    JOIN absensi a ON am.absen_id = a.id 
                                                    JOIN users u ON am.user_id = u.id 
                                                    WHERE a.course_id = $cid ORDER BY am.tanggal DESC");
                            if ($absen->num_rows > 0):
                                while ($row = $absen->fetch_assoc()):
                            ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['fullname']) ?></td>
                                    <td><?= htmlspecialchars($row['tanggal']) ?></td>
                                    <td>
                                        <span class="badge 
                                            <?php 
                                                if ($row['status'] == 'hadir') echo 'bg-success';
                                                elseif ($row['status'] == 'izin') echo 'bg-warning text-dark';
                                                elseif ($row['status'] == 'sakit') echo 'bg-info';
                                                else echo 'bg-danger';
                                            ?>">
                                            <?= ucfirst(htmlspecialchars($row['status'])) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php 
                                endwhile;
                            else:
                            ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Belum ada data absensi untuk mata kuliah ini.</td>
                                </tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <h5 class="mt-5 mb-3 text-dark"><i class="fas fa-file-upload me-2"></i> Pengumpulan Tugas Mahasiswa</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover align-middle">
                            <thead>
                                <tr class="table-light">
                                    <th>Nama Mahasiswa</th>
                                    <th>Judul Tugas</th>
                                    <th>Tanggal Submit</th>
                                    <th>Keterangan</th>
                                    <th>File</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            $tugas = $conn->query("SELECT p.submitted_at, p.keterangan, p.file, u.fullname, t.judul 
                                                   FROM pengumpulan_tugas p
                                                   JOIN users u ON p.user_id = u.id 
                                                   JOIN tugas t ON p.tugas_id = t.id 
                                                   WHERE t.course_id = $cid ORDER BY p.submitted_at DESC");
                            if ($tugas->num_rows > 0):
                                while ($row = $tugas->fetch_assoc()):
                            ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['fullname']) ?></td>
                                    <td><?= htmlspecialchars($row['judul']) ?></td>
                                    <td><?= htmlspecialchars($row['submitted_at']) ?></td>
                                    <td><?= htmlspecialchars($row['keterangan']) ?></td>
                                    <td>
                                        <a href="../uploads/<?= rawurlencode($row['file']) ?>" target="_blank" class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-eye me-1"></i> Lihat File
                                        </a>
                                    </td>
                                </tr>
                            <?php 
                                endwhile;
                            else:
                            ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted">Belum ada tugas yang dikumpulkan untuk mata kuliah ini.</td>
                                </tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="alert alert-info text-center" role="alert">
            <i class="fas fa-info-circle me-2"></i> Anda belum memiliki mata kuliah yang terdaftar.
        </div>
    <?php endif; ?>

</div>

<footer class="mt-5">
    <div class="container">
        <p>&copy; <?= date('Y') ?> LMS UBG. All Rights Reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>