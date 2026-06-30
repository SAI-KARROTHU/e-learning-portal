<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'register':
        registerUser();
        break;
    case 'login':
        loginUser();
        break;
    case 'send_otp':
        sendOTP();
        break;
    case 'verify_otp':
        verifyOTP();
        break;
    case 'logout':
        logout();
        break;
    case 'check':
        checkAuth();
        break;
    default:
        sendJsonResponse(false, 'Invalid action');
}

function registerUser() {
    global $conn;
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    $email = $conn->real_escape_string($data['email'] ?? '');
    $password = $data['password'] ?? '';
    $fullName = $conn->real_escape_string($data['fullName'] ?? '');
    
    // Validate input
    if (empty($email) || empty($password) || empty($fullName)) {
        sendJsonResponse(false, 'All fields are required');
    }
    
    // Check if email already exists
    $checkEmail = "SELECT user_id FROM users WHERE email = '$email'";
    $result = $conn->query($checkEmail);
    
    if ($result->num_rows > 0) {
        sendJsonResponse(false, 'Email already registered');
    }
    
    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Generate OTP
    $otp = generateOTP();
    $otpExpiry = date('Y-m-d H:i:s', strtotime('+10 minutes'));
    
    // Insert user
    $sql = "INSERT INTO users (email, password, full_name, otp, otp_expiry) 
            VALUES ('$email', '$hashedPassword', '$fullName', '$otp', '$otpExpiry')";
    
    if ($conn->query($sql)) {
        // Send OTP email
        sendOTPEmail($email, $otp);
        sendJsonResponse(true, 'Registration successful. Please verify your email with OTP.', ['userId' => $conn->insert_id]);
    } else {
        sendJsonResponse(false, 'Registration failed: ' . $conn->error);
    }
}

function loginUser() {
    global $conn;
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    $email = $conn->real_escape_string($data['email'] ?? '');
    $password = $data['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        sendJsonResponse(false, 'Email and password are required');
    }
    
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);
    
    if ($result->num_rows === 0) {
        sendJsonResponse(false, 'Invalid credentials');
    }
    
    $user = $result->fetch_assoc();
    
    if (!password_verify($password, $user['password'])) {
        sendJsonResponse(false, 'Invalid credentials');
    }
    
    if (!$user['is_verified']) {
        // Generate new OTP
        $otp = generateOTP();
        $otpExpiry = date('Y-m-d H:i:s', strtotime('+10 minutes'));
        
        $updateOTP = "UPDATE users SET otp = '$otp', otp_expiry = '$otpExpiry' WHERE user_id = {$user['user_id']}";
        $conn->query($updateOTP);
        
        sendOTPEmail($email, $otp);
        sendJsonResponse(false, 'Please verify your email with OTP', ['requiresOTP' => true]);
    }
    
    // Set session
    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['role'] = $user['role'];
    
    sendJsonResponse(true, 'Login successful', [
        'user' => [
            'id' => $user['user_id'],
            'email' => $user['email'],
            'fullName' => $user['full_name'],
            'role' => $user['role']
        ]
    ]);
}

function sendOTP() {
    global $conn;
    
    $data = json_decode(file_get_contents('php://input'), true);
    $email = $conn->real_escape_string($data['email'] ?? '');
    
    if (empty($email)) {
        sendJsonResponse(false, 'Email is required');
    }
    
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);
    
    if ($result->num_rows === 0) {
        sendJsonResponse(false, 'Email not found');
    }
    
    $otp = generateOTP();
    $otpExpiry = date('Y-m-d H:i:s', strtotime('+10 minutes'));
    
    $updateOTP = "UPDATE users SET otp = '$otp', otp_expiry = '$otpExpiry' WHERE email = '$email'";
    
    if ($conn->query($updateOTP)) {
        sendOTPEmail($email, $otp);
        sendJsonResponse(true, 'OTP sent successfully');
    } else {
        sendJsonResponse(false, 'Failed to send OTP');
    }
}

function verifyOTP() {
    global $conn;
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    $email = $conn->real_escape_string($data['email'] ?? '');
    $otp = $conn->real_escape_string($data['otp'] ?? '');
    
    if (empty($email) || empty($otp)) {
        sendJsonResponse(false, 'Email and OTP are required');
    }
    
    $sql = "SELECT * FROM users WHERE email = '$email' AND otp = '$otp' AND otp_expiry > NOW()";
    $result = $conn->query($sql);
    
    if ($result->num_rows === 0) {
        sendJsonResponse(false, 'Invalid or expired OTP');
    }
    
    $user = $result->fetch_assoc();
    
    // Mark as verified and clear OTP
    $updateUser = "UPDATE users SET is_verified = TRUE, otp = NULL, otp_expiry = NULL WHERE user_id = {$user['user_id']}";
    
    if ($conn->query($updateUser)) {
        // Set session
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];
        
        sendJsonResponse(true, 'Email verified successfully', [
            'user' => [
                'id' => $user['user_id'],
                'email' => $user['email'],
                'fullName' => $user['full_name'],
                'role' => $user['role']
            ]
        ]);
    } else {
        sendJsonResponse(false, 'Verification failed');
    }
}

function logout() {
    session_destroy();
    sendJsonResponse(true, 'Logged out successfully');
}

function checkAuth() {
    if (isLoggedIn()) {
        sendJsonResponse(true, 'User is authenticated', [
            'user' => [
                'id' => $_SESSION['user_id'],
                'email' => $_SESSION['email'],
                'fullName' => $_SESSION['full_name'],
                'role' => $_SESSION['role']
            ]
        ]);
    } else {
        sendJsonResponse(false, 'User not authenticated');
    }
}
?>
