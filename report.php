<?php
require_once "config/database.php";
require_once "config/auth.php";
requireLogin();
require_once "nav.php";

$student_filter = (int)($_GET["student_id"] ?? 0);

$students = $conn->query("SELECT student_id, roll_no, name FROM students ORDER BY roll_no");

$stmt = $conn->prepare(
    "SELECT s.roll_no, s.name, sub.subject_name,
            COUNT(a.attendance_id) AS total_classes,
            COALESCE(SUM(a.status = 'Present'), 0) AS present_classes,
            COALESCE(SUM(a.status = 'Absent'), 0) AS absent_classes
     FROM students s
     CROSS JOIN subjects sub
     LEFT JOIN attendance a
       ON a.student_id = s.student_id AND a.subject_id = sub.subject_id
     WHERE (? = 0 OR s.student_id = ?)
     GROUP BY s.student_id, sub.subject_id
     HAVING total_classes > 0
     ORDER BY s.roll_no, sub.subject_name"
);
$stmt->bind_param("ii", $student_filter, $student_filter);
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

pageHead("Reports");
?>
<h1>Attendance Report</h1>

<form method="GET" class="form-grid">
    <select name="student_id">
        <option value="0">-- All Students --</option>
        <?php while ($s = $students->fetch_assoc()): ?>
            <option value="<?= $s["student_id"] ?>" <?= $s["student_id"] == $student_filter ? "selected" : "" ?>>
                <?= e($s["roll_no"]) ?> - <?= e($s["name"]) ?>
            </option>
        <?php endwhile; ?>
    </select>
    <button type="submit">Generate Report</button>
</form>

<?php if (!$rows): ?>
    <p>No attendance records found.</p>
<?php else: ?>
<table>
    <tr><th>Roll No</th><th>Name</th><th>Subject</th><th>Total</th><th>Present</th><th>Absent</th><th>Attendance %</th></tr>
<?php foreach ($rows as $r):
    $pct = round($r["present_classes"] / $r["total_classes"] * 100, 2);
    $cls = $pct < 75 ? "low" : "good"; ?>
    <tr>
        <td><?= e($r["roll_no"]) ?></td>
        <td><?= e($r["name"]) ?></td>
        <td><?= e($r["subject_name"]) ?></td>
        <td><?= $r["total_classes"] ?></td>
        <td><?= $r["present_classes"] ?></td>
        <td><?= $r["absent_classes"] ?></td>
        <td class="<?= $cls ?>"><?= $pct ?>%</td>
    </tr>
<?php endforeach; ?>
</table>
<p class="hint">Red = below 75% attendance.</p>
<?php endif; ?>
<?php pageFoot(); ?>
