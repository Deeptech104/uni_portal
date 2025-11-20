<?php
header('Content-Type: application/json');
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid JSON']);
    exit;
}

$email = trim($input['email'] ?? '');
$password = $input['password'] ?? '';

if (!$email || !$password) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing email or password']);
    exit;
}

$stmt = $pdo->prepare('SELECT id, password, full_name, email FROM students WHERE email = ?');
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user) {
    http_response_code(401);
    echo json_encode(['error' => 'Invalid credentials']);
    exit;
}

$stored = $user['password'];
$ok = false;
// If password was stored hashed
if (password_verify($password, $stored)) {
    $ok = true;
} else {
    // Fallback: some installations might have plaintext passwords
    if ($password === $stored) $ok = true;
}

if (!$ok) {
    http_response_code(401);
    echo json_encode(['error' => 'Invalid credentials']);
    exit;
}

// Create token and save
$token = bin2hex(random_bytes(16));
$stmt = $pdo->prepare('UPDATE students SET token = ? WHERE id = ?');
$stmt->execute([$token, $user['id']]);

session_start();
$_SESSION['user_id'] = $user['id'];

http_response_code(200);
echo json_encode(['access_token' => $token, 'user' => ['id' => $user['id'], 'full_name' => $user['full_name'], 'email' => $user['email']]]);

?>
