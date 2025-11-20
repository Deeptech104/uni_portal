<?php
require_once 'config.php';
require_once 'fpdf/fpdf.php'; // Assuming FPDF is in api/fpdf/

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Not logged in']);
    exit;
}

// Get student data
$stmt = $pdo->prepare("SELECT id, full_name, email, department, roll_no FROM students WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    http_response_code(404);
    echo json_encode(['error' => 'Student not found']);
    exit;
}

// Generate PDF ID Card
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);

// University Header
$pdf->Cell(0, 10, 'Government College University (GCUH)', 0, 1, 'C');
$pdf->Ln(10);

// Student Photo Placeholder (you can add image logic here)
$pdf->Cell(0, 10, 'Student ID Card', 0, 1, 'C');
$pdf->Ln(5);

// Student Details
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(50, 10, 'Name:', 0, 0);
$pdf->Cell(0, 10, $student['full_name'], 0, 1);

$pdf->Cell(50, 10, 'Email:', 0, 0);
$pdf->Cell(0, 10, $student['email'], 0, 1);

$pdf->Cell(50, 10, 'Department:', 0, 0);
$pdf->Cell(0, 10, $student['department'] ?: 'N/A', 0, 1);

$pdf->Cell(50, 10, 'Roll No:', 0, 0);
$pdf->Cell(0, 10, $student['roll_no'] ?: 'N/A', 0, 1);

$pdf->Ln(10);
$pdf->Cell(0, 10, 'Valid Until: ' . date('Y-m-d', strtotime('+1 year')), 0, 1, 'C');

// Output PDF as blob
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="idcard.pdf"');
$pdf->Output('D');
exit;
?>
