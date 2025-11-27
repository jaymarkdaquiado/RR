<?php
require '../connection/conn.php'; // include your database connection

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=users_export.csv');

$output = fopen('php://output', 'w');
fputcsv($output, ['ID', 'Username', 'Email']);

$query = "SELECT id, Username, Email FROM datainfo ORDER BY id DESC";
$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Handle encoding issues
        $row = array_map('utf8_decode', $row);
        fputcsv($output, $row);
    }
} else {
    fputcsv($output, ['No data found']);
}

fclose($output);
exit;
?>
