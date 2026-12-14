<?php
/** @var mysqli $conn */
include 'includes/db.php';
include 'includes/header.php';

// 3 nearest upcoming events
$events = mysqli_query($conn,
    "SELECT events.*, clubs.name AS club_name
     FROM events
     LEFT JOIN clubs ON events.club_id = clubs.id
     WHERE events.event_date >= CURDATE()
     ORDER BY events.event_date ASC
     LIMIT 3");

// 3 clubs with the most members
$clubs = mysqli_query($conn,
    "SELECT clubs.*, COUNT(club_members.id) AS total_members
     FROM clubs
     LEFT JOIN club_members ON clubs.id = club_members.club_id
     GROUP BY clubs.id
     ORDER BY total_members DESC, clubs.name ASC
     LIMIT 3");
?>

<!-- Banner -->
<section class="hero text-center text-white">
  <div class="container">
    <h1 class="display-4 fw-bold">Welcome to UniClub</h1>
    <p class="lead mb-4">Discover university clubs, join events, and be part of campus life.</p>
    <a href="events.php" class="btn btn-gold btn-lg me-2">View Events</a>
    <a href="clubs.php" class="btn btn-outline-light btn-lg">Explore Clubs</a>
  </div>
</section>

<div class="container">

  <!-- Upcoming events -->
  <div class="d-flex justify-content-between align-items-center mt-5 mb-3">
    <h2 class="section-title mb-0">Upcoming Events</h2>
    <a href="events.php">See all events &rarr;</a>
  </div>

  <div class="row">
    <?php if (mysqli_num_rows($events) === 0): ?>
      <p class="text-muted">No upcoming events yet.</p>
    <?php endif; ?>

    <?php while ($e = mysqli_fetch_assoc($events)): ?>
      <div class="col-md-4 mb-4">
        <div class="card h-100">
          <?php if (!empty($e['image'])): ?>
            <img src="images/events/<?php echo htmlspecialchars($e['image']); ?>" class="card-img-top" alt="Event">
          <?php else: ?>
            <div class="image-placeholder">No Image</div>
          <?php endif; ?>
          <div class="card-body">
            <h5 class="card-title"><?php echo htmlspecialchars($e['title']); ?></h5>
            <p class="text-muted mb-2">
              <?php echo date("d M Y", strtotime($e['event_date'])); ?> |
              <?php echo htmlspecialchars($e['location']); ?>
            </p>
            <p class="card-text"><?php echo htmlspecialchars(mb_strimwidth($e['description'], 0, 90, '...')); ?></p>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>

  <!-- Popular clubs -->
  <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
    <h2 class="section-title mb-0">Popular Clubs</h2>
    <a href="clubs.php">See all clubs &rarr;</a>
  </div>

  <div class="row">
    <?php while ($c = mysqli_fetch_assoc($clubs)): ?>
      <div class="col-md-4 mb-4">
        <div class="card h-100">
          <?php if (!empty($c['image'])): ?>
            <img src="images/clubs/<?php echo htmlspecialchars($c['image']); ?>" class="card-img-top" alt="Club">
          <?php else: ?>
            <div class="image-placeholder">No Image</div>
          <?php endif; ?>
          <div class="card-body">
            <h5 class="card-title"><?php echo htmlspecialchars($c['name']); ?></h5>
            <p class="card-text"><?php echo htmlspecialchars(mb_strimwidth($c['description'], 0, 90, '...')); ?></p>
            <p class="text-muted mb-0">Members: <?php echo $c['total_members']; ?></p>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>

  <!-- Call to action, only for visitors who are not logged in -->
  <?php if (!isset($_SESSION['user_id'])): ?>
    <div class="cta text-center my-5 p-5">
      <h3>Ready to join?</h3>
      <p>Create a free student account to join clubs and register for events.</p>
      <a href="register.php" class="btn btn-gold btn-lg">Register Now</a>
    </div>
  <?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>