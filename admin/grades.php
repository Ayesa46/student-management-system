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
    <title>Grades | Masomo UniPortal</title>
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
                <h2>Grades Management</h2>
                <div>
                    <span>Monday,April 2026</span>
                    <a href="../logout.php" class="btn-logout">Logout</a>
                </div>
            </div>
            <div class="page-actions">
                <button class="btn-add">+Add Grades</button>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Course</th>
                        <th>Assignment</th>
                        <th>Exam</th>
                        <th>Final Grade</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>001</td>
                        <td>Ayra Gzifa</td>
                        <td>Engineering</td>
                        <td>Assignment 2</td>
                        <td>1st Exam</td>
                        <td>Grade A</td>
                        <td>Edit | Delete</td>
                    </tr>
                    <tr>
                        <td>002</td>
                        <td>Make Happen</td>
                        <td>Medicine</td>
                        <td>Assignment 3</td>
                        <td>2nd Exam</td>
                        <td>Grade B</td>
                        <td>Edit | Delete</td>
                    </tr>
                    <tr>
                        <td>003</td>
                        <td>Ayesa Prudence</td>
                        <td>Law</td>
                        <td>Assignment 4</td>
                        <td>3rd Exam</td>
                        <td>Grade C</td>
                        <td>Edit | Delete</td>
                    </tr>
                    <tr>
                        <td>004</td>
                        <td>Apondi Haawi</td>
                        <td>Education</td>
                        <td>Assignment 2</td>
                        <td>4th Exam</td>
                        <td>Grade A</td>
                        <td>Edit | Delete</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>