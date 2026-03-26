<?php
// ===== logout.php =====
session_start();

// Session destroy karo
$_SESSION = [];
session_destroy();

// Remember me cookie hatao
if (isset($_COOKIE['remember_token'])) {
    setcookie('remember_token', '', time() - 3600, '/');
}

// Login page par bhejo
header("Location: index.html?status=success&msg=" . urlencode("✅ You have been logged out!"));
exit;
?>
