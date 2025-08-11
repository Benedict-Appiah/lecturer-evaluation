<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.html");
    exit;
}
include '../db.php';
?>
<!DOCTYPE html>
<html>

<head>
    <title>Add Admin - EduRate Admin</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <!-- Removed EduRate logo image -->
                </div>
                <div class="sidebar-title">EduRate</div>
                <div class="sidebar-subtitle">Admin Portal</div>
            </div>
            <div class="sidebar-nav">
                <a href="dashboard.php"> Dashboard</a>
                <a href="manage_users.php"> Manage Users</a>
                <a href="manage_lecturers.php"> Manage Lecturers</a>
                <a href="view_evaluations.php"> View Evaluations</a>
                <a href="view_reports.php"> View Reports</a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Navigation -->
            <div class="top-nav">
                <div class="nav-left">
                    <div class="welcome-text">Admin Management</div>
                </div>
                <div class="nav-right">
                    <a href="add_admin.php" class="nav-button"> Add Admin</a>
                    <a href="add_lecturer.php" class="nav-button"> Add Lecturer</a>
                    <a href="logout.php" class="nav-button logout-btn"> Logout</a>
                </div>
            </div>

            <!-- Content Area -->
            <div class="content">
                <h1 class="page-title">Add New Admin</h1>
                <p class="page-subtitle">Create new administrator accounts</p>

                <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $username = trim($_POST['username'] ?? '');
                    $password = $_POST['password'] ?? '';
                    $confirm_password = $_POST['confirm_password'] ?? '';
                    $email = trim($_POST['email'] ?? '');
                    $full_name = trim($_POST['full_name'] ?? '');
                    $role = $_POST['role'] ?? 'admin';

                    if (empty($username) || empty($password) || empty($confirm_password) || empty($full_name)) {
                        echo '<div class="alert alert-error">Please fill in all required fields.</div>';
                    } elseif ($password !== $confirm_password) {
                        echo '<div class="alert alert-error">Passwords do not match.</div>';
                    } elseif (strlen($password) < 6) {
                        echo '<div class="alert alert-error">Password must be at least 6 characters long.</div>';
                    } else {
                        try {
                            // Check if username already exists
                            $stmt = $pdo->prepare("SELECT id FROM admins WHERE username = ?");
                            $stmt->execute([$username]);
                            if ($stmt->fetch()) {
                                echo '<div class="alert alert-error">Username already exists.</div>';
                            } else {
                                // Hash password and insert admin
                                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                                $stmt = $pdo->prepare("INSERT INTO admins (username, password, email, full_name, role) VALUES (?, ?, ?, ?, ?)");
                                $stmt->execute([$username, $hashed_password, $email, $full_name, $role]);

                                echo '<div class="alert alert-success">Admin account created successfully!</div>';

                                // Clear form data
                                $username = $password = $confirm_password = $email = $full_name = '';
                            }
                        } catch (PDOException $e) {
                            echo '<div class="alert alert-error">Database error: ' . $e->getMessage() . '</div>';
                        }
                    }
                }
                ?>

                <div class="form-container">
                    <form method="POST">
                        <div class="form-group">
                            <label for="username" class="form-label">Username *</label>
                            <input type="text" id="username" name="username" class="form-input" value="<?php echo htmlspecialchars($username ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="password" class="form-label">Password *</label>
                            <input type="password" id="password" name="password" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label for="confirm_password" class="form-label">Confirm Password *</label>
                            <input type="password" id="confirm_password" name="confirm_password" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" class="form-input" value="<?php echo htmlspecialchars($email ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="full_name" class="form-label">Full Name *</label>
                            <input type="text" id="full_name" name="full_name" class="form-input" value="<?php echo htmlspecialchars($full_name ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="role" class="form-label">Role</label>
                            <select id="role" name="role" class="form-input">
                                <option value="admin">Admin</option>
                                <option value="super_admin">Super Admin</option>
                                <option value="moderator">Moderator</option>
                            </select>
                        </div>
                        <button type="submit" class="form-button">➕ Add Admin</button>
                        <a href="dashboard.php" class="form-button" style="background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%); text-decoration: none; display: inline-block; margin-left: 10px;">❌ Cancel</a>
                    </form>
                </div>

            </div>

            <div class="table-container">
                <div class="table-header">
                    <div class="table-title">Current Admin Accounts</div>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        try {
                            $stmt = $pdo->query("SELECT * FROM admins ORDER BY created_at DESC");
                            while ($admin = $stmt->fetch()) {
                                echo "<tr>";
                                echo "<td>" . $admin['id'] . "</td>";
                                echo "<td>" . htmlspecialchars($admin['username']) . "</td>";
                                echo "<td>" . htmlspecialchars($admin['full_name']) . "</td>";
                                echo "<td>" . htmlspecialchars($admin['email']) . "</td>";
                                echo "<td>" . htmlspecialchars($admin['role']) . "</td>";
                                echo "<td>" . ($admin['is_active'] ? 'Active' : 'Inactive') . "</td>";
                                echo "<td>" . date('M d, Y', strtotime($admin['created_at'])) . "</td>";
                                echo "</tr>";
                            }
                        } catch (PDOException $e) {
                            echo "<tr><td colspan='7'>Error loading admins: " . $e->getMessage() . "</td></tr>";
                        }
                        ?>
                </table>
            </div>
        </div>
    </div>
    </div>
</body>

</html>