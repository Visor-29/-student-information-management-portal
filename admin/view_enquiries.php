
<?php
session_start();
require_once "../db_connect.php";

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../staff_login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["resolve_id"])) {
    $id = (int)$_POST["resolve_id"];
    $stmt = $conn->prepare("UPDATE enquiries SET status='Resolved' WHERE enquiry_id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: view_enquiries.php?updated=1");
    exit;
}

$sql = "
SELECT e.enquiry_id, e.subject, e.message, e.status, e.created_at,
       s.full_name, s.registration_number
FROM enquiries e
JOIN students s ON e.student_id=s.student_id
ORDER BY e.created_at DESC
";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Enquiries | Zenith University</title>
<style>
body{font-family:Arial;background:#f4f7fc;margin:0;color:#26364b}
header{background:linear-gradient(90deg,#102a56,#1d4ed8);color:white;padding:20px 7%}
.container{width:92%;max-width:1200px;margin:35px auto;background:white;padding:25px;border-radius:10px}
h2{color:#1d4ed8}
.table-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse;min-width:750px}
th,td{padding:13px;border-bottom:1px solid #ddd;text-align:left}
th{background:#eaf1ff}
button{padding:9px 13px;background:#1d4ed8;color:white;border:0;border-radius:5px;cursor:pointer}
a{color:white;margin-right:20px;text-decoration:none}
</style>
</head>
<body>
<header>
<h2 style="color:white">Zenith University</h2>
<p>Enquiry Management</p>
<a href="dashboard.php">Dashboard</a>
<a href="../logout.php">Logout</a>
</header>

<div class="container">
<h2>Student Enquiries</h2>

<?php if (isset($_GET["updated"])): ?>
<p style="color:green">Enquiry marked as resolved.</p>
<?php endif; ?>

<div class="table-wrap">
<table>
<thead>
<tr>
<th>Student</th>
<th>Registration No.</th>
<th>Subject</th>
<th>Message</th>
<th>Date</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php if ($result->num_rows > 0): ?>
<?php while ($row = $result->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($row["full_name"]) ?></td>
<td><?= htmlspecialchars($row["registration_number"]) ?></td>
<td><?= htmlspecialchars($row["subject"]) ?></td>
<td><?= nl2br(htmlspecialchars($row["message"])) ?></td>
<td><?= htmlspecialchars($row["created_at"]) ?></td>
<td><?= htmlspecialchars($row["status"]) ?></td>
<td>
<?php if ($row["status"] === "Pending"): ?>
<form method="POST">
<input type="hidden" name="resolve_id" value="<?= (int)$row["enquiry_id"] ?>">
<button type="submit">Resolve</button>
</form>
<?php else: ?>
Completed
<?php endif; ?>
</td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr><td colspan="7">No enquiries submitted.</td></tr>
<?php endif; ?>
</tbody>
</table>
</div>
</div>
</body>
</html>
