<?php
session_start();
ini_set('display_errors', 0);
error_reporting(0);
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "registration_db");

if ($conn->connect_error) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database connection failed. Please check MySQL is running.'
    ]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
    exit;
}

$first_name = trim($_POST['first_name'] ?? '');
$last_name  = trim($_POST['last_name'] ?? '');
$email      = strtolower(trim($_POST['email'] ?? ''));
$password   = $_POST['password'] ?? '';

$errors = [];

// Validation
if (empty($first_name) || strlen($first_name) < 2) {
    $errors[] = "First name must be at least 2 characters";
}
if (empty($last_name) || strlen($last_name) < 2) {
    $errors[] = "Last name must be at least 2 characters";
}
if (empty($email)) {
    $errors[] = "Email is required";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email format";
}
if (strlen($password) < 8) {
    $errors[] = "Password must be at least 8 characters";
}

// Return validation errors first
if (!empty($errors)) {
    echo json_encode([
        'status' => 'error',
        'message' => implode(', ', $errors)
    ]);
    exit;
}

// ─── CHECK DUPLICATE EMAIL ───
$check = $conn->prepare("SELECT id FROM users WHERE LOWER(TRIM(email)) = ?");
if (!$check) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database error: ' . $conn->error
    ]);
    exit;
}

$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    echo json_encode([
        'status' => 'duplicate',
        'message' => 'This email is already registered! Please login instead.'
    ]);
    $check->close();
    $conn->close();
    exit;
}
$check->close();

// ─── REGISTER USER ───
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, password, is_logged_in) VALUES (?, ?, ?, ?, 0)");

if (!$stmt) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database error: ' . $conn->error
    ]);
    exit;
}

$stmt->bind_param("ssss", $first_name, $last_name, $email, $hashed_password);

if ($stmt->execute()) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Registration successful! You can now login.'
    ]);
} else {
    if ($conn->errno == 1062) {
        echo json_encode([
            'status' => 'duplicate',
            'message' => 'This email is already registered! Please login instead.'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Registration failed. Please try again.'
        ]);
    }
}

$stmt->close();
$conn->close();
?>