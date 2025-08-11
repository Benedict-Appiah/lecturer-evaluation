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
    <title>Manage Lecturers - EduRate Admin</title>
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
                <a href="manage_lecturers.php" class="active"> Manage Lecturers</a>
                <a href="view_evaluations.php"> View Evaluations</a>
                <a href="view_reports.php"> View Reports</a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Navigation -->
            <div class="top-nav">
                <div class="nav-left">
                    <div class="welcome-text">Lecturer Management</div>
                </div>
                <div class="nav-right">
                    <a href="add_admin.php" class="nav-button"> Add Admin</a>
                    <a href="add_lecturer.php" class="nav-button"> Add Lecturer</a>
                    <a href="logout.php" class="nav-button logout-btn"> Logout</a>
                </div>
            </div>

            <!-- Content Area -->
            <div class="content">
                <h1 class="page-title">Manage Lecturers</h1>
                <p class="page-subtitle">Add, edit, and manage lecturer information</p>

                <div class="form-container">
                    <h2 style="margin-bottom: 25px; color: #333; font-size: 20px;">Add New Lecturer</h2>
                    <form action="add_lecturer.php" method="POST">
                        <div class="form-group">
                            <label for="lecturer_id" class="form-label">Lecturer ID</label>
                            <input type="text" id="lecturer_id" name="lecturer_id" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" id="name" name="name" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label for="department" class="form-label">Department</label>
                            <input type="text" id="department" name="department" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label for="academic_year" class="form-label">Academic Year</label>
                            <select id="academic_year" name="academic_year" class="form-input" required>
                                <option value="">Select Year</option>
                                <option value="2023-2024">2023-2024</option>
                                <option value="2024-2025">2024-2025</option>
                                <option value="2025-2026">2025-2026</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="semester" class="form-label">Semester</label>
                            <select id="semester" name="semester" class="form-input" required>
                                <option value="">Select Semester</option>
                                <option value="One">Semester One</option>
                                <option value="Two">Semester Two</option>
                            </select>
                        </div>
                        <button type="submit" class="form-button"> Add Lecturer</button>
                    </form>
                </div>

            </div>

            <div class="table-container">
                <div class="table-header">
                    <div class="table-title">Current Lecturers</div>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Lecturer ID</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Academic Year</th>
                            <th>Semester</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        try {
                            $stmt = $pdo->query("SELECT * FROM lecturers ORDER BY academic_year, semester, name");
                            while ($lecturer = $stmt->fetch()) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($lecturer['lecturer_id']) . "</td>";
                                echo "<td>" . htmlspecialchars($lecturer['name']) . "</td>";
                                echo "<td>" . htmlspecialchars($lecturer['department']) . "</td>";
                                echo "<td>" . htmlspecialchars($lecturer['academic_year']) . "</td>";
                                echo "<td>" . htmlspecialchars($lecturer['semester']) . "</td>";
                                echo "<td>";
                                echo "<a href='edit_lecturer.php?id=" . $lecturer['id'] . "' class='form-button' style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 8px 16px; font-size: 12px; margin-right: 8px;'>✏️ Edit</a>";
                                echo "<a href='delete_lecturer.php?id=" . $lecturer['id'] . "' onclick='return confirm(\"Are you sure?\")' class='form-button' style='background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); padding: 8px 16px; font-size: 12px;'>🗑️ Delete</a>";
                                echo "</td>";
                                echo "</tr>";
                            }
                        } catch (PDOException $e) {
                            echo "<tr><td colspan='6'>Error loading lecturers: " . $e->getMessage() . "</td></tr>";
                        }
                        ?>
                </table>
            </div>
        </div>
    </div>
    </div>
</body>

</html>