<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.html");
    exit;
}
include '../db.php';

if (isset($_GET['id'])) {
    $lecturer_id = $_GET['id'];

    try {
        // Check if lecturer has evaluations
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM evaluations WHERE lecturer_id = ?");
        $stmt->execute([$lecturer_id]);
        $evaluation_count = $stmt->fetch()['count'];

        if ($evaluation_count > 0) {
            header("Location: manage_lecturers.php?error=has_evaluations");
            exit;
        }

        // Delete lecturer
        $stmt = $pdo->prepare("DELETE FROM lecturers WHERE id = ?");
        $stmt->execute([$lecturer_id]);

        header("Location: manage_lecturers.php?success=deleted");
        exit;
    } catch (PDOException $e) {
        header("Location: manage_lecturers.php?error=database");
        exit;
    }
}

header("Location: manage_lecturers.php");
exit;
