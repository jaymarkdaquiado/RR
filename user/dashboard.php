<?php
session_start();
require '../connection/conn.php';

$loggedIn = isset($_SESSION['user_id']);
$userId = $loggedIn ? (int)$_SESSION['user_id'] : 0;



?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>RR resort</title>
    <link rel="stylesheet" href="./user.css">
    <link rel="icon" href="../assets/logo/pool2.jpg">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Roboto+Mono:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<style>
    #reservation {
    margin: 50px auto;
    padding: 20px;
    max-width: 1000px;
    background: rgba(0, 0, 0, 0.8);
    border: 2px solid #00e0ff;
    border-radius: 12px;
    box-shadow: 0 0 20px rgba(0, 224, 255, 0.7);
    color: #fff;
}

#reservation h2 {
    text-align: center;
    font-family: 'Orbitron', sans-serif;
    margin-bottom: 20px;
    color: #00e0ff;
    text-shadow: 0 0 10px #00e0ff;
}

#reservation table {
    width: 100%;
    border-collapse: collapse;
    background: rgba(0, 0, 0, 0.6);
    border: 1px solid #00e0ff;
    font-family: 'Roboto Mono', monospace;
    color: #fff;
}

#reservation th, #reservation td {
    padding: 12px;
    border: 1px solid #00e0ff;
    text-align: center;
}

#reservation th {
    background: linear-gradient(90deg, #00e0ff, #ff00ff);
    color: #000;
}

#reservation tr:hover {
    background: rgba(0, 224, 255, 0.2);
}

#reservation button {
    background: linear-gradient(45deg, #ff00ff, #00e0ff);
    color: #fff;
    padding: 6px 12px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
    transition: all 0.3s ease;
    text-shadow: 0 0 5px #fff;
}

#reservation button:hover {
    box-shadow: 0 0 10px #ff00ff, 0 0 20px #00e0ff;
    transform: scale(1.05);
}
.payform label, input{display: block; width: 100%; }
.payform button{
    background-color: var(--neon-cyan);
}

.payform input,select,p{
    font-size:20px;
    border-radius: 5px;
    padding:3px;
}
.pool-grid p{margin-bottom: 10px;}
.no-data{text-align: center; color: red;}
</style>

