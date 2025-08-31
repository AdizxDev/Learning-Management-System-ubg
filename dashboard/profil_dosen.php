<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'dosen') {
    header("Location: ../login.php");
    exit();
}
$fullname = $_SESSION['user']['fullname'];
$username = $_SESSION['user']['username'];
?>
<h2>Profil Dosen</h2>
<p>Nama: <?= htmlspecialchars($fullname) ?></p>
<p>Username: <?= htmlspecialchars($username) ?></p>
<a href="dosen.php">← Kembali</a>
