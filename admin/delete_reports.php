<?php
// delete_report.php
session_start();
require '../connection/conn.php'; // adjust path if needed

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['report_id'])) {
    $report_id = (int) $_POST['report_id']; // cast to int for safety

    // Prepare and execute deletion
    $stmt = $conn->prepare("DELETE FROM reports WHERE id = ?");
    $stmt->bind_param("i", $report_id);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Report deleted successfully.";
    } else {
        $_SESSION['error'] = "Failed to delete report.";
    }

    $stmt->close();
    $conn->close();

    // Redirect back to the reports page
    header("Location: ./dashboard.php"); // replace with your reports page
    exit;
} else {
    // Invalid request
    header("Location: reports.php");
    exit;
}
