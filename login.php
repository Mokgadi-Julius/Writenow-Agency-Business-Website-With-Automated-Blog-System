<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Writenow Agency</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    <link href="css/login.css" rel="stylesheet">
</head>
<body>
    <!-- Background with particles -->
    <div class="background">
        <div class="gradient-bg"></div>
        <div class="particles" id="particles"></div>
    </div>

    <!-- Login Container -->
    <div class="login-container">
        <div class="brand">
            <i class="fas fa-shield-alt brand-icon"></i>
            <h2>Admin Portal</h2>
        </div>
        
        <form id="loginForm">
            <div class="input-group">
                <input type="text" id="username" name="username" required autocomplete="username">
                <label for="username">Username</label>
                <i class="fas fa-user"></i>
            </div>

            <div class="input-group">
                <input type="password" id="password" name="password" required autocomplete="current-password">
                <label for="password">Password</label>
                <i class="fas fa-lock"></i>
                <i class="fas fa-eye toggle-password" id="togglePassword"></i>
            </div>

            <div class="options">
                <label class="remember-me">
                    <input type="checkbox" id="remember" name="remember">
                    <span>Remember me</span>
                </label>
                <a href="#" class="forgot-password">Forgot Password?</a>
            </div>

            <button type="submit">
                <span class="button-text">Login</span>
                <div class="spinner"></div>
                <div class="button-shine"></div>
            </button>
        </form>

        <div id="loginMessage" class="alert"></div>
    </div>

    <script src="js/login.js"></script>
</body>
</html>