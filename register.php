<?php
session_start();

// Database connection
$host = 'localhost';
$db = 'uni_portal';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($full_name) || empty($email) || empty($password)) {
        echo "<script>alert('Please fill all fields'); window.location.href='index.html';</script>";
        exit;
    }

    if (strlen($password) < 6) {
        echo "<script>alert('Password must be at least 6 characters'); window.location.href='index.html';</script>";
        exit;
    }

    // Check if email exists
    $stmt = $pdo->prepare("SELECT id FROM students WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        echo "<script>alert('Email already exists'); window.location.href='index.html';</script>";
        exit;
    }

    // Hash password and insert
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO students (full_name, email, password) VALUES (?, ?, ?)");
    if ($stmt->execute([$full_name, $email, $hashed_password])) {
        echo "<script>alert('Registration successful! Please login.'); window.location.href='index.html';</script>";
    } else {
        echo "<script>alert('Registration failed'); window.location.href='index.html';</script>";
    }
}
?>
