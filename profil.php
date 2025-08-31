<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$role = $_SESSION['user']['role'];

switch ($role) {
    case 'mahasiswa':
        header("Location: dashboard/profile_mahasiswa.php");
        break;
    case 'dosen':
        header("Location: dashboard/profile_dosen.php");
        break;
    case 'admin':
        header("Location: dashboard/profile_admin.php");
        break;
    default:
        echo "Role tidak dikenali.";
        break;
}
exit();
