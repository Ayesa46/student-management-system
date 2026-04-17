<?php
session_start();

if(!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard |Masomo UniPortal</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="admin-wrapper">
        <div class="sidebar">
            <div class="sidebar-logo">
                <h2>Masomo UniPortal</h2>
            </div>
            <nav>
                <a href="index.php">Dashboard</a>
                <a href="students.php">Students</a>
                <a href="enrollment.php">Enrollment</a>
                <a href="grades.php">Grades</a>
                <a href="timetable.php">Timetable</a>
                <a href="announcements.php">Announcements</a>
            </nav>
        </div>
        <div class="main-content">
            <div class="header">
                <h2>Welcome, Admin</h2>
                <div>
                    <span>Monday,April 2026</span>
                <a href="../logout.php" class="btn-logout">Logout</a>
                </div>
            </div>
            <div class="dashboard-cards">
                <div class="card">
                    <h3>Total Students</h3>
                    <p>120</p>
                </div>
                <div class="card">
                    <h3>Total Courses</h3>
                    <p>12</p>
                </div>
                <div class="card">
                    <h3>Total Grades</h3>
                    <p>86</p>
                </div>
                <div class="card">
                    <h3>Announcements</h3>
                    <p>4</p>
                </div>
            </div>
        </div>
    </div>

</body>

</html>