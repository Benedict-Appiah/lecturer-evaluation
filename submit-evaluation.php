<?php
header('Content-Type: application/json');
session_start();
include 'db.php';

// Get incoming JSON
$data = json_decode(file_get_contents('php://input'), true);

// Validate input
if (!$data || !isset($data['lecturerId'], $data['academicYear'], $data['semester'], $data['answers'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

$lecturerId = $data['lecturerId'];
$academicYear = $data['academicYear'];
$semester = $data['semester'];
$comments = $data['comments'] ?? '';
$answers = $data['answers'];
$submittedAt = date('Y-m-d H:i:s');
$userId = $_SESSION['user_id'] ?? null;

if (!$userId) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

// Validate all questions answered
$requiredQuestions = ['q1', 'q2', 'q3', 'q4', 'q5'];
foreach ($requiredQuestions as $q) {
    if (!isset($answers[$q])) {
        echo json_encode(['success' => false, 'message' => 'Please answer all questions']);
        exit;
    }
}

// Check for existing evaluation
try {
    $stmt = $pdo->prepare("
        SELECT id FROM evaluations 
        WHERE user_id = ? AND lecturer_id = ? AND academic_year = ? AND semester = ?
    ");
    $stmt->execute([$userId, $lecturerId, $academicYear, $semester]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'You have already evaluated this lecturer for this academic year and semester']);
        exit;
    }

    // Combine answers and comments
    $answers['comments'] = $comments;

    // Insert into database
    $stmt = $pdo->prepare("
        INSERT INTO evaluations (user_id, lecturer_id, academic_year, semester, responses, submitted_at)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([$userId, $lecturerId, $academicYear, $semester, json_encode($answers), $submittedAt]);
    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
