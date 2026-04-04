<?php
// Only start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
function is_logged_in() {
    return isset($_SESSION['user_id']) && isset($_SESSION['login_time']);
}

// Get current user info
function get_current_user_data() {
    if (is_logged_in()) {
        return [
            'id' => $_SESSION['user_id'],
            'username' => $_SESSION['username'],
            'email' => $_SESSION['email'],
            'role' => $_SESSION['role']
        ];
    }
    return null;
}

// Require login and return user data
function require_login() {
    if (!is_logged_in()) {
        header('Content-Type: application/json');
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized: Please log in first']);
        exit();
    }
}

// Check if user is admin
function is_admin() {
    return is_logged_in() && $_SESSION['role'] === 'admin';
}

// Require admin role
function require_admin() {
    if (!is_admin()) {
        header('Content-Type: application/json');
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden: Admin access required']);
        exit();
    }
}

// Session timeout check (30 minutes)
if (!defined('SESSION_TIMEOUT')) {
    define('SESSION_TIMEOUT', 1800);
}

if (is_logged_in()) {
    if (time() - $_SESSION['login_time'] > SESSION_TIMEOUT) {
        session_unset();
        session_destroy();
    }
}
