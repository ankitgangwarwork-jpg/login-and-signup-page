<?php
// ===== signup.php =====
session_start();
require_once 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.html");
    exit;
}

// Input lena aur sanitize karna
$name             = trim($_POST['name'] ?? '');
$email            = trim($_POST['email'] ?? '');
$password         = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

// ===== SERVER-SIDE VALIDATION =====
function redirect($status, $msg, $tab = 'signup') {
    $msg = urlencode($msg);
    header("Location: index.html?status=$status&msg=$msg&tab=$tab");
    exit;
}

if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
    redirect('error', '❌ All fields are required!');
}

if (strlen($name) < 2) {
    redirect('error', '❌ Name must be at least 2 characters long!');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    redirect('error', '❌ Please enter a valid email address!');
}

if (strlen($password) < 8) {
    redirect('error', '❌ Password must be at least 8 characters long!');
}

if ($password !== $confirm_password) {
    redirect('error', '❌ Both passwords must match!');
}

// ===== DATABASE OPERATIONS =====
$conn = getConnection();

// Check karein ki email pehle se hai ya nahi
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->close();
    $conn->close();
    redirect('error', '❌ This email is already registered!');
}
$stmt->close();

// Password hash karo (NEVER plain text save karo!)
$hashed_password = password_hash($password, PASSWORD_BCRYPT);

// User insert karo
$stmt = $conn->prepare("INSERT INTO users (name, email, password, created_at) VALUES (?, ?, ?, NOW())");
$stmt->bind_param("sss", $name, $email, $hashed_password);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    // Registration successful - login tab par bhejo
    redirect('success', '✅ Account created successfully! Please login.', 'login');
} else {
    $stmt->close();
    $conn->close();
    redirect('error', '❌ Something went wrong. Please try again.');
}
?>
