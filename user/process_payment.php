<?php
session_start();
require '../connection/conn.php';
require '../phpqrcode/qrlib.php'; // QR generator

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please log in first!'); window.location='../dashboard.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId       = intval($_SESSION['user_id']);
    $cottage_id   = intval($_POST['cottage_id']);
    $cottage_name = trim($_POST['cottage_name']);
    $name         = trim($_POST['name']);
    $email        = trim($_POST['email']);
    $date         = $_POST['date'];
    $time         = $_POST['time'];
    $price        = floatval($_POST['price']);
    $payment_method = trim($_POST['payment_method']);
    $status       = 'Paid'; // or "Pending" if manual approval

    // === Basic validation
    if (empty($cottage_id) || empty($cottage_name) || empty($name) || empty($email) ||
        empty($date) || empty($time) || empty($payment_method)) {
        header("Location: ./dashboard.php?error=emptyfields");
        exit;
    }

    // === Check for double booking on the same date
    $stmtCheck = $conn->prepare("SELECT id FROM transactions WHERE booking_id = ? AND transaction_date = ?");
    $stmtCheck->bind_param("is", $cottage_id, $date);
    $stmtCheck->execute();
    $stmtCheck->store_result();
    if ($stmtCheck->num_rows > 0) {
        echo"<script>alert('Invalid double booking.');</script>";
        header("Location: ./dashboard.php?error=cottagebooked");
        exit;
    }
    $stmtCheck->close();

    // === Insert transaction
    $stmt = $conn->prepare("
        INSERT INTO transactions
        (user_id, booking_id, cottage_name, customer_name, customer_email, transaction_date, booking_time, payment_method, amount, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("iissssssds", $userId, $cottage_id, $cottage_name, $name, $email, $date, $time, $payment_method, $price, $status);

    if ($stmt->execute()) {
        $transactionId = $stmt->insert_id;

        // === Update cottage status
        $update = $conn->prepare("UPDATE cottages SET status = 'Booked' WHERE id = ?");
        $update->bind_param("i", $cottage_id);
        $update->execute();

        // === Generate QR code with full transaction info
        $qrData = "Booking ID: $transactionId\n"
                . "Name: $name\n"
                . "Email: $email\n"
                . "Cottage: $cottage_name\n"
                . "Date: $date\n"
                . "Time: $time\n"
                . "Payment Method: $payment_method\n"
                . "Amount: ₱" . number_format($price, 2);

        $qrDir  = '../qrcodes/';
        if (!file_exists($qrDir)) mkdir($qrDir, 0777, true);

        $qrFile = $qrDir . 'QR_' . $name . '.png';
        QRcode::png($qrData, $qrFile, 'L', 5, 2);

        // Save QR path in DB
        $updateQR = $conn->prepare("UPDATE transactions SET qr_code = ? WHERE id = ?");
        $updateQR->bind_param("si", $qrFile, $transactionId);
        $updateQR->execute();


        // === Redirect with success and QR path
        header("Location: ./dashboard.php?success=booked&qr=" . urlencode($qrFile));
        exit;

    } else {
        header("Location: ./dashboard.php?error=insertfailed");
        exit;
    }

} else {
    header("Location: ./dashboard.php?error=invalidrequest");
    exit;
}
?>
