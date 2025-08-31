<?php
session_start(); 
include('config/db.php'); 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
   
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE username='$username'");

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if ($password === $user['password']) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'username' => $user['username'],
                'fullname' => $user['fullname'] ?? '', 
                'role' => $user['role'] 
            ]; 

            header("Location: dashboard/{$user['role']}.php");
            exit();
        } else {
            $error = "Password salah.";
        }
    } else {
        $error = "User tidak ditemukan.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - LMS Universitas Bumigora</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
       
        .bg-image {
            position: fixed;
            top: 0;
            left: 0;
            min-width: 100vw;
            min-height: 100vh;
            object-fit: contain; 
            z-index: -1;
        }

        body.login-body {
            margin: 0;
            padding: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            overflow: hidden;
            background: #000; 
        }

        .login-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(6px);
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.3);
            width: 350px;
            text-align: left;
        }

        .login-card h2 {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #333;
        }

        .login-card form {
            display: flex;
            flex-direction: column;
        }

        .login-card input {
            margin-bottom: 15px;
            padding: 10px;
            font-size: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .login-card button {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        .login-card button:hover {
            background-color: #0056b3;
        }

        .forgot {
            margin-top: 10px;
            text-align: center;
        }

        .forgot a {
            font-size: 14px;
            color: #007bff;
            text-decoration: none;
        }

        .forgot a:hover {
            text-decoration: underline;
        }

        .error {
            color: red;
            margin-bottom: 10px;
        }
    </style>
</head>
<body class="login-body">
    <!-- Background image -->
    <img src="assets/ubg.jpg" class="bg-image" alt="Background UBG">

    <div class="login-card">
        <h2>Log in to LMS Universitas Bumigora</h2>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="post">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Log in</button>
        </form>

        <div class="forgot">
            <a href="reset-password.php">Lost password?</a>
        </div>
    </div>
</body>
</html>