<body>
    <div class="slideshow"></div>
    <div class="overlay"></div>

    <nav>
        <div class="Logo">
            <span class="brand">RR</span> Resort
        </div>

        <div class="menu-toggle" id="menuToggle">
            <i class="fas fa-bars"></i>
        </div>

        <ul class="nav-links" id="navLinks">
            <li><a href="#"><i class="fas fa-home"></i> HOME</a></li>
            <li><a href="#about"><i class="fas fa-users"></i> ABOUT US</a></li>
            <li><a href="#pools"><i class="fas fa-water"></i> COTTAGES</a></li>
            <li><a href="#contact"><i class="fas fa-envelope"></i> CONTACT</a></li>
            <?php if ($loggedIn): ?>
                <!-- Only show these when logged in -->
                <li><a href="#reservation"><i class="fas fa-calendar-check"></i> RESERVATION</a></li>
                <li>
                    <form action="./logout.php" method="post" style="display:inline;">
                        <button type="submit" name="logout" class="primary-btn">
                            <i class="fas fa-sign-out-alt"></i> LOGOUT
                        </button>
                    </form>
                </li>
            <?php else: ?>
                <!-- Only show this when not logged in -->
                <li><a class="open-login primary-btn" id="openAuth"><i class="fas fa-sign-in-alt"></i> LOGIN</a></li>
            <?php endif; ?>
        </ul>
    </nav>


    <header class="hero-section">
        <h1><span>E</span>SC<span>A</span>PE <span>T</span>O P<span>A</span>RA<span>D</span>ISE</h1>
        <p class="hero-subtext">Luxury Resort Interface </p>
        <a href="#pools" class="cta-btn primary-btn">EXPLORE SECTORS &gt;&gt;</a>
    </header>

    <main class="main-container">
        <section class="module-section pool-cards" id="pools">
            <h2 class="module-title"><span>:: </span>FINE<span>SS</span> COTTAGES <span>::</span></h2>

            <div class="pool-grid" style="display:grid; grid-template-columns:repeat(auto-fill,minmax(460px,1fr)); gap:16px; justify-content: center;">
                <?php
                $res = $conn->query("SELECT * FROM cottages ORDER BY id DESC");
                $today = date('Y-m-d');

                if ($res && $res->num_rows > 0):
                    while ($row = $res->fetch_assoc()):
                        $cottageId = (int)$row['id'];
                        $images = json_decode($row['images'], true) ?? [];
                        $mainImg = !empty($images[0]) ? $images[0] : 'default.jpg';
                        $imagePath = "../admin/uploads/" . htmlspecialchars($mainImg);

                        // Check if booked today
                        $stmtCheck = $conn->prepare("SELECT id FROM transactions WHERE booking_id = ? AND transaction_date = ?");
                        $stmtCheck->bind_param("is", $cottageId, $today);
                        $stmtCheck->execute();
                        $stmtCheck->store_result();
                        $status = ($stmtCheck->num_rows > 0) ? 'Booked' : 'Available';
                        $stmtCheck->close();
                ?>
                <div class="pool-card">
                    <img src="<?= $imagePath ?>" alt="<?= htmlspecialchars($row['name']) ?>" 
                        onerror="this.onerror=null; this.src='../admin/uploads/default.jpg';"
                        style="width:100%; height:250px; object-fit:cover; display:block;">
                    <h3><?= htmlspecialchars($row['name']) ?></h3>
                    <p style="text-align: center;"><?= htmlspecialchars($row['description'] ?? 'No description available.') ?></p>
                    <p>Capacity: <?= htmlspecialchars($row['capacity']) ?> Person</p>
                    <p>₱<?= number_format($row['price'], 2) ?></p>

                    <p>Status: 
                        <span style="color:<?= $status === 'Booked' ? 'blue' : 'green' ?>; font-weight:bold;">
                            <?= $status ?>
                        </span>
                    </p>

                    <div class="prodbtn">
                        <?php if ($loggedIn): ?>
                            <?php if ($status === 'Booked'): ?>
                                <button class="view-btn" disabled style="opacity:0.6; cursor:not-allowed;">Booked</button>
                            <?php else: ?>
                                <button class="buyBtn view-btn"
                                    onclick="openPaymentForm(<?= $cottageId ?>, '<?= htmlspecialchars($row['name'], ENT_QUOTES) ?>', <?= $row['price'] ?>)">
                                    Book Now
                                </button>
                            <?php endif; ?>
                        <?php else: ?>
                            <button class="view-btn open-login" data-id="<?= $cottageId ?>">ACCESS DETAILS</button>
                        <?php endif; ?>
                    </div>
                </div>
                <?php
                    endwhile;
                else:
                    echo "<p class='no-data'>No cottages found.</p>";
                endif;
                ?>
            </div>
        </section>

