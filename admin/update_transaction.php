<?php
session_start();
require '../connection/conn.php'; // Adjust path to your DB connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id'] ?? 0);
    $status = trim($_POST['status'] ?? '');

    // Validate input
    $allowed_status = ['Pending', 'Paid', 'Cancelled'];
    if ($id <= 0 || !in_array($status, $allowed_status)) {
        // Invalid input, redirect back or show error
        header("Location: transactions.php?error=invalidinput");
        exit;
    }

    // Update the transaction status
    $stmt = $conn->prepare("UPDATE transactions SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);

    if ($stmt->execute()) {
        // Success, redirect back to transactions page
        header("Location: ./dashboard.php?success=updated");
        exit;
    } else {
        // Failed to update
        header("Location: ./dashboard.php?error=updatefailed");
        exit;
    }
} else {
    // Invalid request method
    header("Location: ./dashboard.php?error=invalidrequest");
    exit;
}
?>
