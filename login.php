<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Redirect if already logged in
if (User::isLoggedIn()) {
    header('Location: index.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitizeInput($_POST['username']);
    $password = $_POST['password'];
    
    $userModel = new User();
    $result = $userModel->login($username, $password);
    
    if ($result['success']) {
        header('Location: index.php');
        exit();
    } else {
        $error = $result['message'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Supervised Driving Log</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            background: #0F172A;
            color: #F9FAFB;
        }
        .auth-container {
            max-width: 400px;
            margin: 100px auto;
            padding: 30px;
            background: #1F2937;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.5);
            border: 1px solid #374151;
        }
        .auth-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .auth-header h1 {
            font-size: 1.8rem;
            margin-bottom: 10px;
            color: #60A5FA;
        }
        .auth-header p {
            color: #D1D5DB;
        }
        .auth-form .form-group {
            margin-bottom: 20px;
        }
        .auth-form label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #F9FAFB;
        }
        .auth-form input {
            width: 100%;
            padding: 10px;
            border: 1px solid #374151;
            border-radius: 5px;
            font-size: 1rem;
            background: #111827;
            color: #F9FAFB;
            transition: all 0.3s ease;
        }
        .auth-form input:focus {
            outline: none;
            border-color: #60A5FA;
            box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.3);
        }
        .auth-form button {
            width: 100%;
            padding: 12px;
            background: #60A5FA;
            color: #0F172A;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .auth-form button:hover {
            background: #3B82F6;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(96, 165, 250, 0.4);
        }
        .auth-links {
            text-align: center;
            margin-top: 20px;
        }
        .auth-links p {
            color: #D1D5DB;
        }
        .auth-links a {
            color: #60A5FA;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        .auth-links a:hover {
            color: #93C5FD;
        }
        .error-message {
            background: rgba(248, 113, 113, 0.15);
            color: #FCA5A5;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #F87171;
        }
        .success-message {
            background: rgba(52, 211, 153, 0.15);
            color: #6EE7B7;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #34D399;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-header">
            <h1>🚗 Driving Log</h1>
            <p>Login to your account</p>
        </div>
        
        <?php if ($error): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" class="auth-form">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required autofocus>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit">Login</button>
        </form>
        
        <div class="auth-links">
            <p>Don't have an account? <a href="register.php">Register here</a></p>
        </div>
    </div>
</body>
</html>
