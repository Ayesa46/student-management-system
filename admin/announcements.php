<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit();
}

include '../db.php';

$query = "SELECT * FROM announcements ORDER BY date DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Announcements|Masomo Uniportal</title>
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
                <h2>Announcement Management</h2>
                <div>
                    <span>Monday,April 2026</span>
                    <a href="../logout.php" class="btn-logout">Logout</a>
                </div>
            </div>
            <div class="page-actions">
                <button class="btn-add">+Add Announcements</button>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['title']; ?></td>
                            <td><?php echo $row['message']; ?></td>
                            <td><?php echo $row['date']; ?></td>
                            <td>Edit | Delete</td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
                </tbody>
            </table>
        </div>
    </div>

</body>

</html>