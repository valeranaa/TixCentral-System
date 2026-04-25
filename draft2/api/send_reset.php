<?php
// 1. Include your core files
require_once __DIR__ . '/../includes/auth.php'; // For DB connection
require_once __DIR__ . '/../includes/send-mail.php'; // Reuse your OTP email function

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));

    if (!$email) {
        set_flash('error', 'Please enter your email address.');
        redirect('/draft2/forgot_password.php');
    }

    // 2. Check if user exists
    $stmt = $mysqli->prepare("SELECT id, CONCAT(first_name, ' ', last_name) AS name FROM users WHERE email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user) {
        // 3. Create a secure token and expiry (1 hour from now)
        $token = bin2hex(random_bytes(32));
        $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));

        // 4. Update the user record with the reset token
        $update = $mysqli->prepare("UPDATE users SET reset_token = ?, reset_expiry = ? WHERE id = ?");
        $update->bind_param('ssi', $token, $expiry, $user['id']);
        $update->execute();

        // 5. Send the email
        $reset_link = "http://localhost/draft2/reset_password.php?token=" . $token;
        $subject = "Reset Your TixCentral Password";
        $msg = "
            <div style='font-family: sans-serif;'>
                <h2>Password Reset Request</h2>
                <p>Hi " . htmlspecialchars($user['name']) . ",</p>
                <p>We received a request to reset your password. Click the button below to proceed:</p>
                <a href='$reset_link' style='background:#e50914; color:white; padding:10px 20px; text-decoration:none; border-radius:5px; display:inline-block;'>RESET PASSWORD</a>
                <p style='margin-top:20px; color:#666; font-size:12px;'>This link will expire in 1 hour. If you didn't request this, you can ignore this email.</p>
            </div>";

        sendTixEmail($email, $user['name'], $subject, $msg);
    }

    // 6. Security Trick: Always show success even if the email doesn't exist
    // This prevents hackers from "guessing" which emails are registered.
    set_flash('success', 'If that email is in our system, a reset link has been sent!');
    redirect('/draft2/login.php');
}