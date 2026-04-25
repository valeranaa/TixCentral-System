<?php require_once __DIR__ . '/includes/header.php'; ?>
<div class="container py-5">
  <div class="mx-auto" style="max-width: 400px;">
    <h1 class="tc-heading">RESET PASSWORD</h1>
    <p class="text-secondary small">Enter your email and we'll send you a reset link.</p>
    
    <form method="post" action="/draft2/api/send_reset.php">
      <div class="mb-3">
        <label class="form-label">EMAIL ADDRESS</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-danger w-100">SEND RESET LINK</button>
    </form>
    
    <div class="mt-3 text-center">
      <a href="/draft2/login.php" class="small text-secondary">BACK TO LOGIN</a>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>