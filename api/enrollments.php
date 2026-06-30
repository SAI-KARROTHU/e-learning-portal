<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'enroll':
        enrollInCourse();
        break;
    case 'get_user_enrollments':
        getUserEnrollments();
        break;
    case 'get_course_enrollments':
        getCourseEnrollments();
        break;
    case 'update_progress':
        updateProgress();
        break;
    case 'unenroll':
        unenrollFromCourse();
        break;
    default:
        sendJsonResponse(false, 'Invalid action');
}

function enrollInCourse() {
    global $conn;
    
    if (!isLoggedIn()) {
        sendJsonResponse(false, 'User must be logged in');
    }
    
    $data = json_decode(file_get_contents('php://input'), true);
    $courseId = intval($data['courseId'] ?? 0);
    $userId = getCurrentUserId();
    
    if ($courseId === 0) {
        sendJsonResponse(false, 'Course ID is required');
    }
    
    // Check if already enrolled
    $checkEnrollment = "SELECT enrollment_id FROM enrollments WHERE user_id = $userId AND course_id = $courseId";
    $result = $conn->query($checkEnrollment);
    
    if ($result->num_rows > 0) {
        sendJsonResponse(false, 'Already enrolled in this course');
    }
    
    // Check if course exists and is published
    $checkCourse = "SELECT course_id FROM courses WHERE course_id = $courseId AND is_published = TRUE";
    $courseResult = $conn->query($checkCourse);
    
    if ($courseResult->num_rows === 0) {
        sendJsonResponse(false, 'Course not found or not available');
    }
    
    $sql = "INSERT INTO enrollments (user_id, course_id) VALUES ($userId, $courseId)";
    
    if ($conn->query($sql)) {
        sendJsonResponse(true, 'Enrolled successfully', ['enrollmentId' => $conn->insert_id]);
    } else {
        sendJsonResponse(false, 'Enrollment failed: ' . $conn->error);
    }
}

function getUserEnrollments() {
    global $conn;
    
    if (!isLoggedIn()) {
        sendJsonResponse(false, 'User must be logged in');
    }
    
    $userId = getCurrentUserId();
    
    $sql = "SELECT e.*, c.title, c.description, c.thumbnail_url, c.duration_hours, 
            cat.category_name, u.full_name as instructor_name,
            (SELECT COUNT(*) FROM lessons WHERE course_id = c.course_id) as total_lessons,
            (SELECT COUNT(*) FROM lesson_progress lp 
             JOIN lessons l ON lp.lesson_id = l.lesson_id 
             WHERE l.course_id = c.course_id AND lp.user_id = $userId AND lp.is_completed = TRUE) as completed_lessons
            FROM enrollments e
            JOIN courses c ON e.course_id = c.course_id
            LEFT JOIN categories cat ON c.category_id = cat.category_id
            LEFT JOIN users u ON c.instructor_id = u.user_id
            WHERE e.user_id = $userId
            ORDER BY e.enrollment_date DESC";
    
    $result = $conn->query($sql);
    
    $enrollments = [];
    while ($row = $result->fetch_assoc()) {
        // Calculate progress percentage
        $totalLessons = intval($row['total_lessons']);
        $completedLessons = intval($row['completed_lessons']);
        
        if ($totalLessons > 0) {
            $progress = round(($completedLessons / $totalLessons) * 100);
        } else {
            $progress = 0;
        }
        
        $row['progress_percentage'] = $progress;
        $enrollments[] = $row;
    }
    
    sendJsonResponse(true, 'Enrollments retrieved successfully', $enrollments);
}

function getCourseEnrollments() {
    global $conn;
    
    if (!isAdmin()) {
        sendJsonResponse(false, 'Unauthorized access');
    }
    
    $courseId = intval($_GET['id'] ?? 0);
    
    if ($courseId === 0) {
        sendJsonResponse(false, 'Course ID is required');
    }
    
    $sql = "SELECT e.*, u.full_name, u.email 
            FROM enrollments e
            JOIN users u ON e.user_id = u.user_id
            WHERE e.course_id = $courseId
            ORDER BY e.enrollment_date DESC";
    
    $result = $conn->query($sql);
    
    $enrollments = [];
    while ($row = $result->fetch_assoc()) {
        $enrollments[] = $row;
    }
    
    sendJsonResponse(true, 'Course enrollments retrieved successfully', $enrollments);
}

function updateProgress() {
    global $conn;
    
    if (!isLoggedIn()) {
        sendJsonResponse(false, 'User must be logged in');
    }
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    $courseId = intval($data['courseId'] ?? 0);
    $userId = getCurrentUserId();
    $progress = intval($data['progress'] ?? 0);
    
    if ($courseId === 0) {
        sendJsonResponse(false, 'Course ID is required');
    }
    
    if ($progress < 0 || $progress > 100) {
        sendJsonResponse(false, 'Progress must be between 0 and 100');
    }
    
    $status = $progress >= 100 ? 'completed' : 'active';
    
    $sql = "UPDATE enrollments 
            SET progress_percentage = $progress, status = '$status'
            WHERE user_id = $userId AND course_id = $courseId";
    
    if ($conn->query($sql)) {
        sendJsonResponse(true, 'Progress updated successfully');
    } else {
        sendJsonResponse(false, 'Failed to update progress: ' . $conn->error);
    }
}

function unenrollFromCourse() {
    global $conn;
    
    if (!isLoggedIn()) {
        sendJsonResponse(false, 'User must be logged in');
    }
    
    $data = json_decode(file_get_contents('php://input'), true);
    $courseId = intval($data['courseId'] ?? 0);
    $userId = getCurrentUserId();
    
    if ($courseId === 0) {
        sendJsonResponse(false, 'Course ID is required');
    }
    
    $sql = "DELETE FROM enrollments WHERE user_id = $userId AND course_id = $courseId";
    
    if ($conn->query($sql)) {
        sendJsonResponse(true, 'Unenrolled successfully');
    } else {
        sendJsonResponse(false, 'Failed to unenroll: ' . $conn->error);
    }
}
?>
