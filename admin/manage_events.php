<?php
/** @var mysqli $conn */
include '../includes/auth.php';
include '../includes/db.php';
require_admin();

$error = "";

// ---------- DELETE ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $delete_id = (int)$_POST['delete_id'];
    $stmt = mysqli_prepare($conn, "DELETE FROM events WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $delete_id);
    mysqli_stmt_execute($stmt);
    header("Location: manage_events.php?msg=deleted");
    exit();
}

// ---------- ADD or EDIT ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    $id          = (int)$_POST['id'];
    $title       = trim($_POST['title']);
    $description = trim($_POST['description']);
    $event_date  = $_POST['event_date'];
    $location    = trim($_POST['location']);
    $club_id     = $_POST['club_id'] === "" ? null : (int)$_POST['club_id'];

    if ($title === "" || $event_date === "") {
        $error = "Title and date are required.";
    } else {
        if ($id > 0) {
            $stmt = mysqli_prepare($conn,
                "UPDATE events SET title=?, description=?, event_date=?, location=?, club_id=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "ssssii", $title, $description, $event_date, $location, $club_id, $id);
            $msg = "updated";
        } else {
            $stmt = mysqli_prepare($conn,
                "INSERT INTO events (title, description, event_date, location, club_id) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssssi", $title, $description, $event_date, $location, $club_id);
            $msg = "added";
        }
        mysqli_stmt_execute($stmt);
        header("Location: manage_events.php?msg=" . $msg);
        exit();
    }
}

// ---------- If editing, load the event ----------
$edit = ['id' => 0, 'title' => '', 'description' => '', 'event_date' => '', 'location' => '', 'club_id' => ''];
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = mysqli_prepare($conn, "SELECT * FROM events WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $edit_id);
    mysqli_stmt_execute($stmt);
    $found = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if ($found) { $edit = $found; }
}

// Data for the page
$clubs  = mysqli_query($conn, "SELECT id, name FROM clubs ORDER BY name");
$events = mysqli_query($conn,
    "SELECT events.*, clubs.name AS club_name
     FROM events LEFT JOIN clubs ON events.club_id = clubs.id
     ORDER BY event_date ASC");

include '../includes/header.php';
?>

<div class="container mt-4">
  <h1 class="mb-3">Manage Events</h1>

  <?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success">Event <?php echo htmlspecialchars($_GET['msg']); ?> successfully.</div>
  <?php endif; ?>
  <?php if ($error): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
  <?php endif; ?>

  <!-- Add / Edit form -->
  <div class="card mb-4">
    <div class="card-header">
      <?php echo $edit['id'] > 0 ? "Edit Event" : "Add New Event"; ?>
    </div>
    <div class="card-body">
      <form method="POST" action="manage_events.php">
        <input type="hidden" name="id" value="<?php echo (int)$edit['id']; ?>">

        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Title *</label>
            <input type="text" name="title" class="form-control" required
                   value="<?php echo htmlspecialchars($edit['title']); ?>">
          </div>
          <div class="col-md-3 mb-3">
            <label class="form-label">Date *</label>
            <input type="date" name="event_date" class="form-control" required
                   value="<?php echo htmlspecialchars($edit['event_date']); ?>">
          </div>
          <div class="col-md-3 mb-3">
            <label class="form-label">Location</label>
            <input type="text" name="location" class="form-control"
                   value="<?php echo htmlspecialchars($edit['location']); ?>">
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label">Club</label>
          <select name="club_id" class="form-select">
            <option value="">General Event (no club)</option>
            <?php while ($c = mysqli_fetch_assoc($clubs)): ?>
              <option value="<?php echo $c['id']; ?>"
                <?php echo ($edit['club_id'] == $c['id']) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($c['name']); ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control" rows="3"><?php echo htmlspecialchars($edit['description']); ?></textarea>
        </div>

        <button type="submit" name="save" class="btn btn-primary">
          <?php echo $edit['id'] > 0 ? "Update Event" : "Add Event"; ?>
        </button>
        <?php if ($edit['id'] > 0): ?>
          <a href="manage_events.php" class="btn btn-secondary">Cancel</a>
        <?php endif; ?>
      </form>
    </div>
  </div>

  <!-- Events table -->
  <table class="table table-striped align-middle">
    <thead>
      <tr><th>Title</th><th>Date</th><th>Location</th><th>Club</th><th>Actions</th></tr>
    </thead>
    <tbody>
      <?php while ($row = mysqli_fetch_assoc($events)): ?>
        <tr>
          <td><?php echo htmlspecialchars($row['title']); ?></td>
          <td><?php echo date("d M Y", strtotime($row['event_date'])); ?></td>
          <td><?php echo htmlspecialchars($row['location']); ?></td>
          <td><?php echo $row['club_name'] ? htmlspecialchars($row['club_name']) : 'General'; ?></td>
          <td>
            <a href="manage_events.php?edit=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
            <form method="POST" action="manage_events.php" class="d-inline"
                  onsubmit="return confirm('Delete this event?');">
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