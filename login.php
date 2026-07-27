<?php
session_start();
require_once 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!empty($username) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT id, username, password_hash FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user->password_hash)) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $user->id;
            $_SESSION['admin_username'] = $user->username;
            header("Location: admin.php");
            exit;
        } else {
            $error = 'Invalid username or password.';
        }
    } else {
        $error = 'Please fill in both fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login - CAWE</title>
  <link rel="icon" type="image/png" href="images/emblem.png">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary: #0f766e;
      --primary-hover: #0d9488;
      --bg-gradient: linear-gradient(135deg, #0f766e 0%, #1e293b 100%);
      --surface: rgba(255, 255, 255, 0.95);
      --text: #1e293b;
      --text-muted: #64748b;
      --error: #ef4444;
    }
    body {
      margin: 0;
      font-family: 'Inter', sans-serif;
      background: var(--bg-gradient);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      overflow: hidden;
      position: relative;
    }
    /* Animated background elements */
    .blob-1, .blob-2 {
      position: absolute;
      border-radius: 50%;
      filter: blur(80px);
      z-index: 0;
      opacity: 0.6;
    }
    .blob-1 {
      width: 400px;
      height: 400px;
      background: #34d399;
      top: -100px;
      left: -100px;
      animation: float 8s ease-in-out infinite alternate;
    }
    .blob-2 {
      width: 500px;
      height: 500px;
      background: #0ea5e9;
      bottom: -150px;
      right: -100px;
      animation: float 10s ease-in-out infinite alternate-reverse;
    }
    @keyframes float {
      0% { transform: translate(0, 0) scale(1); }
      100% { transform: translate(50px, 50px) scale(1.1); }
    }
    .login-wrapper {
      position: relative;
      z-index: 1;
      width: 100%;
      max-width: 420px;
      padding: 2rem;
    }
    .login-card {
      background: var(--surface);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      padding: 3rem 2.5rem;
      border-radius: 24px;
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25), 0 0 0 1px rgba(255,255,255,0.2);
      transform: translateY(0);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .login-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 30px 60px -12px rgba(0, 0, 0, 0.3), 0 0 0 1px rgba(255,255,255,0.3);
    }
    .brand {
      text-align: center;
      margin-bottom: 2.5rem;
    }
    .brand img {
      width: 70px;
      height: 70px;
      border-radius: 50%;
      box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
      margin-bottom: 1rem;
      border: 3px solid white;
    }
    .brand h1 {
      margin: 0;
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--text);
      letter-spacing: -0.025em;
    }
    .brand p {
      margin: 0.5rem 0 0;
      font-size: 0.875rem;
      color: var(--text-muted);
    }
    .form-group {
      margin-bottom: 1.5rem;
      position: relative;
    }
    .form-group label {
      display: block;
      font-size: 0.875rem;
      font-weight: 500;
      margin-bottom: 0.5rem;
      color: var(--text);
    }
    .form-control {
      width: 100%;
      box-sizing: border-box;
      padding: 0.875rem 1rem;
      font-family: 'Inter', sans-serif;
      font-size: 1rem;
      color: var(--text);
      background: rgba(255, 255, 255, 0.9);
      border: 1px solid rgba(0,0,0,0.1);
      border-radius: 12px;
      transition: all 0.2s ease;
      outline: none;
    }
    .form-control:focus {
      background: #fff;
      border-color: var(--primary);
      box-shadow: 0 0 0 4px rgba(15, 118, 110, 0.15);
    }
    .btn-login {
      width: 100%;
      padding: 1rem;
      background: var(--primary);
      color: white;
      border: none;
      border-radius: 12px;
      font-size: 1rem;
      font-weight: 600;
      font-family: 'Inter', sans-serif;
      cursor: pointer;
      transition: all 0.2s ease;
      box-shadow: 0 4px 14px rgba(15, 118, 110, 0.4);
      margin-top: 1rem;
    }
    .btn-login:hover {
      background: var(--primary-hover);
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(15, 118, 110, 0.5);
    }
    .btn-login:active {
      transform: translateY(0);
    }
    .error-msg {
      background: rgba(239, 68, 68, 0.1);
      color: var(--error);
      padding: 0.875rem;
      border-radius: 12px;
      font-size: 0.875rem;
      text-align: center;
      margin-bottom: 1.5rem;
      font-weight: 500;
      border: 1px solid rgba(239, 68, 68, 0.2);
    }
    .back-link {
      display: block;
      text-align: center;
      margin-top: 2rem;
      color: var(--text-muted);
      text-decoration: none;
      font-size: 0.875rem;
      font-weight: 500;
      transition: color 0.2s ease;
    }
    .back-link:hover {
      color: var(--primary);
    }
  </style>
</head>
<body>
  <div class="blob-1"></div>
  <div class="blob-2"></div>
  
  <div class="login-wrapper">
    <div class="login-card">
      <div class="brand">
        <img src="images/emblem.png" alt="CAWE Emblem">
        <h1>Welcome Back</h1>
        <p>Sign in to the CAWE Admin Portal</p>
      </div>

      <?php if ($error): ?>
        <div class="error-msg"><?php echo htmlspecialchars($error); ?></div>
      <?php endif; ?>

      <form method="POST" action="login.php">
        <div class="form-group">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" class="form-control" required autocomplete="username" placeholder="Enter your username">
        </div>
        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" class="form-control" required autocomplete="current-password" placeholder="••••••••">
        </div>
        <button type="submit" class="btn-login">Sign In</button>
      </form>

      <a href="index.html" class="back-link">← Return to Website</a>
    </div>
  </div>
</body>
</html>
