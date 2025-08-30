<?php
// later you’ll fetch schools from DB
$schools = []; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SchoolMate</title>
  <link rel="stylesheet" href="index.css">
</head>
<body>

  <!-- Top bar -->
  <div class="top-bar">
    <span>📞 +977 9802585485</span>
    <span>✉️ schoolmate1@gmail.com</span>
    <button class="signin-btn">Sign In</button>
  </div>

  <!-- Navbar -->
  <header class="navbar">
    <div class="logo">🎓 SchoolMate</div>
    <nav>
      <ul class="nav-links">
        <li><a href="#">Home</a></li>
        <li><a href="#">Search</a></li>
        <li><a href="#">Compare</a></li>
        <li><a href="#" class="register-btn">Register School</a></li>
      </ul>
    </nav>
  </header>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-text">
      <h1>Discover the Right School for Your Child</h1>
      <p>Explore verified schools, compare them, and enroll easily with <strong>SchoolMate</strong>.</p>
      <a href="#" class="cta-btn">Start Exploring</a>
    </div>
    <div class="hero-img">
      <img src="girl.png.jpg" alt="Child studying">
    </div>
  </section>

  <!-- Featured Schools (shows only if registered) -->
  <?php if (!empty($schools)) : ?>
    <section class="featured">
      <h2>Featured Montessori</h2>
      <div class="school-list">
        <?php foreach ($schools as $school): ?>
          <div class="school-card">
            <img src="<?= $school['image'] ?>" alt="<?= $school['name'] ?>">
            <h3><?= $school['name'] ?></h3>
            <p><?= $school['location'] ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>

  <!-- Call to Action: Register School -->
  <section class="register-school">
    <div class="register-text">
      <h2>Are You a School Administrator?</h2>
      <p>Register your school and reach thousands of parents seeking the best education options.</p>
    </div>
    <div class="register-btn-container">
      <a href="register.php" class="big-register-btn">Register Your School</a>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <p>© 2025 SchoolMate. All rights reserved.</p>
  </footer>

</body>
</html>