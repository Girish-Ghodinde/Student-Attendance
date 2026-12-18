<?php
require_once "config/database.php";
require_once "config/auth.php";
requireLogin();
require_once "nav.php";

$message = "";
$error = "";

if (isset($_GET["delete"])) {
    $id = (int)$_GET["delete"];
    $stmt = $conn->prepare("DELETE FROM subjects WHERE subject_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: subject.php?deleted=1");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $code    = trim($_POST["subject_code"] ?? "");
    $sname   = trim($_POST["subject_name"] ?? "");
    $teacher = (int)($_POST["teacher_id"] ?? 0);
    $teacher = $teacher ?: null;

    $stmt = $conn->prepare("INSERT INTO subjects (subject_code, subject_name, teacher_id) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $code, $sname, $teacher);
    try {
        $stmt->execute();
        $message = "Subject added.";
    } catch (mysqli_sql_exception $ex) {
        $error = ($ex->getCode() == 1062) ? "Subject code already exists." : "Error: " . $ex->getMessage();
    }
}

$teachers = $conn->query("SELECT teacher_id, name FROM teachers ORDER BY name");
$result = $conn->query(
    "SELECT s.*, t.name AS teacher_name
     FROM subjects s LEFT JOIN teachers t ON s.teacher_id = t.teacher_id
     ORDER BY s.subject_name"
);

pageHead("Subjects");
?>
<h1>Subject Management</h1>
<?php if ($message): ?><p class="msg success"><?= e($message) ?></p><?php endif; ?>
<?php if ($error): ?><p class="msg error"><?= e($error) ?></p><?php endif; ?>
<?php if (isset($_GET["deleted"])): ?><p class="msg success">Subject deleted.</p><?php endif; ?>

<form method="POST" class="form-grid">
    <input type="text" name="subject_code" placeholder="Subject Code" required>
    <input type="text" name="subject_name" placeholder="Subject Name" required>
    <select name="teacher_id">
        <option value="">-- Assign Teacher --</option>
        <?php while ($t = $teachers->fetch_assoc()): ?>
            <option value="<?= $t["teacher_id"] ?>"><?= e($t["name"]) ?></option>
        <?php endwhile; ?>
    </select>
    <button type="submit">Add Subject</button>
</form>

<table>
    <tr><th>Code</th><th>Subject</th><th>Teacher</th><th>Action</th></tr>
<?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= e($row["subject_code"]) ?></td>
        <td><?= e($row["subject_name"]) ?></td>
        <td><?= e($row["teacher_name"] ?? "Not assigned") ?></td>
        <td><a class="danger" href="subject.php?delete=<?= $row["subject_id"] ?>"
               onclick="return confirm('Delete this subject and its attendance?')">Delete</a></td>
    </tr>
<?php endwhile; ?>
</table>
<?php pageFoot(); ?>
