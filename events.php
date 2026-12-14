<?php
include 'includes/db.php';
include 'includes/header.php';

// Get all events, with the club name (events without a club are also shown)
$sql = "SELECT events.*, clubs.name AS club_name
        FROM events
        LEFT JOIN clubs ON events.club_id = clubs.id
        ORDER BY event_date ASC";
$result = mysqli_query($conn, $sql);
?>

<div class="container mt-4">
  <h1 class="mb-4">Upcoming Events</h1>

  <div class="row">
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
      <div class="col-md-4 mb-4">
        <div class="card h-100">

          <?php if (!empty($row['image'])): ?>
            <img src="images/events/<?php echo htmlspecialchars($row['image']); ?>" class="card-img-top" alt="Event">
          <?php else: ?>
            <div class="image-placeholder">No Image</div>
          <?php endif; ?>

          <div class="card-body">
            <h5 class="card-title"><?php echo htmlspecialchars($row['title']); ?></h5>
            <p class="text-muted mb-1">
              Date: <?php echo date("d M Y", strtotime($row['event_date'])); ?><br>
              Place: <?php echo htmlspecialchars($row['location']); ?><br>
              Club: <?php echo $row['club_name'] ? htmlspecialchars($row['club_name']) : 'General Event'; ?>
            </p>
            <p class="card-text"><?php echo htmlspecialchars($row['description']); ?></p>
          </div>

          <div class="card-footer bg-white border-0">
            <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'student'): ?>
              <a href="student/join_event.php?id=<?php echo $row['id']; ?>" class="btn btn-primary w-100">Register</a>
            <?php elseif (!isset($_SESSION['user_id'])): ?>
              <a href="login.php" class="btn btn-outline-primary w-100">Login to Register</a>
            <?php endif; ?>
          </div>

        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>

<?php include 'includes/footer.php'; ?>