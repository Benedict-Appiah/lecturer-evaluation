<?php
include '../db.php';

echo "<h2>Reset Admin Password</h2>";

try {
    // Check if admins table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'admins'");
    $table_exists = $stmt->rowCount() > 0;

    if (!$table_exists) {
        echo "<p style='color: red;'>Error: Admins table does not exist!</p>";
        echo "<p><a href='setup_admin.php'>Run Setup First</a></p>";
        exit;
    }

    // Check if admin exists
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = 'admin'");
    $stmt->execute();
    $admin = $stmt->fetch();

    if (!$admin) {
        echo "<p style='color: red;'>Error: Admin account does not exist!</p>";
        echo "<p><a href='setup_admin.php'>Run Setup First</a></p>";
        exit;
    }

    // Reset password to admin123
    $new_password = 'admin123';
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

    $sql = "UPDATE admins SET password = ? WHERE username = 'admin'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$hashed_password]);

    echo "<p style='color: green;'>✓ Admin password reset successfully!</p>";
    echo "<p><strong>Username:</strong> admin</p>";
    echo "<p><strong>New Password:</strong> admin123</p>";
    echo "<p><strong>Password Hash:</strong> " . substr($hashed_password, 0, 20) . "...</p>";

    // Test the password
    $test_valid = password_verify($new_password, $hashed_password);
    echo "<p><strong>Password Test:</strong> " . ($test_valid ? '✓ Valid' : '✗ Invalid') . "</p>";

    echo "<p><a href='login.html'>Go to Login</a></p>";
} catch (PDOException $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
