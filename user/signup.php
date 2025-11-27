<?php
session_start(); // Start session for auto-login
require '../connection/conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm = trim($_POST['confirm_password'] ?? '');

    // === Empty fields check ===
    if (empty($username) || empty($email) || empty($password) || empty($confirm)) {
        header("Location: ./dashboard.php?error=EmptyFields");
        exit;
    }

    // === Passwords match check ===
    if ($password !== $confirm) {
        header("Location: ./dashboard.php?error=PasswordsDoNotMatch");
        exit;
    }

    // === Check if username or email already exists ===
    $stmt = $conn->prepare("SELECT id FROM datainfo WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        header("Location: ./dashboard.php?error=UserExists");
        exit;
    }
    $stmt->close();

    // === Insert new user ===
    $stmt = $conn->prepare("INSERT INTO datainfo (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $password);

    if ($stmt->execute()) {
        // ✅ Auto-login the new user
        $newUserId = $stmt->insert_id; // Get the newly created user ID

        $_SESSION['user_id'] = $newUserId;
        $_SESSION['username'] = $username;

        // Redirect to dashboard or home
        header("Location: ./dashboard.php?signup=success&autologin=true");
        exit;
    } else {
        header("Location: ./dashboard.php?error=InsertFailed");
        exit;
    }
}
?>
