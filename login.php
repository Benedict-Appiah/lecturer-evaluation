<?php
session_start();
include '../db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validate input
    if (empty($username) || empty($password)) {
        header("Location: login.html?error=invalid_credentials");
        exit;
    }

    try {
        // Check if admin exists and is active
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ? AND is_active = 1");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            // Successful login
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_full_name'] = $admin['full_name'];
            $_SESSION['admin_role'] = $admin['role'];

            // Set login timestamp
            $_SESSION['admin_login_time'] = time();

            header("Location: dashboard.php");
            exit;
        } else {
            // Invalid credentials
            header("Location: login.html?error=invalid_credentials");
            exit;
        }
    } catch (PDOException $e) {
        // Database error
        error_log("Admin login database error: " . $e->getMessage());
        header("Location: login.html?error=database_error");
        exit;
    }
} else {
    // Not a POST request
    header("Location: login.html");
    exit;
}
