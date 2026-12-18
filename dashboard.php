<?php
require_once "config/database.php";
require_once "config/auth.php";
requireLogin();
require_once "nav.php";

$counts = [
    "Students" => "SELECT COUNT(*) c FROM students",
    "Teachers" => "SELECT COUNT(*) c FROM teachers",
    "Subjects" => "SELECT COUNT(*) c FROM subjects",
    "Attendance Records" => "SELECT COUNT(*) c FROM attendance",
];

pageHead("Dashboard");
?>
<h1>Welcome, <?= e($_SESSION["username"]) ?></h1>
<div class="cards">
<?php foreach ($counts as $label => $sql): ?>
    <div class="card">
        <h3><?= $label ?></h3>
        <p class="big"><?= $conn->query($sql)->fetch_assoc()["c"] ?></p>
    </div>
<?php endforeach; ?>
</div>
<?php pageFoot(); ?>
