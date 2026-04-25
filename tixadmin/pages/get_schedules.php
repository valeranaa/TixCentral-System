<?php
require_once __DIR__ . '/../../draft2/config.php';
header('Content-Type: application/json');

if (isset($_GET['movie_id'])) {
    $movieId = intval($_GET['movie_id']);
    
    $query = "SELECT DATE(show_datetime) as show_date, TIME_FORMAT(show_datetime, '%h:%i %p') as show_time 
              FROM schedules 
              WHERE movie_id = ? 
              ORDER BY show_datetime ASC";
              
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("i", $movieId);
    $stmt->execute();
    $result = $stmt->get_result();

    $schedules = [];
    while ($row = $result->fetch_assoc()) {
        $date = $row['show_date'];
        $time = $row['show_time'];
        
        if (!isset($schedules[$date])) {
            $schedules[$date] = [];
        }
        $schedules[$date][] = $time;
    }

    echo json_encode($schedules);
}