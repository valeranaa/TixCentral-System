<?php
error_reporting(0);
ini_set('display_errors', 0);

require_once __DIR__ . '/../../draft2/config.php';
header('Content-Type: application/json');

if (!isset($mysqli)) {
    echo json_encode(["status" => "error", "message" => "Database connection failed"]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['movieId']) ? intval($_POST['movieId']) : 0;

    if ($id > 0) {
        $mysqli->begin_transaction();

        try {
            $stmtSched = $mysqli->prepare("DELETE FROM schedules WHERE movie_id = ?");
            $stmtSched->bind_param("i", $id);
            $stmtSched->execute();
            $stmtSched->close();
            $stmtMovie = $mysqli->prepare("DELETE FROM movies WHERE id = ?");
            $stmtMovie->bind_param("i", $id);
            
            if ($stmtMovie->execute()) {
                $mysqli->commit();
                echo json_encode(["status" => "success"]);
            } else {
                throw new Exception($mysqli->error);
            }
            $stmtMovie->close();

        } catch (Exception $e) {
            $mysqli->rollback();
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Invalid ID"]);
    }
}
?>