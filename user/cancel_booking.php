<?php
session_start();
require '../connection/conn.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please log in first.'); window.location='../login.php';</script>";
    exit;
}

$userId = (int)$_SESSION['user_id'];
$transactionId = isset($_POST['transaction_id']) ? (int)$_POST['transaction_id'] : 0;

// ✅ Validate transaction ID
if ($transactionId <= 0) {
    echo "<script>alert('Invalid booking ID.'); window.history.back();</script>";
    exit;
}

// ✅ Get transaction details (for QR deletion + cottage update)
$stmt = $conn->prepare("SELECT booking_id, qr_code FROM transactions WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $transactionId, $userId);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $cottageId = $row['booking_id'];
    $qrPath = $row['qr_code'];

    // ✅ Delete the QR code file if it exists
    if (!empty($qrPath) && file_exists($qrPath)) {
        unlink($qrPath); // delete QR code image file
    }

    // ✅ Delete the transaction record
    $stmtDel = $conn->prepare("DELETE FROM transactions WHERE id = ? AND user_id = ?");
    $stmtDel->bind_param("ii", $transactionId, $userId);

    if ($stmtDel->execute() && $stmtDel->affected_rows === 1) {
        // ✅ Set cottage back to Available
        $stmtUpdate = $conn->prepare("UPDATE cottages SET status = 'Available' WHERE id = ?");
        $stmtUpdate->bind_param("i", $cottageId);
        $stmtUpdate->execute();
        $stmtUpdate->close();

        echo "<script>
            alert('Booking cancelled successfully. Cottage is now available.');
            window.location='./dashboard.php#reservation';
        </script>";
    } else {
        echo "<script>alert('Error deleting booking or unauthorized action.'); window.history.back();</script>";
    }

    $stmtDel->close();
} else {
    echo "<script>alert('Booking not found or unauthorized.'); window.history.back();</script>";
}

$stmt->close();
$conn->close();
?>
