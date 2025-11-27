<?php
require '../connection/conn.php';

if (isset($_POST['qr_code'])) {
    $scannedId = intval($_POST['qr_code']); // QR contains transaction ID

    $stmt = $conn->prepare("SELECT * FROM transactions WHERE id = ?");
    $stmt->bind_param("i", $scannedId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $transaction = $result->fetch_assoc();
        echo "<h2>Booking Details</h2>";
        echo "Name: " . htmlspecialchars($transaction['customer_name']) . "<br>";
        echo "Email: " . htmlspecialchars($transaction['customer_email']) . "<br>";
        echo "Cottage: " . htmlspecialchars($transaction['cottage_name']) . "<br>";
        echo "Date: " . htmlspecialchars($transaction['transaction_date']) . "<br>";
        echo "Time: " . htmlspecialchars($transaction['booking_time']) . "<br>";
        echo "Payment: " . htmlspecialchars($transaction['payment_method']) . "<br>";
        echo "Amount: ₱" . number_format($transaction['amount'], 2) . "<br>";
    } else {
        echo "No booking found for this QR code.";
    }
}
?>
