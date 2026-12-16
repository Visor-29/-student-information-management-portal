
<?php
session_start();
require_once "../db_connect.php";

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "student") {
    header("Location: ../student_login.php");
    exit;
}

$stmt = $conn->prepare("
    SELECT s.*, p.programme_name, p.study_level
    FROM students s
    JOIN programmes p ON s.programme_id = p.programme_id
    WHERE s.user_id = ?
");
$stmt->bind_param("i", $_SESSION["user_id"]);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$student) {
    die("Student profile not found.");
}

$stmt = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM enquiries
    WHERE student_id = ?
");
$stmt->bind_param("i", $student["student_id"]);
$stmt->execute();
$total_enquiries = $stmt->get_result()->fetch_assoc()["total"];
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Dashboard | Zenith University</title>

<style>
*{box-sizing:border-box}
body{margin:0;font-family:Arial,sans-serif;background:#f4f7fc;color:#26364b}
header{background:linear-gradient(90deg,#102a56,#1d4ed8);color:white;padding:22px 7%}
nav a{color:white;text-decoration:none;margin-right:20px}
.container{width:90%;max-width:1100px;margin:40px auto}
h2{color:#1d4ed8}
.profile,.stat{background:white;padding:25px;border-radius:10px;margin-bottom:22px;box-shadow:0 4px 14px rgba(0,0,0,.07)}
.profile p{margin:12px 0}
.cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px}
.stat h3{color:#1d4ed8}
.button{display:inline-block;padding:12px 18px;background:linear-gradient(90deg,#1d4ed8,#3b82f6);color:white;text-decoration:none;border-radius:6px;margin:5px 5px 5px 0}
</style>
</head>

<body>

<header>
<h2 style="color:white">Zenith University</h2>
<p>Student Information Management Portal</p>
<nav>
<a href="../index.php">Home</a>
<a href="dashboard.php">Dashboard</a>
<a href="submit_enquiry.php">Submit Enquiry</a>
<a href="../logout.php">Logout</a>
</nav>
</header>

<div class="container">

<h2>Welcome, <?= htmlspecialchars($student["full_name"]) ?></h2>

<div class="profile">
<h3>My Student Information</h3>

<p><strong>Full Name:</strong>
<?= htmlspecialchars($student["full_name"]) ?></p>

<p><strong>Registration Number:</strong>
<?= htmlspecialchars($student["registration_number"]) ?></p>

<p><strong>Email:</strong>
<?= htmlspecialchars($student["email"]) ?></p>

<p><strong>Phone:</strong>
<?= htmlspecialchars($student["phone"] ?? "") ?></p>

<p><strong>Programme:</strong>
<?= htmlspecialchars($student["programme_name"]) ?></p>

<p><strong>Study Level:</strong>
<?= htmlspecialchars($student["study_level"]) ?></p>
</div>

<div class="cards">
<div class="stat">
<h3>My Enquiries</h3>
<p><?= (int)$total_enquiries ?> submitted enquiries</p>
<a class="button" href="submit_enquiry.php">Submit an Enquiry</a>
</div>
</div>

</div>

</body>
</html>
