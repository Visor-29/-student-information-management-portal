
<?php
require_once "db_connect.php";

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $password = $_POST["password"];
    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $registration_number = trim($_POST["registration_number"]);
    $programme_id = (int) $_POST["programme_id"];

    // Basic validation
    if (
        empty($username) || empty($password) ||
        empty($full_name) || empty($email) ||
        empty($registration_number) || $programme_id <= 0
    ) {
        $message = "Please fill in all required fields.";
        $message_type = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
        $message_type = "error";

    } elseif (strlen($password) < 8) {
        $message = "Password must contain at least 8 characters.";
        $message_type = "error";

    } else {

        // Check for existing username
        $check = $conn->prepare(
            "SELECT user_id FROM users WHERE username = ?"
        );
        $check->bind_param("s", $username);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "Username already exists.";
            $message_type = "error";

        } else {

            // Check for existing registration number or email
            $check_student = $conn->prepare(
                "SELECT student_id FROM students
                 WHERE registration_number = ? OR email = ?"
            );
            $check_student->bind_param(
                "ss",
                $registration_number,
                $email
            );
            $check_student->execute();
            $check_student->store_result();

            if ($check_student->num_rows > 0) {
                $message = "Registration number or email already exists.";
                $message_type = "error";

            } else {

                // Hash password
                $hashed_password = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // Create database transaction
                $conn->begin_transaction();

                try {

                    // Insert login account
                    $role = "student";

                    $stmt = $conn->prepare(
                        "INSERT INTO users (username, password, role)
                         VALUES (?, ?, ?)"
                    );

                    $stmt->bind_param(
                        "sss",
                        $username,
                        $hashed_password,
                        $role
                    );

                    $stmt->execute();

                    $user_id = $conn->insert_id;

                    // Insert student information
                    $stmt2 = $conn->prepare(
                        "INSERT INTO students
                         (user_id, programme_id, registration_number,
                          full_name, email, phone)
                         VALUES (?, ?, ?, ?, ?, ?)"
                    );

                    $stmt2->bind_param(
                        "iissss",
                        $user_id,
                        $programme_id,
                        $registration_number,
                        $full_name,
                        $email,
                        $phone
                    );

                    $stmt2->execute();

                    $conn->commit();

                    $message = "Registration successful! You can now log in.";
                    $message_type = "success";

                } catch (Exception $e) {

                    $conn->rollback();

                    $message = "Registration failed. Please try again.";
                    $message_type = "error";
                }
            }

            $check_student->close();
        }

        $check->close();
    }
}

// Retrieve academic programmes
$programmes = $conn->query(
    "SELECT programme_id, programme_name FROM programmes"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Registration | Zenith University</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        .form-container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(16,42,86,0.1);
        }

        .form-container h2 {
            text-align: center;
            color: #1d4ed8;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccd5e0;
            border-radius: 6px;
            font-size: 15px;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #3b82f6;
        }

        .submit-btn {
            width: 100%;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }

        .message {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 6px;
            text-align: center;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>

<body>

<?php include "includes/header.php"; ?>

<div class="form-container">

    <h2>Student Registration</h2>

    <?php if (!empty($message)): ?>
        <div class="message <?php echo $message_type; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">

        <div class="form-group">
            <label>Full Name *</label>
            <input type="text" name="full_name" required>
        </div>

        <div class="form-group">
            <label>Registration Number *</label>
            <input type="text" name="registration_number" required>
        </div>

        <div class="form-group">
            <label>Email Address *</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group">
            <label>Phone Number</label>
            <input type="tel" name="phone">
        </div>

        <div class="form-group">
            <label>Academic Programme *</label>
            <select name="programme_id" required>
                <option value="">Select your programme</option>

                <?php while ($programme = $programmes->fetch_assoc()): ?>
                    <option value="<?php echo $programme['programme_id']; ?>">
                        <?php echo htmlspecialchars($programme['programme_name']); ?>
                    </option>
                <?php endwhile; ?>

            </select>
        </div>

        <div class="form-group">
            <label>Username *</label>
            <input type="text" name="username" required>
        </div>

        <div class="form-group">
            <label>Password *</label>
            <input type="password" name="password" minlength="8" required>
        </div>

        <button type="submit" class="button submit-btn">
            Create Account
        </button>

    </form>

    <p style="text-align:center; margin-top:20px;">
        Already registered?
        <a href="student_login.php">Login here</a>
    </p>

</div>

<footer>
    <p>&copy; <?php echo date("Y"); ?> Zenith University</p>
    <p>Department of Computer Science</p>
</footer>

</body>
</html>
