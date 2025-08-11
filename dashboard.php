<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header("Location: login.html?error=session_expired");
    exit;
}

// Check session timeout (8 hours)
$session_timeout = 8 * 60 * 60; // 8 hours in seconds
if (isset($_SESSION['admin_login_time']) && (time() - $_SESSION['admin_login_time']) > $session_timeout) {
    // Session expired
    session_destroy();
    header("Location: login.html?error=session_expired");
    exit;
}

// Refresh session timeout
$_SESSION['admin_login_time'] = time();

include '../db.php';
?>
<!DOCTYPE html>
<html>

<head>
    <title>Admin Dashboard - EduRate</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="styles.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: #333;
        }

        .container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
            color: white;
            padding: 30px 20px;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }

        .sidebar-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .sidebar-logo {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 24px;
        }

        .sidebar-title {
            font-size: 26px;
            font-weight: 800;
            margin-bottom: 8px;
            color: white;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        .sidebar-subtitle {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .sidebar-nav {
            margin-top: 30px;
        }

        .sidebar-nav a {
            display: block;
            padding: 12px 15px;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .sidebar-nav a:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 280px;
        }

        /* Top Navigation */
        .top-nav {
            background: white;
            padding: 20px 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .welcome-text {
            font-size: 18px;
            font-weight: 600;
            color: #333;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .nav-button {
            padding: 8px 16px;
            background: #1e3a8a;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            transition: background 0.3s ease;
        }

        .nav-button:hover {
            background: #1e40af;
        }

        .logout-btn {
            background: #dc3545;
        }

        .logout-btn:hover {
            background: #c82333;
        }

        /* Content Area */
        .content {
            padding: 30px;
        }

        .page-title {
            font-size: 28px;
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
        }

        .page-subtitle {
            color: #666;
            margin-bottom: 30px;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 20px;
            color: white;
        }

        .stat-icon.users {
            background: linear-gradient(135deg, #1e3a8a, #1e40af);
        }

        .stat-icon.lecturers {
            background: linear-gradient(135deg, #f093fb, #f5576c);
        }

        .stat-icon.evaluations {
            background: linear-gradient(135deg, #4facfe, #00f2fe);
        }

        .stat-icon.rating {
            background: linear-gradient(135deg, #43e97b, #38f9d7);
        }

        .stat-number {
            font-size: 2.5em;
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
        }

        .stat-label {
            color: #666;
            font-weight: 500;
        }

        /* Charts */
        .chart-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(450px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .chart-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .chart-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .chart-title::before {
            content: '';
            width: 4px;
            height: 20px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 2px;
        }

        /* Table */
        .table-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .table-header {
            padding: 20px 25px;
            border-bottom: 1px solid #eee;
        }

        .table-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f8f9fa;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 1px solid #eee;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        tr:hover {
            background: #f8f9fa;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
                height: auto;
            }

            .main-content {
                margin-left: 0;
            }

            .container {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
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
                    <div class="welcome-text">Welcome back, Administrator! 👋</div>
                </div>
                <div class="nav-right">
                    <a href="add_admin.php" class="nav-button"> Add Admin</a>
                    <a href="add_lecturer.php" class="nav-button"> Add Lecturer</a>
                    <a href="logout.php" class="nav-button logout-btn"> Logout</a>
                </div>
            </div>

            <!-- Content Area -->
            <div class="content">
                <h1 class="page-title">Dashboard Overview</h1>
                <p class="page-subtitle">Monitor your evaluation system performance and insights</p>

                <section>
                    <p>Welcome, <?php echo htmlspecialchars($_SESSION['admin_full_name'] ?? $_SESSION['admin_username']); ?>! Here's your evaluation system overview.</p>

                    <?php
                    try {
                        // Get basic statistics
                        $total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
                        $total_lecturers = $pdo->query("SELECT COUNT(*) FROM lecturers")->fetchColumn();
                        $total_evaluations = $pdo->query("SELECT COUNT(*) FROM evaluations")->fetchColumn();

                        // Calculate average rating
                        $avg_rating_query = "SELECT AVG(rating) as avg_rating FROM (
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
                FROM evaluations e
            ) as ratings WHERE rating > 0";

                        $avg_rating = $pdo->query($avg_rating_query)->fetchColumn();
                        $avg_rating = $avg_rating ? number_format($avg_rating, 1) : 'N/A';
                    ?>

                        <div class="stats-grid">
                            <div class="stat-card">
                                <div class="stat-icon users"></div>
                                <div class="stat-number"><?php echo $total_users; ?></div>
                                <div class="stat-label">Total Users</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-icon lecturers"></div>
                                <div class="stat-number"><?php echo $total_lecturers; ?></div>
                                <div class="stat-label">Total Lecturers</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-icon evaluations"></div>
                                <div class="stat-number"><?php echo $total_evaluations; ?></div>
                                <div class="stat-label">Total Evaluations</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-icon rating"></div>
                                <div class="stat-number"><?php echo $avg_rating; ?></div>
                                <div class="stat-label">Average Rating</div>
                            </div>
                        </div>

                        <div class="chart-container">
                            <!-- Evaluations by Academic Year Chart -->
                            <div class="chart-card">
                                <div class="chart-title">Evaluations by Academic Year</div>
                                <canvas id="academicYearChart"></canvas>
                            </div>

                            <!-- Rating Distribution Chart -->
                            <div class="chart-card">
                                <div class="chart-title">Rating Distribution</div>
                                <canvas id="ratingDistributionChart"></canvas>
                            </div>

                            <!-- Top Rated Lecturers Chart -->
                            <div class="chart-card">
                                <div class="chart-title">Top 5 Rated Lecturers</div>
                                <canvas id="topLecturersChart"></canvas>
                            </div>

                            <!-- Monthly Evaluation Trends -->
                            <div class="chart-card">
                                <div class="chart-title">Monthly Evaluation Trends</div>
                                <canvas id="monthlyTrendsChart"></canvas>
                            </div>
                        </div>

                        <!-- Recent Evaluations Table -->
                        <div class="table-container">
                            <div class="table-header">
                                <div class="table-title">Recent Evaluations</div>
                            </div>
                            <table>
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Student</th>
                                        <th>Lecturer</th>
                                        <th>Academic Year</th>
                                        <th>Semester</th>
                                        <th>Rating</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $recent_evaluations = $pdo->query("
                    SELECT e.*, u.username, l.name as lecturer_name, l.lecturer_id 
                    FROM evaluations e 
                    JOIN users u ON e.user_id = u.id 
                    JOIN lecturers l ON e.lecturer_id = l.id 
                    ORDER BY e.submitted_at DESC 
                    LIMIT 10
                ");

                                    while ($evaluation = $recent_evaluations->fetch()) {
                                        $responses = json_decode($evaluation['responses'], true);
                                        $overall_rating = 'N/A';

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
                                        echo "<td>" . date('M d, Y', strtotime($evaluation['submitted_at'])) . "</td>";
                                        echo "<td>" . htmlspecialchars($evaluation['username']) . "</td>";
                                        echo "<td>" . htmlspecialchars($evaluation['lecturer_name']) . "</td>";
                                        echo "<td>" . htmlspecialchars($evaluation['academic_year']) . "</td>";
                                        echo "<td>" . htmlspecialchars($evaluation['semester']) . "</td>";
                                        echo "<td>" . $overall_rating . "</td>";
                                        echo "</tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>

                        <?php
                        // Get data for charts
                        $academic_year_data = $pdo->query("
            SELECT academic_year, COUNT(*) as count 
            FROM evaluations 
            GROUP BY academic_year 
            ORDER BY academic_year
        ")->fetchAll();

                        $rating_distribution = $pdo->query("
            SELECT 
                CASE 
                    WHEN rating >= 4.5 THEN 'Excellent (4.5-5.0)'
                    WHEN rating >= 3.5 THEN 'Good (3.5-4.4)'
                    WHEN rating >= 2.5 THEN 'Average (2.5-3.4)'
                    WHEN rating >= 1.5 THEN 'Poor (1.5-2.4)'
                    ELSE 'Very Poor (1.0-1.4)'
                END as rating_category,
                COUNT(*) as count
            FROM (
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
                FROM evaluations e
            ) as ratings WHERE rating > 0
            GROUP BY rating_category
            ORDER BY 
                CASE rating_category
                    WHEN 'Excellent (4.5-5.0)' THEN 1
                    WHEN 'Good (3.5-4.4)' THEN 2
                    WHEN 'Average (2.5-3.4)' THEN 3
                    WHEN 'Poor (1.5-2.4)' THEN 4
                    WHEN 'Very Poor (1.0-1.4)' THEN 5
                END
        ")->fetchAll();

                        $top_lecturers = $pdo->query("
            SELECT 
                l.name, l.lecturer_id,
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
                FROM evaluations e
            ) as ratings 
            JOIN lecturers l ON ratings.lecturer_id = l.id 
            WHERE rating > 0
            GROUP BY l.id, l.name, l.lecturer_id
            HAVING COUNT(*) >= 1
            ORDER BY avg_rating DESC, total_evaluations DESC
            LIMIT 5
        ")->fetchAll();

                        $monthly_trends = $pdo->query("
            SELECT 
                DATE_FORMAT(submitted_at, '%Y-%m') as month,
                COUNT(*) as count
            FROM evaluations 
            GROUP BY DATE_FORMAT(submitted_at, '%Y-%m')
            ORDER BY month DESC
            LIMIT 12
        ")->fetchAll();
                        ?>

                        <script>
                            // Academic Year Chart
                            const academicYearCtx = document.getElementById('academicYearChart').getContext('2d');
                            new Chart(academicYearCtx, {
                                type: 'bar',
                                data: {
                                    labels: <?php echo json_encode(array_column($academic_year_data, 'academic_year')); ?>,
                                    datasets: [{
                                        label: 'Number of Evaluations',
                                        data: <?php echo json_encode(array_column($academic_year_data, 'count')); ?>,
                                        backgroundColor: 'rgba(54, 162, 235, 0.8)',
                                        borderColor: 'rgba(54, 162, 235, 1)',
                                        borderWidth: 1
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    scales: {
                                        y: {
                                            beginAtZero: true
                                        }
                                    }
                                }
                            });

                            // Rating Distribution Chart
                            const ratingDistributionCtx = document.getElementById('ratingDistributionChart').getContext('2d');
                            new Chart(ratingDistributionCtx, {
                                type: 'doughnut',
                                data: {
                                    labels: <?php echo json_encode(array_column($rating_distribution, 'rating_category')); ?>,
                                    datasets: [{
                                        data: <?php echo json_encode(array_column($rating_distribution, 'count')); ?>,
                                        backgroundColor: [
                                            'rgba(75, 192, 192, 0.8)',
                                            'rgba(54, 162, 235, 0.8)',
                                            'rgba(255, 205, 86, 0.8)',
                                            'rgba(255, 99, 132, 0.8)',
                                            'rgba(153, 102, 255, 0.8)'
                                        ],
                                        borderWidth: 1
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    plugins: {
                                        legend: {
                                            position: 'bottom'
                                        }
                                    }
                                }
                            });

                            // Top Lecturers Chart
                            const topLecturersCtx = document.getElementById('topLecturersChart').getContext('2d');
                            new Chart(topLecturersCtx, {
                                type: 'bar',
                                data: {
                                    labels: <?php echo json_encode(array_map(function ($lecturer) {
                                                return $lecturer['name'] . ' (' . $lecturer['lecturer_id'] . ')';
                                            }, $top_lecturers)); ?>,
                                    datasets: [{
                                        label: 'Average Rating',
                                        data: <?php echo json_encode(array_map(function ($lecturer) {
                                                    return round($lecturer['avg_rating'], 1);
                                                }, $top_lecturers)); ?>,
                                        backgroundColor: 'rgba(75, 192, 192, 0.8)',
                                        borderColor: 'rgba(75, 192, 192, 1)',
                                        borderWidth: 1
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    indexAxis: 'y',
                                    scales: {
                                        x: {
                                            beginAtZero: true,
                                            max: 5
                                        }
                                    }
                                }
                            });

                            // Monthly Trends Chart
                            const monthlyTrendsCtx = document.getElementById('monthlyTrendsChart').getContext('2d');
                            new Chart(monthlyTrendsCtx, {
                                type: 'line',
                                data: {
                                    labels: <?php echo json_encode(array_column($monthly_trends, 'month')); ?>,
                                    datasets: [{
                                        label: 'Evaluations per Month',
                                        data: <?php echo json_encode(array_column($monthly_trends, 'count')); ?>,
                                        borderColor: 'rgba(255, 99, 132, 1)',
                                        backgroundColor: 'rgba(255, 99, 132, 0.1)',
                                        borderWidth: 2,
                                        fill: true
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    scales: {
                                        y: {
                                            beginAtZero: true
                                        }
                                    }
                                }
                            });
                        </script>

                    <?php
                    } catch (PDOException $e) {
                        echo "<p style='color: red;'>Error loading dashboard data: " . $e->getMessage() . "</p>";
                    }
                    ?>
                </section>
            </div>
        </div>
    </div>
</body>

</html>