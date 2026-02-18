<?php
session_start();
ini_set('display_errors', 0);
error_reporting(0);
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "registration_db");

if ($conn->connect_error) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database connection failed.'
    ]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
    exit;
}

$email    = strtolower(trim($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';
$remember = isset($_POST['remember']);

// Basic validation
if (empty($email) || empty($password)) {
    echo json_encode(['status' => 'error', 'message' => 'Please fill all fields']);
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid email format']);
    exit;
}

// ─── CHECK: Already logged in on this browser ───
if (isset($_SESSION['user_id']) && isset($_SESSION['user_email'])) {
    if (strtolower($_SESSION['user_email']) === $email) {
        echo json_encode([
            'status' => 'error',
            'message' => 'You are already logged in with this email! Please refresh the page.'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Another account (' . $_SESSION['user_email'] . ') is already logged in. Please logout first.'
        ]);
    }
    exit;
}

// ─── Find user ───
$stmt = $conn->prepare("SELECT id, first_name, last_name, email, password, is_logged_in FROM users WHERE LOWER(TRIM(email)) = ?");
if (!$stmt) {
    echo json_encode(['status' => 'error', 'message' => 'Database error']);
    exit;
}

$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode([
        'status' => 'error',
        'message' => 'No account found with this email. Please register first.'
    ]);
    $stmt->close();
    $conn->close();
    exit;
}

$user = $result->fetch_assoc();
$stmt->close();

// ─── Verify password ───
if (!password_verify($password, $user['password'])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid password. Please try again.']);
    $conn->close();
    exit;
}

// ─── CHECK: Duplicate login from another device ───
if ($user['is_logged_in'] == 1) {
    $staleCheck = $conn->prepare(
        "SELECT id FROM active_sessions WHERE user_id = ? AND last_activity > DATE_SUB(NOW(), INTERVAL 2 HOUR)"
    );
    if ($staleCheck) {
        $staleCheck->bind_param("i", $user['id']);
        $staleCheck->execute();
        $staleResult = $staleCheck->get_result();

        if ($staleResult->num_rows > 0) {
            echo json_encode([
                'status' => 'error',
                'message' => 'This account is already logged in from another device/browser. Please logout from there first.'
            ]);
            $staleCheck->close();
            $conn->close();
            exit;
        } else {
            // Stale session - clean up
            $clean = $conn->prepare("DELETE FROM active_sessions WHERE user_id = ?");
            $clean->bind_param("i", $user['id']);
            $clean->execute();
            $clean->close();
        }
        $staleCheck->close();
    }
}

// ─── LOGIN SUCCESS ───
$_SESSION['user_id']    = $user['id'];
$_SESSION['user_name']  = $user['first_name'] . ' ' . $user['last_name'];
$_SESSION['user_email'] = $user['email'];
$_SESSION['login_time'] = time();

// Update login flag
$upd = $conn->prepare("UPDATE users SET is_logged_in = 1 WHERE id = ?");
$upd->bind_param("i", $user['id']);
$upd->execute();
$upd->close();

// Store active session
$del = $conn->prepare("DELETE FROM active_sessions WHERE user_id = ?");
$del->bind_param("i", $user['id']);
$del->execute();
$del->close();

$sessionId = session_id();
$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$ua = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';

$ins = $conn->prepare("INSERT INTO active_sessions (user_id, session_id, ip_address, user_agent, last_activity) VALUES (?, ?, ?, ?, NOW())");
$ins->bind_param("isss", $user['id'], $sessionId, $ip, $ua);
$ins->execute();
$ins->close();

// Remember me
if ($remember) {
    setcookie('user_email', $email, time() + (86400 * 30), "/");
}

echo json_encode([
    'status'  => 'success',
    'message' => 'Login successful! Welcome ' . $user['first_name'],
    'user'    => [
        'name'  => $user['first_name'] . ' ' . $user['last_name'],
        'email' => $user['email']
    ]
]);

$conn->close();
?>