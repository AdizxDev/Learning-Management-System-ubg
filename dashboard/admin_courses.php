<?php
session_start();
include('../includes/auth.php');
include('../config/db.php');


if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$notif = isset($_GET['notif']) ? $_GET['notif'] : '';


$edit_data = null;
if (isset($_GET['edit'])) {
    $id_edit = intval($_GET['edit']);
    $result = $conn->query("SELECT * FROM courses WHERE id=$id_edit");
    if ($result && $result->num_rows > 0) {
        $edit_data = $result->fetch_assoc();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit'])) {
    $id = intval($_POST['id']);
    $kode_matkul = $_POST['kode_matkul'];
    $nama_matkul = $_POST['nama_matkul'];
    $semester = $_POST['semester'];
    $sks = $_POST['sks']; // Menambahkan SKS
    $username = $_POST['username'];
    $fullname = $_POST['fullname'];

 
    $conn->query("UPDATE courses SET 
        kode_matkul='$kode_matkul', 
        nama_matkul='$nama_matkul', 
        semester='$semester', 
        sks='$sks',
        username='$username', 
        fullname='$fullname' 
        WHERE id=$id");

    header("Location: admin_courses.php?notif=Data berhasil diperbarui.");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah'])) {
    $kode_matkul = $_POST['kode_matkul'];
    $nama_matkul = $_POST['nama_matkul'];
    $semester = $_POST['semester'];
    $sks = $_POST['sks']; 
    $username = $_POST['username'];
    $fullname = $_POST['fullname'];

    $thumbnail = '';
    if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['thumbnail']['name'], PATHINFO_EXTENSION);
        $thumbnail = uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['thumbnail']['tmp_name'], '../uploads/' . $thumbnail);
    }


    $conn->query("INSERT INTO courses (kode_matkul, nama_matkul, semester, sks, username, fullname, thumbnail) 
                    VALUES ('$kode_matkul', '$nama_matkul', '$semester', '$sks', '$username', '$fullname', '$thumbnail')");
    header("Location: admin_courses.php?notif=Mata kuliah berhasil ditambahkan.");
    exit();
}


