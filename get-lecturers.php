<?php
header('Content-Type: application/json');
include 'db.php';

$academicYear = $_GET['academicYear'] ?? '';
$semester = $_GET['semester'] ?? '';

if (empty($academicYear) || empty($semester)) {
    echo json_encode([]);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT id, name FROM lecturers WHERE academic_year = ? AND semester = ?");
    $stmt->execute([$academicYear, $semester]);
    $lecturers = $stmt->fetchAll();
    echo json_encode($lecturers);
} catch (PDOException $e) {
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
