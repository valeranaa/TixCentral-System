<?php
require_once __DIR__ . '/../../draft2/config.php'; 

header('Content-Type: application/json');

try {
$sql = "SELECT 
            b.id, 
            b.reference,
            m.title AS movie, 
            m.poster_path,
            CONCAT(u.first_name, ' ', u.last_name) AS user,
            br.name AS cinema,
            DATE_FORMAT(s.show_datetime, '%b %d, %Y %h:%i %p') AS startAt,
            b.total_amount AS total,
            b.status,
            v.scan_time,
            v.staff_name,
            (SELECT GROUP_CONCAT(s_label.label SEPARATOR ', ') 
             FROM booking_seats bs
             JOIN seats s_label ON bs.seat_id = s_label.id 
             WHERE bs.booking_id = b.id) AS seats
        FROM bookings b
        JOIN schedules s ON b.schedule_id = s.id
        JOIN movies m ON s.movie_id = m.id
        JOIN branches br ON s.branch_id = br.id
        JOIN users u ON b.user_id = u.id
        LEFT JOIN ticket_validations v ON b.id = v.booking_id
        ORDER BY b.id DESC";

    $result = $mysqli->query($sql);

    if (!$result) {
        throw new Exception($mysqli->error);
    }

    $reservations = [];
    while ($row = $result->fetch_assoc()) {
        $reservations[] = $row;
    }

    echo json_encode(["status" => "success", "data" => $reservations]);
    
} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
?>