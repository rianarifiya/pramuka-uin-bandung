<?php
session_start();
$page_title = "Login";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Gerakan Pramuka UIN Sunan Gunung Djati Bandung</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700;800;900&family=DM+Sans:wght@400;500;700&family=Poppins:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body class="login-page">
    <div class="login-container">
        <!-- Left Section -->
        <div class="login-left">
            <div class="login-logo-section">
                <img src="assets/images/logo-rumah.png" alt="Logo" class="login-logo">
                <h1 class="login-title">Pramuka</h1>
                <h2 class="login-subtitle">UIN Sunan Gunung Djati</h2>
            </div>
            <div class="login-images">
                <img src="assets/images/login-image-1.png" alt="Pramuka Image 1" class="login-img-1">
                <img src="assets/images/login-image-2.png" alt="Pramuka Image 2" class="login-img-2">
            </div>
            <p class="login-motto">Lumaku Sauyunan</p>
        </div>
        
        <!-- Right Section -->
        <div class="login-right">
            <div class="login-form-container">
                <h2 class="login-welcome">SELAMAT DATANG</h2>
                
                <form action="auth/login_process.php" method="POST" class="login-form">
                    <label for="email" class="form-label">Email</label>
                    <div class="form-group">
                        <input type="email" id="email" name="email" class="form-input" placeholder="Email" required>
                    </div>
                    
                    <label for="password" class="form-label">Password</label>
                    <div class="form-group">
                        <input type="password" id="password" name="password" class="form-input form-input-password" placeholder="Password" required>
                    </div>
                    
                    <div class="form-actions">
                        <a href="#" class="forgot-password">Forgot Password</a>
                    </div>
                    
                    <button type="submit" class="btn-login">Login</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>

