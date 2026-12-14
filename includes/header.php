<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>University Club and Event Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/University_Event_Club_Management/css/custom.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="/University_Event_Club_Management/index.php">UniClub</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="/University_Event_Club_Management/index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="/University_Event_Club_Management/events.php">Events</a></li>
        <li class="nav-item"><a class="nav-link" href="/University_Event_Club_Management/clubs.php">Clubs</a></li>
        <li class="nav-item"><a class="nav-link" href="/University_Event_Club_Management/about.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="/University_Event_Club_Management/contact.php">Contact</a></li>

        <?php if (isset($_SESSION['user_id'])): ?>
          <?php if ($_SESSION['role'] === 'admin'): ?>
            <li class="nav-item"><a class="nav-link" href="/University_Event_Club_Management/admin/dashboard.php">Admin</a></li>
          <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="/University_Event_Club_Management/student/dashboard.php">My Dashboard</a></li>
          <?php endif; ?>
          <li class="nav-item"><a class="nav-link" href="/University_Event_Club_Management/logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="/University_Event_Club_Management/login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="/University_Event_Club_Management/register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>