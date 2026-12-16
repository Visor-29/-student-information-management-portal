
<?php
session_start();

require_once "db_connect.php";

$error = "";

// Redirect students who are already logged in
if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'student') {
    header("Location: student/dashboard.php");
    exit;
}

// Process login form
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Find user account
    $stmt = $conn->prepare(
        "SELECT user_id, username, password, role
         FROM users
         WHERE username = ?"
    );

    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $user = $result->fetch_assoc();

        // Verify password and account role
        if (
            password_verify($password, $user['password']) &&
            $user['role'] === 'student'
        ) {

            // Create a fresh session ID
            session_regenerate_id(true);

            // Store login information
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            header("Location: student/dashboard.php");
            exit;

        } else {
            $error = "Invalid username or password.";
        }

    } else {
        $error = "Invalid username or password.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Login | Zenith University</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        .login-container {
            max-width: 450px;
            margin: 65px auto;
            padding: 35px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(16, 42, 86, 0.12);
        }

        .login-container h2 {
            text-align: center;
            color: #1d4ed8;
            margin-bottom: 25px;
        }

        .login-container label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        .login-container input {
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }

        .login-container button {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 6px;
            background: linear-gradient(90deg, #1d4ed8, #3b82f6);
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .login-container button:hover {
            background: #102a56;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 18px;
            text-align: center;
        }

        .register-link {
            text-align: center;
            margin-top: 20px;
        }

        .register-link a {
            color: #1d4ed8;
            font-weight: bold;
        }
    </style>
</head>

<body>

<?php include "includes/header.php"; ?>

<div class="login-container">

    <h2>Student Login</h2>

    <?php if (!empty($error)): ?>
        <div class="error">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">

        <label>Username</label>
        <input
            type="text"
            name="username"
            required
            autocomplete="username"
        >

        <label>Password</label>
        <input
            type="password"
            name="password"
            required
            autocomplete="current-password"
        >

        <button type="submit">Login</button>

    </form>

    <div class="register-link">
        Don't have an account?
        <a href="register.php">Register here</a>
    </div>

</div>

<footer>
    <p>&copy; <?php echo date("Y"); ?> Zenith University</p>
    <p>Department of Computer Science</p>
</footer>

</body>
</html>
