<?php
require_once "config/database.php";
require_once "config/auth.php";
requireLogin();
require_once "nav.php";

if (isset($_GET["delete"])) {
    $id = (int)$_GET["delete"];
    $stmt = $conn->prepare("DELETE FROM students WHERE student_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: student-list.php?deleted=1");
    exit;
}

$result = $conn->query("SELECT * FROM students ORDER BY roll_no");

pageHead("Students");
?>
<h1>Student List</h1>
<?php if (isset($_GET["deleted"])): ?><p class="msg success">Student deleted.</p><?php endif; ?>
<table>
    <tr><th>Roll No</th><th>Name</th><th>Class</th><th>Sem</th><th>Div</th><th>Email</th><th>Mobile</th><th>Actions</th></tr>
<?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= e($row["roll_no"]) ?></td>
        <td><?= e($row["name"]) ?></td>
        <td><?= e($row["class_name"]) ?></td>
        <td><?= e($row["semester"]) ?></td>
        <td><?= e($row["division"]) ?></td>
        <td><?= e($row["email"]) ?></td>
        <td><?= e($row["mobile"]) ?></td>
        <td>
            <a href="student-profile.php?id=<?= $row["student_id"] ?>">View</a> |
            <a class="danger" href="student-list.php?delete=<?= $row["student_id"] ?>"
               onclick="return confirm('Delete this student and all their attendance?')">Delete</a>
        </td>
    </tr>
<?php endwhile; ?>
</table>
<?php pageFoot(); ?>
