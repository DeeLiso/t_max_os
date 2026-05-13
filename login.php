<?php require 'auth.php'; if (isLoggedIn()) { header('Location: dashboard.php'); exit; } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - T-MAX</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@400;500;700&display=swap">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-header">
                <a href="index.php" class="logo"><i class="fa-solid fa-dragon"></i> T-MAX</a>
                <h2>Welcome Back</h2>
                <p>Sign in to your account</p>
            </div>
            <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
                <?php
                    $username = $_POST['username'] ?? '';
                    $password = $_POST['password'] ?? '';
                    if (login($username, $password)) {
                        header('Location: dashboard.php');
                        exit;
                    } else {
                        echo '<div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> Invalid username or password</div>';
                    }
                ?>
            <?php endif; ?>
            <form method="POST" class="login-form">
                <div class="form-group">
                    <label for="username"><i class="fas fa-user"></i> Username</label>
                    <input type="text" id="username" name="username" class="form-control" placeholder="Enter your username" required>
                </div>
                <div class="form-group">
                    <label for="password"><i class="fas fa-lock"></i> Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
                </div>
                <button type="submit" class="btn login-btn">Sign In</button>
                <p class="login-info"><i class="fas fa-info-circle"></i> Demo: admin / admin123</p>
            </form>
        </div>
    </div>
</body>
</html>
