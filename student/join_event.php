<?php
/** @var mysqli $conn */
include '../includes/auth.php';
include '../includes/db.php';
require_student();

$event_id = (int)($_GET['id'] ?? 0);
$user_id  = $_SESSION['user_id'];

if ($event_id > 0) {
    $stmt = mysqli_prepare($conn, "INSERT IGNORE INTO event_registrations (user_id, event_id) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $event_id);
    mysqli_stmt_execute($stmt);
}

header("Location: dashboard.php");
exit();
?>