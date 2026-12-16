
<?php
session_start();
require_once "../db_connect.php";

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../staff_login.php");
    exit;
}

$total_students = $conn->query(
    "SELECT COUNT(*) AS total FROM students"
)->fetch_assoc()["total"];

$total_programmes = $conn->query(
    "SELECT COUNT(*) AS total FROM programmes"
)->fetch_assoc()["total"];

$pending_enquiries = $conn->query(
    "SELECT COUNT(*) AS total FROM enquiries WHERE status='Pending'"
)->fetch_assoc()["total"];

$students = $conn->query("
    SELECT s.full_name, s.registration_number, p.programme_name
    FROM students s
    JOIN programmes p ON s.programme_id=p.programme_id
    ORDER BY s.student_id DESC
    LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | Zenith University</title>

<style>
*{box-sizing:border-box}
body{margin:0;font-family:Arial,sans-serif;background:#f4f7fc;color:#26364b}
header{background:linear-gradient(90deg,#102a56,#1d4ed8);color:white;padding:22px 7%}
nav a{color:white;text-decoration:none;margin-right:20px}
.container{width:92%;max-width:1200px;margin:40px auto}
h2{color:#1d4ed8}
.cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:20px;margin:25px 0}
.card{background:white;padding:25px;border-radius:10px;box-shadow:0 4px 14px rgba(0,0,0,.07)}
.card h3{color:#1d4ed8}
.button{display:inline-block;padding:11px 16px;background:linear-gradient(90deg,#1d4ed8,#3b82f6);color:white;text-decoration:none;border-radius:6px;margin:5px 5px 5px 0}
.table-wrap{overflow-x:auto;background:white;padding:20px;border-radius:10px}
table{width:100%;border-collapse:collapse;min-width:550px}
th,td{padding:13px;border-bottom:1px solid #ddd;text-align:left}
th{background:#eaf1ff;color:#102a56}
</style>
</head>

<body>

<header>
<h2 style="color:white">Zenith University</h2>
<p>Administrator Dashboard</p>

<nav>
<a href="../index.php">Home</a>
<a href="dashboard.php">Dashboard</a>
<a href="view_students.php">Student Records</a>
<a href="view_enquiries.php">Manage Enquiries</a>
<a href="../logout.php">Logout</a>
</nav>
</header>

<div class="container">

<h2>Welcome, Administrator</h2>

<div class="cards">

<div class="card">
<h3>Total Students</h3>
<h2><?= (int)$total_students ?></h2>
</div>

<div class="card">
<h3>Academic Programmes</h3>
<h2><?= (int)$total_programmes ?></h2>
</div>

<div class="card">
<h3>Pending Enquiries</h3>
<h2><?= (int)$pending_enquiries ?></h2>
<a class="button" href="view_enquiries.php">Manage Enquiries</a>
</div>

</div>

<h2>Recent Student Registrations</h2>

<div class="table-wrap">
<table>
<thead>
<tr>
<th>Student Name</th>
<th>Registration Number</th>
<th>Programme</th>
</tr>
</thead>

<tbody>
<?php if ($students->num_rows > 0): ?>
<?php while ($row = $students->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($row["full_name"]) ?></td>
<td><?= htmlspecialchars($row["registration_number"]) ?></td>
<td><?= htmlspecialchars($row["programme_name"]) ?></td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr><td colspan="3">No students registered yet.</td></tr>
<?php endif; ?>
</tbody>
</table>
</div>

</div>

</body>
</html>
