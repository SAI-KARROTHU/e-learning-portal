<?php
require_once '../includes/config.php';

if (!isLoggedIn() || !isAdmin()) {
    header('Location: ../login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - E-Learning Portal</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="logo" style="margin-bottom: 2rem;">🎓 Admin Panel</div>
            <nav class="sidebar-menu">
                <a href="dashboard.php" class="active">Dashboard</a>
                <a href="courses.php">Manage Courses</a>
                <a href="users.php">Manage Users</a>
                <a href="../index.php">View Site</a>
                <a href="../api/auth.php?action=logout">Logout</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="dashboard-header">
                <div>
                    <h1>Admin Dashboard</h1>
                    <p>Overview of platform performance</p>
                </div>
                <div class="user-info">
                    <span><?php echo htmlspecialchars($_SESSION['full_name']); ?> (Admin)</span>
                </div>
            </div>

            <!-- Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Users</h3>
                    <div class="value" id="totalUsers">0</div>
                </div>
                <div class="stat-card">
                    <h3>Total Courses</h3>
                    <div class="value" id="totalCourses">0</div>
                </div>
                <div class="stat-card">
                    <h3>Total Enrollments</h3>
                    <div class="value" id="totalEnrollments">0</div>
                </div>
                <div class="stat-card">
                    <h3>Total Revenue</h3>
                    <div class="value" id="totalRevenue">$0</div>
                </div>
            </div>

            <!-- Charts -->
            <div class="chart-container">
                <h3>Enrollment Trends (Last 6 Months)</h3>
                <canvas id="enrollmentChart"></canvas>
            </div>

            <div class="stats-grid">
                <div class="chart-container">
                    <h3>Category Distribution</h3>
                    <canvas id="categoryChart"></canvas>
                </div>
                <div class="chart-container">
                    <h3>Revenue Trends</h3>
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="enrolled-courses">
                <h2>Recent Activity</h2>
                <div class="stats-grid">
                    <div class="stat-card">
                        <h3>New Users (30 Days)</h3>
                        <div class="value" id="newUsers">0</div>
                    </div>
                    <div class="stat-card">
                        <h3>New Enrollments (30 Days)</h3>
                        <div class="value" id="newEnrollments">0</div>
                    </div>
                    <div class="stat-card">
                        <h3>Active Enrollments</h3>
                        <div class="value" id="activeEnrollments">0</div>
                    </div>
                    <div class="stat-card">
                        <h3>Completed Courses</h3>
                        <div class="value" id="completedEnrollments">0</div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="../assets/js/admin.js"></script>
</body>
</html>
