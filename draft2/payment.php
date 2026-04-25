<?php require_once __DIR__ . '/includes/header.php'; require_once __DIR__ . '/includes/auth.php'; require_login('/draft2/payment.php'); ?>
<?php
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['schedule_id']) && isset($_POST['selected_seats']) && !isset($_POST['action'])) {
  $schedule_id = (int)$_POST['schedule_id'];
  $seat_ids = array_values(array_filter(array_map('intval', array_filter(explode(',', $_POST['selected_seats'])))));
  if ($schedule_id <= 0 || count($seat_ids) === 0) { set_flash('error','Please select seats.'); redirect('/draft2/now_showing.php'); }
  $sched = $mysqli->query("SELECT s.*, m.title, b.name AS branch_name FROM schedules s JOIN movies m ON m.id=s.movie_id JOIN branches b ON b.id=s.branch_id WHERE s.id=$schedule_id")->fetch_assoc();
  if (!$sched) { set_flash('error','Invalid schedule.'); redirect('/draft2/now_showing.php'); }
  $_SESSION['pending_booking'] = ['schedule_id'=>$schedule_id,'seat_ids'=>$seat_ids];
}

if ($_SERVER['REQUEST_METHOD']==='POST' && post('action')==='pay') {
  $pb = $_SESSION['pending_booking'] ?? null;
  if (!$pb) { set_flash('error','Session expired.'); redirect('/draft2/now_showing.php'); }
  
  $schedule_id = (int)$pb['schedule_id'];
  $seat_ids = $pb['seat_ids'];
  $method = 'MAYA'; 
  $mobile = preg_replace('/\D+/', '', post('maya_mobile') ?? '');
  $details_masked = 'MAYA ****' . substr($mobile, -4);

  $sched = $mysqli->query("SELECT * FROM schedules WHERE id=$schedule_id")->fetch_assoc();
  $total = (float)$sched['price'] * count($seat_ids);

  $mysqli->begin_transaction();
  try {
    $in = implode(',', array_map('intval',$seat_ids));
    $q = $mysqli->query("SELECT bs.seat_id FROM booking_seats bs JOIN bookings b ON b.id=bs.booking_id WHERE b.schedule_id=$schedule_id AND b.status='CONFIRMED' AND bs.seat_id IN ($in) FOR UPDATE");

    if ($q->num_rows > 0) {
      $mysqli->rollback();
      set_flash('error','Seats no longer available.');
      redirect('/draft2/book.php?schedule_id='.$schedule_id);
    }

    $ref = rand_ref(10);
    $start_time = $_SESSION['booking_start_time'] ?? date('Y-m-d H:i:s');
    
    $stmt = $mysqli->prepare("INSERT INTO bookings (user_id, start_time, schedule_id, reference, total_amount, status) VALUES (?,?,?,?,?, 'CONFIRMED')");
    $uid = current_user()['id'];
    $stmt->bind_param('isssd', $uid, $start_time, $schedule_id, $ref, $total);
    $stmt->execute();
    $booking_id = $stmt->insert_id;

    $ins = $mysqli->prepare("INSERT INTO booking_seats (booking_id, seat_id) VALUES (?,?)");
    foreach($seat_ids as $sid) {
      $ins->bind_param('ii', $booking_id, $sid);
      $ins->execute();
    }

    $pm = $mysqli->prepare("INSERT INTO payments (booking_id, method, details_masked, amount, status) VALUES (?,?,?,?, 'PAID')");
    $pm->bind_param('issd', $booking_id, $method, $details_masked, $total);
    $pm->execute();

    $mysqli->commit();
    unset($_SESSION['pending_booking'], $_SESSION['booking_start_time']);
    redirect('/draft2/confirm.php?ref='.$ref);
  } catch (Throwable $e) {
    $mysqli->rollback();
    set_flash('error','Payment failed.');
    redirect('/draft2/payment.php');
  }
}

