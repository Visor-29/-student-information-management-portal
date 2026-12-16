
<?php
session_start();
require_once "../db_connect.php";

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "student") {
    header("Location: ../student_login.php");
    exit;
}

$stmt = $conn->prepare("SELECT student_id FROM students WHERE user_id = ?");
$stmt->bind_param("i", $_SESSION["user_id"]);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$student) {
    die("Student profile not found.");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $subject = trim($_POST["subject"] ?? "");
    $content = trim($_POST["message"] ?? "");

    if ($subject === "" || $content === "") {
        $message = "Please complete all fields.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO enquiries (student_id, subject, message) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("iss", $student["student_id"], $subject, $content);

        if ($stmt->execute()) {
            $message = "Your enquiry has been submitted successfully.";
        } else {
            $message = "Unable to submit your enquiry.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Submit Enquiry | Zenith University</title>
<style>
body{font-family:Arial;background:#f4f7fc;margin:0;color:#26364b}
header{background:linear-gradient(90deg,#102a56,#1d4ed8);color:white;padding:20px 7%}
.container{max-width:650px;margin:40px auto;background:white;padding:30px;border-radius:10px}
h2{color:#1d4ed8}
label{display:block;margin-top:18px;font-weight:bold}
input,textarea{width:100%;padding:12px;margin-top:7px;border:1px solid #cbd5e1;border-radius:6px;box-sizing:border-box}
textarea{height:150px;resize:vertical}
button,.back{display:inline-block;margin-top:20px;padding:12px 20px;border:0;border-radius:6px;background:#1d4ed8;color:white;text-decoration:none;cursor:pointer}
.message{color:#15803d;font-weight:bold}
</style>
</head>
<body>
<header>
<h2 style="color:white">Zenith University</h2>
<p>Student Enquiry Portal</p>
</header>

<div class="container">
<h2>Submit an Enquiry</h2>

<?php if ($message): ?>
<p class="message"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form method="POST">
<label>Subject</label>
<input type="text" name="subject" maxlength="150" required>

<label>Message</label>
<textarea name="message" required></textarea>

<button type="submit">Submit Enquiry</button>
<a href="dashboard.php" class="back">Dashboard</a>
</form>
</div>
</body>
</html>
