<?php
session_start();
include 'config.php';

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";
$success = "";

// تسجيل حساب جديد
if (isset($_POST['signup'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    try {
        $stmt = $db->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->execute([$username, $password]);
        $success = "Account created! You can now login.";
    } catch (PDOException $e) {
        $error = "Username already exists!";
    }
}

// تسجيل الدخول
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $stmt = $db->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
    $stmt->execute([$username, $password]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login / Sign Up - 0xLEARN</title>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { background: #0a0e14; color: #c7d1db; font-family: 'JetBrains Mono', monospace; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .box { background: #10161f; padding: 40px; border-radius: 8px; border: 1px solid #2a3644; box-shadow: 0 0 20px rgba(255,140,66,0.2); text-align: center; width: 350px; }
        h2 { color: #ff8c42; margin-bottom: 20px; }
        input { width: 100%; padding: 12px; margin: 10px 0; background: #0a0e14; border: 1px solid #2a3644; color: white; font-family: monospace; box-sizing: border-box; border-radius: 4px;}
        button { width: 100%; padding: 12px; background: #ff8c42; color: #0a0e14; border: none; font-weight: bold; cursor: pointer; margin-top: 10px; border-radius: 4px;}
        button:hover { background: #e67e22; }
        .error { color: #ff5470; margin-top: 10px; font-size: 12px;}
        .success { color: #3ddc97; margin-top: 10px; font-size: 12px;}
        .toggle { margin-top: 20px; font-size: 12px; }
        .toggle a { color: #5aa9ff; cursor: pointer; text-decoration: underline; }
    </style>
</head>
<body>
    <div class="box">
        <h2 id="formTitle">0xLEARN Login</h2>
        
        <?php if($error) echo "<div class='error'>$error</div>"; ?>
        <?php if($success) echo "<div class='success'>$success</div>"; ?>

        <!-- فورم تسجيل الدخول -->
        <form method="POST" id="loginForm">
            <input type="text" name="username" placeholder="Username (student)" required>
            <input type="password" name="password" placeholder="Password (12345)" required>
            <button type="submit" name="login">ACCESS SYSTEM</button>
        </form>

        <!-- فورم إنشاء حساب -->
        <form method="POST" id="signupForm" style="display:none;">
            <input type="text" name="username" placeholder="New Username" required>
            <input type="password" name="password" placeholder="New Password" required>
            <button type="submit" name="signup">CREATE ACCOUNT</button>
        </form>

        <div class="toggle">
            <span id="toggleText">Don't have an account?</span> <a onclick="toggleForms()" id="toggleBtn">Sign Up</a>
        </div>
    </div>

    <script>
        function toggleForms() {
            const loginForm = document.getElementById('loginForm');
            const signupForm = document.getElementById('signupForm');
            const formTitle = document.getElementById('formTitle');
            const toggleText = document.getElementById('toggleText');
            const toggleBtn = document.getElementById('toggleBtn');

            if (loginForm.style.display === 'none') {
                loginForm.style.display = 'block';
                signupForm.style.display = 'none';
                formTitle.innerText = '0xLEARN Login';
                toggleText.innerText = "Don't have an account?";
                toggleBtn.innerText = 'Sign Up';
            } else {
                loginForm.style.display = 'none';
                signupForm.style.display = 'block';
                formTitle.innerText = 'Create Account';
                toggleText.innerText = 'Already have an account?';
                toggleBtn.innerText = 'Log In';
            }
        }
    </script>
</body>
</html>