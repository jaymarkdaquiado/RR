<?php
session_start();
require '../connection/conn.php';

// Respond in JSON format
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        echo json_encode(["success" => false, "message" => "Please fill in both fields."]);
        exit;
    }

    // Check if admin
    $stmt = $conn->prepare("SELECT id, username, password FROM admin_login WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $adminResult = $stmt->get_result();

    if ($adminResult && $adminResult->num_rows === 1) {
        $admin = $adminResult->fetch_assoc();

        if ($password === $admin['password']) { // plain text
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];

            echo json_encode([
                "success" => true,
                "role" => "admin",
                "message" => "Admin login successful."
            ]);
            header("Location: ../admin/dashboard.php");
            exit;
        } else {
            echo json_encode(["success" => false, "message" => "Incorrect admin password."]);
            exit;
        }
    }

    // Check normal user
    $stmt = $conn->prepare("SELECT id, username, password FROM datainfo WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $userResult = $stmt->get_result();

    if ($userResult && $userResult->num_rows === 1) {
        $user = $userResult->fetch_assoc();

        if ($password === $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            echo json_encode([
                "success" => true,
                "role" => "user",
                "message" => "User login successful."
            ]);
            exit;
        } else {
            echo json_encode(["success" => false, "message" => "Incorrect user password."]);
            exit;
        }
    }

    echo json_encode(["success" => false, "message" => "Account not found."]);
    exit;
} else {
    echo json_encode(["success" => false, "message" => "Invalid request method."]);
    exit;
}
?>
