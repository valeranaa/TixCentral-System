<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>TIXCENTRAL - Admin Login</title>
    <link rel="stylesheet" href="auth.css" />
</head>
<body class="auth-body">
    <div class="auth-container">
        <div class="auth-box">
            <div class="auth-header">
                <img src="img/logo.png" alt="TIXCENTRAL" class="auth-logo" onerror="this.textContent='TIXCENTRAL'" />
            </div>

            <h1 class="auth-title">LOGIN</h1>

            <div class="auth-error" id="errorMessage" style="display: none;">
                <span>●</span> <span id="errorText"></span>
            </div>

            <form class="auth-form" id="loginForm">
                <div class="auth-field">
                    <label class="auth-label">EMAIL</label>
                    <input 
                        type="email" 
                        id="emailInput"
                        name="email" 
                        class="auth-input" 
                        placeholder="Enter your email"
                        required
                        autofocus
                    />
                </div>

                <div class="auth-field">
                    <label class="auth-label">PASSWORD</label>
                    <input 
                        type="password" 
                        id="passwordInput"
                        name="password" 
                        class="auth-input" 
                        placeholder="Enter your password"
                        required
                    />
                </div>

                <button type="submit" class="auth-button">LOGIN</button>
            </form>

            <div class="auth-footer">
                <p class="auth-hint">Demo credentials: admin@tixcentral.com / admin123</p>
            </div>
        </div>
    </div>

    <script src="auth-login.js"></script>
</body>
</html>