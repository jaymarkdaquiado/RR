<?php
session_start();
require '../connection/conn.php';

// Check login
if (!isset($_POST['user_id']) || intval($_POST['user_id']) <= 0) {
    echo "<script>alert('Please log in before sending a report.'); window.location='./login.php';</script>";
    exit;
}

$user_id = intval($_POST['user_id']);
$name = trim($_POST['name'] ?? '');
$message = trim($_POST['message'] ?? '');

if (empty($name) || empty($message)) {
    echo "<script>alert('All fields are required.'); window.history.back();</script>";
    exit;
}

// Insert into reports table
$stmt = $conn->prepare("INSERT INTO reports (user_id, name, message, created_at) VALUES (?, ?, ?, NOW())");
$stmt->bind_param("iss", $user_id, $name, $message);

if ($stmt->execute()) {
    echo "<script>alert('Report sent successfully! Thank you.'); window.location='./dashboard.php';</script>";
    exit;
} else {
    echo "<script>alert('Error sending report. Please try again later.'); window.history.back();</script>";
    exit;
}
?>
