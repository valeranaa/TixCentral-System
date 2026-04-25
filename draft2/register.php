<?php require_once __DIR__ . '/includes/header.php'; ?>
<?php
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $first = trim(post('first_name',''));
  $last  = trim(post('last_name',''));
  $name  = trim($first . ' ' . $last);
  $email = strtolower(trim(post('email','')));
  $pass  = post('password','');
  $conf  = post('confirm_password','');

  if ($pass !== $conf) { 
    set_flash('error','Passwords do not match.'); 
    redirect('/draft2/register.php'); 
  }

  if (!$first || !$last || !$email || !$pass || !$conf) { set_flash('error','All fields are required.'); redirect('/draft2/register.php'); }
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { set_flash('error','Invalid email.'); redirect('/draft2/register.php'); }
  $hash = password_hash($pass, PASSWORD_DEFAULT);

  try {
    $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    $expiry = date("Y-m-d H:i:s", strtotime("+15 minutes"));

    $sql = "INSERT INTO users (first_name, last_name, email, password_hash, otp_code, otp_expiry) VALUES (?,?,?,?,?,?)";
    $stmt = $mysqli->prepare($sql);
    
    $stmt->bind_param('ssssss', $first, $last, $email, $hash, $otp, $expiry); 
    $stmt->execute();

    $_SESSION['temp_verify_email'] = $email;

    require_once __DIR__ . '/includes/send-mail.php';
    $subject = "Verify your TixCentral Account";
    $msg = "Hi $first, your verification code is: <b style='font-size:20px;'>$otp</b>";
    sendTixEmail($email, "$first $last", $subject, $msg);

    redirect(BASE_URL . '/verify_user.php');
  }
  
  catch (Throwable $e) {
  set_flash('error', 'Debug Error: ' . $e->getMessage()); 
  redirect(BASE_URL . '/register.php'); 
}
}
?>
<div class="container py-5" style="max-width:520px;">
  <h1 class="tc-heading mb-3">Sign Up</h1>
  <form method="post">
    <div class="row">
      <div class="mb-3 col-md-6">
        <label class="form-label">First Name</label>
        <input type="text" class="form-control" name="first_name" required autocomplete="given-name">
      </div>
      <div class="mb-3 col-md-6">
        <label class="form-label">Surname</label>
        <input type="text" class="form-control" name="last_name" required autocomplete="family-name">
      </div>
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" class="form-control" name="email" required autocomplete="email">
    </div>
    <div class="mb-3">
      <label class="form-label">Password</label>
      <input type="password" class="form-control" name="password" required minlength="8" autocomplete="new-password">
    </div>
    <div class="mb-3">
        <label class="form-label">Confirm Password</label>
        <input type="password" class="form-control" name="confirm_password" required minlength="8" autocomplete="new-password">
    </div>
    <button class="btn btn-danger w-100" type="submit">Create Account</button>
  </form>
  <div class="mt-3 text-secondary">Already have an account? <a href="/draft2/login.php">Login</a></div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
