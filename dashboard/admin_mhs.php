<?php
session_start();
include('../includes/auth.php');
include('../config/db.php');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$notif = isset($_GET['notif']) ? $_GET['notif'] : '';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah'])) {
    $username = $_POST['username'];
    $fullname = $_POST['fullname'];
    $password = $_POST['password']; 
    $conn->query("INSERT INTO users (username, password, fullname, role) VALUES ('$username', '$password', '$fullname', 'mahasiswa')");
    header("Location: admin_mhs.php?notif=Mahasiswa berhasil ditambahkan.");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit'])) {
    $id = intval($_POST['id']);
    $username = $_POST['username'];
    $fullname = $_POST['fullname'];

    $conn->query("UPDATE users SET username='$username', fullname='$fullname' WHERE id=$id AND role='mahasiswa'");
    header("Location: admin_mhs.php?notif=Mahasiswa berhasil diperbarui.");
    exit();
}

if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $conn->query("DELETE FROM users WHERE id=$id AND role='mahasiswa'");
    header("Location: admin_mhs.php?notif=Mahasiswa berhasil dihapus.");
    exit();
}

$mahasiswa = $conn->query("SELECT * FROM users WHERE role='mahasiswa'");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Mahasiswa - LMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    body {
        background: #f7f9fc;
        font-family: 'Poppins', sans-serif;
    }
    .header {
        background-color: #0d6efd;
        color: white;
        padding: 20px;
        text-align: center;
        border-radius: 0 0 20px 20px;
        margin-bottom: 20px;
    }
    .card-form {
        background: white;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        padding: 25px;
        margin-bottom: 30px;
    }
    .table-hover tbody tr:hover {
        background-color: #f0f4ff;
    }
</style>
</head>
<body>

<div class="header">
    <h1 class="fw-bold mb-1"><i class="bi bi-mortarboard-fill me-2"></i>Data Mahasiswa</h1>
    <p class="mb-0">Kelola data mahasiswa dengan mudah</p>
</div>

<div class="container my-3">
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
        <h5 class="fw-bold mb-3">Tambah Mahasiswa Baru</h5>
        <form method="POST">
            <input type="hidden" name="tambah" value="1">
            <div class="row g-3">
                <div class="col-md-3"><input name="username" class="form-control" placeholder="Username" required></div>
                <div class="col-md-3"><input name="fullname" class="form-control" placeholder="Nama Lengkap" required></div>
                <div class="col-md-3"><input name="password" type="password" class="form-control" placeholder="Password" required></div>
                <div class="col-md-3"><button class="btn btn-primary w-100"><i class="bi bi-plus-circle me-1"></i>Tambah</button></div>
            </div>
        </form>
    </div>

    <div class="card p-3 shadow-sm">
        <h5 class="fw-bold mb-3">Daftar Mahasiswa</h5>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-primary text-center">
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Nama Lengkap</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($mahasiswa->num_rows > 0): ?>
                    <?php while($m = $mahasiswa->fetch_assoc()): ?>
                    <tr>
                        <td class="text-center"><?= $m['id'] ?></td>
                        <td><?= htmlspecialchars($m['username']) ?></td>
                        <td><?= htmlspecialchars($m['fullname']) ?></td>
                        <td class="text-center">
                            <button class="btn btn-success btn-sm me-1" data-bs-toggle="modal" data-bs-target="#editModal<?= $m['id'] ?>">
                                <i class="bi bi-pencil-fill"></i>
                            </button>
                            <a href="?hapus=<?= $m['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus mahasiswa ini?')">
                                <i class="bi bi-trash-fill"></i>
                            </a>
                        </td>
                    </tr>

                    <div class="modal fade" id="editModal<?= $m['id'] ?>" tabindex="-1">
                      <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                          <form method="POST">
                            <input type="hidden" name="edit" value="1">
                            <input type="hidden" name="id" value="<?= $m['id'] ?>">
                            <div class="modal-header">
                              <h5 class="modal-title">Edit Mahasiswa</h5>
                              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Username</label>
                                    <input name="username" class="form-control" value="<?= htmlspecialchars($m['username']) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Nama Lengkap</label>
                                    <input name="fullname" class="form-control" value="<?= htmlspecialchars($m['fullname']) ?>" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                              <button type="submit" class="btn btn-warning"><i class="bi bi-check-circle-fill me-1"></i>Simpan</button>
                              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4" class="text-center text-muted">Belum ada mahasiswa.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>