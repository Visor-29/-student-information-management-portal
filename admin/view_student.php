
<?php
session_start();
require_once "../db_connect.php";

if (!isset($_SESSION["role"]) ||
    !in_array($_SESSION["role"], ["admin", "lecturer"])) {
    header("Location: ../staff_login.php");
    exit;
}

$role = $_SESSION["role"];
$dashboard = $role === "admin" ? "dashboard.php" : "../lecturer/dashboard.php";
$search = trim($_GET["search"] ?? "");

$sql = "
    SELECT s.student_id, s.full_name, s.registration_number,
           s.email, s.phone, p.programme_name
    FROM students s
    JOIN programmes p ON s.programme_id = p.programme_id
    WHERE s.full_name LIKE ?
       OR s.registration_number LIKE ?
       OR s.email LIKE ?
    ORDER BY s.student_id DESC
";

$stmt = $conn->prepare($sql);
$term = "%" . $search . "%";
$stmt->bind_param("sss", $term, $term, $term);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Records | Zenith University</title>
<style>
* { box-sizing: border-box; }
body { margin: 0; font-family: Arial, sans-serif; background: #f4f7fc; color: #26364b; }
header { background: linear-gradient(90deg, #102a56, #1d4ed8); color: white; padding: 20px 7%; }
nav a { color: white; text-decoration: none; margin-right: 20px; }
.container { width: 92%; max-width: 1200px; margin: 40px auto; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 14px rgba(0,0,0,0.07); }
h2 { color: #1d4ed8; }
.search-form { display: flex; gap: 10px; margin: 20px 0; }
input { flex: 1; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px; }
button { padding: 10px 15px; border: none; border-radius: 5px; background: #1d4ed8; color: white; cursor: pointer; }
.table-wrapper { overflow-x: auto; }
table { width: 100%; border-collapse: collapse; min-width: 850px; }
th, td { padding: 13px; border-bottom: 1px solid #e2e8f0; text-align: left; }
th { background: #eaf1ff; color: #102a56; }
.action { display: inline-block; padding: 8px 11px; margin: 2px; border-radius: 5px; color: white; text-decoration: none; border: none; cursor: pointer; font-size: 13px; }
.edit { background: #1d4ed8; }
.delete { background: #dc2626; }
.message { color: #15803d; font-weight: bold; }
@media(max-width: 600px) { .search-form { flex-direction: column; } }
</style>
</head>
<body>

<header>
    <h2 style="color:white;">Zenith University</h2>
    <p>Student Information Management Portal</p>
    <nav>
        <a href="../index.php">Home</a>
        <a href="<?= htmlspecialchars($dashboard) ?>">Dashboard</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<div class="container">
    <h2>Student Records</h2>

    <?php if (isset($_GET["updated"])): ?>
        <p class="message">Student details updated successfully.</p>
    <?php endif; ?>

    <?php if (isset($_GET["deleted"])): ?>
        <p class="message">Student record deleted successfully.</p>
    <?php endif; ?>

    <form method="GET" class="search-form">
        <input type="text" name="search"
               placeholder="Search by name, registration number or email"
               value="<?= htmlspecialchars($search) ?>">
        <button type="submit">Search</button>
    </form>

    <div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Registration Number</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Programme</th>
                <?php if ($role === "admin"): ?>
                    <th>Actions</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= (int)$row["student_id"] ?></td>
                    <td><?= htmlspecialchars($row["full_name"]) ?></td>
                    <td><?= htmlspecialchars($row["registration_number"]) ?></td>
                    <td><?= htmlspecialchars($row["email"]) ?></td>
                    <td><?= htmlspecialchars($row["phone"] ?? "") ?></td>
                    <td><?= htmlspecialchars($row["programme_name"]) ?></td>

                    <?php if ($role === "admin"): ?>
                    <td>
                        <a class="action edit"
                           href="edit_student.php?id=<?= (int)$row["student_id"] ?>">
                           Edit
                        </a>

                        <form method="POST" action="delete_student.php"
                              style="display:inline;"
                              onsubmit="return confirm('Are you sure you want to permanently delete this student and their enquiries?');">
                            <input type="hidden" name="student_id"
                                   value="<?= (int)$row["student_id"] ?>">
                            <button type="submit" class="action delete">
                                Delete
                            </button>
                        </form>
                    </td>
                    <?php endif; ?>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="<?= $role === "admin" ? 7 : 6 ?>">
                    No student records found.
                </td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>

</body>
</html>

<?php
$stmt->close();
?>
