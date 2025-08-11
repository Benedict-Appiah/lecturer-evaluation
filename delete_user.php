<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.html");
    exit;
}
include '../db.php';

if (isset($_GET['id'])) {
    $user_id = $_GET['id'];

    try {
        // Delete user (evaluations will be deleted automatically due to CASCADE)
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$user_id]);

        header("Location: manage_users.php?success=deleted");
        exit;
    } catch (PDOException $e) {
        header("Location: manage_users.php?error=database");
        exit;
    }
}

header("Location: manage_users.php");
exit;
