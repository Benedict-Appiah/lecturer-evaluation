<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.html");
    exit;
}

include '../db.php';

$message = '';
$lecturer = null;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $lecturer_id = $_POST['lecturer_id'];
    $name = $_POST['name'];
    $department = $_POST['department'];
    $academic_year = $_POST['academic_year'];
    $semester = $_POST['semester'];

    try {
        $stmt = $pdo->prepare("UPDATE lecturers SET lecturer_id = ?, name = ?, department = ?, academic_year = ?, semester = ? WHERE id = ?");
        $stmt->execute([$lecturer_id, $name, $department, $academic_year, $semester, $id]);
        $message = "Lecturer updated successfully!";
    } catch (PDOException $e) {
        $message = "Error updating lecturer: " . $e->getMessage();
    }
}

// Get lecturer data for editing
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    try {
        $stmt = $pdo->prepare("SELECT * FROM lecturers WHERE id = ?");
        $stmt->execute([$id]);
        $lecturer = $stmt->fetch();
        if (!$lecturer) {
            header("Location: manage_lecturers.php");
            exit;
        }
    } catch (PDOException $e) {
        header("Location: manage_lecturers.php");
        exit;
    }
} else {
    header("Location: manage_lecturers.php");
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Lecturer - EduRate Admin</title>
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
                    <div class="welcome-text">Edit Lecturer</div>
                </div>
                <div class="nav-right">
                    <a href="manage_lecturers.php" class="nav-button">← Back to Lecturers</a>
                    <a href="logout.php" class="nav-button logout-btn"> Logout</a>
                </div>
            </div>

            <!-- Content Area -->
            <div class="content">
                <h1 class="page-title">Edit Lecturer</h1>
                <p class="page-subtitle">Update lecturer information</p>

                <?php if ($message): ?>
                    <div class="alert <?php echo strpos($message, 'Error') !== false ? 'alert-error' : 'alert-success'; ?>" style="margin-bottom: 20px;">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <div class="form-container">
                    <form method="POST">
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($lecturer['id']); ?>">

                        <div class="form-group">
                            <label for="lecturer_id" class="form-label">Lecturer ID</label>
                            <input type="text" id="lecturer_id" name="lecturer_id" class="form-input"
                                value="<?php echo htmlspecialchars($lecturer['lecturer_id']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" id="name" name="name" class="form-input"
                                value="<?php echo htmlspecialchars($lecturer['name']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="department" class="form-label">Department</label>
                            <input type="text" id="department" name="department" class="form-input"
                                value="<?php echo htmlspecialchars($lecturer['department']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="academic_year" class="form-label">Academic Year</label>
                            <select id="academic_year" name="academic_year" class="form-input" required>
                                <option value="">Select Year</option>
                                <option value="2023-2024" <?php echo $lecturer['academic_year'] == '2023-2024' ? 'selected' : ''; ?>>2023-2024</option>
                                <option value="2024-2025" <?php echo $lecturer['academic_year'] == '2024-2025' ? 'selected' : ''; ?>>2024-2025</option>
                                <option value="2025-2026" <?php echo $lecturer['academic_year'] == '2025-2026' ? 'selected' : ''; ?>>2025-2026</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="semester" class="form-label">Semester</label>
                            <select id="semester" name="semester" class="form-input" required>
                                <option value="">Select Semester</option>
                                <option value="One" <?php echo $lecturer['semester'] == 'One' ? 'selected' : ''; ?>>Semester One</option>
                                <option value="Two" <?php echo $lecturer['semester'] == 'Two' ? 'selected' : ''; ?>>Semester Two</option>
                            </select>
                        </div>

                        <div style="display: flex; gap: 15px;">
                            <button type="submit" class="form-button">Update Lecturer</button>
                            <a href="manage_lecturers.php" class="form-button" style="background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%); text-decoration: none; display: inline-block;">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>