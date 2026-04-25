<?php
require_once __DIR__ . '/../../draft2/config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mysqli->begin_transaction();

    try {
        $title = strtoupper($_POST['title']);
        $synopsis = $_POST['description'];
        $genre = $_POST['genre'];
        $runtime = intval($_POST['duration']);
        $releaseDate = $_POST['releaseDate']; 

        $db_poster_path = "assets/images/posters/default.jpg"; 
        if (isset($_FILES['movieFile']) && $_FILES['movieFile']['error'] === 0) {
            $fileName = time() . '_' . basename($_FILES['movieFile']['name']);
            $uploadDirectory = __DIR__ . '/../../draft2/assets/images/posters/';
            if (move_uploaded_file($_FILES['movieFile']['tmp_name'], $uploadDirectory . $fileName)) {
                $db_poster_path = "assets/images/posters/" . $fileName;
            }
        }

        $stmt = $mysqli->prepare("INSERT INTO movies (title, synopsis, genre, runtime_minutes, poster_path, release_date) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssiss", $title, $synopsis, $genre, $runtime, $db_poster_path, $releaseDate);
        $stmt->execute();
        
        $newMovieId = $mysqli->insert_id;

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
                        
                        $schedStmt->bind_param("iis", $newMovieId, $felizBranchId, $fullDatetime);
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