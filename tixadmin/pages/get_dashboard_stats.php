<?php
header('Content-Type: application/json');
require_once '../../draft2/config.php'; 

$stats = [
    'total_bookings' => 0,
    'total_users' => 0,
    'checkout_time' => 0, 
    'popular_movies' => [],
    'grossing_movies' => [],
    'sales_data' => [],
    'checkout_bars' => [],
    'sales_views' => [],
    'monthly_total' => 0,
    'yearly_total' => 0,
    'booking_trend' => [], 
    'user_trend' => []
];

if (isset($mysqli) && !$mysqli->connect_errno) {
    
    // 1. Basic Counts
    $stats['total_bookings'] = $mysqli->query("SELECT COUNT(*) FROM bookings")->fetch_row()[0];
    $stats['total_users'] = $mysqli->query("SELECT COUNT(*) FROM users")->fetch_row()[0];

    // 2. Checkout TIme
    $timeRes = $mysqli->query("SELECT AVG(TIMESTAMPDIFF(SECOND, start_time, created_at)) as avg_sec FROM bookings WHERE status = 'CONFIRMED' AND start_time IS NOT NULL");
    if ($timeRes) {
        $timeRow = $timeRes->fetch_assoc();
        $stats['checkout_time'] = $timeRow['avg_sec'] ? round($timeRow['avg_sec']) : 0;
    }

    // 3. Popular Movies
    $pop = $mysqli->query("SELECT m.title, COUNT(b.id) as count FROM movies m INNER JOIN schedules s ON m.id = s.movie_id INNER JOIN bookings b ON s.id = b.schedule_id GROUP BY m.id ORDER BY count DESC LIMIT 5");
    while($row = $pop->fetch_assoc()) $stats['popular_movies'][] = $row;

    // 4. Top Grossing
    $gross = $mysqli->query("SELECT m.title, SUM(b.total_amount) as total FROM movies m INNER JOIN schedules s ON m.id = s.movie_id INNER JOIN bookings b ON s.id = b.schedule_id GROUP BY m.id ORDER BY total DESC LIMIT 5");
    while($row = $gross->fetch_assoc()) $stats['grossing_movies'][] = $row;

    // 5. Sales & Views
    $sales_views = [];
    for ($i = 5; $i >= 0; $i--) {
        $monthNum = date('n', strtotime("-$i months"));
        $monthName = date('M', strtotime("-$i months"));
        $sQuery = $mysqli->query("SELECT SUM(total_amount) as total FROM bookings WHERE status='CONFIRMED' AND MONTH(created_at) = $monthNum");
        $salesAmt = $sQuery->fetch_assoc()['total'] ?? 0;
        $vQuery = $mysqli->query("SELECT COUNT(*) as total FROM bookings WHERE MONTH(created_at) = $monthNum");
        $viewsCount = $vQuery->fetch_assoc()['total'] ?? 0;
        $sales_views[] = ['month' => $monthName, 'sales' => (float)$salesAmt, 'views' => (int)$viewsCount];
    }
    $stats['sales_views'] = $sales_views;

    // 6. Revenue Total
    $stats['monthly_total'] = $mysqli->query("SELECT SUM(total_amount) FROM bookings WHERE status='CONFIRMED' AND MONTH(created_at) = MONTH(NOW())")->fetch_row()[0] ?? 0;
    $stats['yearly_total'] = $mysqli->query("SELECT SUM(total_amount) FROM bookings WHERE status='CONFIRMED' AND YEAR(created_at) = YEAR(NOW())")->fetch_row()[0] ?? 0;

    // 7. Booking Trend (Last 7 Days)
$booking_trend = [];
$booking_dates = []; 

for ($i = 6; $i >= 0; $i--) {
    $dateTimestamp = strtotime("-$i days");
    $dateDb = date('Y-m-d', $dateTimestamp);    
    $dateLabel = date('M d', $dateTimestamp); 
    
    $res = $mysqli->query("SELECT COUNT(*) FROM bookings WHERE DATE(created_at) = '$dateDb'");
    $count = (int)$res->fetch_row()[0];
    
    $booking_trend[] = $count;
    $booking_dates[] = $dateLabel; 
}

$stats['booking_trend'] = $booking_trend;
$stats['booking_dates'] = $booking_dates;

// 8. User Registration Trend (Last 3 Months)
$user_trend = [];
$user_months = []; 
for ($i = 2; $i >= 0; $i--) { 
    $time = strtotime("-$i months");
    $monthName = date('M', $time); 
    $monthNum = date('n', $time);
    $yearNum = date('Y', $time);
    
    $res = $mysqli->query("SELECT COUNT(*) FROM users WHERE MONTH(created_at) = $monthNum AND YEAR(created_at) = $yearNum");
    
    $user_trend[] = (int)$res->fetch_row()[0];
    $user_months[] = $monthName; 
}
$stats['user_trend'] = $user_trend;
$stats['user_months'] = $user_months;

}

echo json_encode($stats);