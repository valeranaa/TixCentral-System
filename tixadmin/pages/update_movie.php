<?php
require_once __DIR__ . '/../../draft2/config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['movieId']) ? intval($_POST['movieId']) : 0;
    
    if ($id === 0) {
        echo json_encode(["status" => "error", "message" => "Invalid Movie ID"]);
        exit;
    }

    $title = strtoupper($_POST['title']);
    $synopsis = $_POST['description'];
    $genre = $_POST['genre'];
    $runtime = intval($_POST['duration']);
    $releaseDate = isset($_POST['releaseDate']) ? $_POST['releaseDate'] : null;

$mysqli->begin_transaction();

try {

$stmt = $mysqli->prepare("UPDATE movies SET title=?, synopsis=?, genre=?, runtime_minutes=?, release_date=? WHERE id=?");
$stmt->bind_param("sssisi", $title, $synopsis, $genre, $runtime, $releaseDate, $id);    $stmt->execute();

        $deleteStmt = $mysqli->prepare("DELETE FROM schedules WHERE movie_id = ?");
        $deleteStmt->bind_param("i", $id);
        $deleteStmt->execute();

        if (isset($_POST['sch_dates']) && is_array($_POST['sch_dates'])) {
            $schedStmt = $mysqli->prepare("INSERT INTO schedules (movie_id, branch_id, show_datetime) VALUES (?, ?, ?)");
            $felizBranchId = 1; 
            
            $groupKeys = array_keys($_POST['sch_times'] ?? []);

            foreach ($_POST['sch_dates'] as $index => $date) {
                if (empty($date)) continue;

                $currentGroupKey = $groupKeys[$index] ?? null;

                if ($currentGroupKey && isset($_POST['sch_times'][$currentGroupKey])) {
                    foreach ($_POST['sch_times'][$currentGroupKey] as $time) {
                        $fullDatetime = date("Y-m-d H:i:s", strtotime("$date $time"));
                        
                        $schedStmt->bind_param("iis", $id, $felizBranchId, $fullDatetime);
                        $schedStmt->execute();
                    }
                }
            }
        }

        $mysqli->commit();
        echo json_encode(["status" => "success"]);

    } catch (Exception $e) {
        $mysqli->rollback();
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
}