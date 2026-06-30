<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'get_all':
        getAllCourses();
        break;
    case 'get_by_id':
        getCourseById();
        break;
    case 'search':
        searchCourses();
        break;
    case 'create':
        createCourse();
        break;
    case 'update':
        updateCourse();
        break;
    case 'delete':
        deleteCourse();
        break;
    case 'get_categories':
        getCategories();
        break;
    default:
        sendJsonResponse(false, 'Invalid action');
}

function getAllCourses() {
    global $conn;
    
    $categoryFilter = $_GET['category'] ?? '';
    $difficultyFilter = $_GET['difficulty'] ?? '';
    $sortBy = $_GET['sort'] ?? 'created_at';
    $order = $_GET['order'] ?? 'DESC';
    
    $sql = "SELECT c.*, cat.category_name, u.full_name as instructor_name 
            FROM courses c 
            LEFT JOIN categories cat ON c.category_id = cat.category_id 
            LEFT JOIN users u ON c.instructor_id = u.user_id 
            WHERE c.is_published = TRUE";
    
    if (!empty($categoryFilter)) {
        $categoryFilter = $conn->real_escape_string($categoryFilter);
        $sql .= " AND c.category_id = '$categoryFilter'";
    }
    
    if (!empty($difficultyFilter)) {
        $difficultyFilter = $conn->real_escape_string($difficultyFilter);
        $sql .= " AND c.difficulty_level = '$difficultyFilter'";
    }
    
    $sortBy = $conn->real_escape_string($sortBy);
    $order = $conn->real_escape_string($order);
    $sql .= " ORDER BY c.$sortBy $order";
    
    $result = $conn->query($sql);
    
    $courses = [];
    while ($row = $result->fetch_assoc()) {
        $courses[] = $row;
    }
    
    sendJsonResponse(true, 'Courses retrieved successfully', $courses);
}

function getCourseById() {
    global $conn;
    
    $courseId = intval($_GET['id'] ?? 0);
    
    if ($courseId === 0) {
        sendJsonResponse(false, 'Course ID is required');
    }
    
    $sql = "SELECT c.*, cat.category_name, u.full_name as instructor_name 
            FROM courses c 
            LEFT JOIN categories cat ON c.category_id = cat.category_id 
            LEFT JOIN users u ON c.instructor_id = u.user_id 
            WHERE c.course_id = $courseId";
    
    $result = $conn->query($sql);
    
    if ($result->num_rows === 0) {
        sendJsonResponse(false, 'Course not found');
    }
    
    $course = $result->fetch_assoc();
    
    // Get lessons for this course
    $lessonsSql = "SELECT * FROM lessons WHERE course_id = $courseId ORDER BY order_number";
    $lessonsResult = $conn->query($lessonsSql);
    
    $lessons = [];
    while ($lesson = $lessonsResult->fetch_assoc()) {
        $lessons[] = $lesson;
    }
    
    $course['lessons'] = $lessons;
    
    // Get reviews
    $reviewsSql = "SELECT r.*, u.full_name as reviewer_name 
                   FROM reviews r 
                   LEFT JOIN users u ON r.user_id = u.user_id 
                   WHERE r.course_id = $courseId 
                   ORDER BY r.created_at DESC";
    $reviewsResult = $conn->query($reviewsSql);
    
    $reviews = [];
    while ($review = $reviewsResult->fetch_assoc()) {
        $reviews[] = $review;
    }
    
    $course['reviews'] = $reviews;
    
    sendJsonResponse(true, 'Course retrieved successfully', $course);
}

function searchCourses() {
    global $conn;
    
    $query = $conn->real_escape_string($_GET['q'] ?? '');
    
    if (empty($query)) {
        sendJsonResponse(false, 'Search query is required');
    }
    
    $sql = "SELECT c.*, cat.category_name, u.full_name as instructor_name 
            FROM courses c 
            LEFT JOIN categories cat ON c.category_id = cat.category_id 
            LEFT JOIN users u ON c.instructor_id = u.user_id 
            WHERE c.is_published = TRUE 
            AND (c.title LIKE '%$query%' OR c.description LIKE '%$query%')
            ORDER BY c.created_at DESC";
    
    $result = $conn->query($sql);
    
    $courses = [];
    while ($row = $result->fetch_assoc()) {
        $courses[] = $row;
    }
    
    sendJsonResponse(true, 'Search results retrieved', $courses);
}

