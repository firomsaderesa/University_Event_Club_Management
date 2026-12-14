<?php
/** @var mysqli $conn */
include '../includes/auth.php';
include '../includes/db.php';
require_admin();

$error = "";

// ---------- DELETE ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $delete_id = (int)$_POST['delete_id'];
    $stmt = mysqli_prepare($conn, "DELETE FROM clubs WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $delete_id);
    mysqli_stmt_execute($stmt);
    header("Location: manage_clubs.php?msg=deleted");
    exit();
}

// ---------- ADD or EDIT ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    $id          = (int)$_POST['id'];
    $name        = trim($_POST['name']);
    $description = trim($_POST['description']);

    if ($name === "") {
        $error = "Club name is required.";
    } else {
        if ($id > 0) {
            $stmt = mysqli_prepare($conn, "UPDATE clubs SET name=?, description=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "ssi", $name, $description, $id);
            $msg = "updated";
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO clubs (name, description) VALUES (?, ?)");
            mysqli_stmt_bind_param($stmt, "ss", $name, $description);
            $msg = "added";
        }
        mysqli_stmt_execute($stmt);
        header("Location: manage_clubs.php?msg=" . $msg);
        exit();
    }
}

// ---------- If editing, load the club ----------
$edit = ['id' => 0, 'name' => '', 'description' => ''];
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = mysqli_prepare($conn, "SELECT * FROM clubs WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $edit_id);
    mysqli_stmt_execute($stmt);
    $found = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if ($found) { $edit = $found; }
}

// Clubs list with member count
$clubs = mysqli_query($conn,
    "SELECT clubs.*, COUNT(club_members.id) AS total_members
     FROM clubs
     LEFT JOIN club_members ON clubs.id = club_members.club_id
     GROUP BY clubs.id
     ORDER BY clubs.name");

include '../includes/header.php';
?>

<div class="container mt-4">
  <h1 class="mb-3">Manage Clubs</h1>

  <?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success">Club <?php echo htmlspecialchars($_GET['msg']); ?> successfully.</div>
  <?php endif; ?>
  <?php if ($error): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
  <?php endif; ?>

  <!-- Add / Edit form -->
  <div class="card mb-4">
    <div class="card-header"><?php echo $edit['id'] > 0 ? "Edit Club" : "Add New Club"; ?></div>
    <div class="card-body">
      <form method="POST" action="manage_clubs.php">
        <input type="hidden" name="id" value="<?php echo (int)$edit['id']; ?>">

        <div class="mb-3">
          <label class="form-label">Club Name *</label>
          <input type="text" name="name" class="form-control" required
                 value="<?php echo htmlspecialchars($edit['name']); ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control" rows="3"><?php echo htmlspecialchars($edit['description']); ?></textarea>
        </div>

        <button type="submit" name="save" class="btn btn-primary">
          <?php echo $edit['id'] > 0 ? "Update Club" : "Add Club"; ?>
        </button>
        <?php if ($edit['id'] > 0): ?>
          <a href="manage_clubs.php" class="btn btn-secondary">Cancel</a>
        <?php endif; ?>
      </form>
    </div>
  </div>

  <!-- Clubs table -->
  <table class="table table-striped align-middle">
    <thead>
      <tr><th>Name</th><th>Description</th><th>Members</th><th>Actions</th></tr>
    </thead>
    <tbody>
      <?php while ($row = mysqli_fetch_assoc($clubs)): ?>
        <tr>
          <td><?php echo htmlspecialchars($row['name']); ?></td>
          <td><?php echo htmlspecialchars($row['description']); ?></td>
          <td><?php echo $row['total_members']; ?></td>
          <td>
            <a href="manage_clubs.php?edit=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
            <form method="POST" action="manage_clubs.php" class="d-inline"
                  onsubmit="return confirm('Delete this club? Its members will be removed. Its events will become general events.');">
              <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>">
              <button type="submit" class="btn btn-sm btn-danger">Delete</button>
            </form>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<?php include '../includes/footer.php'; ?>