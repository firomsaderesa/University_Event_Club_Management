<?php
/** @var mysqli $conn */
include '../includes/auth.php';
include '../includes/db.php';
require_admin();

// ---------- DELETE a student ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $delete_id = (int)$_POST['delete_id'];
    // role = 'student' makes sure an admin account cannot be deleted here
    $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE id = ? AND role = 'student'");
    mysqli_stmt_bind_param($stmt, "i", $delete_id);
    mysqli_stmt_execute($stmt);
    header("Location: manage_students.php?msg=deleted");
    exit();
}

// Students with number of clubs and events
$students = mysqli_query($conn,
    "SELECT users.id, users.full_name, users.student_id, users.email, users.department, users.created_at,
            (SELECT COUNT(*) FROM club_members WHERE club_members.user_id = users.id) AS total_clubs,
            (SELECT COUNT(*) FROM event_registrations WHERE event_registrations.user_id = users.id) AS total_events
     FROM users
     WHERE users.role = 'student'
     ORDER BY users.created_at DESC");

include '../includes/header.php';
?>

<div class="container mt-4">
  <h1 class="mb-3">Students</h1>

  <?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success">Student removed successfully.</div>
  <?php endif; ?>

  <div class="table-responsive">
    <table class="table table-striped align-middle">
      <thead>
        <tr>
          <th>Name</th><th>Student ID</th><th>Email</th><th>Department</th>
          <th>Clubs</th><th>Events</th><th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if (mysqli_num_rows($students) === 0): ?>
          <tr><td colspan="7" class="text-muted">No students registered yet.</td></tr>
        <?php endif; ?>
        <?php while ($s = mysqli_fetch_assoc($students)): ?>
          <tr>
            <td><?php echo htmlspecialchars($s['full_name']); ?></td>
            <td><?php echo htmlspecialchars($s['student_id']); ?></td>
            <td><?php echo htmlspecialchars($s['email']); ?></td>
            <td><?php echo htmlspecialchars($s['department']); ?></td>
            <td><?php echo $s['total_clubs']; ?></td>
            <td><?php echo $s['total_events']; ?></td>
            <td>
              <form method="POST" action="manage_students.php" class="d-inline"
                    onsubmit="return confirm('Remove this student?');">
                <input type="hidden" name="delete_id" value="<?php echo $s['id']; ?>">
                <button type="submit" class="btn btn-sm btn-danger">Remove</button>
              </form>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include '../includes/footer.php'; ?>