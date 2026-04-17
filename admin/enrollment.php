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
    <title>Enrollment| Masomo UniPortal</title>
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
                <h2>Enrollment Management</h2>
                <div>
                    <span>Monday,April 2026</span>
                    <a href="../logout.php" class="btn-logout">Logout</a>
                </div>
            </div>
            <div class="page-actions">
                <button class="btn-add">+Add Enrollment</button>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student Name</th>
                        <th>Course</th>
                        <th>Semester</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>001</td>
                        <td>Ayra Gzifa</td>
                        <td>Engineering</td>
                        <td>2nd Semester</td>
                        <td>Active</td>
                        <td>Edit|Delete</td>
                    </tr>
                    <tr>
                        <td>002</td>
                        <td>Make Happen</td>
                        <td>Medicine</td>
                        <td>3rd Semester</td>
                        <td>Pending</td>
                        <td>Edit|Delete</td>
                    </tr>
                    <tr>
                        <td>003</td>
                        <td>Ayesa Prudence</td>
                        <td>Law</td>
                        <td>1st Semester</td>
                        <td>Completed</td>
                        <td>Edit|Delete</td>
                    </tr>
                    <tr>
                        <td>004</td>
                        <td>Apondi Haawi</td>
                        <td>Education</td>
                        <td>4th Semester</td>
                        <td>Active</td>
                        <td>Edit|Delete</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>