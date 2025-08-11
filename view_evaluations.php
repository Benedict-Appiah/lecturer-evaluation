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
    <title>View Evaluations - EduRate Admin</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <img src="../gctu-use.png" alt="EduRate Logo" style="width: 100%; height: 100%; object-fit: contain;">
                </div>
                <div class="sidebar-title">EduRate</div>
                <div class="sidebar-subtitle">Admin Portal</div>
            </div>
            <div class="sidebar-nav">
                <a href="dashboard.php"> Dashboard</a>
                <a href="manage_users.php"> Manage Users</a>
                <a href="manage_lecturers.php"> Manage Lecturers</a>
                <a href="view_evaluations.php" class="active"> View Evaluations</a>
                <a href="view_reports.php"> View Reports</a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Navigation -->
            <div class="top-nav">
                <div class="nav-left">
                    <div class="welcome-text">Evaluation Management</div>
                </div>
                <div class="nav-right">
                    <a href="add_admin.php" class="nav-button"> Add Admin</a>
                    <a href="add_lecturer.php" class="nav-button"> Add Lecturer</a>
                    <a href="logout.php" class="nav-button logout-btn"> Logout</a>
                </div>
            </div>

            <!-- Content Area -->
            <div class="content">
                <h1 class="page-title">View Evaluations</h1>
                <p class="page-subtitle">Browse and filter student evaluations</p>

                <div class="form-container">
                    <h3 style="margin-bottom: 20px; color: #333; font-size: 18px;">🔍 Filter Evaluations</h3>
                    <form method="GET">
                        <div class="form-group">
                            <label class="form-label">Academic Year</label>
                            <select name="academic_year" class="form-input">
                                <option value="">All Academic Years</option>
                                <option value="2023-2024">2023-2024</option>
                                <option value="2024-2025">2024-2025</option>
                                <option value="2025-2026">2025-2026</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Semester</label>
                            <select name="semester" class="form-input">
                                <option value="">All Semesters</option>
                                <option value="One">Semester One</option>
                                <option value="Two">Semester Two</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Search Lecturer</label>
                            <input type="text" name="lecturer_search" class="form-input" placeholder="Search by lecturer name or ID">
                        </div>
                        <button type="submit" class="form-button"> Filter</button>
                        <a href="view_evaluations.php" class="form-button" style="background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%); text-decoration: none; display: inline-block; margin-left: 10px;">🔄 Clear</a>
                    </form>
                </div>

            </div>

            <div class="table-container">
                <div class="table-header">
                    <div class="table-title">All Evaluations</div>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Student</th>
                            <th>Lecturer</th>
                            <th>Academic Year</th>
                            <th>Semester</th>
                            <th>Overall Rating</th>
                            <th>Submitted Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        try {
                            $where_conditions = [];
                            $params = [];

                            if (!empty($_GET['academic_year'])) {
                                $where_conditions[] = "e.academic_year = ?";
                                $params[] = $_GET['academic_year'];
                            }

                            if (!empty($_GET['semester'])) {
                                $where_conditions[] = "e.semester = ?";
                                $params[] = $_GET['semester'];
                            }

                            if (!empty($_GET['lecturer_search'])) {
                                $where_conditions[] = "(l.name LIKE ? OR l.lecturer_id LIKE ?)";
                                $search_term = '%' . $_GET['lecturer_search'] . '%';
                                $params[] = $search_term;
                                $params[] = $search_term;
                            }

                            $where_clause = '';
                            if (!empty($where_conditions)) {
                                $where_clause = 'WHERE ' . implode(' AND ', $where_conditions);
                            }

                            $sql = "SELECT e.*, u.username, l.name as lecturer_name, l.lecturer_id 
                           FROM evaluations e 
                           JOIN users u ON e.user_id = u.id 
                           JOIN lecturers l ON e.lecturer_id = l.id 
                           $where_clause 
                           ORDER BY e.submitted_at DESC";

                            $stmt = $pdo->prepare($sql);
                            $stmt->execute($params);

                            while ($evaluation = $stmt->fetch()) {
                                $responses = json_decode($evaluation['responses'], true);
                                $overall_rating = 'N/A';

                                // Calculate average rating from q1-q5
                                if (isset($responses['q1']) && isset($responses['q2']) && isset($responses['q3']) && isset($responses['q4']) && isset($responses['q5'])) {
                                    $ratings = [
                                        'Excellent' => 5,
                                        'Very Clear' => 5,
                                        'Very Well' => 5,
                                        'Good' => 4,
                                        'Clear' => 4,
                                        'Well' => 4,
                                        'Average' => 3,
                                        'Somewhat Clear' => 3,
                                        'Adequately' => 3,
                                        'Poor' => 2,
                                        'Unclear' => 2,
                                        'Poorly' => 2,
                                        'Very Poor' => 1,
                                        'Very Unclear' => 1,
                                        'Very Poorly' => 1
                                    ];

                                    $total = 0;
                                    $count = 0;
                                    for ($i = 1; $i <= 5; $i++) {
                                        $q = 'q' . $i;
                                        if (isset($responses[$q]) && isset($ratings[$responses[$q]])) {
                                            $total += $ratings[$responses[$q]];
                                            $count++;
                                        }
                                    }
                                    if ($count > 0) {
                                        $overall_rating = number_format($total / $count, 1) . '/5';
                                    }
                                }

                                echo "<tr>";
                                echo "<td>" . $evaluation['id'] . "</td>";
                                echo "<td>Anonymous</td>";
                                echo "<td>" . htmlspecialchars($evaluation['lecturer_name']) . " (" . htmlspecialchars($evaluation['lecturer_id']) . ")</td>";
                                echo "<td>" . htmlspecialchars($evaluation['academic_year']) . "</td>";
                                echo "<td>" . htmlspecialchars($evaluation['semester']) . "</td>";
                                echo "<td>" . $overall_rating . "</td>";
                                echo "<td>" . date('M d, Y H:i', strtotime($evaluation['submitted_at'])) . "</td>";
                                echo "<td>";
                                echo "<a href='view_evaluation_details.php?id=" . $evaluation['id'] . "'>View Details</a>";
                                echo "</td>";
                                echo "</tr>";
                            }
                        } catch (PDOException $e) {
                            echo "<tr><td colspan='8'>Error loading evaluations: " . $e->getMessage() . "</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>