function createCourse() {
    global $conn;
    
    if (!isAdmin()) {
        sendJsonResponse(false, 'Unauthorized access');
    }
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    $title = $conn->real_escape_string($data['title'] ?? '');
    $description = $conn->real_escape_string($data['description'] ?? '');
    $categoryId = intval($data['categoryId'] ?? 0);
    $instructorId = intval($data['instructorId'] ?? getCurrentUserId());
    $price = floatval($data['price'] ?? 0);
    $durationHours = intval($data['durationHours'] ?? 0);
    $difficultyLevel = $conn->real_escape_string($data['difficultyLevel'] ?? 'beginner');
    $thumbnailUrl = $conn->real_escape_string($data['thumbnailUrl'] ?? '');
    
    if (empty($title) || empty($description)) {
        sendJsonResponse(false, 'Title and description are required');
    }
    
    $sql = "INSERT INTO courses (title, description, category_id, instructor_id, price, duration_hours, difficulty_level, thumbnail_url) 
            VALUES ('$title', '$description', $categoryId, $instructorId, $price, $durationHours, '$difficultyLevel', '$thumbnailUrl')";
    
    if ($conn->query($sql)) {
        sendJsonResponse(true, 'Course created successfully', ['courseId' => $conn->insert_id]);
    } else {
        sendJsonResponse(false, 'Failed to create course: ' . $conn->error);
    }
}

function updateCourse() {
    global $conn;
    
    if (!isAdmin()) {
        sendJsonResponse(false, 'Unauthorized access');
    }
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    $courseId = intval($data['courseId'] ?? 0);
    
    if ($courseId === 0) {
        sendJsonResponse(false, 'Course ID is required');
    }
    
    $title = $conn->real_escape_string($data['title'] ?? '');
    $description = $conn->real_escape_string($data['description'] ?? '');
    $categoryId = intval($data['categoryId'] ?? 0);
    $price = floatval($data['price'] ?? 0);
    $durationHours = intval($data['durationHours'] ?? 0);
    $difficultyLevel = $conn->real_escape_string($data['difficultyLevel'] ?? 'beginner');
    $thumbnailUrl = $conn->real_escape_string($data['thumbnailUrl'] ?? '');
    $isPublished = isset($data['isPublished']) ? ($data['isPublished'] ? 1 : 0) : 0;
    
    $sql = "UPDATE courses SET 
            title = '$title',
            description = '$description',
            category_id = $categoryId,
            price = $price,
            duration_hours = $durationHours,
            difficulty_level = '$difficultyLevel',
            thumbnail_url = '$thumbnailUrl',
            is_published = $isPublished
            WHERE course_id = $courseId";
    
    if ($conn->query($sql)) {
        sendJsonResponse(true, 'Course updated successfully');
    } else {
        sendJsonResponse(false, 'Failed to update course: ' . $conn->error);
    }
}

function deleteCourse() {
    global $conn;
    
    if (!isAdmin()) {
        sendJsonResponse(false, 'Unauthorized access');
    }
    
    $courseId = intval($_GET['id'] ?? 0);
    
    if ($courseId === 0) {
        sendJsonResponse(false, 'Course ID is required');
    }
    
    $sql = "DELETE FROM courses WHERE course_id = $courseId";
    
    if ($conn->query($sql)) {
        sendJsonResponse(true, 'Course deleted successfully');
    } else {
        sendJsonResponse(false, 'Failed to delete course: ' . $conn->error);
    }
}

function getCategories() {
    global $conn;
    
    $sql = "SELECT * FROM categories ORDER BY category_name";
    $result = $conn->query($sql);
    
    $categories = [];
    while ($row = $result->fetch_assoc()) {
        $categories[] = $row;
    }
    
    sendJsonResponse(true, 'Categories retrieved successfully', $categories);
}
?>
