<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.html");
    exit;
}
include '../db.php';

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

$where_clause = '';
if (!empty($where_conditions)) {
    $where_clause = 'WHERE ' . implode(' AND ', $where_conditions);
}

try {
    // Get total evaluations
    $sql = "SELECT COUNT(*) as total FROM evaluations e $where_clause";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $total_evaluations = $stmt->fetch()['total'];

    // Get total users
    $sql = "SELECT COUNT(*) as total FROM users";
    $stmt = $pdo->query($sql);
    $total_users = $stmt->fetch()['total'];

    // Get total lecturers
    $sql = "SELECT COUNT(*) as total FROM lecturers";
    $stmt = $pdo->query($sql);
    $total_lecturers = $stmt->fetch()['total'];

    // Get average rating
    $sql = "SELECT AVG(rating) as avg_rating FROM (
        SELECT 
            (CASE 
                WHEN JSON_EXTRACT(e.responses, '$.q1') = 'Excellent' THEN 5
                WHEN JSON_EXTRACT(e.responses, '$.q1') = 'Good' THEN 4
                WHEN JSON_EXTRACT(e.responses, '$.q1') = 'Average' THEN 3
                WHEN JSON_EXTRACT(e.responses, '$.q1') = 'Poor' THEN 2
                WHEN JSON_EXTRACT(e.responses, '$.q1') = 'Very Poor' THEN 1
                ELSE 0
            END +
            CASE 
                WHEN JSON_EXTRACT(e.responses, '$.q2') = 'Very Clear' THEN 5
                WHEN JSON_EXTRACT(e.responses, '$.q2') = 'Clear' THEN 4
                WHEN JSON_EXTRACT(e.responses, '$.q2') = 'Somewhat Clear' THEN 3
                WHEN JSON_EXTRACT(e.responses, '$.q2') = 'Unclear' THEN 2
                WHEN JSON_EXTRACT(e.responses, '$.q2') = 'Very Unclear' THEN 1
                ELSE 0
            END +
            CASE 
                WHEN JSON_EXTRACT(e.responses, '$.q3') = 'Excellent' THEN 5
                WHEN JSON_EXTRACT(e.responses, '$.q3') = 'Good' THEN 4
                WHEN JSON_EXTRACT(e.responses, '$.q3') = 'Average' THEN 3
                WHEN JSON_EXTRACT(e.responses, '$.q3') = 'Poor' THEN 2
                WHEN JSON_EXTRACT(e.responses, '$.q3') = 'Very Poor' THEN 1
                ELSE 0
            END +
            CASE 
                WHEN JSON_EXTRACT(e.responses, '$.q4') = 'Very Well' THEN 5
                WHEN JSON_EXTRACT(e.responses, '$.q4') = 'Well' THEN 4
                WHEN JSON_EXTRACT(e.responses, '$.q4') = 'Adequately' THEN 3
                WHEN JSON_EXTRACT(e.responses, '$.q4') = 'Poorly' THEN 2
                WHEN JSON_EXTRACT(e.responses, '$.q4') = 'Very Poorly' THEN 1
                ELSE 0
            END +
            CASE 
                WHEN JSON_EXTRACT(e.responses, '$.q5') = 'Excellent' THEN 5
                WHEN JSON_EXTRACT(e.responses, '$.q5') = 'Good' THEN 4
                WHEN JSON_EXTRACT(e.responses, '$.q5') = 'Average' THEN 3
                WHEN JSON_EXTRACT(e.responses, '$.q5') = 'Poor' THEN 2
                WHEN JSON_EXTRACT(e.responses, '$.q5') = 'Very Poor' THEN 1
                ELSE 0
            END) / 5.0 as rating
        FROM evaluations e $where_clause
    ) as ratings WHERE rating > 0";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $avg_rating = $stmt->fetch()['avg_rating'];
    $avg_rating = $avg_rating ? number_format($avg_rating, 1) : 'N/A';
} catch (PDOException $e) {
    $error_message = "Error loading reports: " . $e->getMessage();
    $total_evaluations = 0;
    $total_users = 0;
    $total_lecturers = 0;
    $avg_rating = 'N/A';
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>View Reports - EduRate Admin</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <!-- Removed the image -->
                </div>
                <div class="sidebar-title">EduRate</div>
                <div class="sidebar-subtitle">Admin Portal</div>
            </div>
            <div class="sidebar-nav">
                <a href="dashboard.php"> Dashboard</a>
                <a href="manage_users.php"> Manage Users</a>
                <a href="manage_lecturers.php"> Manage Lecturers</a>
                <a href="view_evaluations.php"> View Evaluations</a>
                <a href="view_reports.php" class="active"> View Reports</a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Navigation -->
            <div class="top-nav">
                <div class="nav-left">
                    <div class="welcome-text">Report Generation</div>
                </div>
                <div class="nav-right">
                    <a href="add_admin.php" class="nav-button"> Add Admin</a>
                    <a href="add_lecturer.php" class="nav-button"> Add Lecturer</a>
                    <a href="logout.php" class="nav-button logout-btn"> Logout</a>
                </div>
            </div>

            <!-- Content Area -->
            <div class="content">
                <h1 class="page-title">View Reports</h1>
                <p class="page-subtitle">Generate and view comprehensive evaluation reports</p>

                <div class="form-container">
                    <h3 style="margin-bottom: 20px; color: #333; font-size: 18px;">📊 Generate Report</h3>
                    <form method="GET">
                        <div class="form-group">
                            <label class="form-label">Academic Year</label>
                            <select name="academic_year" class="form-input">
                                <option value="">All Academic Years</option>
                                <option value="2023-2024" <?php echo ($_GET['academic_year'] ?? '') === '2023-2024' ? 'selected' : ''; ?>>2023-2024</option>
                                <option value="2024-2025" <?php echo ($_GET['academic_year'] ?? '') === '2024-2025' ? 'selected' : ''; ?>>2024-2025</option>
                                <option value="2025-2026" <?php echo ($_GET['academic_year'] ?? '') === '2025-2026' ? 'selected' : ''; ?>>2025-2026</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Semester</label>
                            <select name="semester" class="form-input">
                                <option value="">All Semesters</option>
                                <option value="One" <?php echo ($_GET['semester'] ?? '') === 'One' ? 'selected' : ''; ?>>Semester One</option>
                                <option value="Two" <?php echo ($_GET['semester'] ?? '') === 'Two' ? 'selected' : ''; ?>>Semester Two</option>
                            </select>
                        </div>
                        <button type="submit" class="form-button"> Generate Report</button>
                    </form>
                </div>

                <?php if (!empty($_GET['academic_year']) || !empty($_GET['semester'])): ?>
                    <div class="form-container" style="margin-top: 20px;">
                        <h3 style="margin-bottom: 20px; color: #333; font-size: 18px;"> Share Report</h3>
                        <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                            <button onclick="shareToWhatsApp()" class="form-button" style="background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);">
                                📱 Share on WhatsApp
                            </button>
                            <button onclick="shareViaEmail()" class="form-button" style="background: linear-gradient(135deg, #EA4335 0%, #D93025 100%);">
                                📧 Share via Email
                            </button>
                            <button onclick="downloadReport()" class="form-button" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                📄 Download Report
                            </button>
                            <button onclick="printReport()" class="form-button" style="background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);">
                                🖨️ Print Report
                            </button>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (isset($error_message)): ?>
                    <div class="alert alert-error"><?php echo $error_message; ?></div>
                <?php else: ?>
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-icon evaluations"></div>
                            <div class="stat-number"><?php echo $total_evaluations; ?></div>
                            <div class="stat-label">Total Evaluations</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon users">👥</div>
                            <div class="stat-number"><?php echo $total_users; ?></div>
                            <div class="stat-label">Total Users</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon lecturers"></div>
                            <div class="stat-number"><?php echo $total_lecturers; ?></div>
                            <div class="stat-label">Total Lecturers</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon rating"></div>
                            <div class="stat-number"><?php echo $avg_rating; ?></div>
                            <div class="stat-label">Average Rating</div>
                        </div>
                    </div>

                    <div class="table-container">
                        <div class="table-header">
                            <div class="table-title">Top Rated Lecturers</div>
                        </div>
                        <table>
                            <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>Lecturer</th>
                                    <th>Department</th>
                                    <th>Average Rating</th>
                                    <th>Total Evaluations</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                try {
                                    $sql = "SELECT 
                                    l.name, l.lecturer_id, l.department,
                                    AVG(rating) as avg_rating,
                                    COUNT(*) as total_evaluations
                                FROM (
                                    SELECT 
                                        e.lecturer_id,
                                        (CASE 
                                            WHEN JSON_EXTRACT(e.responses, '$.q1') = 'Excellent' THEN 5
                                            WHEN JSON_EXTRACT(e.responses, '$.q1') = 'Good' THEN 4
                                            WHEN JSON_EXTRACT(e.responses, '$.q1') = 'Average' THEN 3
                                            WHEN JSON_EXTRACT(e.responses, '$.q1') = 'Poor' THEN 2
                                            WHEN JSON_EXTRACT(e.responses, '$.q1') = 'Very Poor' THEN 1
                                            ELSE 0
                                        END +
                                        CASE 
                                            WHEN JSON_EXTRACT(e.responses, '$.q2') = 'Very Clear' THEN 5
                                            WHEN JSON_EXTRACT(e.responses, '$.q2') = 'Clear' THEN 4
                                            WHEN JSON_EXTRACT(e.responses, '$.q2') = 'Somewhat Clear' THEN 3
                                            WHEN JSON_EXTRACT(e.responses, '$.q2') = 'Unclear' THEN 2
                                            WHEN JSON_EXTRACT(e.responses, '$.q2') = 'Very Unclear' THEN 1
                                            ELSE 0
                                        END +
                                        CASE 
                                            WHEN JSON_EXTRACT(e.responses, '$.q3') = 'Excellent' THEN 5
                                            WHEN JSON_EXTRACT(e.responses, '$.q3') = 'Good' THEN 4
                                            WHEN JSON_EXTRACT(e.responses, '$.q3') = 'Average' THEN 3
                                            WHEN JSON_EXTRACT(e.responses, '$.q3') = 'Poor' THEN 2
                                            WHEN JSON_EXTRACT(e.responses, '$.q3') = 'Very Poor' THEN 1
                                            ELSE 0
                                        END +
                                        CASE 
                                            WHEN JSON_EXTRACT(e.responses, '$.q4') = 'Very Well' THEN 5
                                            WHEN JSON_EXTRACT(e.responses, '$.q4') = 'Well' THEN 4
                                            WHEN JSON_EXTRACT(e.responses, '$.q4') = 'Adequately' THEN 3
                                            WHEN JSON_EXTRACT(e.responses, '$.q4') = 'Poorly' THEN 2
                                            WHEN JSON_EXTRACT(e.responses, '$.q4') = 'Very Poorly' THEN 1
                                            ELSE 0
                                        END +
                                        CASE 
                                            WHEN JSON_EXTRACT(e.responses, '$.q5') = 'Excellent' THEN 5
                                            WHEN JSON_EXTRACT(e.responses, '$.q5') = 'Good' THEN 4
                                            WHEN JSON_EXTRACT(e.responses, '$.q5') = 'Average' THEN 3
                                            WHEN JSON_EXTRACT(e.responses, '$.q5') = 'Poor' THEN 2
                                            WHEN JSON_EXTRACT(e.responses, '$.q5') = 'Very Poor' THEN 1
                                            ELSE 0
                                        END) / 5.0 as rating
                                    FROM evaluations e $where_clause
                                ) as ratings 
                                JOIN lecturers l ON ratings.lecturer_id = l.id 
                                WHERE rating > 0
                                GROUP BY l.id, l.name, l.lecturer_id, l.department
                                ORDER BY avg_rating DESC, total_evaluations DESC
                                LIMIT 10";

                                    $stmt = $pdo->prepare($sql);
                                    $stmt->execute($params);
                                    $rank = 1;

                                    while ($lecturer = $stmt->fetch()) {
                                        echo "<tr>";
                                        echo "<td>" . $rank++ . "</td>";
                                        echo "<td>" . htmlspecialchars($lecturer['name']) . " (" . htmlspecialchars($lecturer['lecturer_id']) . ")</td>";
                                        echo "<td>" . htmlspecialchars($lecturer['department']) . "</td>";
                                        echo "<td>" . number_format($lecturer['avg_rating'], 1) . "/5</td>";
                                        echo "<td>" . $lecturer['total_evaluations'] . "</td>";
                                        echo "</tr>";
                                    }
                                } catch (PDOException $e) {
                                    echo "<tr><td colspan='5'>Error loading lecturer data: " . $e->getMessage() . "</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        function shareToWhatsApp() {
            const academicYear = '<?php echo $_GET['academic_year'] ?? ''; ?>';
            const semester = '<?php echo $_GET['semester'] ?? ''; ?>';
            const totalEvaluations = '<?php echo $total_evaluations ?? 0; ?>';
            const avgRating = '<?php echo $avg_rating ?? 'N/A'; ?>';
            const totalLecturers = '<?php echo $total_lecturers ?? 0; ?>';
            const currentDate = new Date().toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });

            let reportText = `🎓 *EDURATE EVALUATION REPORT*\n`;
            reportText += `━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n`;

            reportText += `📅 *Report Details:*\n`;
            reportText += `• Generated: ${currentDate}\n`;
            if (academicYear) {
                reportText += `• Academic Year: ${academicYear}\n`;
            }
            if (semester) {
                reportText += `• Semester: ${semester}\n`;
            }
            reportText += `\n`;

            reportText += `📊 *SUMMARY STATISTICS*\n`;
            reportText += `━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n`;
            reportText += `📝 Total Evaluations: *${totalEvaluations}*\n`;
            reportText += `⭐ Average Rating: *${avgRating}/5*\n`;
            reportText += `👨‍🏫 Total Lecturers: *${totalLecturers}*\n`;
            reportText += `\n`;

            reportText += `🏆 *TOP PERFORMING LECTURERS*\n`;
            reportText += `━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n`;

            // Get top lecturers data
            const tableRows = document.querySelectorAll('table tbody tr');
            tableRows.forEach((row, index) => {
                if (index < 5) { // Top 5 lecturers
                    const cells = row.querySelectorAll('td');
                    const rank = cells[0].textContent;
                    const lecturer = cells[1].textContent;
                    const department = cells[2].textContent;
                    const rating = cells[3].textContent;
                    const evaluations = cells[4].textContent;

                    reportText += `${rank}. *${lecturer}*\n`;
                    reportText += `   📚 Department: ${department}\n`;
                    reportText += `   ⭐ Rating: ${rating}\n`;
                    reportText += `   📊 Evaluations: ${evaluations}\n`;
                    reportText += `\n`;
                }
            });

            reportText += `━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n`;
            reportText += `📱 *Generated by EduRate Admin Portal*\n`;
            reportText += `📞 Contact: 0593883850\n`;
            reportText += `🌐 Educational Excellence Platform`;

            // Format phone number properly (remove any non-digit characters and ensure it starts with country code)
            let whatsappNumber = '0593883850';
            // If it doesn't start with +, add it (assuming Ghana number)
            if (!whatsappNumber.startsWith('+')) {
                whatsappNumber = '+233' + whatsappNumber.substring(1); // Convert 0593883850 to +233593883850
            }

            const encodedText = encodeURIComponent(reportText);

            // Use the most reliable WhatsApp sharing URL
            const whatsappUrl = `https://wa.me/${whatsappNumber}?text=${encodedText}`;

            // Simple and direct approach
            window.open(whatsappUrl, '_blank');
        }

        function downloadReport() {
            const academicYear = '<?php echo $_GET['academic_year'] ?? ''; ?>';
            const semester = '<?php echo $_GET['semester'] ?? ''; ?>';

            let reportContent = `EduRate Evaluation Report\n`;
            reportContent += `Generated on: ${new Date().toLocaleDateString()}\n\n`;

            if (academicYear) {
                reportContent += `Academic Year: ${academicYear}\n`;
            }
            if (semester) {
                reportContent += `Semester: ${semester}\n`;
            }

            reportContent += `\nSummary Statistics:\n`;
            reportContent += `Total Evaluations: <?php echo $total_evaluations ?? 0; ?>\n`;
            reportContent += `Average Rating: <?php echo $avg_rating ?? 'N/A'; ?>/5\n`;
            reportContent += `Total Lecturers: <?php echo $total_lecturers ?? 0; ?>\n\n`;

            reportContent += `Top Rated Lecturers:\n`;

            const tableRows = document.querySelectorAll('table tbody tr');
            tableRows.forEach((row) => {
                const cells = row.querySelectorAll('td');
                const rank = cells[0].textContent;
                const lecturer = cells[1].textContent;
                const department = cells[2].textContent;
                const rating = cells[3].textContent;
                const evaluations = cells[4].textContent;

                reportContent += `${rank}. ${lecturer}\n`;
                reportContent += `   Department: ${department}\n`;
                reportContent += `   Rating: ${rating} (${evaluations} evaluations)\n\n`;
            });

            const blob = new Blob([reportContent], {
                type: 'text/plain'
            });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `EduRate_Report_${academicYear || 'All'}_${semester || 'All'}.txt`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);
        }

        function printReport() {
            const printWindow = window.open('', '_blank');
            const academicYear = '<?php echo $_GET['academic_year'] ?? ''; ?>';
            const semester = '<?php echo $_GET['semester'] ?? ''; ?>';
            const currentDate = new Date().toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });

            let printContent = `
                <html>
                <head>
                    <title>EduRate Evaluation Report</title>
                    <style>
                        body { 
                            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
                            margin: 0; 
                            padding: 40px; 
                            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
                            min-height: 100vh;
                        }
                        .container {
                            max-width: 800px;
                            margin: 0 auto;
                            background: white;
                            border-radius: 20px;
                            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
                            overflow: hidden;
                        }
                        .header { 
                            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                            color: white;
                            text-align: center; 
                            padding: 40px 30px;
                            position: relative;
                        }
                        .header::before {
                            content: '';
                            position: absolute;
                            top: 0;
                            left: 0;
                            right: 0;
                            bottom: 0;
                            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/><circle cx="10" cy="60" r="0.5" fill="white" opacity="0.1"/><circle cx="90" cy="40" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
                            opacity: 0.3;
                        }
                        .header-content {
                            position: relative;
                            z-index: 2;
                        }
                        h1 { 
                            font-size: 36px;
                            font-weight: 800;
                            margin: 0 0 10px 0;
                            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
                        }
                        .subtitle {
                            font-size: 18px;
                            opacity: 0.9;
                            margin: 0;
                        }
                        .report-info {
                            background: rgba(255,255,255,0.1);
                            border-radius: 12px;
                            padding: 20px;
                            margin-top: 20px;
                            backdrop-filter: blur(10px);
                        }
                        .report-info p {
                            margin: 5px 0;
                            font-size: 14px;
                        }
                        .content {
                            padding: 40px 30px;
                        }
                        .stats { 
                            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
                            padding: 30px;
                            border-radius: 16px; 
                            margin: 30px 0;
                            border: 1px solid rgba(102, 126, 234, 0.1);
                            box-shadow: 0 8px 25px rgba(0,0,0,0.05);
                        }
                        .stats h3 {
                            color: #667eea;
                            font-size: 24px;
                            margin: 0 0 20px 0;
                            text-align: center;
                            font-weight: 700;
                        }
                        .stats-grid {
                            display: grid;
                            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                            gap: 20px;
                        }
                        .stat-item {
                            text-align: center;
                            padding: 20px;
                            background: white;
                            border-radius: 12px;
                            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
                        }
                        .stat-number {
                            font-size: 28px;
                            font-weight: 800;
                            color: #667eea;
                            margin-bottom: 5px;
                        }
                        .stat-label {
                            color: #666;
                            font-size: 14px;
                            font-weight: 500;
                        }
                        .section-title {
                            color: #667eea;
                            font-size: 28px;
                            margin: 40px 0 20px 0;
                            text-align: center;
                            font-weight: 700;
                        }
                        table { 
                            width: 100%; 
                            border-collapse: collapse; 
                            margin: 20px 0;
                            border-radius: 12px;
                            overflow: hidden;
                            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
                        }
                        th, td { 
                            padding: 15px 12px; 
                            text-align: left; 
                            border-bottom: 1px solid #eee;
                        }
                        th { 
                            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                            color: white;
                            font-weight: 600;
                            font-size: 14px;
                        }
                        tr:nth-child(even) {
                            background: #f8f9fa;
                        }
                        tr:hover {
                            background: #e3f2fd;
                        }
                        .footer { 
                            background: #333;
                            color: white;
                            text-align: center; 
                            padding: 30px;
                            margin-top: 40px;
                        }
                        .footer p {
                            margin: 5px 0;
                            opacity: 0.9;
                        }
                        @media print {
                            body { background: white; }
                            .container { box-shadow: none; }
                        }
                    </style>
                </head>
                <body>
                    <div class="container">
                        <div class="header">
                            <div class="header-content">
                                <h1>🎓 EduRate Evaluation Report</h1>
                                <p class="subtitle">Educational Excellence Platform</p>
                                <div class="report-info">
                                    <p><strong>Generated:</strong> ${currentDate}</p>
                                    ${academicYear ? `<p><strong>Academic Year:</strong> ${academicYear}</p>` : ''}
                                    ${semester ? `<p><strong>Semester:</strong> ${semester}</p>` : ''}
                                </div>
                            </div>
                        </div>
                        
                        <div class="content">
                            <div class="stats">
                                <h3>📊 Summary Statistics</h3>
                                <div class="stats-grid">
                                    <div class="stat-item">
                                        <div class="stat-number"><?php echo $total_evaluations ?? 0; ?></div>
                                        <div class="stat-label">Total Evaluations</div>
                                    </div>
                                    <div class="stat-item">
                                        <div class="stat-number"><?php echo $avg_rating ?? 'N/A'; ?>/5</div>
                                        <div class="stat-label">Average Rating</div>
                                    </div>
                                    <div class="stat-item">
                                        <div class="stat-number"><?php echo $total_lecturers ?? 0; ?></div>
                                        <div class="stat-label">Total Lecturers</div>
                                    </div>
                                </div>
                            </div>
                            
                            <h3 class="section-title">🏆 Top Rated Lecturers</h3>
                            <table>
                                <thead>
                                    <tr>
                                        <th>Rank</th>
                                        <th>Lecturer</th>
                                        <th>Department</th>
                                        <th>Average Rating</th>
                                        <th>Total Evaluations</th>
                                    </tr>
                                </thead>
                                <tbody>
            `;

            const tableRows = document.querySelectorAll('table tbody tr');
            tableRows.forEach((row) => {
                const cells = row.querySelectorAll('td');
                printContent += `
                    <tr>
                        <td>${cells[0].textContent}</td>
                        <td>${cells[1].textContent}</td>
                        <td>${cells[2].textContent}</td>
                        <td>${cells[3].textContent}</td>
                        <td>${cells[4].textContent}</td>
                    </tr>
                `;
            });

            printContent += `
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="footer">
                            <p><strong>Generated by EduRate Admin Portal</strong></p>
                            <p>📞 Contact: 0593883850</p>
                            <p>🌐 Educational Excellence Platform</p>
                        </div>
                    </div>
                </body>
                </html>
            `;

            printWindow.document.write(printContent);
            printWindow.document.close();
            printWindow.print();
        }

        function shareViaEmail() {
            try {
                const academicYear = '<?php echo $_GET['academic_year'] ?? ''; ?>';
                const semester = '<?php echo $_GET['semester'] ?? ''; ?>';
                const totalEvaluations = '<?php echo $total_evaluations ?? 0; ?>';
                const avgRating = '<?php echo $avg_rating ?? 'N/A'; ?>';
                const totalLecturers = '<?php echo $total_lecturers ?? 0; ?>';
                const currentDate = new Date().toLocaleDateString('en-US', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });

                // Create email subject
                let subject = 'EduRate Evaluation Report';
                if (academicYear) {
                    subject += ` - ${academicYear}`;
                }
                if (semester) {
                    subject += ` - Semester ${semester}`;
                }

                // Create email body
                let emailBody = `Dear Gideon,\n\n`;
                emailBody += `Please find below the EduRate Evaluation Report:\n\n`;
                emailBody += `━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n`;
                emailBody += `📅 REPORT DETAILS\n`;
                emailBody += `━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n`;
                emailBody += `• Generated: ${currentDate}\n`;
                if (academicYear) {
                    emailBody += `• Academic Year: ${academicYear}\n`;
                }
                if (semester) {
                    emailBody += `• Semester: ${semester}\n`;
                }
                emailBody += `\n`;

                emailBody += `📊 SUMMARY STATISTICS\n`;
                emailBody += `━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n`;
                emailBody += `• Total Evaluations: ${totalEvaluations}\n`;
                emailBody += `• Average Rating: ${avgRating}/5\n`;
                emailBody += `• Total Lecturers: ${totalLecturers}\n`;
                emailBody += `\n`;

                emailBody += `🏆 TOP PERFORMING LECTURERS\n`;
                emailBody += `━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n`;

                // Get top lecturers data
                const tableRows = document.querySelectorAll('table tbody tr');
                tableRows.forEach((row, index) => {
                    if (index < 5) { // Top 5 lecturers
                        const cells = row.querySelectorAll('td');
                        const rank = cells[0].textContent;
                        const lecturer = cells[1].textContent;
                        const department = cells[2].textContent;
                        const rating = cells[3].textContent;
                        const evaluations = cells[4].textContent;

                        emailBody += `${rank}. ${lecturer}\n`;
                        emailBody += `   Department: ${department}\n`;
                        emailBody += `   Rating: ${rating}\n`;
                        emailBody += `   Evaluations: ${evaluations}\n`;
                        emailBody += `\n`;
                    }
                });

                emailBody += `━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n`;
                emailBody += `Best regards,\n`;
                emailBody += `EduRate Admin Portal\n`;
                emailBody += `📞 Contact: 0593883850\n`;
                emailBody += `🌐 Educational Excellence Platform`;

                // Create Gmail compose link
                const emailAddress = 'gideonelikplimg3@gmail.com';
                const encodedSubject = encodeURIComponent(subject);
                const encodedBody = encodeURIComponent(emailBody);
                const gmailLink = `https://mail.google.com/mail/?view=cm&fs=1&to=${emailAddress}&su=${encodedSubject}&body=${encodedBody}`;

                // Open Gmail compose window
                window.open(gmailLink, '_blank');
            } catch (error) {
                console.error('Email sharing error:', error);
                alert('Error creating email. Please try again.');
            }
        }
    </script>
</body>

</html>