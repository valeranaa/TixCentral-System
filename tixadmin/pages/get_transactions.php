<?php
require_once __DIR__ . '/../../draft2/config.php'; 
header('Content-Type: application/json');

try {
    $sql = "SELECT 
                b.reference AS ticket_id, 
                CONCAT(u.first_name, ' ', u.last_name) AS customer,
                DATE_FORMAT(COALESCE(p.created_at, b.created_at), '%b %d, %Y %h:%i %p') AS date_time,
                COALESCE(p.method, 'PENDING') AS payment_method,
                TRIM(REPLACE(REPLACE(m.title, '\r', ''), '\n', '')) AS movie_name,
                COALESCE(p.amount, b.total_amount) AS amount,
                COALESCE(p.status, b.status) AS status
            FROM bookings b
            INNER JOIN users u ON b.user_id = u.id
            INNER JOIN schedules s ON b.schedule_id = s.id
            INNER JOIN movies m ON s.movie_id = m.id
            LEFT JOIN payments p ON b.id = p.booking_id
            ORDER BY b.created_at DESC";

    $result = $mysqli->query($sql);
    $transactions = [];
    while ($row = $result->fetch_assoc()) {
        $transactions[] = $row;
    }
    echo json_encode(["status" => "success", "data" => $transactions]);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>