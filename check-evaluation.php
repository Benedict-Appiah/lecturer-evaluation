<?php
header('Content-Type: application/json');
session_start();
include 'db.php';

$userId = $_SESSION['user_id'] ?? null;
$lecturerId = $_GET['lecturerId'] ?? '';
$academicYear = $_GET['academicYear'] ?? '';
$semester = $_GET['semester'] ?? '';

if (!$userId || !$lecturerId || !$academicYear || !$semester) {
    echo json_encode(['evaluated' => false]);
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT id FROM evaluations 
        WHERE user_id = ? AND lecturer_id = ? AND academic_year = ? AND semester = ?
    ");
    $stmt->execute([$userId, $lecturerId, $academicYear, $semester]);
    $result = $stmt->fetch();
    echo json_encode(['evaluated' => !!$result]);
} catch (PDOException $e) {
    echo json_encode(['evaluated' => false, 'error' => 'Database error: ' . $e->getMessage()]);
}
