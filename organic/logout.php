<?php
session_start();
ini_set('display_errors', 0);
error_reporting(0);

$userName = $_SESSION['user_name'] ?? 'User';

$conn = new mysqli("localhost", "root", "", "registration_db");

if (!$conn->connect_error && isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];

    // Reset login flag
    $stmt = $conn->prepare("UPDATE users SET is_logged_in = 0 WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $stmt->close();
    }

    // Remove active session
    $stmt = $conn->prepare("DELETE FROM active_sessions WHERE user_id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $stmt->close();
    }

    $conn->close();
}

// Clear session
$_SESSION = [];
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
session_destroy();

// Clear remember me cookie
if (isset($_COOKIE['user_email'])) {
    setcookie('user_email', '', time() - 3600, "/");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Logged Out - Organic Store</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(135deg, #0a1628 0%, #1a2a3a 50%, #0d2117 100%);
      overflow: hidden;
    }

    /* ─── FLOATING LEAVES BACKGROUND ─── */
    .bg-leaves {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: 0;
    }

    .leaf {
      position: absolute;
      font-size: 24px;
      opacity: 0.08;
      animation: floatLeaf linear infinite;
    }

    .leaf:nth-child(1) { left: 10%; font-size: 20px; animation-duration: 15s; animation-delay: 0s; }
    .leaf:nth-child(2) { left: 25%; font-size: 28px; animation-duration: 18s; animation-delay: 2s; }
    .leaf:nth-child(3) { left: 40%; font-size: 16px; animation-duration: 12s; animation-delay: 4s; }
    .leaf:nth-child(4) { left: 55%; font-size: 32px; animation-duration: 20s; animation-delay: 1s; }
    .leaf:nth-child(5) { left: 70%; font-size: 22px; animation-duration: 16s; animation-delay: 3s; }
    .leaf:nth-child(6) { left: 85%; font-size: 26px; animation-duration: 14s; animation-delay: 5s; }
    .leaf:nth-child(7) { left: 5%;  font-size: 18px; animation-duration: 17s; animation-delay: 6s; }
    .leaf:nth-child(8) { left: 50%; font-size: 30px; animation-duration: 19s; animation-delay: 7s; }

    @keyframes floatLeaf {
      0% {
        top: -10%;
        transform: rotate(0deg) translateX(0);
        opacity: 0;
      }
      10% {
        opacity: 0.08;
      }
      90% {
        opacity: 0.08;
      }
      100% {
        top: 110%;
        transform: rotate(360deg) translateX(100px);
        opacity: 0;
      }
    }

    /* ─── MAIN CARD ─── */
    .logout-container {
      position: relative;
      z-index: 1;
      width: 100%;
      max-width: 480px;
      padding: 20px;
    }

    .logout-card {
      background: rgba(255, 255, 255, 0.03);
      backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.08);
      border-radius: 24px;
      padding: 50px 40px;
      text-align: center;
      box-shadow:
        0 25px 60px rgba(0, 0, 0, 0.3),
        0 0 0 1px rgba(255, 255, 255, 0.05) inset;
      animation: cardAppear 0.6s ease forwards;
      opacity: 0;
      transform: translateY(30px);
    }

    @keyframes cardAppear {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* ─── ANIMATED CHECKMARK ─── */
    .checkmark-circle {
      width: 100px;
      height: 100px;
      margin: 0 auto 30px;
      position: relative;
    }

    .checkmark-circle .circle {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      background: linear-gradient(135deg, rgba(76, 175, 80, 0.15), rgba(46, 125, 50, 0.15));
      border: 2px solid rgba(76, 175, 80, 0.3);
      display: flex;
      align-items: center;
      justify-content: center;
      animation: circleAppear 0.5s ease 0.3s forwards;
      opacity: 0;
      transform: scale(0.5);
    }

    @keyframes circleAppear {
      to {
        opacity: 1;
        transform: scale(1);
      }
    }

    .checkmark-circle .check-icon {
      font-size: 42px;
      color: #4caf50;
      animation: checkPop 0.4s ease 0.7s forwards;
      opacity: 0;
      transform: scale(0);
    }

    @keyframes checkPop {
      0% { opacity: 0; transform: scale(0); }
      50% { transform: scale(1.3); }
      100% { opacity: 1; transform: scale(1); }
    }

    /* Pulse ring */
    .checkmark-circle::after {
      content: '';
      position: absolute;
      top: -5px;
      left: -5px;
      width: 110px;
      height: 110px;
      border-radius: 50%;
      border: 2px solid rgba(76, 175, 80, 0.2);
      animation: pulseRing 2s ease infinite 1s;
      opacity: 0;
    }

    @keyframes pulseRing {
      0% { transform: scale(1); opacity: 0.5; }
      100% { transform: scale(1.3); opacity: 0; }
    }

    /* ─── TEXT ─── */
    .logout-card h2 {
      color: #fff;
      font-size: 26px;
      font-weight: 700;
      margin-bottom: 8px;
      animation: textFade 0.5s ease 0.5s forwards;
      opacity: 0;
    }

    .logout-card .goodbye-text {
      color: rgba(255, 255, 255, 0.5);
      font-size: 15px;
      margin-bottom: 8px;
      animation: textFade 0.5s ease 0.6s forwards;
      opacity: 0;
    }

    .logout-card .user-name {
      color: #4caf50;
      font-size: 18px;
      font-weight: 600;
      margin-bottom: 25px;
      animation: textFade 0.5s ease 0.7s forwards;
      opacity: 0;
    }

    .logout-card .success-message {
      color: rgba(255, 255, 255, 0.4);
      font-size: 13px;
      line-height: 1.6;
      margin-bottom: 35px;
      animation: textFade 0.5s ease 0.8s forwards;
      opacity: 0;
    }

    @keyframes textFade {
      to { opacity: 1; }
    }

    /* ─── FEATURES ROW ─── */
    .features-row {
      display: flex;
      justify-content: center;
      gap: 30px;
      margin-bottom: 35px;
      animation: textFade 0.5s ease 0.9s forwards;
      opacity: 0;
    }

    .feature-item {
      text-align: center;
    }

    .feature-item i {
      font-size: 20px;
      color: rgba(76, 175, 80, 0.6);
      margin-bottom: 6px;
      display: block;
    }

    .feature-item span {
      color: rgba(255, 255, 255, 0.4);
      font-size: 11px;
      font-weight: 500;
    }

    /* ─── BUTTONS ─── */
    .logout-buttons {
      display: flex;
      flex-direction: column;
      gap: 12px;
      animation: textFade 0.5s ease 1s forwards;
      opacity: 0;
    }

    .btn-login {
      padding: 15px 30px;
      background: linear-gradient(135deg, #4caf50, #2e7d32);
      border: none;
      border-radius: 14px;
      color: #fff;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      text-decoration: none;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }

    .btn-login:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 30px rgba(76, 175, 80, 0.3);
      color: #fff;
    }

    .btn-login:active {
      transform: translateY(0);
    }

    .btn-home {
      padding: 14px 30px;
      background: rgba(255, 255, 255, 0.06);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 14px;
      color: rgba(255, 255, 255, 0.7);
      font-size: 14px;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.3s ease;
      text-decoration: none;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }

    .btn-home:hover {
      background: rgba(255, 255, 255, 0.1);
      border-color: rgba(255, 255, 255, 0.2);
      color: #fff;
      transform: translateY(-2px);
    }

    /* ─── REDIRECT TIMER ─── */
    .redirect-notice {
      margin-top: 25px;
      animation: textFade 0.5s ease 1.2s forwards;
      opacity: 0;
    }

    .redirect-notice p {
      color: rgba(255, 255, 255, 0.3);
      font-size: 12px;
    }

    .redirect-notice .timer {
      color: #4caf50;
      font-weight: 700;
      font-size: 14px;
    }

    .progress-bar-container {
      width: 100%;
      height: 3px;
      background: rgba(255, 255, 255, 0.05);
      border-radius: 2px;
      margin-top: 10px;
      overflow: hidden;
    }

    .progress-bar-fill {
      height: 100%;
      background: linear-gradient(90deg, #4caf50, #81c784);
      border-radius: 2px;
      width: 100%;
      animation: progressShrink 10s linear forwards;
    }

    @keyframes progressShrink {
      from { width: 100%; }
      to { width: 0%; }
    }

    /* ─── RESPONSIVE ─── */
    @media (max-width: 480px) {
      .logout-card {
        padding: 35px 25px;
      }

      .logout-card h2 {
        font-size: 22px;
      }

      .features-row {
        gap: 20px;
      }

      .checkmark-circle {
        width: 80px;
        height: 80px;
      }

      .checkmark-circle .circle {
        width: 80px;
        height: 80px;
      }

      .checkmark-circle .check-icon {
        font-size: 34px;
      }

      .checkmark-circle::after {
        width: 90px;
        height: 90px;
        top: -5px;
        left: -5px;
      }
    }
  </style>
</head>
<body>

  <!-- Floating Leaves Background -->
  <div class="bg-leaves">
    <div class="leaf">🍃</div>
    <div class="leaf">🌿</div>
    <div class="leaf">🍂</div>
    <div class="leaf">🍃</div>
    <div class="leaf">🌿</div>
    <div class="leaf">🍂</div>
    <div class="leaf">🍃</div>
    <div class="leaf">🌿</div>
  </div>

  <!-- Logout Card -->
  <div class="logout-container">
    <div class="logout-card">

      <!-- Animated Checkmark -->
      <div class="checkmark-circle">
        <div class="circle">
          <i class="fas fa-check check-icon"></i>
        </div>
      </div>

      <h2>Successfully Logged Out!</h2>
      <p class="goodbye-text">Goodbye,</p>
      <p class="user-name"><?php echo htmlspecialchars($userName); ?> 👋</p>
      <p class="success-message">
        Your session has been securely ended and all active sessions have been cleared.
        Thank you for shopping with Organic Store!
      </p>

      <!-- Features -->
      <div class="features-row">
        <div class="feature-item">
          <i class="fas fa-shield-alt"></i>
          <span>Session Cleared</span>
        </div>
        <div class="feature-item">
          <i class="fas fa-lock"></i>
          <span>Secured</span>
        </div>
        <div class="feature-item">
          <i class="fas fa-cookie-bite"></i>
          <span>Cookies Cleared</span>
        </div>
      </div>

      <!-- Buttons -->
      <div class="logout-buttons">
        <a href="index.php" class="btn-login">
          <i class="fas fa-sign-in-alt"></i>
          Login Again
        </a>
        <a href="index.php" class="btn-home">
          <i class="fas fa-home"></i>
          Back to Home
        </a>
      </div>

      <!-- Auto Redirect Timer -->
      <div class="redirect-notice">
        <p>Auto-redirecting in <span class="timer" id="countdown">10</span> seconds</p>
        <div class="progress-bar-container">
          <div class="progress-bar-fill"></div>
        </div>
      </div>

    </div>
  </div>

  <script>
    // Auto redirect countdown
    let seconds = 10;
    const countdownEl = document.getElementById('countdown');

    const timer = setInterval(() => {
      seconds--;
      if (countdownEl) countdownEl.textContent = seconds;

      if (seconds <= 0) {
        clearInterval(timer);
        window.location.href = 'index.php';
      }
    }, 1000);

    // Clear any remaining cart session flags (not cart items)
    // Cart items in localStorage are kept for convenience
  </script>

</body>
</html>