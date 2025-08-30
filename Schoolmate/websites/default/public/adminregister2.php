<?php
// adminregister2.php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $errors = [];

    // File validation
    if (isset($_FILES['proof']) && $_FILES['proof']['error'] == 0) {
        if ($_FILES['proof']['size'] > 1024 * 1024) {
            $errors[] = "File must be less than 1 MB.";
        }
    } else {
        $errors[] = "Please upload a proof document.";
    }

    // Password check
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    if (empty($errors)) {
        echo "<script>alert('Registration Successful!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register Your School - Step 2</title>
  <!-- Use same CSS as adminregister.php -->
  <link rel="stylesheet" href="adminregister.css">
</head>
<body>
  <!-- Header -->
  <div class="header">
      <img src="image/icons8-school-48.png" alt="logo" class="logo">
      <span class="brand">SchoolMate</span>
  </div>

  <!-- Background + Form -->
  <div class="form-container">
      <h2>Register Your School</h2>
      <p class="subtitle">Please complete the form to create your school account</p>

      <!-- Show errors -->
      <?php if (!empty($errors)): ?>
          <div class="error-box">
              <?php foreach ($errors as $error): ?>
                  <p><?php echo htmlspecialchars($error); ?></p>
              <?php endforeach; ?>
          </div>
      <?php endif; ?>

      <!-- Form -->
      <form method="post" enctype="multipart/form-data">
          <!-- File Upload -->
          <label>Upload Proof Document</label>
          <input type="file" name="proof" accept="image/*,application/pdf">
          <small class="note">File must be less than 1 MB</small>

          <!-- Password -->
          <label>Password</label>
          <div class="input-group">
              <input type="password" name="password" id="password" placeholder="Enter Password">
              <span class="toggle" onclick="togglePassword('password', this)">👁</span>
          </div>

          <!-- Confirm Password -->
          <label>Confirm Password</label>
          <div class="input-group">
              <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password">
              <span class="toggle" onclick="togglePassword('confirm_password', this)">👁</span>
          </div>

          <!-- Submit -->
          <button type="submit" class="btn">Sign Up</button>
      </form>
  </div>

  <script>
      function togglePassword(id, el) {
          const input = document.getElementById(id);
          if (input.type === "password") {
              input.type = "text";
              el.textContent = "🙈";
          } else {
              input.type = "password";
              el.textContent = "👁";
          }
      }
  </script>
</body>
</html>
