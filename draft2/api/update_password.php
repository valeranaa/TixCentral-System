<?php
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // 1. Basic Validation
    if (empty($password) || $password !== $confirm_password) {
        set_flash('error', 'Passwords do not match or are empty.');
        redirect("/draft2/reset_password.php?token=" . $token);
    }

    if (strlen($password) < 8) {
        set_flash('error', 'Password must be at least 8 characters long.');
        redirect("/draft2/reset_password.php?token=" . $token);
    }

    // 2. Verify token again for security
    $stmt = $mysqli->prepare("SELECT id FROM users WHERE reset_token = ? AND reset_expiry > NOW()");
    $stmt->bind_param('s', $token);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user) {
        // 3. Hash the new password
        $new_hash = password_hash($password, PASSWORD_DEFAULT);

        // 4. Update password and CLEAR the token so it can't be used again
        $update = $mysqli->prepare("UPDATE users SET password_hash = ?, reset_token = NULL, reset_expiry = NULL WHERE id = ?");
        $update->bind_param('si', $new_hash, $user['id']);
        
        if ($update->execute()) {
            set_flash('success', 'Password updated successfully! You can now log in.');
            redirect('/draft2/login.php');
        } else {
            set_flash('error', 'Something went wrong. Please try again.');
            redirect("/draft2/reset_password.php?token=" . $token);
        }
    } else {
        set_flash('error', 'Invalid or expired session.');
        redirect('/draft2/forgot_password.php');
    }
}