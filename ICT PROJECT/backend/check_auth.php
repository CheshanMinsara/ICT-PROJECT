<?php
// Suppress errors from being output as HTML
error_reporting(0);

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

// Include session functions (won't start session again due to check)
include_once 'session.php';

// Return current user status
if (is_logged_in()) {
    echo json_encode([
        'logged_in' => true,
        'user' => get_current_user_data()
    ]);
} else {
    echo json_encode([
        'logged_in' => false,
        'user' => null
    ]);
}
?>
