
<?php
session_start();

require_once "../db_connect.php";

// Allow administrators only
if (
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] !== 'admin'
) {
    header("Location: ../staff_login.php");
    exit;
}

// Count registered students
$student_count = $conn->query(
    "SELECT COUNT(*) AS total FROM students"
)->fetch_assoc()['total'];

// Count academic programmes
$programme_count = $conn->query(
    "SELECT COUNT(*) AS total FROM programmes"
)->fetch_assoc()['total'];

// Count pending enquiries
$enquiry_count = $conn->query(
    "SELECT COUNT(*) AS total FROM enquiries
     WHERE status = 'Pending'"
)->fetch_assoc()['total'];

// Retrieve recently registered students
$recent_students = $conn->query(
    "SELECT s.full_name, s.registration_number,
            s.email, p.programme_name
     FROM students s
     JOIN programmes p
     ON s.programme_id = p.programme_id
     ORDER BY s.student_id DESC
     LIMIT 5"
);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Administrator Dashboard | Zenith University</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .dashboard {
            width: 90%;
            max-width: 1200px;
            margin: 40px auto;
        }

        .welcome {
            background: linear-gradient(120deg, #102a56, #1d4ed8, #3b82f6);
            color: white;
            padding: 35px;
            border-radius: 12px;
            margin-bottom: 30px;
        }

        .welcome h1 {
            margin-bottom: 10px;
        }

        .statistics {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 35px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            border-left: 5px solid #3b82f6;
            box-shadow: 0 4px 14px rgba(16, 42, 86, 0.08);
        }

        .stat-card h3 {
            color: #64748b;
            font-size: 15px;
        }

        .stat-card p {
            color: #1d4ed8;
            font-size: 30px;
            font-weight: bold;
            margin-top: 10px;
        }

        .records {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 14px rgba(16, 42, 86, 0.08);
            overflow-x: auto;
        }

        .records h2 {
            color: #1d4ed8;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th, td {
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background: #eff6ff;
            color: #102a56;
        }

        .logout {
            background: #dc2626;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }

        .logout:hover {
            background: #991b1b;
        }
    </style>
</head>

<body>

<header>
    <nav class="navbar">
        <div class="logo">ZENITH UNIVERSITY</div>

        <ul class="nav-links">
            <li><a href="../index.php">Home</a></li>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="view_students.php">Student Records</a></li>
            <li><a href="../logout.php">Logout</a></li>
        </ul>
    </nav>
</header>

<main class="dashboard">

    <section class="welcome">
        <h1>Administrator Dashboard</h1>

        <p>
            Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>.
            Manage student information and academic records.
        </p>
    </section>

    <section class="statistics">

        <div class="stat-card">
            <h3>Registered Students</h3>
            <p><?php echo $student_count; ?></p>
        </div>

        <div class="stat-card">
            <h3>Academic Programmes</h3>
            <p><?php echo $programme_count; ?></p>
        </div>

        <div class="stat-card">
            <h3>Pending Enquiries</h3>
            <p><?php echo $enquiry_count; ?></p>
        </div>

    </section>

    <section class="records">

        <h2>Recently Registered Students</h2>

        <table>
            <thead>
                <tr>
                    <th>Full Name</th>
                    <th>Registration Number</th>
                    <th>Email</th>
                    <th>Programme</th>
                </tr>
            </thead>

            <tbody>

                <?php if ($recent_students->num_rows > 0): ?>

                    <?php while ($student = $recent_students->fetch_assoc()): ?>

                        <tr>
                            <td><?php echo htmlspecialchars($student['full_name']); ?></td>

                            <td><?php echo htmlspecialchars($student['registration_number']); ?></td>

                            <td><?php echo htmlspecialchars($student['email']); ?></td>

                            <td><?php echo htmlspecialchars($student['programme_name']); ?></td>
                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4">No student records available.</td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>

    </section>

    <br>

    <a href="../logout.php" class="logout">Logout</a>

</main>

<footer>
    <p>&copy; <?php echo date("Y"); ?> Zenith University</p>
    <p>Department of Computer Science</p>
</footer>

</body>
</html>
