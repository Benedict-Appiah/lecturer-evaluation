<?php
session_start();
include '../db.php';

echo "<h2>Admin Login Debug</h2>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    echo "<p><strong>Username:</strong> " . htmlspecialchars($username) . "</p>";
    echo "<p><strong>Password:</strong> " . str_repeat('*', strlen($password)) . "</p>";

    if (empty($username) || empty($password)) {
        echo "<p style='color: red;'>Error: Empty username or password</p>";
        echo "<p><a href='login.html'>Back to Login</a></p>";
        exit;
    }

    try {
        // Check if admins table exists
        $stmt = $pdo->query("SHOW TABLES LIKE 'admins'");
        $table_exists = $stmt->rowCount() > 0;

        if (!$table_exists) {
            echo "<p style='color: red;'>Error: Admins table does not exist!</p>";
            echo "<p><a href='setup_admin.php'>Run Setup</a></p>";
            exit;
        }

        // Check if admin exists and is active
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ? AND is_active = 1");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        echo "<p><strong>Admin found:</strong> " . ($admin ? 'Yes' : 'No') . "</p>";

        if ($admin) {
            echo "<p><strong>Admin ID:</strong> " . $admin['id'] . "</p>";
            echo "<p><strong>Admin Username:</strong> " . htmlspecialchars($admin['username']) . "</p>";
            echo "<p><strong>Admin Full Name:</strong> " . htmlspecialchars($admin['full_name']) . "</p>";
            echo "<p><strong>Admin Role:</strong> " . htmlspecialchars($admin['role']) . "</p>";
            echo "<p><strong>Admin Active:</strong> " . ($admin['is_active'] ? 'Yes' : 'No') . "</p>";

            // Check password
            $password_valid = password_verify($password, $admin['password']);
            echo "<p><strong>Password valid:</strong> " . ($password_valid ? 'Yes' : 'No') . "</p>";

            if ($password_valid) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_full_name'] = $admin['full_name'];
                $_SESSION['admin_role'] = $admin['role'];

                echo "<p style='color: green;'>✓ Login successful! Session created.</p>";
                echo "<p><strong>Session admin_logged_in:</strong> " . (isset($_SESSION['admin_logged_in']) ? 'Yes' : 'No') . "</p>";
                echo "<p><strong>Session admin_username:</strong> " . ($_SESSION['admin_username'] ?? 'Not set') . "</p>";

                echo "<p><a href='index.html'>Go to Dashboard</a></p>";
            } else {
                echo "<p style='color: red;'>✗ Password verification failed</p>";
                echo "<p><a href='login.html'>Back to Login</a></p>";
            }
        } else {
            echo "<p style='color: red;'>✗ Admin not found or inactive</p>";
            echo "<p><a href='login.html'>Back to Login</a></p>";
        }
    } catch (PDOException $e) {
        echo "<p style='color: red;'>Database error: " . $e->getMessage() . "</p>";
        echo "<p><a href='login.html'>Back to Login</a></p>";
    }
} else {
    echo "<p>No POST data received</p>";
    echo "<p><a href='login.html'>Go to Login</a></p>";
}
