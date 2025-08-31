<?php
// Cegah pemanggilan session_start() dua kali
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit();
}
?>
