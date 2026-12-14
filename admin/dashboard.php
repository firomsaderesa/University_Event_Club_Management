<?php
/** @var mysqli $conn */
include '../includes/auth.php';
include '../includes/db.php';
require_admin();

// Count rows in a table
function count_rows($conn, $table) {
    $result = mysqli_query($conn, "SELECT COUNT(*) FROM $table");
    $row = mysqli_fetch_row($result);
    return $row[0];
}

$total_events        = count_rows($conn, "events");
$total_clubs         = count_rows($conn, "clubs");
$total_students      = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM users WHERE role='student'"))[0];
$total_registrations = count_rows($conn, "event_registrations");

include '../includes/header.php';
?>

<div class="container mt-4">
  <h1 class="mb-4">Admin Dashboard</h1>

  <div class="row text-center mb-4">
    <div class="col-md-3 mb-3">
      <div class="card bg-primary text-white"><div class="card-body">
        <h2><?php echo $total_events; ?></h2><p class="mb-0">Events</p>
      </div></div>
    </div>
    <div class="col-md-3 mb-3">
      <div class="card bg-success text-white"><div class="card-body">
        <h2><?php echo $total_clubs; ?></h2><p class="mb-0">Clubs</p>
      </div></div>
    </div>
    <div class="col-md-3 mb-3">
      <div class="card bg-warning"><div class="card-body">
        <h2><?php echo $total_students; ?></h2><p class="mb-0">Students</p>
      </div></div>
    </div>
    <div class="col-md-3 mb-3">
      <div class="card bg-dark text-white"><div class="card-body">
        <h2><?php echo $total_registrations; ?></h2><p class="mb-0">Event Registrations</p>
      </div></div>
    </div>
  </div>

  <div class="list-group">
    <a href="manage_events.php" class="list-group-item list-group-item-action">Manage Events</a>
    <a href="manage_clubs.php" class="list-group-item list-group-item-action">Manage Clubs</a>
    <a href="manage_students.php" class="list-group-item list-group-item-action">View Students</a>
  </div>
</div>

<?php include '../includes/footer.php'; ?>