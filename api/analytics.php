<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'get_dashboard_stats':
        getDashboardStats();
        break;
    case 'get_enrollment_chart':
        getEnrollmentChart();
        break;
    case 'get_category_distribution':
        getCategoryDistribution();
        break;
    case 'get_revenue_chart':
        getRevenueChart();
        break;
    case 'get_user_activity':
        getUserActivity();
        break;
    default:
        sendJsonResponse(false, 'Invalid action');
}

function getDashboardStats() {
    global $conn;
    
    if (!isAdmin()) {
        sendJsonResponse(false, 'Unauthorized access');
    }
    
    $stats = [];
    
    // Total users
    $usersResult = $conn->query("SELECT COUNT(*) as count FROM users");
    $stats['totalUsers'] = $usersResult->fetch_assoc()['count'];
    
    // Total courses
    $coursesResult = $conn->query("SELECT COUNT(*) as count FROM courses WHERE is_published = TRUE");
    $stats['totalCourses'] = $coursesResult->fetch_assoc()['count'];
    
    // Total enrollments
    $enrollmentsResult = $conn->query("SELECT COUNT(*) as count FROM enrollments");
    $stats['totalEnrollments'] = $enrollmentsResult->fetch_assoc()['count'];
    
    // Total revenue
    $revenueResult = $conn->query("SELECT SUM(c.price) as total FROM enrollments e JOIN courses c ON e.course_id = c.course_id");
    $stats['totalRevenue'] = $revenueResult->fetch_assoc()['total'] ?? 0;
    
    // Active enrollments
    $activeResult = $conn->query("SELECT COUNT(*) as count FROM enrollments WHERE status = 'active'");
    $stats['activeEnrollments'] = $activeResult->fetch_assoc()['count'];
    
    // Completed enrollments
    $completedResult = $conn->query("SELECT COUNT(*) as count FROM enrollments WHERE status = 'completed'");
    $stats['completedEnrollments'] = $completedResult->fetch_assoc()['count'];
    
    // New users this month
    $newUsersResult = $conn->query("SELECT COUNT(*) as count FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)");
    $stats['newUsersThisMonth'] = $newUsersResult->fetch_assoc()['count'];
    
    // New enrollments this month
    $newEnrollmentsResult = $conn->query("SELECT COUNT(*) as count FROM enrollments WHERE enrollment_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)");
    $stats['newEnrollmentsThisMonth'] = $newEnrollmentsResult->fetch_assoc()['count'];
    
    sendJsonResponse(true, 'Dashboard stats retrieved successfully', $stats);
}

function getEnrollmentChart() {
    global $conn;
    
    if (!isAdmin()) {
        sendJsonResponse(false, 'Unauthorized access');
    }
    
    // Get enrollments by month for the last 6 months
    $sql = "SELECT DATE_FORMAT(enrollment_date, '%Y-%m') as month, COUNT(*) as count 
            FROM enrollments 
            WHERE enrollment_date >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
            GROUP BY DATE_FORMAT(enrollment_date, '%Y-%m')
            ORDER BY month";
    
    $result = $conn->query($sql);
    
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = [
            'month' => $row['month'],
            'count' => intval($row['count'])
        ];
    }
    
    sendJsonResponse(true, 'Enrollment chart data retrieved', $data);
}

function getCategoryDistribution() {
    global $conn;
    
    if (!isAdmin()) {
        sendJsonResponse(false, 'Unauthorized access');
    }
    
    $sql = "SELECT cat.category_name, COUNT(c.course_id) as count 
            FROM categories cat
            LEFT JOIN courses c ON cat.category_id = c.category_id AND c.is_published = TRUE
            GROUP BY cat.category_id, cat.category_name
            ORDER BY count DESC";
    
    $result = $conn->query($sql);
    
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = [
            'category' => $row['category_name'],
            'count' => intval($row['count'])
        ];
    }
    
    sendJsonResponse(true, 'Category distribution retrieved', $data);
}

function getRevenueChart() {
    global $conn;
    
    if (!isAdmin()) {
        sendJsonResponse(false, 'Unauthorized access');
    }
    
    $sql = "SELECT DATE_FORMAT(e.enrollment_date, '%Y-%m') as month, SUM(c.price) as revenue 
            FROM enrollments e
            JOIN courses c ON e.course_id = c.course_id
            WHERE e.enrollment_date >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
            GROUP BY DATE_FORMAT(e.enrollment_date, '%Y-%m')
            ORDER BY month";
    
    $result = $conn->query($sql);
    
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = [
            'month' => $row['month'],
            'revenue' => floatval($row['revenue'])
        ];
    }
    
    sendJsonResponse(true, 'Revenue chart data retrieved', $data);
}

function getUserActivity() {
    global $conn;
    
    if (!isAdmin()) {
        sendJsonResponse(false, 'Unauthorized access');
    }
    
    // Get user registrations by day for the last 7 days
    $sql = "SELECT DATE(created_at) as date, COUNT(*) as count 
            FROM users 
            WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
            GROUP BY DATE(created_at)
            ORDER BY date";
    
    $result = $conn->query($sql);
    
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = [
            'date' => $row['date'],
            'count' => intval($row['count'])
        ];
    }
    
    sendJsonResponse(true, 'User activity data retrieved', $data);
}
?>
