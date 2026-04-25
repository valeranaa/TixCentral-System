<?php
error_reporting(0); 
ob_start();

require_once __DIR__ . '/../../draft2/config.php'; 

ob_clean(); 
header('Content-Type: application/json');

$customers = [];
$sql = "SELECT first_name, last_name, email, is_verified FROM users";
$result = $mysqli->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $row['status'] = ($row['is_verified'] == 1) ? 'Active' : 'Inactive';
        $customers[] = $row;
    }
    $output = json_encode(["status" => "success", "data" => $customers]);
} else {
    $output = json_encode(["status" => "error", "message" => $mysqli->error]);
}

echo $output;
die();