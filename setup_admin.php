<?php
include '../db.php';

echo "<h2>Admin Database Setup</h2>";

try {
    // Check if admins table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'admins'");
    $table_exists = $stmt->rowCount() > 0;

    if (!$table_exists) {
        echo "<p>Admins table does not exist. Creating it now...</p>";

        // Create admins table
        $sql = "CREATE TABLE IF NOT EXISTS admins (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(100) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            email VARCHAR(255),
            full_name VARCHAR(255),
            role VARCHAR(50) DEFAULT 'admin',
            is_active BOOLEAN DEFAULT TRUE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_username (username),
            INDEX idx_active (is_active)
        )";

        $pdo->exec($sql);
        echo "<p style='color: green;'>✓ Admins table created successfully!</p>";
    } else {
        echo "<p style='color: blue;'>✓ Admins table already exists.</p>";
    }

    // Check if default admin exists
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = 'admin'");
    $stmt->execute();
    $admin_exists = $stmt->fetch();

    if (!$admin_exists) {
        echo "<p>Default admin account does not exist. Creating it now...</p>";

        // Insert default admin
        $hashed_password = password_hash('admin123', PASSWORD_DEFAULT);
        $sql = "INSERT INTO admins (username, password, email, full_name, role) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['admin', $hashed_password, 'admin@edurate.com', 'System Administrator', 'super_admin']);

        echo "<p style='color: green;'>✓ Default admin account created successfully!</p>";
        echo "<p><strong>Username:</strong> admin</p>";
        echo "<p><strong>Password:</strong> admin123</p>";
    } else {
        echo "<p style='color: blue;'>✓ Default admin account already exists.</p>";

        // Update the password to ensure it's correct
        echo "<p>Updating admin password to ensure it's correct...</p>";
        $hashed_password = password_hash('admin123', PASSWORD_DEFAULT);
        $sql = "UPDATE admins SET password = ? WHERE username = 'admin'";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$hashed_password]);

        echo "<p style='color: green;'>✓ Admin password updated successfully!</p>";
        echo "<p><strong>Username:</strong> admin</p>";
        echo "<p><strong>Password:</strong> admin123</p>";
    }

    // Show all admin accounts
    echo "<h3>Current Admin Accounts:</h3>";
    $stmt = $pdo->query("SELECT id, username, email, full_name, role, is_active, created_at FROM admins");
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Full Name</th><th>Role</th><th>Status</th><th>Created</th></tr>";

    while ($admin = $stmt->fetch()) {
        echo "<tr>";
        echo "<td>" . $admin['id'] . "</td>";
        echo "<td>" . htmlspecialchars($admin['username']) . "</td>";
        echo "<td>" . htmlspecialchars($admin['email']) . "</td>";
        echo "<td>" . htmlspecialchars($admin['full_name']) . "</td>";
        echo "<td>" . htmlspecialchars($admin['role']) . "</td>";
        echo "<td>" . ($admin['is_active'] ? 'Active' : 'Inactive') . "</td>";
        echo "<td>" . $admin['created_at'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";

    echo "<p style='color: green; font-weight: bold;'>✓ Setup complete! You can now login to the admin portal.</p>";
    echo "<p><a href='login.html'>Go to Admin Login</a></p>";
} catch (PDOException $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
    echo "<p>Please check your database connection in db.php</p>";
}
