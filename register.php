<?php
include 'includes/header.html';
include 'includes/db_connection.php';



$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];
    $is_admin = isset($_POST["is_admin"]) ? 1 : 0;

    if (empty($username) || empty($password)) {
        $message = "Username and password are required.";
    } else {
        // Check if username exists
        $stmt = $conn->prepare("SELECT id FROM User WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $message = "Username is already taken.";
        } else {
            $stmt->close();

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert user with admin flag
            $stmt = $conn->prepare("INSERT INTO User (username, password, is_admin) VALUES (?, ?, ?)");
            $stmt->bind_param("ssi", $username, $hashed_password, $is_admin);

            if ($stmt->execute()) {
                $message = "Registration successful! <a href='login.php'>Login here</a>.";
            } else {
                $message = "Error: " . $stmt->error;
            }
        }

        $stmt->close();
    }
}
?>

<div class="container my-5">
  <h2>Register</h2>

  <?php if (!empty($message)): ?>
    <div class="alert alert-info"><?php echo $message; ?></div>
  <?php endif; ?>

  <form method="POST" action="register.php">
    <div class="mb-3">
      <label for="username" class="form-label">Username:</label>
      <input type="text" class="form-control" id="username" name="username" required>
    </div>

    <div class="mb-3">
      <label for="password" class="form-label">Password:</label>
      <input type="password" class="form-control" id="password" name="password" required>
    </div>

    <div class="form-check mb-4">
      <input class="form-check-input" type="checkbox" id="is_admin" name="is_admin" value="1">
      <label class="form-check-label" for="is_admin">Is Admin</label>
    </div>

    <button type="submit" class="btn btn-primary">Register</button>
  </form>
</div>

<?php include 'includes/footer.html'; ?>
