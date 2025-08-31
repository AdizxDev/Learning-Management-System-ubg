<?php
include('config/db.php');

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!empty($_POST['username'])) {
        $username = $_POST['username'];
        $result = $conn->query("SELECT * FROM users WHERE username='$username'");

        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            $success = "Username ditemukan. Silakan cek email anda untuk instruksi reset password (simulasi).";
        } else {
            $error = "Username tidak ditemukan.";
        }
    } elseif (!empty($_POST['email'])) {
        $email = $_POST['email'];
        $result = $conn->query("SELECT * FROM users WHERE email='$email'");

        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            $success = "Email ditemukan. Silakan cek email anda untuk instruksi reset password (simulasi).";
        } else {
            $error = "Email tidak ditemukan.";
        }
    } else {
        $error = "Masukkan username atau email.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body {
            margin: 0;
            background: linear-gradient(to right, #f2f5f8, #e4e9ed);
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .reset-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.1);
            width: 450px;
            text-align: left;
        }
        .reset-card h3 {
            font-size: 18px;
            font-weight: bold;
            margin-top: 20px;
        }
        .reset-card input {
            margin: 8px 0;
            padding: 10px;
            width: 100%;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .reset-card button {
            background-color: #007bff;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .reset-card button:hover {
            background-color: #0056b3;
        }
        .reset-card .divider {
            border-top: 1px solid #ccc;
            margin: 20px 0;
        }
        .success { color: green; font-size: 14px; margin-bottom: 10px; }
        .error { color: red; font-size: 14px; margin-bottom: 10px; }
        .back-btn {
            margin-top: 25px;
            text-align: center;
        }
        .back-btn a {
            text-decoration: none;
            background-color: #6c757d;
            color: white;
            padding: 10px 18px;
            border-radius: 5px;
            display: inline-block;
            transition: 0.2s ease-in-out;
        }
        .back-btn a:hover {
            background-color: #5a6268;
        }
    </style>
</head>
<body>
    <div class="reset-card">
        <p>To reset your password, submit your username or your email address below. If we can find you in the database, an email will be sent to your email address, with instructions how to get access again.</p>

        <?php if ($success) echo "<p class='success'>$success</p>"; ?>
        <?php if ($error) echo "<p class='error'>$error</p>"; ?>

        <form method="POST">
            <h3>Search by username</h3>
            <label>Username</label>
            <input type="text" name="username">
            <button type="submit">Search</button>
        </form>

        <div class="divider"></div>

        <form method="POST">
            <h3>Search by email address</h3>
            <label>Email address</label>
            <input type="email" name="email">
            <button type="submit">Search</button>
        </form>

        <div class="back-btn">
            <a href="login.php">← Kembali ke Login</a>
        </div>
    </div>
</body>
</html>
