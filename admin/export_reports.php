<?php
require '../connection/conn.php';

// Get the date range from GET (default to current month)
$start = $_GET['start'] ?? date('Y-m-01');
$end   = $_GET['end'] ?? date('Y-m-d');

// Set CSV headers
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="transactions_report_'.$start.'_to_'.$end.'.csv"');

// Open output stream
$output = fopen('php://output', 'w');

// Column headers
fputcsv($output, ['Metric', 'Value']);

// === TOTAL REVENUE ===
$totalRevenue = $conn->query("
    SELECT SUM(amount) AS total 
    FROM transactions
    WHERE status='Paid' AND DATE(transaction_date) BETWEEN '$start' AND '$end'
")->fetch_assoc()['total'] ?? 0;

// === TOTAL TRANSACTIONS ===
$totalTransactions = $conn->query("
    SELECT COUNT(*) AS total 
    FROM transactions
    WHERE DATE(transaction_date) BETWEEN '$start' AND '$end'
")->fetch_assoc()['total'] ?? 0;

// === UNIQUE CUSTOMERS ===
$totalCustomers = $conn->query("
    SELECT COUNT(DISTINCT customer_email) AS total 
    FROM transactions
    WHERE DATE(transaction_date) BETWEEN '$start' AND '$end'
")->fetch_assoc()['total'] ?? 0;

// Write metrics to CSV
fputcsv($output, ['Total Revenue', $totalRevenue]);
fputcsv($output, ['Total Transactions', $totalTransactions]);
fputcsv($output, ['Unique Customers', $totalCustomers]);

// Empty line
fputcsv($output, []);

// === TOP 5 BOOKED COTTAGES ===
fputcsv($output, ['Top 5 Booked Cottages']);
fputcsv($output, ['Cottage Name', 'Total Bookings']);

$topResults = $conn->query("
    SELECT cottage_name, COUNT(*) AS total_bookings
    FROM transactions
    WHERE status='Paid' AND DATE(transaction_date) BETWEEN '$start' AND '$end'
    GROUP BY cottage_name
    ORDER BY total_bookings DESC
    LIMIT 5
");

if ($topResults && $topResults->num_rows > 0) {
    while ($row = $topResults->fetch_assoc()) {
        fputcsv($output, [$row['cottage_name'], $row['total_bookings']]);
    }
} else {
    fputcsv($output, ['No data available', '']);
}

// Close output
fclose($output);
exit;
