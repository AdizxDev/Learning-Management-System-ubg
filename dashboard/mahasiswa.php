<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('../config/db.php');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'mahasiswa') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user']['id'];
$fullname = $_SESSION['user']['fullname'];
$username = $_SESSION['user']['username'];

$courses = [];
$sql = "SELECT c.* FROM courses c JOIN enrollments e ON c.id = e.course_id WHERE e.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $courses[] = $row;
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Courses - Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f7f9fc; 
            padding-top: 70px; 
        }
        .navbar {
            
            background-color: #0d6efd !important; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1); 
            padding: 10px 30px; 
            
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
        .navbar .fa-regular { 
            color: #ffffff; 
            font-size: 1.2rem;
            transition: color 0.3s ease;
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
        .navbar-right .icon {
            color: #ecf0f1; 
            margin-right: 20px;
            font-size: 1.2rem;
            cursor: pointer;
            transition: color 0.3s ease;
        }
        .navbar-right .icon:hover {
            color: #3498db; 
        }
        
        .profile-wrapper {
            display: flex;
            align-items: center;
            cursor: pointer;
            color: #ecf0f1; 
            font-size: 15px;
            position: relative;
            transition: color 0.3s ease;
        }
        .profile-wrapper:hover {
            color: #3498db; 
        }
        .profile-wrapper i {
            margin-right: 8px;
            font-size: 1.1rem;
        }
        .dropdown-content {
            display: none;
            position: absolute;
            top: 40px; 
            right: 0;
            background-color: white;
            border: 1px solid #eee;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border-radius: 8px;
            min-width: 180px;
            z-index: 1000; 
            overflow: hidden; 
        }
        .dropdown-content.show {
            display: block;
        }
        .dropdown-content a {
            padding: 12px 18px;
            display: block;
            color: #333;
            text-decoration: none;
            transition: background-color 0.2s ease, color 0.2s ease;
        }
        .dropdown-content a:hover {
            background-color: #f0f2f5;
            color: #007bff;
        }
        .container {
            max-width: 1000px; 
            margin: 40px auto;
            padding: 0 20px;
        }
        .welcome {
            background-color: #e9f2ff;
            padding: 18px 25px;
            border-radius: 10px;
            margin-bottom: 30px;
            font-size: 1.1rem;
            color: #0d6efd;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: space-between; 
        }
        .welcome .username-text {
            flex-grow: 1; 
        }
        .welcome .emoji {
            font-size: 1.5rem;
            margin-left: 10px;
        }
        h2 {
            font-size: 28px;
            margin-bottom: 8px;
            color: #34495e; 
        }
        h3 {
            font-size: 22px; 
            color: #555;
            margin-top: 0;
            margin-bottom: 25px;
        }
        .filters {
            display: flex;
            flex-wrap: wrap;
            gap: 15px; 
            margin-bottom: 30px;
            background-color: #ffffff;
            padding: 15px 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            align-items: center; 
        }
        .filters select,
        .filters input {
            padding: 8px 15px; 
            font-size: 15px; 
            border: 1px solid #ccc;
            border-radius: 6px;
            flex: 1; 
            min-width: 150px; 
        }
        .filters input::placeholder {
            color: #999;
        }
        .course-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); 
            gap: 25px; 
            margin-top: 20px;
        }
        .card {
            background: #ffffff; 
            border-radius: 15px; 
            padding: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08); 
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .card:hover {
            transform: translateY(-8px); 
            box-shadow: 0 8px 25px rgba(0,0,0,0.15); 
        }
        .card h4 {
            color: #2c3e50; 
            font-size: 1.2rem;
            margin: 10px 0 5px; 
            font-weight: 600;
        }
        .card p {
            font-size: 0.95rem;
            margin: 0;
            color: #666;
            margin-bottom: 15px; 
        }
        .card .course-info {
            flex-grow: 1; 
        }
        .card .action-link {
            color: #007bff;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s ease;
            align-self: flex-start; 
        }
        .card .action-link:hover {
            color: #0056b3;
        }
        .card-thumbnail {
            height: 140px; 
            background-size: cover;
            background-position: center;
            border-radius: 10px; /* Sudut membulat */
            margin-bottom: 15px;
            border: 1px solid #f0f0f0; 
        }

        /* Responsiveness untuk navbar */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                align-items: flex-start;
                padding: 15px 20px;
            }
            .navbar-left {
                width: 100%;
                justify-content: center;
                margin-bottom: 10px;
            }
            .navbar-right {
                width: 100%;
                justify-content: center;
            }
            .navbar-left a, .navbar-right a {
                margin-right: 15px;
            }
            .profile-wrapper {
                margin-left: 15px;
            }
            .dropdown-content {
                right: auto;
                left: 50%;
                transform: translateX(-50%);
            }
            .nav-link {
                margin-right: 10px;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar fixed-top navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="../index.php">LMS UBG</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="../index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">My Courses</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center">
                    <i class="fa-regular fa-bell icon me-3"></i>
                    <i class="fa-regular fa-envelope icon me-3"></i>
                    <div class="dropdown">
                        <div class="profile-wrapper" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-regular fa-user"></i>
                            <span><?= htmlspecialchars($fullname) ?></span>
                        </div>
                        <ul class="dropdown-menu dropdown-content" aria-labelledby="profileDropdown">
                            <li><a class="dropdown-item" href="profil_mahasiswa.php">Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="../logout.php">Logout</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="welcome">
            <span class="username-text">Hi, <?= htmlspecialchars($username) ?>!</span>
            <span class="emoji">👋</span>
        </div>

        <h2>Daftar Mata Kuliah Saya</h2>
        <h3>Course overview</h3>

        <div class="filters">
            <select id="filterSemester" class="form-select">
                <option value="all">Semua Semester</option>
                <?php
                    $semesters = array_unique(array_column($courses, 'semester'));
                    sort($semesters);
                    foreach ($semesters as $s) {
                        echo "<option value=\"$s\">Semester $s</option>";
                    }
                ?>
            </select>

            <input type="text" id="searchCourse" class="form-control" placeholder="Cari nama mata kuliah...">

            <select id="sortBy" class="form-select">
                <option value="name_asc">Urutkan berdasarkan Nama (A-Z)</option>
                <option value="name_desc">Urutkan berdasarkan Nama (Z-A)</option>
            </select>
        </div>

        <div class="course-grid" id="courseGrid">
            <?php if (!empty($courses)): ?>
                <?php foreach ($courses as $course): ?>
                    <div class="card"
                        data-semester="<?= $course['semester'] ?>"
                        data-name="<?= strtolower($course['nama_matkul']) ?>">
                        <div class="card-thumbnail"
                            style="background-image: url('../uploads/<?= htmlspecialchars($course['thumbnail']) ?>');">
                        </div>
                        <div class="course-info">
                            <h4><?= htmlspecialchars($course['nama_matkul']) ?></h4>
                            <p>Semester <?= htmlspecialchars($course['semester']) ?></p>
                            <p>SKS: <?= htmlspecialchars($course['sks']) ?></p>
                            <p>Dosen: <?= htmlspecialchars($course['fullname']) ?></p>
                        </div>
                        <a href="course_detail.php?id=<?= urlencode($course['id']) ?>" class="action-link">Lihat Materi <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center text-muted w-100">Anda belum terdaftar pada mata kuliah apapun.</p>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
       

        const searchInput = document.getElementById("searchCourse");
        const filterSemester = document.getElementById("filterSemester");
        const sortBy = document.getElementById("sortBy");
        const courseGrid = document.getElementById("courseGrid");

        function filterAndSort() {
            const keyword = searchInput.value.toLowerCase();
            const semester = filterSemester.value;
            const sortOrder = sortBy.value;

            // Ambil semua elemen card di grid
            const cards = Array.from(courseGrid.children).filter(el => el.classList.contains('card'));

            let filtered = cards.filter(card => {
                const name = card.getAttribute("data-name");
                const sem = card.getAttribute("data-semester");

                return (semester === "all" || sem === semester) &&
                       name.includes(keyword);
            });

            if (sortOrder === "name_asc") {
                filtered.sort((a, b) => a.getAttribute("data-name").localeCompare(b.getAttribute("data-name")));
            } else {
                filtered.sort((a, b) => b.getAttribute("data-name").localeCompare(a.getAttribute("data-name")));
            }

            courseGrid.innerHTML = "";
            
            
            if (filtered.length > 0) {
                filtered.forEach(card => courseGrid.appendChild(card));
            } else {
                
                const noResultsMessage = document.createElement('p');
                noResultsMessage.className = 'text-center text-muted w-100';
                noResultsMessage.textContent = 'Tidak ada mata kuliah yang ditemukan.';
                courseGrid.appendChild(noResultsMessage);
            }
        }

        searchInput.addEventListener("input", filterAndSort);
        filterSemester.addEventListener("change", filterAndSort);
        sortBy.addEventListener("change", filterAndSort);

        document.addEventListener('DOMContentLoaded', filterAndSort);
    </script>
</body>
</html>