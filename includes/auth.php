<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Must be logged in
function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /University_Event_Club_Management/login.php");
        exit();
    }
}

// Must be a student
function require_student() {
    require_login();
    if ($_SESSION['role'] !== 'student') {
        header("Location: /University_Event_Club_Management/index.php");
        exit();
    }
}

// Must be an admin
function require_admin() {
    require_login();
    if ($_SESSION['role'] !== 'admin') {
        header("Location: /University_Event_Club_Management/index.php");
        exit();
    }
}
?>