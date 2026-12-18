<?php
require_once "config/database.php";
require_once "config/auth.php";
requireLogin();
require_once "nav.php";

$id = (int)($_GET["id"] ?? 0);

$stmt = $conn->prepare("SELECT * FROM students WHERE student_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();

$summary = [];
if ($student) {
    $stmt = $conn->prepare(
        "SELECT sub.subject_name,
                COUNT(a.attendance_id) AS total_classes,
                COALESCE(SUM(a.status = 'Present'), 0) AS present_classes,
                COALESCE(SUM(a.status = 'Absent'), 0) AS absent_classes
         FROM subjects sub
         LEFT JOIN attendance a ON a.subject_id = sub.subject_id AND a.student_id = ?
         GROUP BY sub.subject_id, sub.subject_name
         ORDER BY sub.subject_name"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $summary = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

pageHead("Student Profile");
?>
<h1>Student Profile</h1>
<?php if (!$student): ?>
    <p class="msg error">Student not found.</p>
<?php else: ?>
<table class="profile">
    <tr><th>Roll No</th><td><?= e($student["roll_no"]) ?></td></tr>
    <tr><th>Name</th><td><?= e($student["name"]) ?></td></tr>
    <tr><th>Class</th><td><?= e($student["class_name"]) ?></td></tr>
    <tr><th>Semester</th><td><?= e($student["semester"]) ?></td></tr>
    <tr><th>Division</th><td><?= e($student["division"]) ?></td></tr>
    <tr><th>Email</th><td><?= e($student["email"]) ?></td></tr>
    <tr><th>Mobile</th><td><?= e($student["mobile"]) ?></td></tr>
</table>

<h2>Subject-wise Attendance</h2>
<table>
    <tr><th>Subject</th><th>Total</th><th>Present</th><th>Absent</th><th>%</th></tr>
<?php foreach ($summary as $r):
    $pct = $r["total_classes"] > 0 ? round($r["present_classes"] / $r["total_classes"] * 100, 2) : 0; ?>
    <tr>
        <td><?= e($r["subject_name"]) ?></td>
        <td><?= $r["total_classes"] ?></td>
        <td><?= $r["present_classes"] ?></td>
        <td><?= $r["absent_classes"] ?></td>
        <td><?= $pct ?>%</td>
    </tr>
<?php endforeach; ?>
</table>
<?php endif; ?>
<?php pageFoot(); ?>
