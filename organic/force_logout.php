<?php
session_start();

ini_set('display_errors', 0);
error_reporting(0);

header('Content-Type: application/json');

// Only allow if current user is logged in (add admin check as needed)
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$target_email = trim($_POST['email'] ?? '');

if (empty($target_email)) {
    echo json_encode(['status' => 'error', 'message' => 'Email is required']);
    exit;
}

$conn = new mysqli("localhost", "root", "", "registration_db");

if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
    exit;
}

// Get user ID
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $target_email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['status' => 'error', 'message' => 'User not found']);
    $stmt->close();
    $conn->close();
    exit;
}

$targetUser = $result->fetch_assoc();
$stmt->close();

// Reset is_logged_in flag
$columnCheck = $conn->query("SHOW COLUMNS FROM users LIKE 'is_logged_in'");
if ($columnCheck && $columnCheck->num_rows > 0) {
    $stmt = $conn->prepare("UPDATE users SET is_logged_in = 0 WHERE id = ?");
    $stmt->bind_param("i", $targetUser['id']);
    $stmt->execute();
    $stmt->close();
}

// Remove active sessions
$tableCheck = $conn->query("SHOW TABLES LIKE 'active_sessions'");
if ($tableCheck && $tableCheck->num_rows > 0) {
    $stmt = $conn->prepare("DELETE FROM active_sessions WHERE user_id = ?");
    $stmt->bind_param("i", $targetUser['id']);
    $stmt->execute();
    $stmt->close();
}

echo json_encode([
    'status' => 'success',
    'message' => 'User ' . $target_email . ' has been forcefully logged out'
]);

$conn->close();
?>