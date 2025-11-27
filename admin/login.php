<?php 
  require '../connection/conn.php';

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Check if admin
    $stmt = $conn->prepare("SELECT id, username, password FROM admin_login WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $adminResult = $stmt->get_result();

    if ($adminResult && $adminResult->num_rows === 1) {
        $admin = $adminResult->fetch_assoc();

        if ($password === $admin['password']) { // plain text
            $_SESSION['admin_username'] = $admin['username'];

            header("Location: ./dashboard.php");
            exit;
        } else {
            header("Location: ./login.php?Invalid");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="icon" href="../assets/logo/pool2.jpg">
  <link rel="stylesheet" href="./admin.css">
</head>
<style>
  .form{
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
  }
  .brand{
    display: flex;
    justify-content: center;
    align-items: center;
  }
  .form form{
    border-radius: 10px;
    padding: 50px 30px;
    border:1px solid var(--glass-border);
    background: #131a22;
    min-width: 400px;

    input{display: block; margin-bottom: 10px; padding: 5px; width: 100%;}
    span{display: flex; justify-content: center; margin-bottom: 10px; margin-top: -5px; color:var(--pool1);}
    button{width: 100%; padding: 8px; background: linear-gradient(135deg,var(--pool1),var(--pool2)); border: 1px solid var(--glass-border); border-radius: 3px; color: white; cursor: pointer;}
    button:hover, button:active{scale: 1.01;}
  }
</style>
<body>
  <div class="form">
    <form method="post">
      <div class="brand">
        <div class="logo">P</div>
          <div>
            <h1>PoolControl</h1>
            <div style="font-size:.78rem;color:var(--muted)">v1 • Neon Pool UI</div>
          </div>
        </div>
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <span>Enter your credential</span>
        <button type="submit" name="login">Log in</button>
    </form>
  </div>
</body>
</html>