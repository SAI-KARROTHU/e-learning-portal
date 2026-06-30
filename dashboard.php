<?php
require_once 'includes/config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - E-Learning Portal</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="logo" style="margin-bottom: 2rem;">🎓 E-Learn</div>
            <nav class="sidebar-menu">
                <a href="dashboard.php" class="active">My Courses</a>
                <a href="index.php">Browse Courses</a>
                <a href="#" onclick="showProfile()">Profile</a>
                <a href="api/auth.php?action=logout">Logout</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="dashboard-header">
                <div>
                    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h1>
                    <p>Continue your learning journey</p>
                </div>
                <div class="user-info">
                    <span><?php echo htmlspecialchars($_SESSION['email']); ?></span>
                </div>
            </div>

            <!-- Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Enrolled Courses</h3>
                    <div class="value" id="enrolledCount">0</div>
                </div>
                <div class="stat-card">
                    <h3>In Progress</h3>
                    <div class="value" id="inProgressCount">0</div>
                </div>
                <div class="stat-card">
                    <h3>Completed</h3>
                    <div class="value" id="completedCount">0</div>
                </div>
                <div class="stat-card">
                    <h3>Hours Learned</h3>
                    <div class="value" id="hoursLearned">0</div>
                </div>
            </div>

            <!-- Enrolled Courses -->
            <div class="enrolled-courses">
                <h2>My Enrolled Courses</h2>
                <div id="enrolledCoursesList">
                    <div class="spinner"></div>
                </div>
            </div>
        </main>
    </div>

    <script src="assets/js/dashboard.js"></script>
</body>
</html>
