<?php
session_start();
include 'db.php';

function generateUsername($length = 8) {
    $characters = 'abcdefghijklmnopqrstuvwxyz0123456789';
    $username = '';
    for ($i = 0; $i < $length; $i++) {
        $username .= $characters[rand(0, strlen($characters) - 1)];
    }
    return $username;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    if ($password !== $confirm_password) {
        echo "Passwords do not match.";
        exit;
    }

    // Check if email already exists
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo "Email already registered.";
        exit;
    }

    // Generate unique random username
    do {
        $username = generateUsername();
        $check_username = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $check_username->bind_param("s", $username);
        $check_username->execute();
        $check_username->store_result();
    } while ($check_username->num_rows > 0);

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert new user
    $stmt = $conn->prepare("INSERT INTO users (email, password, username) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $email, $hashed_password, $username);

    if ($stmt->execute()) {
        $newUserId = $stmt->insert_id;
        $_SESSION["user_id"] = $newUserId;

        // Optional: Also store email and username in session
        $_SESSION["email"] = $email;
        $_SESSION["username"] = $username;

        header("Location: ../Crypto/User/dashboard.php");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $check->close();
    $check_username->close();
    $conn->close();
}
?>
