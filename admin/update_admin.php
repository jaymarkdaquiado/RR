<?php
require '../connection/conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // ✅ Validation
    if (empty($username) || empty($email)) {
        echo "<script>alert('Username and email cannot be empty!'); window.history.back();</script>";
        exit;
    }

    if ($password !== '') {
        $stmt = $conn->prepare("UPDATE admin_login SET username=?, email=?, password=?");
        $stmt->bind_param("sss", $username, $email, $password);
    } else {
        // ✅ Keep old password
        $stmt = $conn->prepare("UPDATE admin_login SET username=?, email=? WHERE id=?");
        $stmt->bind_param("ssi", $username, $email);
    }

    if ($stmt->execute()) {
        echo "<script>alert('Profile updated successfully!'); window.location='./login.php';</script>";
    } else {
        echo "<script>alert('Error updating profile!'); window.history.back();</script>";
    }
}
?>
