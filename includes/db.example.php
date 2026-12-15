<?php
$conn = mysqli_connect("localhost", "root", "", "university_club_event");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>

