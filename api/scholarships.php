<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$stmt = $pdo->prepare("SELECT id, name, description, eligibility, deadline FROM scholarships ORDER BY deadline ASC");
$stmt->execute();
$scholarships = $stmt->fetchAll(PDO::FETCH_ASSOC);

http_response_code(200);
echo json_encode(['scholarships' => $scholarships]);
?>
