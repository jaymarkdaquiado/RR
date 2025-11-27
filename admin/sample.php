<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <?php
require '../connection/conn.php';

// === AUTO-UPDATE EXPIRED BOOKINGS ===
// If booking_date is before today → mark as 'Expired'
$update = $conn->query("
    UPDATE bookings 
    SET status = 'Expired' 
    WHERE booking_date < CURDATE()
      AND status NOT IN ('Cancelled', 'Expired')
");
if (!$update) {
    echo "<p style='color:red;'>Error updating expired bookings: " . $conn->error . "</p>";
}

// === HANDLE DATE FILTERS ===
// Default: current month start → today
$start = isset($_GET['start']) && !empty($_GET['start']) ? $_GET['start'] : date('Y-m-01');
$end   = isset($_GET['end']) && !empty($_GET['end']) ? $_GET['end'] : date('Y-m-d');

// === FETCH DASHBOARD METRICS ===
$totalSales = $totalBookings = $totalCustomers = 0;

$stmt = $conn->prepare("
    SELECT 
        COALESCE(SUM(price), 0) AS totalSales,
        COUNT(id) AS totalBookings,
        COUNT(DISTINCT customer_email) AS totalCustomers
    FROM bookings
    WHERE booking_date BETWEEN ? AND ?
      AND status NOT IN ('Cancelled', 'Expired')
");
if ($stmt) {
    $stmt->bind_param("ss", $start, $end);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result) {
        $stats = $result->fetch_assoc();
        $totalSales = $stats['totalSales'] ?? 0;
        $totalBookings = $stats['totalBookings'] ?? 0;
        $totalCustomers = $stats['totalCustomers'] ?? 0;
    }
    $stmt->close();
} else {
    echo "<p style='color:red;'>Error preparing metrics query: " . $conn->error . "</p>";
}

// === TOP 5 MOST BOOKED COTTAGES ===
$topCottagesData = [];
$top = $conn->prepare("
    SELECT cottage_name, COUNT(*) AS total_bookings
    FROM bookings
    WHERE booking_date BETWEEN ? AND ?
      AND status NOT IN ('Cancelled', 'Expired')
    GROUP BY cottage_name
    ORDER BY total_bookings DESC
    LIMIT 5
");
if ($top) {
    $top->bind_param("ss", $start, $end);
    $top->execute();
    $result = $top->get_result();
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $topCottagesData[] = $row;
        }
    }
    $top->close();
} else {
    echo "<p style='color:red;'>Error preparing top cottages query: " . $conn->error . "</p>";
}
?>

<!-- === DASHBOARD UI === -->
<section id="dashboard" class="section" style="padding:20px;">
  <h2>📊 Booking Dashboard</h2>

  <!-- Date Filters -->
  <form method="get" style="margin-bottom:20px; display:flex; gap:10px; align-items:center;">
    <label>Start Date:
      <input type="date" name="start" value="<?= htmlspecialchars($start) ?>">
    </label>
    <label>End Date:
      <input type="date" name="end" value="<?= htmlspecialchars($end) ?>">
    </label>
    <button type="submit" style="padding:5px 10px;">Filter</button>
  </form>

  <!-- Metrics Section -->
  <div class="metrics" style="display:flex; gap:20px; flex-wrap:wrap;">
    <div class="metric" style="flex:1; background:#f8f9fa; padding:15px; border-radius:8px; text-align:center;">
      <h3>Total Sales</h3>
      <p>₱<?= number_format($totalSales, 2) ?></p>
    </div>
    <div class="metric" style="flex:1; background:#f8f9fa; padding:15px; border-radius:8px; text-align:center;">
      <h3>Total Bookings</h3>
      <p><?= (int)$totalBookings ?></p>
    </div>
    <div class="metric" style="flex:1; background:#f8f9fa; padding:15px; border-radius:8px; text-align:center;">
      <h3>Unique Customers</h3>
      <p><?= (int)$totalCustomers ?></p>
    </div>
  </div>

  <!-- Top Cottages Section -->
  <h3 style="margin-top:25px;">🏠 Top 5 Cottages</h3>
  <table border="1" cellpadding="8" cellspacing="0" style="width:100%; border-collapse:collapse; margin-top:10px;">
    <thead style="background:#e9ecef;">
      <tr>
        <th>Cottage Name</th>
        <th>Total Bookings</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!empty($topCottagesData)): ?>
        <?php foreach ($topCottagesData as $row): ?>
          <tr>
            <td><?= htmlspecialchars($row['cottage_name']) ?></td>
            <td style="text-align:right;"><?= (int)$row['total_bookings'] ?></td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr>
          <td colspan="2" style="text-align:center; color:#777;">No data available for the selected range.</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
</section>

</body>
</html>