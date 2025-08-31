<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('../config/db.php');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'mahasiswa') {
    header("Location: ../login.php");
    exit();
}

$fullname = $_SESSION['user']['fullname'];
$username = $_SESSION['user']['username'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f7f9fc;
            padding-top: 70px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            background-color: #0d6efd !important;
            border-bottom: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 10px 0;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1030;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: #ecf0f1 !important;
            margin-right: 30px;
        }

        .nav-link {
            color: #bdc3c7 !important;
            margin-right: 20px;
            font-weight: 500;
            transition: color 0.3s ease, border-bottom 0.3s ease;
            padding-bottom: 5px;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #53e9eeff !important;
            border-bottom: 2px solid white;
        }

        .navbar .fa-regular {
            color: #ffffff;
            font-size: 1.2rem;
            transition: color 0.3s ease;
        }
        .navbar .fa-regular:hover {
            color: #3498db;
        }

        .profile-dropdown-toggle {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: #ffffff !important;
            font-size: 15px;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        .profile-dropdown-toggle:hover {
            color: #3498db !important;
        }
        .profile-dropdown-toggle i {
            margin-right: 8px;
            font-size: 1.1rem;
            color: #ffffff;
        }

        .dropdown-menu {
            border: 1px solid #eee;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border-radius: 8px;
            min-width: 180px;
            overflow: hidden;
        }
        .dropdown-item {
            padding: 12px 18px;
            color: #333;
            transition: background-color 0.2s ease, color 0.2s ease;
        }
        .dropdown-item:hover {
            background-color: #f0f2f5;
            color: #007bff;
        }
        .dropdown-divider {
            margin: 0;
        }

        .container {
            max-width: 1000px;
            margin-top: 40px;
        }

        h2.mb-4 {
            font-size: 28px;
            color: #34495e;
            margin-bottom: 25px !important;
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            border: none;
            overflow: hidden;
        }

        .card-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 15px;
        }

        .timeline-item {
            border-left: 3px solid #007bff;
            padding-left: 15px;
            margin-bottom: 20px;
            position: relative;
        }
        .timeline-item:last-child {
            margin-bottom: 0;
        }
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -8px;
            top: 5px;
            width: 14px;
            height: 14px;
            background-color: #007bff;
            border-radius: 50%;
            border: 2px solid #fff;
            box-shadow: 0 0 0 2px #007bff;
        }
        .timeline-item small.text-muted {
            display: block;
            margin-bottom: 5px;
            font-size: 0.85rem;
        }
        .timeline-item a.text-primary {
            font-size: 1.05rem;
            text-decoration: none;
            display: block;
            margin-bottom: 5px;
            color: #2c3e50 !important;
        }
        .timeline-item a.text-primary:hover {
            color: #007bff !important;
        }
        .timeline-item .course-info {
            font-size: 0.85rem;
            color: #666;
            margin-bottom: 10px;
        }
        .timeline-item .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
            font-size: 0.9rem;
            padding: 5px 12px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        .timeline-item .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }
        .timeline-no-tasks {
            color: #6c757d;
            font-style: italic;
            text-align: center;
        }

        .calendar-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-bottom: 0;
        }
        .calendar-table th {
            background-color: #3498db;
            color: white;
            padding: 10px 5px;
            text-align: center;
            font-weight: 600;
            font-size: 0.9rem;
            border: none;
        }
        .calendar-table th:first-child {
            border-top-left-radius: 8px;
        }
        .calendar-table th:last-child {
            border-top-right-radius: 8px;
        }
        .calendar-table td {
            padding: 8px 5px;
            text-align: center;
            border: 1px solid #e9ecef;
            vertical-align: top;
            height: 80px;
            position: relative;
        }
        .calendar-table td:empty {
            background-color: #fbfbfc;
        }
        .calendar-table td .event {
            background-color: #28a745;
            color: white;
            font-size: 0.75rem;
            padding: 2px 5px;
            border-radius: 4px;
            display: block;
            margin-top: 3px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            text-align: left;
        }
        .calendar-table td.today {
            background-color: #fff3cd;
            border: 1px solid #ffeeba;
        }
    </style>
