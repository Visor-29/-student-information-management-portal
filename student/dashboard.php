
<?php
session_start();

require_once "../db_connect.php";

// Ensure only logged-in students can access this page
if (
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] !== 'student'
) {
    header("Location: ../student_login.php");
    exit;
}

// Retrieve student information
$stmt = $conn->prepare(
    "SELECT s.full_name, s.registration_number,
            s.email, s.phone, p.programme_name,
            p.study_level
     FROM students s
     JOIN programmes p
     ON s.programme_id = p.programme_id
     WHERE s.user_id = ?"
);

$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();

$result = $stmt->get_result();
$student = $result->fetch_assoc();

$stmt->close();

if (!$student) {
    die("Student record could not be found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Dashboard | Zenith University</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .dashboard {
            width: 86%;
            max-width: 1100px;
            margin: 45px auto;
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

        .student-details {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 14px rgba(16, 42, 86, 0.08);
        }

        .student-details h2 {
            color: #1d4ed8;
            margin-bottom: 20px;
        }

        .detail {
            padding: 12px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .detail strong {
            display: inline-block;
            width: 190px;
            color: #102a56;
        }

        .dashboard-actions {
            margin-top: 25px;
        }

        .logout {
            display: inline-block;
            background: #dc2626;
            color: white;
            padding: 12px 25px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }

        .logout:hover {
            background: #991b1b;
        }

        @media (max-width: 600px) {
            .detail strong {
                display: block;
                width: auto;
                margin-bottom: 5px;
            }
        }
    </style>
</head>

<body>

<header>
    <nav class="navbar">
        <div class="logo">ZENITH UNIVERSITY</div>

        <ul class="nav-links">
            <li><a href="../index.php">Home</a></li>
            <li><a href="../student_login.php">Student Login</a></li>
            <li><a href="../logout.php">Logout</a></li>
        </ul>
    </nav>
</header>

<main class="dashboard">

    <section class="welcome">
        <h1>
            Welcome, <?php echo htmlspecialchars($student['full_name']); ?>!
        </h1>

        <p>
            Welcome to your Student Information Management Portal.
            You can view your academic and personal information here.
        </p>
    </section>

    <section class="student-details">

        <h2>Your Student Information</h2>

        <div class="detail">
            <strong>Full Name:</strong>
            <?php echo htmlspecialchars($student['full_name']); ?>
        </div>

        <div class="detail">
            <strong>Registration Number:</strong>
            <?php echo htmlspecialchars($student['registration_number']); ?>
        </div>

        <div class="detail">
            <strong>Email Address:</strong>
            <?php echo htmlspecialchars($student['email']); ?>
        </div>

        <div class="detail">
            <strong>Phone Number:</strong>
            <?php echo htmlspecialchars($student['phone'] ?? 'Not provided'); ?>
        </div>

        <div class="detail">
            <strong>Programme:</strong>
            <?php echo htmlspecialchars($student['programme_name']); ?>
        </div>

        <div class="detail">
            <strong>Study Level:</strong>
            <?php echo htmlspecialchars($student['study_level']); ?>
        </div>

        <div class="dashboard-actions">
            <a href="../logout.php" class="logout">Logout</a>
        </div>

    </section>

</main>

<footer>
    <p>&copy; <?php echo date("Y"); ?> Zenith University</p>
    <p>Department of Computer Science</p>
</footer>

</body>
</html>