$pb = $_SESSION['pending_booking'] ?? null;
if (!$pb) { redirect('/draft2/now_showing.php'); }
$sched = $mysqli->query("SELECT s.*, m.title, b.name AS branch_name FROM schedules s JOIN movies m ON m.id=s.movie_id JOIN branches b ON b.id=s.branch_id WHERE s.id=".(int)$pb['schedule_id'])->fetch_assoc();
$seat_labels = [];
$in = implode(',', array_map('intval',$pb['seat_ids']));
$res = $mysqli->query("SELECT label FROM seats WHERE id IN ($in) ORDER BY row_char, col_number");
while($r = $res->fetch_assoc()) $seat_labels[] = $r['label'];
$total = (float)$sched['price'] * count($pb['seat_ids']);
?>

<div class="container py-4">
  <h1 class="tc-heading mb-3">Payment</h1>
  <div class="row g-4">
    <div class="col-lg-7">
      <div class="card bg-dark border-secondary">
        <div class="card-body">
          <h5 class="card-title">Choose Payment Method</h5>
          <form id="main-payment-form" method="post" action="/draft2/payment.php">
            <input type="hidden" name="action" value="pay">
            
            <div class="mb-3">
              <label class="form-label">Payment Method</label>
              <select name="method" class="form-select bg-dark text-white border-secondary" disabled>
                <option value="MAYA">MAYA</option>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Registered Mobile Number</label>
              <input type="tel" name="maya_mobile" id="maya_mobile" class="form-control" placeholder="09XXXXXXXXX" required>
            </div>

            <a class="btn btn-outline-light mt-3 me-2" href="/draft2/book.php?schedule_id=<?=$sched['id']?>">Cancel</a>
            <button class="btn btn-danger mt-3" type="button" onclick="showMayaAuth()">Pay <?=price_format($total)?></button>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="card bg-dark border-secondary">
        <div class="card-body">
          <h5 class="card-title">Booking Summary</h5>
          <ul class="list-unstyled small text-secondary">
            <li>Movie: <span class="text-white"><?=esc($sched['title'])?></span></li>
            <li>Branch: <span class="text-white"><?=esc($sched['branch_name'])?></span></li>
            <li>Showtime: <span class="text-white"><?=date('M d, Y g:i A', strtotime($sched['show_datetime']))?></span></li>
            <li>Seats: <span class="text-white"><?=esc(implode(', ', $seat_labels))?></span></li>
            <li>Price per seat: <span class="text-white"><?=price_format($sched['price'])?></span></li>
            <li>Total: <span class="text-white"><?=price_format($total)?></span></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="mayaAuthModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content bg-dark border-secondary text-white">
      <div class="modal-header border-secondary">
        <h5 class="modal-title tc-heading">Maya Secure Checkout</h5>
      </div>
      <div class="modal-body text-center py-4">
        <div id="otp-input-section">
          <p>We sent a 6-digit code to your mobile number. Enter it below to authorize payment of <strong><?=price_format($total)?></strong>.</p>
          <input type="text" id="otp_code" class="form-control form-control-lg text-center mb-3" placeholder="000000" maxlength="6" style="letter-spacing: 10px; font-size: 2rem;">
          <div id="otp-error" class="text-danger small mb-3" style="display:none;">Invalid code. Please try again.</div>
          <button class="btn btn-danger w-100 py-2" onclick="verifyOTP()">Verify & Confirm</button>
        </div>
        
        <div id="processing-section" style="display:none;">
          <div class="spinner-border text-danger mb-3" role="status"></div>
          <h5>Processing Transaction...</h5>
          <p class="text-secondary small">Please do not close this window.</p>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
function showMayaAuth() {
    const mobile = document.getElementById('maya_mobile').value;
    
    if(!/^09\d{9}$/.test(mobile)) {
        alert("Please enter a valid Maya mobile number (09XXXXXXXXX).");
        return;
    }

    const modalElement = document.getElementById('mayaAuthModal');
    const authModal = new bootstrap.Modal(modalElement);
    authModal.show();
}

function verifyOTP() {
    const code = document.getElementById('otp_code').value;
    const errorDiv = document.getElementById('otp-error');
    
    if (code === "123456") {
        errorDiv.style.display = "none";
        document.getElementById('otp-input-section').style.display = "none";
        document.getElementById('processing-section').style.display = "block";
        
        setTimeout(() => {
            document.getElementById('main-payment-form').submit();
        }, 2000);
    } else {
        errorDiv.style.display = "block";
        document.getElementById('otp_code').value = "";
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>