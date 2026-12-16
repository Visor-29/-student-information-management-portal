
<?php
session_start();
require_once "../db_connect.php";

// Only administrators may delete students
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../staff_login.php");
    exit;
}

// Accept POST requests only
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: view_students.php");
    exit;
}

$student_id = filter_input(INPUT_POST, "student_id", FILTER_VALIDATE_INT);

if (!$student_id || $student_id <= 0) {
    header("Location: view_students.php?error=invalid");
    exit;
}

try {
    $conn->begin_transaction();

    // Get the student's user account ID
    $stmt = $conn->prepare(
        "SELECT user_id FROM students WHERE student_id = ?"
    );
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $student = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$student) {
        throw new Exception("Student record not found.");
    }

    $user_id = (int)$student["user_id"];

    // Delete related enquiries
    $stmt = $conn->prepare(
        "DELETE FROM enquiries WHERE student_id = ?"
    );
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $stmt->close();

    // Delete student record
    $stmt = $conn->prepare(
        "DELETE FROM students WHERE student_id = ?"
    );
    $stmt->bind_param("i", $student_id);
    $stmt->execute();

    if ($stmt->affected_rows !== 1) {
        throw new Exception("Student record could not be deleted.");
    }

    $stmt->close();

    // Delete associated student login account
    $stmt = $conn->prepare(
        "DELETE FROM users WHERE user_id = ? AND role = 'student'"
    );
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->close();

    $conn->commit();

    header("Location: view_students.php?deleted=1");
    exit;

} catch (Throwable $e) {
    $conn->rollback();
    error_log("Student deletion failed: " . $e->getMessage());

    header("Location: view_students.php?error=delete_failed");
    exit;
}
