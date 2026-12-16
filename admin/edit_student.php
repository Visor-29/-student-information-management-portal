
<?php
session_start();
require_once "../db_connect.php";

// Only administrators can edit student records
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../staff_login.php");
    exit;
}

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    die("Invalid student ID.");
}

$id = (int) $_GET["id"];
$message = "";

// Retrieve student details
$stmt = $conn->prepare("
    SELECT * FROM students WHERE student_id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$stmt->close();

if (!$student) {
    die("Student record not found.");
}

// Update student details
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name = trim($_POST["full_name"]);
    $registration_number = trim($_POST["registration_number"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $programme_id = (int) $_POST["programme_id"];

    if (
        empty($full_name) ||
        empty($registration_number) ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        $programme_id <= 0
    ) {
        $message = "Please enter valid details.";
    } else {
        // Check for duplicate registration number or email
        $check = $conn->prepare("
            SELECT student_id FROM students
            WHERE (registration_number = ? OR email = ?)
            AND student_id != ?
        ");
        $check->bind_param(
            "ssi",
            $registration_number,
            $email,
            $id
        );
        $check->execute();
        $duplicate = $check->get_result()->num_rows;
        $check->close();

        if ($duplicate > 0) {
            $message = "Registration number or email already exists.";
        } else {
            $update = $conn->prepare("
                UPDATE students
                SET full_name = ?,
                    registration_number = ?,
                    email = ?,
                    phone = ?,
                    programme_id = ?
                WHERE student_id = ?
            ");

            $update->bind_param(
                "ssssii",
                $full_name,
                $registration_number,
                $email,
                $phone,
                $programme_id,
                $id
            );

            if ($update->execute()) {
                header("Location: view_students.php?updated=1");
                exit;
            } else {
                $message = "Unable to update student details.";
            }

            $update->close();
        }
    }
}

// Retrieve available programmes
$programmes = $conn->query("
    SELECT * FROM programmes ORDER BY programme_name
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student | Zenith University</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7fc;
            color: #26364b;
        }

        header {
            background: linear-gradient(90deg, #102a56, #1d4ed8);
            color: white;
            padding: 20px 7%;
        }

        .container {
            max-width: 650px;
            margin: 45px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        h2 {
            color: #1d4ed8;
            margin-top: 0;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 15px;
        }

        button, .back {
            display: inline-block;
            margin-top: 22px;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            background: linear-gradient(90deg, #1d4ed8, #3b82f6);
            color: white;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
        }

        .back {
            background: #64748b;
        }

        .message {
            color: #dc2626;
            margin-top: 15px;
        }
    </style>
</head>

<body>

<header>
    <h2 style="color:white;">Zenith University</h2>
    <p>Student Information Management Portal</p>
</header>

<div class="container">

    <h2>Edit Student Details</h2>

    <?php if ($message): ?>
        <p class="message">
            <?= htmlspecialchars($message) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Full Name</label>
        <input type="text" name="full_name"
            value="<?= htmlspecialchars($_POST["full_name"] ?? $student["full_name"]) ?>"
            required>

        <label>Registration Number</label>
        <input type="text" name="registration_number"
            value="<?= htmlspecialchars($_POST["registration_number"] ?? $student["registration_number"]) ?>"
            required>

        <label>Email Address</label>
        <input type="email" name="email"
            value="<?= htmlspecialchars($_POST["email"] ?? $student["email"]) ?>"
            required>

        <label>Phone Number</label>
        <input type="text" name="phone"
            value="<?= htmlspecialchars($_POST["phone"] ?? $student["phone"]) ?>">

        <label>Academic Programme</label>
        <select name="programme_id" required>
            <?php while ($programme = $programmes->fetch_assoc()): ?>
                <option value="<?= $programme["programme_id"] ?>"
                    <?= (($_POST["programme_id"] ?? $student["programme_id"]) == $programme["programme_id"]) ? "selected" : "" ?>>
                    <?= htmlspecialchars($programme["programme_name"]) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button type="submit">Save Changes</button>

        <a href="view_students.php" class="back">Cancel</a>

    </form>

</div>

</body>
</html>
