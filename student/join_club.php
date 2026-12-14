<?php
/** @var mysqli $conn */
include '../includes/auth.php';
include '../includes/db.php';
require_student();

$club_id = (int)($_GET['id'] ?? 0);
$user_id = $_SESSION['user_id'];

if ($club_id > 0) {
    // INSERT IGNORE skips the insert if the student already joined
    $stmt = mysqli_prepare($conn, "INSERT IGNORE INTO club_members (user_id, club_id) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $club_id);
    mysqli_stmt_execute($stmt);
}

header("Location: dashboard.php");
exit();
?>