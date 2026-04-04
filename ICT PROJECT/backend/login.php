<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');
require_once 'db_connect.php';

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['email']) || !isset($input['password'])) {
    http_response_code(400);
    die(json_encode(['success' => false, 'message' => 'Missing credentials']));
}

$email_or_user = trim(strtolower($input['email']));
$password_attempt = $input['password'];

$stmt = $conn->prepare("SELECT id, username, email, password, role FROM users WHERE email = ? OR username = ?");
$stmt->bind_param("ss", $email_or_user, $email_or_user);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(401);
    die(json_encode(['success' => false, 'message' => 'User not found']));
}

$user = $result->fetch_assoc();
$stored_hash = $user['password'];

// Perform verification
if (password_verify($password_attempt, $stored_hash)) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['login_time'] = time();

    echo json_encode([
        'success' => true,
        'message' => 'Login successful',
        'user' => [
            'id' => $user['id'],
            'username' => $user['username']
        ]
    ]);
} else {
    // FAILED: Return debug info hidden in the error message if needed
    http_response_code(401);
    echo json_encode([
        'success' => false, 
        'message' => 'Invalid password.',
        'debug_len' => strlen($password_attempt) // Tells us if the browser sent extra chars
    ]);
}

$stmt->close();
$conn->close();
