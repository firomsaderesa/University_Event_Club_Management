<?php
include 'includes/db.php';
include 'includes/header.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name  = trim($_POST['full_name']);
    $student_id = trim($_POST['student_id']);
    $email      = trim($_POST['email']);
    $department = trim($_POST['department']);
    $password   = $_POST['password'];
    $confirm    = $_POST['confirm_password'];

    if ($full_name === "" || $student_id === "" || $email === "" || $password === "") {
        $error = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        // Check if email or student ID already exists
        $check = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? OR student_id = ?");
        mysqli_stmt_bind_param($check, "ss", $email, $student_id);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) > 0) {
            $error = "Email or Student ID is already registered.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn,
                "INSERT INTO users (full_name, student_id, email, password, department, role)
                 VALUES (?, ?, ?, ?, ?, 'student')");
            mysqli_stmt_bind_param($stmt, "sssss", $full_name, $student_id, $email, $hashed, $department);

            if (mysqli_stmt_execute($stmt)) {
                $success = "Account created successfully. You can now log in.";
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
}
?>

<div class="container mt-4" style="max-width: 500px;">
  <h1 class="mb-4">Student Registration</h1>

  <?php if ($error): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
  <?php endif; ?>
  <?php if ($success): ?>
    <div class="alert alert-success"><?php echo $success; ?> <a href="login.php">Login here</a></div>
  <?php endif; ?>

  <form method="POST" action="register.php" id="registerForm">
    <div class="mb-3">
      <label class="form-label">Full Name *</label>
      <input type="text" name="full_name" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Student ID *</label>
      <input type="text" name="student_id" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Email *</label>
      <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Department</label>
      <input type="text" name="department" class="form-control">
    </div>
    <div class="mb-3">
      <label class="form-label">Password *</label>
      <input type="password" name="password" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Confirm Password *</label>
      <input type="password" name="confirm_password" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary w-100">Register</button>
    <p class="mt-3 text-center">Already have an account? <a href="login.php">Login</a></p>
  </form>
</div>

<?php include 'includes/footer.php'; ?>