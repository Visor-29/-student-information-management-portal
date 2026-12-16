
<?php
require_once "db_connect.php";

// Staff account details
$staff = [
    [
        "username" => "admin",
        "password" => "CHANGE_ME_ADMIN",
        "role" => "admin"
    ],
    [
        "username" => "lecturer",
        "password" => "CHANGE_ME_LECTURER",
        "role" => "lecturer"
    ]
];

foreach ($staff as $account) {

    $username = $account['username'];
    $password = password_hash($account['password'], PASSWORD_DEFAULT);
    $role = $account['role'];

    $check = $conn->prepare(
        "SELECT user_id FROM users WHERE username = ?"
    );

    $check->bind_param("s", $username);
    $check->execute();

    $result = $check->get_result();

    if ($result->num_rows === 0) {

        $stmt = $conn->prepare(
            "INSERT INTO users (username, password, role)
             VALUES (?, ?, ?)"
        );

        $stmt->bind_param("sss", $username, $password, $role);
        $stmt->execute();

        echo ucfirst($role) . " account created successfully!<br>";

        $stmt->close();

    } else {
        echo ucfirst($role) . " account already exists.<br>";
    }

    $check->close();
}

?>
