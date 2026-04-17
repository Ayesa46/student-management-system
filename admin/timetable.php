<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Timetable|Masomo Uniportal</title>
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
                <h2>Timetable Management</h2>
                <div>
                    <span>Monday,April 2026</span>
                    <a href="../logout.php" class="btn-logout">Logout</a>
                </div>
            </div>
            <div class="page-actions">
                <button class="btn-add">+Add Timetable</button>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>Monday</th>
                        <th>Tuesday</th>
                        <th>Wednesday</th>
                        <th>Thursday</th>
                        <th>Friday</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>8:00 AM</td>
                        <td>Math</td>
                        <td>English</td>
                        <td>Physics</td>
                        <td>Biology</td>
                        <td>Chemisty</td>
                    </tr>
                    <tr>
                        <td>10:00 AM</td>
                        <td>Bio</td>
                        <td>Swahili</td>
                        <td>Physics</td>
                        <td>Mechanics</td>
                        <td>Math</td>
                    </tr>
                    <tr>
                        <td>12:00 PM</td>
                        <td>Math</td>
                        <td>Agric</td>
                        <td>Homescience</td>
                        <td>Telecom</td>
                        <td>Communications</td>
                    </tr>
                    <tr>
                        <td>2:00 PM</td>
                        <td>Analytical Geometry</td>
                        <td>Calculus 2</td>
                        <td>Intro to Labs</td>
                        <td>Programming</td>
                        <td>Python</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>