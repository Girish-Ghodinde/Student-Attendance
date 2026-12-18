<?php
require_once "config/database.php";
require_once "config/auth.php";
requireLogin();
require_once "nav.php";

$message = "";

if (isset($_GET["delete"])) {
    $id = (int)$_GET["delete"];
    $stmt = $conn->prepare("DELETE FROM teachers WHERE teacher_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: teacher.php?deleted=1");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name   = trim($_POST["name"] ?? "");
    $email  = trim($_POST["email"] ?? "");
    $mobile = trim($_POST["mobile"] ?? "");
    $stmt = $conn->prepare("INSERT INTO teachers (name, email, mobile) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $mobile);
    $stmt->execute();
    $message = "Teacher added.";
}

$result = $conn->query("SELECT * FROM teachers ORDER BY name");

pageHead("Teachers");
?>
<h1>Teacher Management</h1>
<?php if ($message): ?><p class="msg success"><?= e($message) ?></p><?php endif; ?>
<?php if (isset($_GET["deleted"])): ?><p class="msg success">Teacher deleted.</p><?php endif; ?>

<form method="POST" class="form-grid">
    <input type="text" name="name" placeholder="Teacher Name" required>
    <input type="email" name="email" placeholder="Email">
    <input type="text" name="mobile" placeholder="Mobile">
    <button type="submit">Add Teacher</button>
</form>

<table>
    <tr><th>ID</th><th>Name</th><th>Email</th><th>Mobile</th><th>Action</th></tr>
<?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row["teacher_id"] ?></td>
        <td><?= e($row["name"]) ?></td>
        <td><?= e($row["email"]) ?></td>
        <td><?= e($row["mobile"]) ?></td>
        <td><a class="danger" href="teacher.php?delete=<?= $row["teacher_id"] ?>"
               onclick="return confirm('Delete this teacher?')">Delete</a></td>
    </tr>
<?php endwhile; ?>
</table>
<?php pageFoot(); ?>
