<?php
/** @var mysqli $conn */
include '../includes/auth.php';
include '../includes/db.php';
require_student();

$user_id = $_SESSION['user_id'];

// My events
$stmt = mysqli_prepare($conn,
    "SELECT events.id, events.title, events.event_date, events.location
     FROM event_registrations
     JOIN events ON event_registrations.event_id = events.id
     WHERE event_registrations.user_id = ?
     ORDER BY events.event_date ASC");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$my_events = mysqli_stmt_get_result($stmt);

// My clubs
$stmt2 = mysqli_prepare($conn,
    "SELECT clubs.id, clubs.name, clubs.description
     FROM club_members
     JOIN clubs ON club_members.club_id = clubs.id
     WHERE club_members.user_id = ?
     ORDER BY clubs.name ASC");
mysqli_stmt_bind_param($stmt2, "i", $user_id);
mysqli_stmt_execute($stmt2);
$my_clubs = mysqli_stmt_get_result($stmt2);

include '../includes/header.php';
?>

<div class="container mt-4">
  <h1 class="mb-1">Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></h1>
  <p class="text-muted mb-4">Your events and clubs</p>

  <div class="row">
    <!-- My Events -->
    <div class="col-md-7 mb-4">
      <h4>My Events</h4>
      <table class="table table-striped">
        <thead>
          <tr><th>Event</th><th>Date</th><th>Place</th></tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($my_events) === 0): ?>
            <tr><td colspan="3" class="text-muted">You have not registered for any event yet.</td></tr>
          <?php endif; ?>
          <?php while ($e = mysqli_fetch_assoc($my_events)): ?>
            <tr>
              <td><?php echo htmlspecialchars($e['title']); ?></td>
              <td><?php echo date("d M Y", strtotime($e['event_date'])); ?></td>
              <td><?php echo htmlspecialchars($e['location']); ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
      <a href="/University_Event_Club_Management/events.php" class="btn btn-outline-primary btn-sm">Browse Events</a>
    </div>

    <!-- My Clubs -->
    <div class="col-md-5 mb-4">
      <h4>My Clubs</h4>
      <ul class="list-group mb-3">
        <?php if (mysqli_num_rows($my_clubs) === 0): ?>
          <li class="list-group-item text-muted">You have not joined any club yet.</li>
        <?php endif; ?>
        <?php while ($c = mysqli_fetch_assoc($my_clubs)): ?>
          <li class="list-group-item">
            <strong><?php echo htmlspecialchars($c['name']); ?></strong><br>
            <small class="text-muted"><?php echo htmlspecialchars($c['description']); ?></small>
          </li>
        <?php endwhile; ?>
      </ul>
      <a href="/University_Event_Club_Management/clubs.php" class="btn btn-outline-primary btn-sm">Browse Clubs</a>
    </div>
  </div>
</div>

<?php include '../includes/footer.php'; ?>