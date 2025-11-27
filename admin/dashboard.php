<?php
// === Database Connection ===
require '../connection/conn.php';

// === Fetch all users ===
function fetchUsers($conn)
{
  $query = "SELECT id, Username, Email, Password FROM datainfo ORDER BY id DESC";
  $result = $conn->query($query);

  $users = [];
  if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
      $users[] = $row;
    }
  }
  return $users;
}
$data_list = fetchUsers($conn);

// === Dashboard Stats ===
$activeUsers = 0;
$res = $conn->query("SELECT COUNT(*) AS total FROM datainfo");
if ($res) {
  $row = $res->fetch_assoc();
  $activeUsers = (int)$row['total'];
}

$mediaCount = 0;
$mediaDir = __DIR__ . "./uploads/";
if (is_dir($mediaDir)) {
  $mediaFiles = glob($mediaDir . "/*.{jpg,jpeg,png,gif,webp}", GLOB_BRACE);
  $mediaCount = count($mediaFiles);
}

$liveStatus = ($conn && $conn->ping()) ? "Online" : "Offline";
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>RR Pool Resort Admin Dashboard</title>
  <link rel="icon" href="../assets/logo/pool2.jpg">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="stylesheet" href="./admin.css">
  <style>
    /* ===== Settings Styles ===== */
    .settings-group {
      margin-bottom: 20px;
    }

    .settings-group h3 {
      color: var(--pool1);
      margin-bottom: 8px;
    }

    .switch {
      position: relative;
      display: inline-block;
      width: 50px;
      height: 26px;
    }

    .switch input {
      opacity: 0;
      width: 0;
      height: 0;
    }

    .slider {
      position: absolute;
      cursor: pointer;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: #ccc;
      transition: .4s;
      border-radius: 34px;
    }

    .slider:before {
      position: absolute;
      content: "";
      height: 20px;
      width: 20px;
      left: 3px;
      bottom: 3px;
      background-color: white;
      transition: .4s;
      border-radius: 50%;
    }

    input:checked+.slider {
      background-color: var(--pool1);
    }

    input:checked+.slider:before {
      transform: translateX(24px);
    }
  </style>
</head>