<?php if ($loggedIn): ?>
<section class="module-section" id="reservation">
    <h2>:: YOUR RESERVATIONS ::</h2>
    <?php
        $stmt = $conn->prepare("
            SELECT t.*, c.name AS cottage_display
            FROM transactions t
            LEFT JOIN cottages c ON t.booking_id = c.id
            WHERE t.user_id = ?
            ORDER BY t.id DESC
        ");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $res = $stmt->get_result();
    ?>
    <?php if ($res && $res->num_rows > 0): ?>
    <table>
        <thead>
        <tr>
            <th style="display:none;">ID</th>
            <th>Cottage</th>
            <th>Price (₱)</th>
            <th>Payment Method</th>
            <th>Date & Time</th>
            <th>QR Code</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        <?php while ($row = $res->fetch_assoc()): ?>
        <tr>
            <td style="display:none;"><?= htmlspecialchars($row['id']) ?></td>
            <td><?= htmlspecialchars($row['cottage_name'] ?: $row['cottage_display']) ?></td>
            <td><?= number_format($row['amount'], 2) ?></td>
            <td><?= htmlspecialchars($row['payment_method']) ?></td>
            <td>
                <?php
                    // Combine booked date and time for comparison
                    $bookedDateTime = date('Y-m-d H:i:s', strtotime($row['transaction_date'] . ' ' . $row['booking_time']));
                    echo date('M d, Y', strtotime($row['transaction_date'])) . ' at ' . date('h:i A', strtotime($row['booking_time']));
                ?>
            </td>
            <td>
                    <a href="<?= htmlspecialchars($row['qr_code']) ?>" download style="color: white;">Download QR</a>
            </td>
            <td>
                <form method="POST" action="./cancel_booking.php" onsubmit="return confirm('Cancel this booking?');">
                    <input type="hidden" name="transaction_id" value="<?= $row['id'] ?>">
                    <?php
                        $currentDateTime = date('Y-m-d H:i:s');
                        if ($currentDateTime <= $bookedDateTime):
                    ?>
                    <button type="submit">Cancel</button>
                    <?php else: ?>
                    <button disabled style="color: gray; opacity: 0.6; cursor: not-allowed;" title="QR code expired — booking date has passed.">
                        cancel
                    </button>
                <?php endif; ?>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
    <p style="text-align:center;color:#00e0ff;">You have no reservations yet.</p>
    <?php endif; ?>
</section>
<?php endif; ?>


    <div class="section-divider"></div>
    <section class="module-section about-us fade-in delay-1" id="about">
        <h2 class="module-title">:: ABOUT <span>SYS</span>TEM ::</h2>
        <div class="about-container">
            <div class="about-text">
                <p>
                    Welcome to <strong>RR Pool Resort</strong> – your perfect getaway for rest, relaxation, and fun.
                    Nestled in a serene environment, we offer clean and luxurious pools, friendly staff,
                    and unforgettable experiences. Whether it's a weekend retreat or a family celebration,
                    we make it memorable.
                </p>
                <p class="data-entry">
                    STATUS: ONLINE | SECTOR: RESORT_PRIMARY | VERSION: 3.0-BETA
                </p>
                <a href="#contact" class="primary-btn small-btn">INITIATE_COMMUNICATION</a>
            </div>

            <div class="about-img-wrapper">
                <button id="prevBtn" class="arrow-btn"><i class="fas fa-chevron-left"></i></button>
                <img id="aboutImage" src="../assets/pools/pool2.jpg" alt="RR Pool Resort Image">
                
                <button id="nextBtn" class="arrow-btn"><i class="fas fa-chevron-right"></i></button>
                <div class="dots" id="dots"></div>
            </div>
        </div>
    </section>

        <div class="section-divider"></div>
        <section class="module-section contact fade-in delay-2" id="contact">
            <h2 class="module-title">:: FEED<span>BACK</span> ::</h2>
            <div class="contact-container">
                <div class="contact-info">
                    <p>We'd love to hear from you! For bookings, questions, or feedback, feel free to reach out via the communication matrix below.</p>
                    <ul>
                        <li><i class="fas fa-map-marker-alt"></i> **LOCATION**: Valencia City, Bukidnon</li>
                        <li><i class="fas fa-phone"></i> **CONTACT_LINE**: +63 912 345 6789</li>
                        <li><i class="fas fa-envelope"></i> **EMAIL_PROTOCOL**: incognito@gmail.com</li>
                    </ul>
                </div>

                <form class="contact-form" id="contactForm" method="POST" action="./report.php" onsubmit="return handleReportSubmit(event)">
                    <input type="hidden" name="user_id" id="user_id" value="<?= $userId ?>">
                    
                    <input type="text" name="name" placeholder="Your Name" required>
                    <textarea name="message" rows="4" placeholder="Your Message" required></textarea>
                    <button type="submit" class="primary-btn">SEND_TRANSMISSION</button>
                </form>
            </div>
        </section>
    </main>

    <div class="auth-modal" id="authModal">
        <div class="auth-box">
            <span class="close-auth" id="closeAuth">&times;</span>

            <form id="loginForm" action="./login.php" class="auth-form active" method="POST">
            <h2><span>U</span>S<span>E</span>R</h2>
            <input type="text" name="username" placeholder="Access ID (Username)" required autofocus>
            <input type="password" name="password" placeholder="Security Key (Password)" required>

            <!-- 👇 Move this above the login button -->
            <small id="loginError" style="color: #ff004c; display: none; margin-bottom: 10px; text-align:center;">Invalid credentials.</small>
            
            <button type="button" id="loginErrorBtn" class="error-btn" style="display:none;">TRY AGAIN</button>
            <button type="submit" name="login" class="primary-btn">LOGIN</button>

            <p class="switch-message">New User? <a href="#" id="showSignup">SIGNUP</a></p>
            </form>
            <form action="./signup.php" id="signupForm" class="auth-form" method="POST">
                <h2><span>R</span>EGI<span>S</span>TER</h2>
                <input type="text" name="username" placeholder="New Access ID (Username)" required autofocus>
                <input type="email" name="email" placeholder="Contact Email" required>
                <input type="password" name="password" placeholder="New Security Key (Password)" required>
                <input type="password" name="confirm_password" placeholder="Confirm Security Key" required>
                <small id="passwordError" style="color: #ff004c; display: none;">Passwords do not match.</small>
                <button type="submit" name="register" class="primary-btn">REGISTER</button>
                <p class="switch-message">Existing User? <a href="#" id="showLogin">LOGIN</a></p>
            </form>
        </div>
    </div>
<!-- Payment Form Modal -->
<div id="paymentModal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background-color:rgba(0,0,0,0.85);justify-content:center;align-items:center;z-index:1000;">
  <div style="padding:20px;border-radius:8px;width:400px;max-width:90%;background:rgba(0,0,0,0.7);border:2px solid var(--neon-cyan);box-shadow:0 0 30px rgba(0,224,255,0.7);position:relative;">
    <span onclick="closePaymentForm()" style="position:absolute;top:10px;right:15px;cursor:pointer;">✖</span>
    <h3 style="text-align:center;">Book Cottage</h3>
    <form class="payform" id="paymentForm" method="POST" action="./process_payment.php">
        <input type="hidden" name="cottage_id" id="cottage_id">
        <input type="hidden" name="user_id" id="user_id" value="<?= $userId ?>">
        <input type="hidden" name="cottage_name" id="cottage_name">
        <input type="hidden" name="price" id="price">

        <label>Full Name:</label>
        <input type="text" name="name" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Date:</label>
        <input type="date" name="date" required>

        <label>Time:</label>
        <input type="time" name="time" required>

        <label>Payment Method:</label>
        <select name="payment_method" required>
        <option value="" disabled selected>Select payment method</option>
        <option value="GCash">GCash</option>
        <option value="Cash on Arrival">Cash on Arrival</option>
        <option value="Bank Transfer">Bank Transfer</option>
        </select>

        <p>Total Price: ₱<span id="displayPrice"></span></p>
        <button type="submit" style="width:100%;padding:10px;">Confirm Booking</button>
    </form>
  </div>
</div>

<script>
function openPaymentForm(cottageId, cottageName, price) {
  document.getElementById('cottage_id').value = cottageId;
  document.getElementById('cottage_name').value = cottageName;
  document.getElementById('price').value = price;
  document.getElementById('displayPrice').textContent = price.toFixed(2);
  document.getElementById('paymentModal').style.display = 'flex';
}
function closePaymentForm() {
  document.getElementById('paymentModal').style.display = 'none';
}

    function handleReportSubmit(e) {
  const userId = document.getElementById('user_id').value;
  if (parseInt(userId) <= 0) {
    e.preventDefault();
    // Show your login modal here
    const loginModal = document.getElementById('loginModal');
    if (loginModal) {
      loginModal.style.display = 'flex';
    } else {
      alert('Please log in before sending a report.');
    }
    return false;
  }
  return true;
}

function openPaymentForm(cottageId, cottageName, price) {
  // Set hidden input values
  document.getElementById('cottage_id').value = cottageId;
  document.getElementById('cottage_name').value = cottageName;
  document.getElementById('price').value = price;

  // Show formatted price in modal
  document.getElementById('displayPrice').textContent = parseFloat(price).toFixed(2);

  // Show payment modal
  document.getElementById('paymentModal').style.display = 'flex';

  // Prevent background scroll
  document.body.style.overflow = 'hidden';
}

function closePaymentForm() {
  document.getElementById('paymentModal').style.display = 'none';
  // Restore background scroll
  document.body.style.overflow = 'auto';
}
</script>

    <script>
        const loggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;
    </script>
    <script src="./login.js"></script>
    <script src="./general.js"></script>
</body>

</html>
