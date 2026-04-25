<?php require_once __DIR__ . '/includes/header.php'; ?>
<?php
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $email = strtolower(trim(post('email','')));
  $pass = post('password','');
  if (!$email || !$pass) {
    set_flash('error','Enter email and password.');
    redirect('/draft2/login.php');
  }
  $stmt = $mysqli->prepare("SELECT *, CONCAT(first_name, ' ', last_name) AS name FROM users WHERE email=?");
  $stmt->bind_param('s', $email); $stmt->execute();
  $u = $stmt->get_result()->fetch_assoc();
  if ($u && password_verify($pass, $u['password_hash'])) {

    if (isset($u['is_verified']) && $u['is_verified'] == 0) {
      
      $new_otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
      $new_expiry = date("Y-m-d H:i:s", strtotime("+15 minutes"));

      $stmt = $mysqli->prepare("UPDATE users SET otp_code = ?, otp_expiry = ? WHERE id = ?");
      $stmt->bind_param('ssi', $new_otp, $new_expiry, $u['id']);
      $stmt->execute();

      require_once __DIR__ . '/includes/send-mail.php';
      $subject = "Verify your TixCentral Account";
      $msg = "It looks like you're trying to log in! Your verification code is: <b style='font-size:20px;'>$new_otp</b>";
      sendTixEmail($u['email'], $u['name'], $subject, $msg);

      $_SESSION['temp_verify_email'] = $u['email']; 
      set_flash('error', 'Account not verified. A new code has been sent to your email.');
      redirect('/draft2/verify_user.php');
    }

    $_SESSION['user'] = ['id'=>$u['id'], 'name'=>$u['name'], 'email'=>$u['email']];
    $to = $_SESSION['return_to'] ?? '/draft2/';
    unset($_SESSION['return_to']);
    redirect($to);
  } else {
    set_flash('error','Invalid credentials.');
    redirect('/draft2/login.php');
  }
}
?>
<div class="container py-5" style="max-width:520px;">
  <h1 class="tc-heading mb-3">Login</h1>
  <form method="post">
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" class="form-control" name="email" required>
    </div>
    <div class="mb-3">
  <label class="form-label">PASSWORD</label>
  <input type="password" name="password" class="form-control">
  <div class="text-end mt-1">
    <a href="/draft2/forgot_password.php" class="small text-secondary">FORGOT PASSWORD?</a>
  </div>
</div>
    <button class="btn btn-danger w-100" type="submit">Login</button>
  </form>
  <div class="mt-3 text-secondary">No account? <a href="/draft2/register.php">Sign up</a></div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