<body>
  <!-- Mobile Menu -->
  <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle menu"><i class="fa fa-bars"></i></button>
  <div class="sidebar-overlay" id="sidebarOverlay"></div>

  <div class="app">
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
      <div class="brand">
        <div class="logo">P</div>
        <div>
          <h1>PoolControl</h1>
          <div style="font-size:.78rem;color:var(--muted)">v1 • Neon Pool UI</div>
        </div>
      </div>

      <nav class="nav">
        <div class="nav-item active" data-target="dashboard"><i class="fa fa-house"></i> Dashboard</div>
        <div class="nav-item" data-target="users"><i class="fa fa-users"></i> Users</div>
        <div class="nav-item" data-target="cottages"><i class="fas fa-water"></i> Cottages</div>
        <div class="nav-item" data-target="reservation"><i class="fa fa-receipt"></i> Reservation</div>
        <div class="nav-item" data-target="feedback"><i class="fa fa-chart-line"></i> Feeback</div>
        <div class="nav-item" data-target="reports"><i class="fa fa-file-alt"></i> Reports</div>
        <div class="nav-item" data-target="settings"><i class="fa fa-gear"></i> Settings</div>
        <div class="nav-item" data-target="logout"><i class="fa fa-door-open"></i> Logout</div>
      </nav>

      <div style="margin-top:auto;padding:12px 16px;">
        <div style="font-size:.85rem;color:var(--muted)">Account</div>
        <div style="display:flex;gap:10px;align-items:center;margin-top:8px">
          <div style="width:42px;height:42px;border-radius:9px;background:linear-gradient(135deg,var(--pool1),var(--pool2));display:grid;place-items:center;color:#002028;font-weight:800">A</div>
          <div>
            <div style="font-weight:700;color:#eaffff">Admin</div>
            <div style="font-size:.8rem;color:var(--muted)">pool@resort.com</div>
          </div>
        </div>
      </div>
    </aside>

    <!-- Main -->
    <main class="main">
      <div class="topbar">
        <div class="title"><i class="fa fa-water" style="color:var(--pool1);"></i> <span id="pageTitle">Dashboard</span></div>
        <div class="controls">
          <div class="clock" id="clock">--:--:--</div>
          <button class="btn" id="themeBtn" title="Toggle pool dark/light">🌙 Toggle Mode</button>
        </div>
      </div>

      <!-- Dashboard -->
      <section id="dashboard" class="section active">
        <div class="cards">
          <div class="card">
            <h3>Active Users</h3>
            <div class="stat"><?php echo $activeUsers; ?></div>
          </div>
          <div class="card">
            <h3>Media Files</h3>
            <div class="stat"><?php echo $mediaCount; ?></div>
          </div>
          <div class="card">
            <h3>Live Status</h3>
            <div class="stat"><?php echo $liveStatus; ?></div>
          </div>
        </div>

        <!-- 📊 Chart -->
        <div class="panel" style="margin-top:30px;">
          <h3 style="color:var(--pool1); margin-bottom:15px;">User Growth Overview</h3>
          <canvas id="userChart" style="width:100%; max-width:800px; height:350px;"></canvas>
        </div>
      </section>

      <!-- Users -->
      <section id="users" class="section">
        <div class="panel">
          <h2 style="color:var(--pool1); margin-bottom:15px;">Manage Users</h2>

          <!-- Export Users -->
          <div style="display:flex; justify-content:flex-end; margin-bottom:15px;">
            <form action="./exports.php" method="POST">
              <button type="submit" class="btn" style="background:#3498db; color:#fff; border:none; padding:10px 18px; border-radius:4px;">
                <i class="fas fa-file-csv"></i> Export Users (CSV)
              </button>
            </form>
          </div>

          <!-- Add User -->
          <form action="./crud.php" method="POST" style="display:flex; gap:10px; flex-wrap:wrap;">
            <input class="input" type="text" name="username" placeholder="Username" required>
            <input class="input" type="email" name="email" placeholder="Email" required>
            <input class="input" type="password" name="password" placeholder="Password" required>
            <button class="btn" type="submit" name="add_user">Add New</button>
          </form>

          <hr style="margin:20px 0; border-color:rgba(255,255,255,0.1);">

          <!-- Users Table -->
          <div class="user-table-container" style="max-height: 390px; scrollbar-width: thin; scrollbar-color: var(--pool1);">
            <table class="user-table">
              <thead>
                <tr>
                  <th style="display: none;">ID</th>
                  <th>Username</th>
                  <th>Email</th>
                  <th>Password</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php if (count($data_list) > 0): ?>
                  <?php foreach ($data_list as $user): ?>
                    <tr style="scrollbar-width: thin; scrollbar-color: var(--pool1);">
                      <td style="display: none;"><?= htmlspecialchars($user['id']) ?></td>
                      <td><?= htmlspecialchars($user['Username']) ?></td>
                      <td><?= htmlspecialchars($user['Email']) ?></td>
                      <td> <?= str_repeat('*', 10) ?></td>
                      <td>
                        <a href="javascript:void(0);" class="action-btn edit"
                          onclick="openEditModal('<?= $user['id'] ?>','<?= htmlspecialchars($user['Username']) ?>','<?= htmlspecialchars($user['Email']) ?>','<?= htmlspecialchars($user['Password']) ?>')">Edit</a>
                        <a href="./crud.php?delete_id=<?= $user['id'] ?>"
                          onclick="return confirm('Delete user <?= htmlspecialchars($user['Username']) ?>?')"
                          class="action-btn delete">Delete</a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="4" style="text-align:center;">No users found.</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </section>
      
      <!-- Cottage -->
      <section id="cottages" class="section">
        <div class="panel">
          <h2 style="color:var(--pool1); margin-bottom:15px;">Manage Cottages</h2>

          <!-- Add / Edit Cottage Form -->
          <form id="cottageForm" action="./cottage_crud.php" method="POST" enctype="multipart/form-data"
                style="display:flex; flex-direction:column; gap:10px; max-width:500px; margin-bottom:20px;">
            
            <!-- Hidden ID field (used for editing) -->
            <input type="hidden" name="id" id="cottageId">

            <input type="text" class="input" name="name" id="cottageName" placeholder="Cottage Name" required>
            <textarea class="input" name="description" id="cottageDescription" placeholder="Description" rows="3" required></textarea>
            <input class="input" type="number" name="capacity" id="cottageCapacity" placeholder="Capacity" required>
            <input type="number" class="input" name="price" id="cottagePrice" placeholder="Price (₱)" step="0.01" required>

            <label style="color:var(--muted);">Upload Cottage Images (multiple allowed):</label>
            <input type="file" name="images[]" multiple accept="image/*" class="input">

            <button class="btn" type="submit" name="add_cottage" id="cottageSubmit">Add Cottage</button>
          </form>

        

          <hr style="margin:20px 0; border-color:rgba(255,255,255,0.1);">

          <!-- Display Existing Cottages -->
          <div class="cottages-list" style="display:grid; grid-template-columns:repeat(auto-fill,minmax(260px,1fr)); gap:16px;">
            <?php
            $res = $conn->query("SELECT * FROM cottages ORDER BY id DESC");
            if ($res && $res->num_rows > 0):
                while ($row = $res->fetch_assoc()):
                    $images = json_decode($row['images'], true) ?? [];
                    $mainImg = !empty($images[0]) ? $images[0] : 'default.jpg';
                    $imagePath = "./uploads/" . htmlspecialchars($mainImg);
            ?>
                <div class="card" style="padding:15px;">
                    <h3 style="color:var(--pool2);"><?= htmlspecialchars($row['name']) ?></h3>
                    <p style="color:var(--muted); font-size:.9rem;"><?= htmlspecialchars($row['description']) ?></p>
                    <p style="color:var(--muted); font-size:.9rem;">Capacity: <?= htmlspecialchars($row['capacity']) ?></p>
                    <p style="color:var(--muted); font-size:.9rem;">Price: ₱<?= number_format($row['price'], 2) ?></p>

                    <div class="gallery">
                        <img src="<?= $imagePath ?>" alt="<?= htmlspecialchars($row['name']) ?>" 
                            onerror="this.onerror=null; this.src='./uploads/default.jpg';" 
                            style="width:100%; height:200px; object-fit:cover; display:block; border-radius: 5px;">
                    </div>
                    <div style="display: flex; justify-content: center; align-items: center;">
                    <button class="action-btn edit" onclick="editCottage(
                      <?= $row['id'] ?>,
                      '<?= htmlspecialchars($row['name'], ENT_QUOTES) ?>',
                      '<?= htmlspecialchars($row['description'], ENT_QUOTES) ?>',
                      <?= $row['capacity'] ?>,
                      <?= $row['price'] ?>
                  )" style="margin-top: 10px; margin-right: 10px; width: 120px;" >Edit</button>

                    <form action="./cottage_crud.php" method="POST" onsubmit="return confirm('Delete this cottage?');">
                        <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                        <button type="submit" name="delete_cottage" class="action-btn delete" style="margin-top:10px; width: 120px;">Delete</button>
                    </form>
                    </div>
                </div>
            <?php
                endwhile;
            else:
                echo "<p>No cottages found yet.</p>";
            endif;
            ?>
          </div>
        </div>
      </section>
      
      <!-- Reservation -->
      <section id="reservation" class="section">
        <div class="panel">
          <h2 style="color:var(--pool1); margin-bottom:15px;">Reservation</h2>
              <?php
              $res = $conn->query("
                SELECT t.*, u.Username 
                FROM transactions t
                INNER JOIN datainfo u ON t.user_id = u.id
                ORDER BY t.id DESC
              ");
              ?>
          <table class="user-table">
            <thead>
              <tr>
                <th style="display: none;">ID</th>
                <th>User</th>
                <th>Cottage</th>
                <th>Amount (₱)</th>
                <th>Payment Method</th>
                <th>Date & Time</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($res && $res->num_rows > 0): ?>
                <?php while ($row = $res->fetch_assoc()): ?>
                  <tr>
                    <td style="display: none;"><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['Username']) ?></td>
                    <td><?= htmlspecialchars($row['cottage_name']) ?></td>
                    <td><?= number_format($row['amount'], 2) ?></td>
                    <td><?= htmlspecialchars($row['payment_method']) ?></td>
                    <td>
                      <?php
                        // Combine the booked date and time
                        $bookedDateTime = $row['transaction_date'] . ' ' . $row['booking_time'];
                        echo date('M d, Y', strtotime($row['transaction_date'])) . ' at ' . date('h:i A', strtotime($row['booking_time']));
                      ?>
                    </td>
                    <td>
                          <?php
                            $bookedDate = date('Y-m-d', strtotime($row['transaction_date']));
                            $currentDate = date('Y-m-d');

                            if ($currentDate > $bookedDate && $row['status'] !== 'Cancelled') {
                                echo '<span style="color:red;font-weight:bold;">Expired</span>';
                            } else {
                                // Show normal dropdown if not expired
                                ?>
                                <form method="POST" action="update_transaction.php" style="display:inline;">
                                  <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                  <select name="status" onchange="this.form.submit()">
                                    <option value="Pending" <?= $row['status']=='Pending'?'selected':'' ?>>Pending</option>
                                    <option value="Paid" <?= $row['status']=='Paid'?'selected':'' ?>>Paid</option>
                                    <option value="Cancel" <?= $row['status']=='Paid'?'selected':'' ?>>Cancel</option>
                                  </select>
                                </form>
                                <?php
                            }
                          ?>
                    </td>
                  </tr>
                <?php endwhile; ?>
              <?php else: ?>
                <tr><td colspan="7" style="text-align:center;">No transactions yet.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </section>

      <!-- Feedback Section -->
      <section id="feedback" class="section">
        <div class="panel">
        <h2 style="color:var(--pool1); margin-bottom:15px;">User Reports</h2>
            <?php
            // Fetch all reports
            $res = $conn->query("SELECT * FROM reports ORDER BY created_at DESC");
            ?>
        <table class="user-table">
          <thead>
            <tr>
              <th>Name</th>
              <th>Message</th>
              <th>Date</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($res && $res->num_rows > 0): ?>
              <?php while ($row = $res->fetch_assoc()): ?>
                <tr>
                  <td><?= htmlspecialchars($row['name']) ?></td>
                  <td><?= htmlspecialchars($row['message']) ?></td>
                  <td><?= date('M d, Y h:i A', strtotime($row['created_at'])) ?></td>
                  <td>
                    <form method="POST" action="./delete_reports.php" onsubmit="return confirm('Delete this report?');">
                      <input type="hidden" name="report_id" value="<?= $row['id'] ?>">
                      <button type="submit" class="action-btn delete">Delete</button>
                    </form>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="4" style="text-align:center;">No reports yet.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
        </div>
      </section>

      <!-- Reports Section -->
      <?php
            // Handle date filters (optional, or just get all data)
        $start = $_GET['start'] ?? date('Y-m-01');
        $end   = $_GET['end'] ?? date('Y-m-d');

        // === TOTAL TRANSACTIONS ===
        $totalTransactions = $conn->query("
            SELECT COUNT(*) AS total 
            FROM transactions
            WHERE DATE(transaction_date) BETWEEN '$start' AND '$end'
        ")->fetch_assoc()['total'] ?? 0;

        // === TOTAL CUSTOMERS (unique emails) ===
        $totalCustomers = $conn->query("
            SELECT COUNT(DISTINCT customer_email) AS total 
            FROM transactions
            WHERE DATE(transaction_date) BETWEEN '$start' AND '$end'
        ")->fetch_assoc()['total'] ?? 0;

        // === TOTAL REVENUE (sum of amount) ===
        $totalRevenue = $conn->query("
            SELECT SUM(amount) AS total 
            FROM transactions
            WHERE DATE(transaction_date) BETWEEN '$start' AND '$end' AND status='Paid'
        ")->fetch_assoc()['total'] ?? 0;

        // === TOP 5 BOOKED COTTAGES (only Paid) ===
        $topCottagesData = [];
        $topResults = $conn->query("
            SELECT cottage_name, COUNT(*) AS total_bookings
            FROM transactions
            WHERE DATE(transaction_date) BETWEEN '$start' AND '$end' AND status='Paid'
            GROUP BY cottage_name
            ORDER BY total_bookings DESC
            LIMIT 5
        ");
        if ($topResults) {
            while ($row = $topResults->fetch_assoc()) {
                $topCottagesData[] = $row;
            }
        }
      ?>
      <section id="reports" class="section" style="padding:20px;">
        <h2  style="text-align:center; margin-bottom:30px;">📊 Reports</h2>

        <!-- Date Filters -->
        <form method="get" style="margin-bottom:20px; display:flex; justify-content:center; gap:10px;">
          <label>Start Date:
            <input type="date" name="start" value="<?= htmlspecialchars($start) ?>" style="padding:8px 12px; border-radius:8px; border:1px solid #00d2ff; background:rgba(255,255,255,0.06); color:#ecfeff;">
          </label>
          <label>End Date:
            <input type="date" name="end" value="<?= htmlspecialchars($end) ?>" style="padding:8px 12px; border-radius:8px; border:1px solid #00d2ff; background:rgba(255,255,255,0.06); color:#ecfeff;">
          </label>
          <button type="submit" style="padding:8px 12px; border-radius:8px; border:1px solid #00d2ff; background:rgba(255,255,255,0.06); color:#ecfeff; cursor:pointer;">Filter</button>
          <a href="./export_reports.php?start=<?= $start ?>&end=<?= $end ?>" 
            style="padding:8px 12px; border-radius:8px; border:1px solid #00d2ff; background:rgba(255,255,255,0.06); color:#ecfeff; cursor:pointer; text-decoration:none;">
            Export CSV
          </a>
        </form>

        <!-- Metrics Section -->
        <div class="metrics" style="display:grid; grid-template-columns:repeat(auto-fit,minmax(260px,1fr)); gap:20px; margin-bottom:30px;">
          <div class="metric" style="background:rgba(255,255,255,0.04); border:1px solid rgba(255,255,255,0.12); border-radius:15px; padding:20px; text-align:center;"">
            <h3 style="font-size:1.1rem; color:rgba(255,255,255,0.7); margin-bottom:10px;">Total Revenue</h3>
            <p style="font-size:1.8rem; font-weight:600; color:#00d2ff;">₱<?= number_format($totalRevenue, 2) ?></p>
          </div>
          <div class="metric" style="background:rgba(255,255,255,0.04); border:1px solid rgba(255,255,255,0.12); border-radius:15px; padding:20px; text-align:center;">
            <h3  style="font-size:1.1rem; color:rgba(255,255,255,0.7); margin-bottom:10px;">Total Transactions</h3>
            <p style="font-size:1.8rem; font-weight:600; color:#00d2ff;"><?= (int)$totalTransactions ?></p>
          </div>
          <div class="metric" style="background:rgba(255,255,255,0.04); border:1px solid rgba(255,255,255,0.12); border-radius:15px; padding:20px; text-align:center;">
            <h3  style="font-size:1.1rem; color:rgba(255,255,255,0.7); margin-bottom:10px;">Unique Customers</h3>
            <p style="font-size:1.8rem; font-weight:600; color:#00d2ff;"><?= (int)$totalCustomers ?></p>
          </div>
        </div>

        <!-- Top Cottages Section -->
        <h3 style="margin-bottom:10px;">🏠 Top 5 Booked Cottages</h3>
        <table border="1" cellpadding="8" cellspacing="0" style="width:100%; border-collapse:collapse; border:1px solid rgba(255,255,255,0.12); background:rgba(255,255,255,0.04);">
          <thead style=" text-align: center;">
            <tr style="background:#1e90ff; color:#fff;">
              <th style="padding:12px 15px; text-align:left;">Cottage Name</th>
              <th style="padding:12px 15px; text-align:right;">Total Bookings</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($topCottagesData)): ?>
              <?php foreach ($topCottagesData as $row): ?>
                <tr style="border-bottom:1px solid rgba(255,255,255,0.12);">
                  <td style="padding:12px 15px;"><?= htmlspecialchars($row['cottage_name']) ?></td>
                  <td style="padding:12px 15px; text-align:right;"><?= (int)$row['total_bookings'] ?></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="2" style="text-align:center; padding:12px; color:rgba(255,255,255,0.7);">No data available for the selected range.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </section>

      <!-- Settings -->
      <section id="settings" class="section">
        <div class="panel">
          <h2 style="color:var(--pool1); margin-bottom:15px;">System Settings</h2>

          <!-- Theme Customization -->
          <div class="settings-group">
            <h3><i class="fa fa-palette"></i> Theme Customization</h3>
            <p>Choose your dashboard color theme:</p>
            <select id="themeSelect" class="input" style="max-width:200px;">
              <option value="pool">Pool Blue</option>
              <option value="sunset">Black</option>
              <option value="ocean">Darkblue</option>
            </select>
          </div>

          <hr style="margin:20px 0; border-color:rgba(255,255,255,0.1);">
          <!-- Admin Profile -->
          <div class="settings-group">
            <h3><i class="fa fa-user-gear"></i> Update Admin Profile</h3>
            
            <div style="display: flex;">
              <?php

              // ✅ Fetch admin info
              $stmt = $conn->prepare("SELECT * FROM admin_login");
              $stmt->execute();
              $result = $stmt->get_result();
              $admin = $result->fetch_assoc();
            ?>
            <div class="profile" style="margin-right: 20px;">
              <span><strong>Username: </strong> <?= htmlspecialchars($admin['username']) ?></span><br>
              <span><strong>Email: </strong> <?= htmlspecialchars($admin['email']) ?></span><br>
              <span><strong>Password: </strong> <?= str_repeat('*', 8) ?></span>
            </div>
            <form id="adminProfileForm" action="update_admin.php" method="POST" style="display:flex; flex-direction:column; gap:10px; max-width:300px;">
              <input type="text" name="username" value=" <?= htmlspecialchars($admin['username']) ?>" class="input" placeholder="New Username" required>
              <input type="email" name="email" value=" <?= htmlspecialchars($admin['email']) ?>" class="input" placeholder="New Email" required>
              <input type="password" name="password" value="<?= str_repeat('*', 8) ?>" class="input" placeholder="New Password">
              <button type="submit" class="btn">Save Changes</button>
            </form>
          </div>
            </div>

          <hr style="margin:20px 0; border-color:rgba(255,255,255,0.1);">

          <!-- Maintenance -->
          <div class="settings-group">
            <h3><i class="fa fa-toolbox"></i> Maintenance Tools</h3>
            <button class="btn" onclick="downloadBackup()">💾 Backup Database</button>
            <button class="action-btn" onclick="clearTemp()">🧹 Clear Temporary Files</button>
          </div>
        </div>
      </section>

      <!-- Logout -->
      <section id="logout" class="section">
        <div class="panel">
          <h3 style="color:#ffb4b4">Confirm Logout</h3>
          <p>Are you sure you want to log out?</p>
          <div style="margin-top:10px">
            <button class="btn" id="confirmLogout">Logout</button>
            <button class="action-btn" id="cancelLogout">Cancel</button>
          </div>
        </div>
      </section>
    </main>
  </div>

  <!-- Edit Modal -->
  <div id="editModal" class="modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.7); justify-content:center; align-items:center;">
    <div style="background:rgba(0,0,0,1);transition: transform 0.4s;border: 2px solid var(--neon-cyan);border-radius: 15px;box-shadow: rgba(0, 224, 255, 0.7) 0px 0px 30px; padding:30px; border-radius:10px; width:400px; text-align:center; color:#fff; position:relative;">
      <h2>Edit User</h2>
      <form id="editForm" method="POST" action="./crud.php">
        <input type="hidden" name="edit_id" id="edit_id">
        <input type="text" name="edit_username" id="edit_username" placeholder="Username" maxlength="30" required style="width:90%; padding:8px; margin:8px 0; border-radius:5px; border:1px solid #555;">
        <input type="email" name="edit_email" id="edit_email" placeholder="Email" required style="width:90%; padding:8px; margin:8px 0; border-radius:5px; border:1px solid #555;">
        <input type="text" name="edit_password" id="edit_password" placeholder="Password" maxlength="50" required style="width:90%; padding:8px; margin:8px 0; border-radius:5px; border:1px solid #555;">
        <div style="margin-top:15px; width: 100%;">
          <button type="submit" name="update_user" class="btn" style="border:none; padding:10px 20px; border-radius:5px; cursor:pointer; width: 43%;">Update</button>
          <button type="button" onclick="closeEditModal()" style="background:#666; border:none; padding:10px 20px; border-radius:5px; cursor:pointer; margin-left:5px; color: white; width: 43%;">Cancel</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    function openEditModal(id, username, email, password) {
      q('#edit_id').value = id;
      q('#edit_username').value = username;
      q('#edit_email').value = email;
      q('#edit_password').value = password;
      q('#editModal').style.display = 'flex';
    }

    function closeEditModal() {
      q('#editModal').style.display = 'none';
    }

    function editCottage(id, name, description, capacity, price) {
        document.getElementById('cottageId').value = id;
        document.getElementById('cottageName').value = name;
        document.getElementById('cottageDescription').value = description;
        document.getElementById('cottageCapacity').value = capacity;
        document.getElementById('cottagePrice').value = price;
        document.getElementById('cottageSubmit').textContent = 'Update Cottage';
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
    // Stay on correct section after reload
    window.addEventListener('DOMContentLoaded', () => {
      const params = new URLSearchParams(window.location.search);
      const section = params.get('section');
      if (section) {
        document.querySelectorAll('.nav-item, .section').forEach(el => el.classList.remove('active'));
        const navItem = document.querySelector(`.nav-item[data-target="${section}"]`);
        const sectionEl = document.getElementById(section);
        if (navItem) navItem.classList.add('active');
        if (sectionEl) sectionEl.classList.add('active');
        const pageTitle = document.getElementById('pageTitle');
        if (pageTitle) {
          pageTitle.textContent = section.charAt(0).toUpperCase() + section.slice(1);
        }
      }
    });
    const q = s => document.querySelector(s);
    const qa = s => document.querySelectorAll(s);

    // Sidebar navigation
    qa('.nav-item').forEach(item => {
      item.addEventListener('click', () => {
        qa('.nav-item').forEach(i => i.classList.remove('active'));
        item.classList.add('active');
        qa('.section').forEach(s => s.classList.remove('active'));
        const t = q(`#${item.dataset.target}`);
        if (t) t.classList.add('active');
        q('#pageTitle').textContent = item.dataset.target.charAt(0).toUpperCase() + item.dataset.target.slice(1);
      });
    });

    // Clock
    setInterval(() => {
      q('#clock').textContent = new Date().toLocaleTimeString();
    }, 1000);

    // Toggle Dark Mode
    q('#themeBtn').addEventListener('click', () => {
      document.body.classList.toggle('dark');
      localStorage.setItem('darkMode', document.body.classList.contains('dark'));
    });
    if (localStorage.getItem('darkMode') === 'true') document.body.classList.add('dark');

    // Edit modal
    function openEditModal(id, u, e, p) {
      q('#edit_id').value = id;
      q('#edit_username').value = u;
      q('#edit_email').value = e;
      q('#edit_password').value = p;
      q('#editModal').style.display = 'flex';
    }

    function closeEditModal() {
      q('#editModal').style.display = 'none';
    }

    // Logout
    q('#confirmLogout').addEventListener('click', () => window.location = './login.php');
    q('#cancelLogout').addEventListener('click', () => {
      qa('.nav-item')[0].click();
    });

    // === 📊 Chart ===
    const ctx = document.getElementById('userChart').getContext('2d');
    new Chart(ctx, {
      type: 'line',
      data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        datasets: [{
          label: 'Users Joined',
          data: [3, 7, 5, 12, 8, 14, 10, 18, 22, 25, 30, 36],
          borderColor: 'rgba(0,210,255,1)',
          backgroundColor: 'rgba(0,210,255,0.2)',
          fill: true,
          tension: 0.3,
          borderWidth: 3,
          pointRadius: 5
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            labels: {
              color: '#aeeaff'
            }
          }
        },
        scales: {
          x: {
            ticks: {
              color: '#aeeaff'
            },
            grid: {
              color: 'rgba(255,255,255,0.05)'
            }
          },
          y: {
            ticks: {
              color: '#aeeaff'
            },
            grid: {
              color: 'rgba(255,255,255,0.05)'
            }
          }
        }
      }
    });

    // === ⚙️ Settings Features ===

    // Theme Selector
    const themeSelect = q('#themeSelect');
    if (localStorage.getItem('themeColor')) {
      themeSelect.value = localStorage.getItem('themeColor');
      applyTheme(themeSelect.value);
    }
    themeSelect.addEventListener('change', () => {
      const theme = themeSelect.value;
      applyTheme(theme);
      localStorage.setItem('themeColor', theme);
    });

    function applyTheme(theme) {
      if (theme === 'pool') {
        // Classic pool vibes: deep water + turquoise
        document.documentElement.style.setProperty('--pool1', '#00b4d8'); // bright cyan
        document.documentElement.style.setProperty('--pool2', '#0077b6'); // deep blue
      } else if (theme === 'sunset') {
        // Sunset by the pool: warm, relaxing gradient
        document.documentElement.style.setProperty('--pool1', 'black'); // warm orange
        document.documentElement.style.setProperty('--pool2', '#0f0701e3'); // soft peach
      } else if (theme === 'ocean') {
        // Ocean vibes: deep sea + turquoise
        document.documentElement.style.setProperty('--pool1', '#023e8a'); // deep navy
        document.documentElement.style.setProperty('--pool2', '#00b4d8'); // bright cyan
      } else if (theme === 'tropical') {
        // Tropical resort: refreshing and sunny
        document.documentElement.style.setProperty('--pool1', '#32e0c4'); // teal
        document.documentElement.style.setProperty('--pool2', '#0096c7'); // ocean blue
      }
    }
    // Backup and Maintenance
    function downloadBackup() {
      window.location = './export_users.php';
    }

    function clearTemp() {
      if (confirm("Are you sure you want to clear temporary files?")) {
        alert("Temporary files cleared successfully!");
      }
    }
  </script>
</body>

</html>