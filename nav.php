<?php
function pageHead($title) {
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
    echo '<title>' . htmlspecialchars($title) . ' - Attendance System</title>';
    echo '<link rel="stylesheet" href="assets/css/style.css"></head><body>';
    if (isset($_SESSION["user_id"])) {
        echo '<nav class="topnav">
            <span class="brand">Attendance System</span>
            <a href="dashboard.php">Dashboard</a>
            <a href="student-registration.php">Add Student</a>
            <a href="student-list.php">Students</a>
            <a href="teacher.php">Teachers</a>
            <a href="subject.php">Subjects</a>
            <a href="attendance.php">Attendance</a>
            <a href="report.php">Reports</a>
            <a href="logout.php" class="logout">Logout</a>
        </nav>';
    }
    echo '<main class="container">';
}

function pageFoot() {
    echo '</main></body></html>';
}
