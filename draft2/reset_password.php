<?php 
require_once __DIR__ . '/includes/header.php'; 

$token = $_GET['token'] ?? '';

$stmt = $mysqli->prepare("SELECT id FROM users WHERE reset_token = ? AND reset_expiry > NOW()");
$stmt->bind_param('s', $token);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    set_flash('error', 'This reset link is invalid or has expired.');
    redirect('/draft2/forgot_password.php');
}
?>

<div class="container py-5" style="max-width:450px;">
    <h1 class="tc-heading mb-3">Create New Password</h1>
    <p class="text-secondary small">Please enter your new secure password below.</p>

    <form method="post" action="/draft2/api/update_password.php">
        <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
        
        <div class="mb-3">
            <label class="form-label">New Password</label>
            <input type="password" name="password" class="form-control" required minlength="8">
        </div>
        
        <div class="mb-3">
            <label class="form-label">Confirm New Password</label>
            <input type="password" name="confirm_password" class="form-control" required minlength="8">
        </div>

        <button type="submit" class="btn btn-danger w-100">Update Password</button>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>