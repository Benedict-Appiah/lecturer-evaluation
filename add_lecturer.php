<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.html");
    exit;
}
include '../db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lecturer_id = trim($_POST['lecturer_id'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $academic_year = $_POST['academic_year'] ?? '';
    $semester = $_POST['semester'] ?? '';

    if (empty($lecturer_id) || empty($name) || empty($department) || empty($academic_year) || empty($semester)) {
        header("Location: manage_lecturers.php?error=missing_fields");
        exit;
    }

    try {
        // Check if lecturer ID already exists
        $stmt = $pdo->prepare("SELECT id FROM lecturers WHERE lecturer_id = ?");
        $stmt->execute([$lecturer_id]);
        if ($stmt->fetch()) {
            header("Location: manage_lecturers.php?error=duplicate_id");
            exit;
        }

        // Insert new lecturer
        $stmt = $pdo->prepare("INSERT INTO lecturers (lecturer_id, name, department, academic_year, semester) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$lecturer_id, $name, $department, $academic_year, $semester]);

        header("Location: manage_lecturers.php?success=added");
        exit;
    } catch (PDOException $e) {
        header("Location: manage_lecturers.php?error=database");
        exit;
    }
}

header("Location: manage_lecturers.php");
exit;
