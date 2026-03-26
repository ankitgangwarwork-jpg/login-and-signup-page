<?php
// ===== dashboard.php =====
session_start();

// Agar login nahi kiya to wapas bhejo
if (!isset($_SESSION['user_id'])) {
    header("Location: index.html?status=error&msg=" . urlencode("❌ Pehle login karein!"));
    exit;
}

$name  = htmlspecialchars($_SESSION['user_name']);
$email = htmlspecialchars($_SESSION['user_email']);
?>
<!DOCTYPE html>
<html lang="hi">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dashboard - <?= $name ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      min-height: 100vh;
      background: #0a0a12;
      color: #f0f0f5;
      font-family: 'DM Sans', sans-serif;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .card {
      background: #13131f;
      border: 1px solid rgba(255,255,255,0.08);
      border-radius: 24px;
      padding: 48px 40px;
      text-align: center;
      max-width: 440px;
      width: 90%;
      box-shadow: 0 32px 80px rgba(0,0,0,0.5);
    }
    .avatar {
      width: 80px; height: 80px;
      background: linear-gradient(135deg, #e94560, #7b5ea7);
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      font-size: 32px; margin: 0 auto 20px;
    }
    h1 { font-family: 'Syne', sans-serif; font-size: 24px; margin-bottom: 8px; }
    p  { color: #8888aa; font-size: 14px; margin-bottom: 32px; }
    .info-box {
      background: #1c1c2e;
      border-radius: 12px;
      padding: 16px 20px;
      text-align: left;
      margin-bottom: 28px;
    }
    .info-row { display: flex; justify-content: space-between; padding: 8px 0; font-size: 14px; }
    .info-row:not(:last-child) { border-bottom: 1px solid rgba(255,255,255,0.05); }
    .info-row span:first-child { color: #8888aa; }
    .logout-btn {
      display: inline-block;
      padding: 12px 32px;
      background: linear-gradient(135deg, #e94560, #7b5ea7);
      color: white; border-radius: 12px;
      text-decoration: none;
      font-family: 'Syne', sans-serif;
      font-weight: 700;
      transition: opacity 0.2s;
    }
    .logout-btn:hover { opacity: 0.85; }
  </style>
</head>
<body>
  <div class="card">
    <div class="avatar">👤</div>
    <h1>Welcome!!!<?= $name ?>! 🎉</h1>
    <p>You have successfully logged in</p>
    <div class="info-box">
      <div class="info-row">
        <span>Name</span>
        <span><?= $name ?></span>
      </div>
      <div class="info-row">
        <span>Email</span>
        <span><?= $email ?></span>
      </div>
      <div class="info-row">
        <span>User ID</span>
        <span>#<?= $_SESSION['user_id'] ?></span>
      </div>
    </div>
    <a href="logout.php" class="logout-btn">Logout</a>
  </div>
</body>
</html>
