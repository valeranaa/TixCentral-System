<?php 
require_once __DIR__ . '/includes/header.php'; 
require_once __DIR__ . '/includes/send-mail.php'; 

$email = $_SESSION['temp_verify_email'] ?? null;
if (!$email) redirect(BASE_URL . '/register.php');

if (isset($_POST['resend_otp'])) {
    $new_otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    $new_expiry = date("Y-m-d H:i:s", strtotime("+15 minutes"));

    $stmt = $mysqli->prepare("UPDATE users SET otp_code = ?, otp_expiry = ? WHERE email = ?");
    $stmt->bind_param('sss', $new_otp, $new_expiry, $email);
    
    if ($stmt->execute()) {
        $subject = "Your New TixCentral Verification Code";
        $msg = "You requested a new code. Your verification code is: <b style='font-size:20px;'>$new_otp</b>";
        
        sendTixEmail($email, "User", $subject, $msg);
        
        set_flash('success', 'A fresh code has been sent to your email.');
        redirect(BASE_URL . '/verify_user.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_otp = post('otp');
    
    $stmt = $mysqli->prepare("SELECT id, CONCAT(first_name, ' ', last_name) AS name FROM users WHERE email = ? AND otp_code = ? AND otp_expiry > NOW()");
    $stmt->bind_param('ss', $email, $user_otp);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user) {
        $mysqli->query("UPDATE users SET is_verified = 1, otp_code = NULL, otp_expiry = NULL WHERE id = " . $user['id']);
        
        $logoUrl = BASE_URL . '/assets/images/logo.png'; 

        $welcomeMessage = "
            <div style='background-color: #f4f4f4; padding: 20px; font-family: sans-serif;'>
                <div style='max-width: 600px; margin: auto; background: white; padding: 40px; text-align: center; border-radius: 10px; border: 1px solid #ddd;'>
                    
                    <div style='margin-bottom: 20px;'>
                        <img src='$logoUrl' alt='TixCentral Logo' style='width: 150px; height: auto;'>
                    </div>

                    <h1 style='color: #333; margin-bottom: 20px;'>Welcome on board, " . htmlspecialchars($user['name']) . "!</h1>
                    <p style='font-size: 16px; color: #555;'>We're happy to see you in the TixCentral Family!</p>
                    <p style='font-size: 16px; color: #555;'>Your account is now fully verified. You can start booking your favorite movies right away.</p>
                    <div style='margin-top: 30px;'>
                        <a href='" . BASE_URL . "/login.php' style='background-color: #dc3545; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold;'>Start Booking Now</a>
                    </div>
                    <br><br>
                    <p style='font-weight: bold; color: #333;'>Happy Movie Watching,<br>TixCentral Team</p>
                </div>
            </div>
        ";

        sendTixEmail($email, $user['name'], "Welcome to TixCentral!", $welcomeMessage);

        $_SESSION['user'] = ['id' => $user['id'], 'name' => $user['name'], 'email' => $email];
        unset($_SESSION['temp_verify_email']);
        
        set_flash('success', 'Account verified! Welcome to TixCentral.');
        redirect(BASE_URL . '/');
    } else {
        set_flash('error', 'Invalid or expired code. Please try again.');
        redirect(BASE_URL . '/verify_user.php'); 
    }
}
?>

<div class="container py-5 text-center" style="max-width:400px;">
    <h2 class="mb-3">Verify Your Account</h2>
    <p class="text-secondary">Please enter the 6-digit code sent to:<br><b><?= htmlspecialchars($email) ?></b></p>
    
    <form method="post" class="mt-4">
        <div class="mb-3">
            <input type="text" name="otp" class="form-control form-control-lg text-center fw-bold" 
                   placeholder="000000" maxlength="6" pattern="\d{6}" required autofocus>
        </div>
        <button class="btn btn-danger btn-lg w-100" type="submit">Verify & Get Started</button>
    </form>

    <div class="mt-4 border-top pt-3">
    <p class="text-muted small mb-1">Didn't get the email?</p>
    <form method="post">
        <button type="submit" name="resend_otp" class="btn btn-link text-danger text-decoration-none fw-bold p-0">
            Resend New Code
        </button>
    </form>
</div>
    
    <div class="mt-4">
        <small class="text-muted">Didn't receive the code? <a href="/draft2/register.php" class="text-danger">Try registering again</a></small>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>