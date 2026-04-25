<?php
session_start();

$DB_HOST = '127.0.0.1';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'tixcentral2';

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) {
  http_response_code(500);
  echo "Database connection failed: " . htmlspecialchars($mysqli->connect_error);
  exit;
}
$mysqli->set_charset('utf8mb4');

$mysqli->set_charset('utf8mb4');

date_default_timezone_set('Asia/Manila');
$mysqli->query("SET time_zone = '+08:00'");

function esc($s) { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function post($k, $d=null) { return isset($_POST[$k]) ? trim($_POST[$k]) : $d; }
function getv($k, $d=null) { return isset($_GET[$k]) ? trim($_GET[$k]) : $d; }
function redirect($url) { header("Location: $url"); exit; }

function rand_ref($len=10) {
  $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
  $o=''; for($i=0;$i<$len;$i++) $o .= $chars[random_int(0, strlen($chars)-1)];
  return $o;
}

function price_format($n) {
  return '₱' . number_format((float)$n, 2);
}

function set_flash($k,$v){ $_SESSION['flash'][$k]=$v; }
function get_flash($k){ if(isset($_SESSION['flash'][$k])){$v=$_SESSION['flash'][$k]; unset($_SESSION['flash'][$k]); return $v;} return null;}

function get_local_ip() {
    if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
        exec("ipconfig", $out);
        foreach ($out as $line) {
            if (preg_match('/IPv4 Address.*: (192\.168\.\d+\.\d+|10\.\d+\.\d+\.\d+)/', $line, $match)) {
                return $match[1];
            }
        }
    }
    return 'localhost'; 
}

$host = $_SERVER['HTTP_HOST']; 
define('BASE_URL', "http://" . $host . "/draft2");