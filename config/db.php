<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'lms_ubg';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}
?>