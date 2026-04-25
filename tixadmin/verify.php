<?php 
require_once __DIR__ . '/../draft2/config.php'; 

if (!function_exists('esc')) { function esc($t) { return htmlspecialchars($t); } }

$ref = getv('ref');
$booking = null;
$status_type = 'invalid';

if ($ref) {
    $stmt = $mysqli->prepare("SELECT b.*, m.title, s.show_datetime, 
                             CONCAT(u.first_name, ' ', u.last_name) as customer_name
                             FROM bookings b 
                             JOIN schedules s ON b.schedule_id = s.id 
                             JOIN movies m ON s.movie_id = m.id 
                             JOIN users u ON b.user_id = u.id
                             WHERE b.reference = ?");
    $stmt->bind_param('s', $ref);
    $stmt->execute();
    $booking = $stmt->get_result()->fetch_assoc();

    if ($booking) {
        $seats_res = $mysqli->query("SELECT s.label FROM booking_seats bs JOIN seats s ON s.id=bs.seat_id WHERE bs.booking_id=".$booking['id']);
        $seat_labels = []; while($r = $seats_res->fetch_assoc()) $seat_labels[] = $r['label'];
        $booking['seat_list'] = !empty($seat_labels) ? implode(', ', $seat_labels) : 'N/A';

        if ($booking['status'] === 'CONFIRMED') {
            $mysqli->begin_transaction();
            try {
                $mysqli->query("UPDATE bookings SET status = 'USED' WHERE id = " . $booking['id']);
                $staff = "Staff #1"; 
                $mysqli->query("INSERT INTO ticket_validations (booking_id, staff_name) VALUES (".$booking['id'].", '$staff')");
                $mysqli->commit();
                $status_type = 'success';
            } catch (Exception $e) { $mysqli->rollback(); $status_type = 'error'; }
        } else {
            $status_type = strtolower($booking['status']);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verification Success</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">
    <style>
        body { background-color: #0d1117; color: white; min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; font-family: 'Bebas Neue', sans-serif; padding: 20px; }
        
        .status-header { text-align: center; margin-bottom: 25px; }
        .status-header h2 { font-size: 3rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.80px; }
        .status-subtext { font-size: 1rem; color: #8b949e; font-weight: 500; letter-spacing: 0.80px; }
        
        .ticket-wrapper {
            width: 100%;
            max-width: 600px; 
            background: #161b22;
            border: 1px solid #30363d;
            border-radius: 20px;
            display: flex;
            overflow: hidden;
            position: relative;
        }

        .ticket-stub {
            width: 120px;
            background: #1c2128;
            border-right: 2px dashed #30363d;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        
        .ticket-stub::before, .ticket-stub::after {
            content: ''; position: absolute; right: -11px; width: 22px; height: 22px;
            background: #0d1117; border: 1px solid #30363d; border-radius: 50%;
        }
        .ticket-stub::before { top: -11px; }
        .ticket-stub::after { bottom: -11px; }

        .status-icon-large { font-size: 3.5rem; }

        .ticket-body { flex-grow: 1; padding: 30px; }
        .movie-title { font-size: 2rem; font-weight: 800; line-height: 1.1; margin-bottom: 4px; letter-spacing: 0.80px;}
        .ref-text { color: #8b949e; font-size: 1rem; font-weight: 600; margin-bottom: 25px; letter-spacing: 0.80px; }

        /* The New Grid Arrangement */
        .info-grid { 
            border-top: 1px solid #30363d; 
            padding-top: 20px; 
            display: grid; 
            grid-template-columns: 1fr 1fr; /* Two equal columns */
            gap: 20px 40px; 
        }

        .label { color: #8b949e; font-size: 0.85rem; font-weight: 700; text-transform: uppercase; display: block; margin-bottom: 2px; letter-spacing: 0.80px;}
        .value { color: #f0f6fc; font-size: 0.95rem; font-weight: 600; line-height: 1.2; display: block; letter-spacing: 0.80px;}

        .c-success { color: #3fb950; }
        .c-warning { color: #d29922; }
        .c-danger { color: #f85149; }

        .btn-home { margin-top: 30px; background: #21262d; border: 1px solid #30363d; color: #c9d1d9; border-radius: 12px; padding: 12px 40px; text-decoration: none; font-size: 0.9rem; font-weight: 600; }
    </style>
</head>
<body>

    <div class="status-header">
        <?php if ($status_type === 'success'): ?>
            <h2 class="c-success">Entry Confirmed</h2>
        <?php elseif ($status_type === 'used'): ?>
            <h2 class="c-warning">Already Used</h2>
            <div class="status-subtext">This ticket has been scanned and checked in.</div>
        <?php else: ?>
            <h2 class="c-danger">Verification Failed</h2>
        <?php endif; ?>
    </div>

    <div class="ticket-wrapper">
        <div class="ticket-stub">
            <?php if ($status_type === 'success'): ?>
                <i class="bi bi-check-circle-fill status-icon-large c-success"></i>
            <?php elseif ($status_type === 'used'): ?>
                <i class="bi bi-exclamation-triangle-fill status-icon-large c-warning"></i>
            <?php else: ?>
                <i class="bi bi-x-circle-fill status-icon-large c-danger"></i>
            <?php endif; ?>
        </div>

        <div class="ticket-body">
            <?php if ($booking): ?>
                <div class="movie-title"><?= esc($booking['title']) ?></div>
                <div class="ref-text">REFERENCE: <?= $booking['reference'] ?></div>
                
                <div class="info-grid">
                    <div class="data-left">
                        <div class="mb-3">
                            <span class="label">Name</span>
                            <span class="value"><?= esc($booking['customer_name']) ?></span>
                        </div>
                        <div>
                            <span class="label">Total Amount</span>
                            <span class="value">₱<?= number_format($booking['total_amount'], 2) ?></span>
                        </div>
                    </div>

                    <div class="data-right">
                        <div class="mb-3">
                            <span class="label">Showtime</span>
                            <span class="value"><?= date('M d, Y | g:i A', strtotime($booking['show_datetime'])) ?></span>
                        </div>
                        <div>
                            <span class="label">Seats</span>
                            <span class="value"><?= esc($booking['seat_list']) ?></span>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="movie-title">Invalid Ticket</div>
                <p class="text-secondary">No record found for this reference.</p>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>