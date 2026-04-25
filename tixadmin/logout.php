<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>TIXCENTRAL - Logging Out</title>
    <link rel="stylesheet" href="auth.css" />
</head>
<body class="auth-body">
    <div class="auth-container">
        <div class="auth-box">
            <div class="auth-header">
                <img src="pics/logo.png" alt="TIXCENTRAL" class="auth-logo" onerror="this.textContent='TIXCENTRAL'" />
            </div>

            <h1 class="auth-title">LOGGED OUT</h1>

            <div class="logout-message">
                <p>You have been successfully logged out.</p>
                <p>Redirecting to login page...</p>
            </div>

            <a href="login.html" class="auth-button" style="text-align: center; text-decoration: none; display: flex; align-items: center; justify-content: center;">
                BACK TO LOGIN
            </a>
        </div>
    </div>

    <script>
        setTimeout(() => {
            window.location.href = 'login.html';
        }, 3000);
    </script>
</body>
</html>