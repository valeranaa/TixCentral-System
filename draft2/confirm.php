<?php require_once __DIR__ . '/includes/header.php'; require_once __DIR__ . '/includes/auth.php'; require_login('/draft2/confirm.php'.(isset($_SERVER['QUERY_STRING'])?'?'.$_SERVER['QUERY_STRING']:'')); ?><?php
$ref = getv('ref');
if (!$ref) { set_flash('error','Invalid reference.'); redirect('/draft2/'); }

$stmt = $mysqli->prepare("SELECT b.*, s.show_datetime, s.price, m.title, b2.name AS branch_name, p.method, p.details_masked
  FROM bookings b
  JOIN schedules s ON s.id=b.schedule_id
  JOIN movies m ON m.id=s.movie_id
  JOIN branches b2 ON b2.id=s.branch_id
  LEFT JOIN payments p ON p.booking_id=b.id
  WHERE b.reference=? AND b.user_id=?");

$uid = current_user()['id'];
$user = current_user();

$stmt->bind_param('si', $ref, $uid); $stmt->execute(); $booking = $stmt->get_result()->fetch_assoc();
if (!$booking) { set_flash('error','Reference not found.'); redirect('/draft2/'); }
$seats = $mysqli->query("SELECT label FROM booking_seats bs JOIN seats s ON s.id=bs.seat_id WHERE bs.booking_id=".$booking['id']." ORDER BY s.row_char, s.col_number");
$seat_labels=[]; while($r=$seats->fetch_assoc()) $seat_labels[]=$r['label'];
$status = $booking['status'];
$isCancelled = ($status === 'CANCELLED');
?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

<div class="container py-5 text-center">
  <div class="mb-3">
    <?php if ($isCancelled): ?>
      <span class="badge bg-danger">Booking Cancelled</span>
    <?php elseif ($status === 'CONFIRMED'): ?>
      <span class="badge bg-success">Payment Successful</span>
    <?php else: ?>
      <span class="badge bg-secondary"><?=esc($status)?></span>
    <?php endif; ?>
  </div>
  <h1 class="tc-heading"><?= $isCancelled ? 'Booking Cancelled' : 'Booking Confirmed' ?></h1>
  <?php if ($isCancelled): ?>
    <p class="text-secondary">Your booking has been cancelled. Refund will be processed within 3–5 business days.</p>
  <?php else: ?>
    <p class="text-secondary">Thank you! Your tickets have been booked.</p>
  <?php endif; ?>
  <div class="card bg-dark border-secondary mx-auto" style="max-width:700px;">
    <div class="card-body text-start">
      <div class="row">
        <div class="col-md-6">
          <div><strong>Reference:</strong> <?=$booking['reference']?></div>
          <div><strong>Movie:</strong> <?=esc($booking['title'])?></div>
          <div><strong>Branch:</strong> <?=esc($booking['branch_name'])?></div>
          <div><strong>Showtime:</strong> <?=date('M d, Y g:i A', strtotime($booking['show_datetime']))?></div>
        </div>
        <div class="col-md-6">
          <div><strong>Seats:</strong> <?=esc(implode(', ', $seat_labels))?></div>
          <div><strong>Status:</strong> <?=esc($status)?></div>
          <div><strong>Payment:</strong> <?=esc($booking['method'])?></div>
          <div><strong>Details:</strong> <?=esc($booking['details_masked'])?></div>
          <div><strong>Total:</strong> <?=price_format($booking['total_amount'])?></div>
        </div>
      </div>
      <?php if ($isCancelled): ?>
        <div class="mt-3 small text-danger">Seats released. You may rebook another schedule.</div>
      <?php endif; ?>
    </div>
  </div>
  <div class="mt-4 d-flex justify-content-center gap-2">
    <a class="btn btn-outline-secondary" href="/draft2/history.php">Back to Booking History</a>
    <?php if (!$isCancelled): ?>
        <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#ticketModal">Show QR Code</button>
    <?php endif; ?>
</div>
</div>

<div class="modal fade" id="ticketModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0" style="background-color: #1a1717 !important;">
      <div class="modal-body p-0">
        
        <div id="downloadableTicket" class="ticket-container" style="background-color: #1a1717;">
          <div class="ticket-body d-flex flex-column flex-md-row">
              
              <div class="ticket-qr p-4 text-center d-flex flex-column justify-content-center align-items-center">
                  <h6 class="mb-3 text-muted" style="font-size: 0.7rem; letter-spacing: 1px;">QR CODE</h6>
                  
                  <?php 
                    $my_pc_ip = '10.100.201.119';

                    $verify_link = "http://" . $my_pc_ip . "/tixadmin/verify.php?ref=" . $booking['reference'];
                  ?>

                  <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=<?= urlencode($verify_link) ?>&color=fff&bgcolor=1a1717" alt="QR Code" class="img-fluid" crossorigin="anonymous">
                  
                  <small class="text-secondary mt-3" style="font-size: 0.6rem; letter-spacing: 2px;">SCAN AT CINEMA</small>
              </div>

              <div class="ticket-divider d-none d-md-block"></div>

              <div class="ticket-info p-4 flex-grow-1 position-relative">
                  <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal"></button>
                  <h2 class="tc-heading text-white mb-0" style="font-size: 2.2rem;"><?= esc($booking['title']) ?></h2>
                  <hr class="border-secondary my-3">
                  <div class="row g-3">
                      <div class="col-6 text-start">
                          <div class="mb-3">
                              <small class="text-muted d-block">NAME:</small>
                              <span class="text-white"><?= esc($user['name'] ?? 'VALUED GUEST') ?></span>
                          </div>
                          <div class="mb-3">
                              <small class="text-muted d-block">BRANCH:</small>
                              <span class="text-white"><?= esc($booking['branch_name']) ?></span>
                          </div>
                          <div>
                              <small class="text-muted d-block">TICKET SEAT:</small>
                              <span class="ticket-seat-text"><?= esc(implode(', ', $seat_labels)) ?></span>
                          </div>
                      </div>
                      <div class="col-6" style="padding-left: 40px;">
                          <div class="mb-3">
                              <small class="text-muted d-block">RESERVATION DATE:</small>
                              <span class="text-white"><?= date('M d, Y', strtotime($booking['show_datetime'])) ?></span>
                          </div>
                          <div>
                              <small class="text-muted d-block">SHOWTIME:</small>
                              <span class="text-white"><?= date('g:i A', strtotime($booking['show_datetime'])) ?></span>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
        </div> <div class="text-center mt-3 pb-4">
            <button class="btn btn-danger px-5" id="downloadBtn" onclick="downloadTicket()">Download Ticket</button>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
function downloadTicket() {
    const ticket = document.getElementById('downloadableTicket');
    const btn = document.getElementById('downloadBtn');
    
    btn.innerText = "Generating...";
    btn.disabled = true;

    html2canvas(ticket, {
        backgroundColor: "#1a1717",
        useCORS: true, 
        scale: 2 
    }).then(canvas => {
        const link = document.createElement('a');
        link.download = 'TixCentral-Ticket-<?= $booking['reference'] ?>.png';
        link.href = canvas.toDataURL("image/png");
        link.click();
        
        btn.innerText = "Download Ticket";
        btn.disabled = false;
    });
}
</script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>