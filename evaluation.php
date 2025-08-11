<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evaluation - Lecturer Evaluation System</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>

<body>
    <div class="min-h-screen bg-gray-50">
        <!-- Header -->
        <div class="bg-white shadow-sm border-b animate-fade-in">
            <div class="container mx-auto px-4 py-4">
                <div class="flex justify-between items-center">
                    <div class="flex items-center space-x-4">
                        <button class="btn btn-ghost flex items-center space-x-2 hover-scale" onclick="navigateTo('index.html')">
                            <i class="fas fa-arrow-left"></i>
                            <span>Back to Home</span>
                        </button>
                        <h1 class="text-2xl font-bold text-gray-900" id="welcomeMessage">
                            Hello, <?php echo htmlspecialchars($_SESSION['username']); ?>
                        </h1>
                    </div>
                    <button class="btn btn-outline hover-scale" onclick="logout()">
                        <i class="fas fa-sign-out-alt mr-2"></i>
                        Logout
                    </button>
                </div>
            </div>
        </div>

        <div class="container mx-auto px-4 py-8">
            <!-- Academic Selection -->
            <div class="card mb-8 animate-fade-in">
                <div class="card-header">
                    <h3 class="card-title">Academic Selection</h3>
                </div>
                <div class="card-content">
                    <div class="grid md:grid-cols-2 gap-4 mb-6">
                        <div class="form-group">
                            <label for="academicYear">Academic Year</label>
                            <select id="academicYear" class="hover-scale">
                                <option value="">Select Academic Year</option>
                                <option value="2023-2024">2023-2024</option>
                                <option value="2024-2025">2024-2025</option>
                                <option value="2025-2026">2025-2026</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="semester">Semester</label>
                            <select id="semester" class="hover-scale">
                                <option value="">Select Semester</option>
                                <option value="One">Semester One</option>
                                <option value="Two">Semester Two</option>
                            </select>
                        </div>
                    </div>
                    <div id="selectionSummary" class="hidden bg-blue-50 p-4 rounded-lg animate-scale-in">
                        <p class="text-sm font-medium text-blue-900" id="selectedYear"></p>
                        <p class="text-sm font-medium text-blue-900" id="selectedSemester"></p>
                    </div>
                </div>
            </div>

            <!-- Lecturer Table -->
            <div id="lecturerTable" class="card animate-fade-in hidden" style="animation-delay: 0.3s;">
                <div class="card-header">
                    <h3 class="card-title" id="lecturerCount">Available Lecturers</h3>
                </div>
                <div class="card-content">
                    <div class="table-container">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Lecturer ID</th>
                                    <th>Lecturer Name</th>
                                    <th class="text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody id="lecturerTableBody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="main.js"></script>
    <script src="evaluation.js"></script>
</body>

</html>