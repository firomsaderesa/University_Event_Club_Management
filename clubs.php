<?php
include 'includes/db.php';
include 'includes/header.php';

// Get all clubs, with the number of members in each
$sql = "SELECT clubs.*, COUNT(club_members.id) AS total_members
        FROM clubs
        LEFT JOIN club_members ON clubs.id = club_members.club_id
        GROUP BY clubs.id
        ORDER BY clubs.name ASC";
$result = mysqli_query($conn, $sql);
?>

<div class="container mt-4">
  <h1 class="mb-4">University Clubs</h1>

  <div class="row">
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
      <div class="col-md-4 mb-4">
        <div class="card h-100">

          <?php if (!empty($row['image'])): ?>
            <img src="images/clubs/<?php echo htmlspecialchars($row['image']); ?>" class="card-img-top" alt="Club">
          <?php else: ?>
            <div class="image-placeholder">No Image</div>
          <?php endif; ?>

          <div class="card-body">
            <h5 class="card-title"><?php echo htmlspecialchars($row['name']); ?></h5>
            <p class="card-text"><?php echo htmlspecialchars($row['description']); ?></p>
            <p class="text-muted mb-0">Members: <?php echo $row['total_members']; ?></p>
          </div>

          <div class="card-footer bg-white border-0">
            <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'student'): ?>
              <a href="student/join_club.php?id=<?php echo $row['id']; ?>" class="btn btn-primary w-100">Join Club</a>
            <?php elseif (!isset($_SESSION['user_id'])): ?>
              <a href="login.php" class="btn btn-outline-primary w-100">Login to Join</a>
            <?php endif; ?>
          </div>

        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>

<?php include 'includes/footer.php'; ?>