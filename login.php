<?php
// ===== login.php =====
session_start();
require_once 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.html");
    exit;
}

// Input lena
$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$remember = isset($_POST['remember']);

function redirect($status, $msg, $tab = 'login') {
    $msg = urlencode($msg);
    header("Location: index.html?status=$status&msg=$msg&tab=$tab");
    exit;
}

// ===== VALIDATION =====
if (empty($email) || empty($password)) {
    redirect('error', '❌ Email aur password both are required!');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    redirect('error', '❌ Please enter a valid email address!');
}

// ===== DATABASE CHECK =====
$conn = getConnection();

$stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    $conn->close();
    redirect('error', '❌ Email or password is incorrect!');
}

$user = $result->fetch_assoc();
$stmt->close();

// Password verify karo
if (!password_verify($password, $user['password'])) {
    $conn->close();
    redirect('error', '❌ Email or password is incorrect!');
}

// ===== LOGIN SUCCESSFUL =====
// Session set karo
$_SESSION['user_id']    = $user['id'];
$_SESSION['user_name']  = $user['name'];
$_SESSION['user_email'] = $user['email'];

// "Remember Me" cookie (30 din)
if ($remember) {
    $token = bin2hex(random_bytes(32));
    setcookie('remember_token', $token, time() + (30 * 24 * 60 * 60), '/', '', true, true);

    // Token database mein save karo (optional - ek aur table chahiye)
    // $stmt = $conn->prepare("UPDATE users SET remember_token = ? WHERE id = ?");
    // $stmt->bind_param("si", $token, $user['id']);
    // $stmt->execute();
}

$conn->close();

// Dashboard par redirect karo
header("Location: dashboard.php");
exit;
?>