if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);

    $conn->query("DELETE pt FROM pengumpulan_tugas pt 
                    JOIN tugas t ON pt.tugas_id = t.id 
                    WHERE t.course_id = $id");
    $conn->query("DELETE FROM tugas WHERE course_id = $id");
    $conn->query("DELETE am FROM absensi_mahasiswa am 
                    JOIN absensi a ON am.absen_id = a.id 
                    WHERE a.course_id = $id");
    $conn->query("DELETE FROM absensi WHERE course_id = $id");
    $conn->query("DELETE FROM materi WHERE course_id = $id");
    $conn->query("DELETE FROM enrollments WHERE course_id = $id");

    $result = $conn->query("SELECT thumbnail FROM courses WHERE id = $id");
    if ($result && $row = $result->fetch_assoc()) {
        $thumbnail = $row['thumbnail'];
        if ($thumbnail && file_exists("../uploads/$thumbnail")) {
            unlink("../uploads/$thumbnail");
        }
    }

    $conn->query("DELETE FROM courses WHERE id=$id");

    header("Location: admin_courses.php?notif=Mata kuliah berhasil dihapus.");
    exit();
}


$matkul = $conn->query("SELECT * FROM courses");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Mata Kuliah - LMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { 
    background: #f7f9fc; 
    font-family: 'Poppins', sans-serif; 
    padding-top: 100px; 
}
.header { 
    background-color: #0d6efd; 
    color: white; 
    padding: 20px; 
    text-align: center; 
    border-radius: 0 0 20px 20px; 
    margin-bottom: 30px; 
   
    position: fixed;
    top: 0;
    width: 100%;
    z-index: 1030; 
    box-shadow: 0 2px 5px rgba(0,0,0,0.1); 
}
.card-form { background: white; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); padding: 25px; margin-bottom: 30px; }
.table-hover tbody tr:hover { background-color: #e7f0ff; }
</style>
</head>
<body>

<div class="header fixed-top"> <h1 class="fw-bold mb-1"><i class="bi bi-journal-bookmark-fill me-2"></i>Data Mata Kuliah</h1>
    <p class="mb-0">Kelola data mata kuliah beserta dosen pengampu</p>
</div>

<div class="container my-3 mt-5"> 
    <a href="admin.php" class="btn btn-outline-primary mb-3"><i class="bi bi-arrow-left-circle me-1"></i> Kembali ke Dashboard</a>
    <?php if ($notif): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($notif) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
</div>

<div class="container mb-5">
    <div class="card-form">
        <h5 class="fw-bold mb-3"><?= $edit_data ? 'Edit Mata Kuliah' : 'Tambah Mata Kuliah Baru' ?></h5>
        <form method="POST" enctype="multipart/form-data">
            <?php if ($edit_data): ?>
                <input type="hidden" name="edit" value="1">
                <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
            <?php else: ?>
                <input type="hidden" name="tambah" value="1">
            <?php endif; ?>

            <div class="row g-3">
                <div class="col-md-3">
                    <label for="kodeMatkul" class="form-label">Kode Mata Kuliah</label>
                    <input name="kode_matkul" type="text" class="form-control" id="kodeMatkul" placeholder="Contoh: IF201" required
                        value="<?= $edit_data ? htmlspecialchars($edit_data['kode_matkul']) : '' ?>">
                </div>
                <div class="col-md-5">
                    <label for="namaMatkul" class="form-label">Nama Mata Kuliah</label>
                    <input name="nama_matkul" type="text" class="form-control" id="namaMatkul" placeholder="Contoh: Pemrograman Web" required
                        value="<?= $edit_data ? htmlspecialchars($edit_data['nama_matkul']) : '' ?>">
                </div>
                <div class="col-md-2">
                    <label for="semester" class="form-label">Semester</label>
                    <input name="semester" type="number" class="form-control" id="semester" placeholder="Contoh: 4" required
                        value="<?= $edit_data ? $edit_data['semester'] : '' ?>">
                </div>
                <div class="col-md-2">
                    <label for="sks" class="form-label">SKS</label>
                    <div class="input-group">
                        <input name="sks" type="number" class="form-control" id="sks" placeholder="Contoh: 3" required
                            value="<?= $edit_data ? $edit_data['sks'] : '' ?>">
                        <span class="input-group-text">SKS</span>
                    </div>
                </div>
            </div>
            <div class="row g-3 mt-3"> <div class="col-md-4">
                    <label for="usernameDosen" class="form-label">Username Dosen</label>
                    <input name="username" type="text" class="form-control" id="usernameDosen" placeholder="Contoh: dosen_if" required
                        value="<?= $edit_data ? htmlspecialchars($edit_data['username']) : '' ?>">
                </div>
                <div class="col-md-5">
                    <label for="namaDosen" class="form-label">Nama Dosen</label>
                    <input name="fullname" type="text" class="form-control" id="namaDosen" placeholder="Contoh: Adi Saputra M. Kom" required
                        value="<?= $edit_data ? htmlspecialchars($edit_data['fullname']) : '' ?>">
                </div>
                <?php if (!$edit_data): ?>
                <div class="col-md-3">
                    <label for="thumbnail" class="form-label">Thumbnail Mata Kuliah</label>
                    <input type="file" name="thumbnail" class="form-control" id="thumbnail" accept="image/*" required>
                </div>
                <?php endif; ?>
            </div>
            <div class="row g-3 mt-4"> <div class="col-12 d-grid">
                    <button type="submit" class="btn btn-<?= $edit_data ? 'success' : 'primary' ?> btn-lg">
                        <i class="bi <?= $edit_data ? 'bi-pencil-fill' : 'bi-plus-circle' ?> me-2"></i>
                        <?= $edit_data ? 'Update Mata Kuliah' : 'Tambah Mata Kuliah' ?>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="card p-3 shadow-sm">
        <h5 class="fw-bold mb-3">Daftar Mata Kuliah</h5>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-primary text-center">
                    <tr>
                        <th>ID</th>
                        <th>Kode</th>
                        <th>Nama Matkul</th>
                        <th>Semester</th>
                        <th>SKS</th>
                        <th>Nama Dosen</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($matkul->num_rows > 0): ?>
                    <?php while($c = $matkul->fetch_assoc()): ?>
                    <tr>
                        <td class="text-center"><?= $c['id'] ?></td>
                        <td><?= htmlspecialchars($c['kode_matkul']) ?></td>
                        <td><?= htmlspecialchars($c['nama_matkul']) ?></td>
                        <td class="text-center"><?= $c['semester'] ?></td>
                        <td class="text-center"><?= $c['sks'] ?></td>
                        <td><?= htmlspecialchars($c['fullname']) ?></td>
                        <td class="text-center">
                            <a href="?edit=<?= $c['id'] ?>" class="btn btn-success btn-sm mb-1"><i class="bi bi-pencil-fill"></i></a>
                            <a href="?hapus=<?= $c['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')"><i class="bi bi-trash-fill"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="text-center text-muted">Belum ada data mata kuliah.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>