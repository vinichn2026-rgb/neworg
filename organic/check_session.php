<?php
session_start();
ini_set('display_errors', 0);
error_reporting(0);
header('Content-Type: application/json');

if (isset($_SESSION['user_id'])) {
    // Update last activity
    $conn = new mysqli("localhost", "root", "", "registration_db");
    if (!$conn->connect_error) {
        $stmt = $conn->prepare("UPDATE active_sessions SET last_activity = NOW() WHERE user_id = ? AND session_id = ?");
        if ($stmt) {
            $sid = session_id();
            $stmt->bind_param("is", $_SESSION['user_id'], $sid);
            $stmt->execute();
            $stmt->close();
        }
        $conn->close();
    }

    echo json_encode([
        'status' => 'logged_in',
        'user' => [
            'name'  => $_SESSION['user_name'] ?? '',
            'email' => $_SESSION['user_email'] ?? ''
        ]
    ]);
} else {
    echo json_encode([
        'status'  => 'not_logged_in',
        'message' => 'No active session'
    ]);
}
?>