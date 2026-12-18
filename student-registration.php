<?php
require_once "config/database.php";
require_once "config/auth.php";
requireLogin();
require_once "nav.php";

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $roll     = trim($_POST["roll_no"] ?? "");
    $name     = trim($_POST["name"] ?? "");
    $class    = trim($_POST["class_name"] ?? "");
    $semester = (int)($_POST["semester"] ?? 0);
    $division = trim($_POST["division"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $mobile   = trim($_POST["mobile"] ?? "");

    $stmt = $conn->prepare(
        "INSERT INTO students (roll_no, name, class_name, semester, division, email, mobile)
         VALUES (?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("sssisss", $roll, $name, $class, $semester, $division, $email, $mobile);
    try {
        $stmt->execute();
        $message = "Student added successfully.";
    } catch (mysqli_sql_exception $ex) {
        $error = ($ex->getCode() == 1062) ? "Roll number already exists." : "Error: " . $ex->getMessage();
    }
}

pageHead("Add Student");
?>
<h1>Student Registration</h1>
<?php if ($message): ?><p class="msg success"><?= e($message) ?></p><?php endif; ?>
<?php if ($error): ?><p class="msg error"><?= e($error) ?></p><?php endif; ?>

<form method="POST" class="form-grid">
    <input type="text" name="roll_no" placeholder="Roll Number" required>
    <input type="text" name="name" placeholder="Student Name" required>
    <input type="text" name="class_name" placeholder="Class (e.g. Computer Engg)" required>
    <input type="number" name="semester" placeholder="Semester" min="1" max="8" required>
    <input type="text" name="division" placeholder="Division">
    <input type="email" name="email" placeholder="Email">
    <input type="text" name="mobile" placeholder="Mobile">
    <button type="submit">Add Student</button>
</form>
<?php pageFoot(); ?>
