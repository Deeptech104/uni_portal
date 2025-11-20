<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$stmt = $pdo->prepare("SELECT t.id, t.name, t.email, t.subjects, d.name as department_name FROM teachers t LEFT JOIN departments d ON t.department_id = d.id");
$stmt->execute();
$teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);

http_response_code(200);
echo json_encode(['teachers' => $teachers]);
?>
