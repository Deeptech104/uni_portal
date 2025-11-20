<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

session_start();

if (isset($_SESSION['user_id'])) {
    http_response_code(200);
    echo json_encode(['logged_in' => true]);
} else {
    http_response_code(200);
    echo json_encode(['logged_in' => false]);
}
?>
