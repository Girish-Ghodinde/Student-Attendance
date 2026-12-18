<?php
require_once "config/database.php";
require_once "config/auth.php";
requireLogin();
require_once "nav.php";

$message = "";
$subject_id = (int)($_REQUEST["subject_id"] ?? 0);
$date = $_REQUEST["attendance_date"] ?? date("Y-m-d");

// Save attendance (INSERT new, UPDATE existing for same student/subject/date)
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["save"]) && $subject_id) {
    $statuses = $_POST["status"] ?? [];
    $stmt = $conn->prepare(
        "INSERT INTO attendance (student_id, subject_id, attendance_date, status)
         VALUES (?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE status = VALUES(status)"
    );
    foreach ($statuses as $sid => $st) {
        if (!in_array($st, ["Present", "Absent"], true)) continue;
        $sid = (int)$sid;
        $stmt->bind_param("iiss", $sid, $subject_id, $date, $st);
        $stmt->execute();
    }
    $message = "Attendance saved successfully.";
}

$subjects = $conn->query("SELECT subject_id, subject_name FROM subjects ORDER BY subject_name");

$students = [];
if ($subject_id) {
    $stmt = $conn->prepare(
        "SELECT s.student_id, s.roll_no, s.name, a.status
         FROM students s
         LEFT JOIN attendance a
           ON a.student_id = s.student_id
          AND a.subject_id = ?
          AND a.attendance_date = ?
         ORDER BY s.roll_no"
    );
    $stmt->bind_param("is", $subject_id, $date);
    $stmt->execute();
    $students = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

pageHead("Attendance");
?>
<h1>Mark Attendance</h1>
<?php if ($message): ?><p class="msg success"><?= e($message) ?></p><?php endif; ?>

<form method="GET" class="form-grid">
    <select name="subject_id" required>
        <option value="">-- Select Subject --</option>
        <?php while ($s = $subjects->fetch_assoc()): ?>
            <option value="<?= $s["subject_id"] ?>" <?= $s["subject_id"] == $subject_id ? "selected" : "" ?>>
                <?= e($s["subject_name"]) ?>
            </option>
        <?php endwhile; ?>
    </select>
    <input type="date" name="attendance_date" value="<?= e($date) ?>" required>
    <button type="submit">Load Students</button>
</form>

<?php if ($subject_id && $students): ?>
<form method="POST">
    <input type="hidden" name="subject_id" value="<?= $subject_id ?>">
    <input type="hidden" name="attendance_date" value="<?= e($date) ?>">
    <table>
        <tr><th>Roll No</th><th>Name</th><th>Attendance</th></tr>
    <?php foreach ($students as $st):
        $isPresent = ($st["status"] ?? "Present") === "Present"; ?>
        <tr>
            <td><?= e($st["roll_no"]) ?></td>
            <td><?= e($st["name"]) ?></td>
            <td>
                <label><input type="radio" name="status[<?= $st["student_id"] ?>]" value="Present" <?= $isPresent ? "checked" : "" ?>> Present</label>
                <label><input type="radio" name="status[<?= $st["student_id"] ?>]" value="Absent" <?= !$isPresent ? "checked" : "" ?>> Absent</label>
            </td>
        </tr>
    <?php endforeach; ?>
    </table>
    <button type="submit" name="save" value="1">Save Attendance</button>
</form>
<?php elseif ($subject_id): ?>
    <p>No students found. Add students first.</p>
<?php endif; ?>
<?php pageFoot(); ?>