</head>
<body>
<nav class="navbar fixed-top navbar-expand-lg">
    <div class="container-fluid px-4">
        <a class="navbar-brand" href="mahasiswa.php">LMS UBG</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="../index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link active" aria-current="page" href="dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="mahasiswa.php">My Courses</a></li>
            </ul>
            <div class="d-flex align-items-center">
                <i class="fa-regular fa-bell me-3"></i>
                <i class="fa-regular fa-envelope me-3"></i>
                <div class="dropdown">
                    <a class="profile-dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa-regular fa-user"></i>
                        <span><?= htmlspecialchars($fullname) ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="profil_mahasiswa.php">Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="../logout.php">Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h2 class="mb-4">Dashboard Mahasiswa</h2>
    <div class="row">
        <div class="col-lg-7 mb-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Upcoming Deadlines</h5>
                    <?php
                    $query = $conn->prepare("SELECT t.judul, t.deadline, c.nama_matkul, c.semester
                                             FROM tugas t
                                             JOIN courses c ON t.course_id = c.id
                                             JOIN enrollments e ON e.course_id = c.id
                                             JOIN users u ON e.user_id = u.id
                                             WHERE u.username = ? AND t.deadline >= CURDATE()
                                             ORDER BY t.deadline ASC LIMIT 5");
                    $query->bind_param("s", $username);
                    $query->execute();
                    $result = $query->get_result();

                    if ($result->num_rows > 0):
                        while ($row = $result->fetch_assoc()):
                    ?>
                    <div class="timeline-item">
                        <small class="text-muted"><?= date('l, d F Y', strtotime($row['deadline'])) ?></small><br>
                        <a class="text-primary" href="#">Tugas: <?= htmlspecialchars($row['judul']) ?></a><br>
                        <div class="course-info"><?= htmlspecialchars($row['nama_matkul']) ?> (Semester <?= htmlspecialchars($row['semester']) ?>)</div>
                        <button class="btn btn-primary btn-sm mt-1">Submit Tugas</button>
                    </div>
                    <?php endwhile; else: ?>
                    <p class="text-muted timeline-no-tasks">Tidak ada tugas yang akan datang.</p>
                    <?php endif; $query->close(); ?>
                </div>
            </div>
        </div>

        <div class="col-lg-5 mb-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Calendar</h5>
                    <table class="table calendar-table">
                        <thead><tr>
                            <th>Sen</th><th>Sel</th><th>Rab</th><th>Kam</th><th>Jum</th><th>Sab</th><th>Min</th>
                        </tr></thead>
                        <tbody>
                        <?php
                        $now = new DateTime();
                        if ($now->format('Y-m') === '2025-07') {
                            $now = new DateTime('2025-07-21');
                        }

                        $firstDay = new DateTime($now->format('Y-m-01'));
                        $startDay = $firstDay->format('N');
                        $totalDays = (int)$firstDay->format('t');
                        $day = 1;
                        $tasks = [];

                        $taskQuery = $conn->prepare("SELECT deadline, judul FROM tugas t
                                                     JOIN courses c ON t.course_id = c.id
                                                     JOIN enrollments e ON e.course_id = c.id
                                                     JOIN users u ON e.user_id = u.id
                                                     WHERE u.username = ? AND MONTH(deadline) = ? AND YEAR(deadline) = ?");
                        $taskQuery->bind_param("sii", $username, $now->format('m'), $now->format('Y'));
                        $taskQuery->execute();
                        $resTask = $taskQuery->get_result();
                        while ($r = $resTask->fetch_assoc()) {
                            $dayKey = date('j', strtotime($r['deadline']));
                            if (!isset($tasks[$dayKey])) {
                                $tasks[$dayKey] = [];
                            }
                            $tasks[$dayKey][] = $r['judul'];
                        }
                        $taskQuery->close();

                        $startDay = ($startDay === 7) ? 0 : $startDay - 1;

                        for ($week = 0; $week < 6; $week++) {
                            echo "<tr>";
                            for ($dow = 0; $dow < 7; $dow++) {
                                if (($week === 0 && $dow < $startDay) || $day > $totalDays) {
                                    echo "<td></td>";
                                } else {
                                    $currentDate = $now->format('Y-m-') . str_pad($day, 2, '0', STR_PAD_LEFT);
                                    $isToday = ($currentDate === $now->format('Y-m-d'));
                                    $cellClass = $isToday ? 'today' : '';
                                    echo "<td class='{$cellClass}'>$day";
                                    if (isset($tasks[$day])) {
                                        foreach ($tasks[$day] as $taskName) {
                                            $truncatedTaskName = substr($taskName, 0, 12); // Assign to a variable
                                            echo "<div class='event'>" . htmlspecialchars($truncatedTaskName) . "...</div>"; // Pass the variable
                                        }
                                    }
                                    echo "</td>";
                                    $day++;
                                }
                            }
                            echo "</tr>";
                            if ($day > $totalDays) break;
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>