<?php
// schooladmin.php
session_start();

// For now, let’s use dummy data (replace with DB queries later)
$approved_schools = 12;
$pending_registrations = 5;
$users = 8;
$inquiries = 34;

$schools = [
    ["name" => "Euro Kids", "location" => "Araniko Highway", "students" => 350],
    ["name" => "Montessori Kinderworld", "location" => "Baneshwor", "students" => 200],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin (Dashboard)</title>
  <link rel="stylesheet" href="schooladmin.css">
</head>
<body>

  <!-- Top Bar -->
  <div class="top-bar">
    <div class="contact">
      <span>📞 +977 9802585485</span>
      <span>✉️ schoolmate1@gmail.com</span>
    </div>
    <div class="logo">
      🎓 <b>SchoolMate</b>
    </div>
  </div>

  <div class="container">
    <!-- Sidebar -->
    <div class="sidebar">
      <h2>Profile</h2>
      <ul>
        <li><a href="#">📊 Dashboard</a></li>
        <li><a href="#">🏫 Schools</a></li>
        <li><a href="#">📝 Registrations</a></li>
        <li><a href="#">👥 Users</a></li>
        <li><a href="#">📩 Inquiries</a></li>
        <li><a href="#">⚙️ Settings</a></li>
        <li><a href="#">🚪 Logout</a></li>
      </ul>
    </div>

    <!-- Main Dashboard -->
    <div class="main">
      <h2>Welcome, Admin</h2>
      <h3>Dashboard</h3>

      <!-- Dashboard Boxes -->
      <div class="dashboard-cards">
        <div class="card">
          <div class="number"><?= $approved_schools ?></div>
          <div class="label">Approved Schools</div>
        </div>
        <div class="card">
          <div class="number"><?= $pending_registrations ?></div>
          <div class="label">Pending Registrations</div>
        </div>
        <div class="card">
          <div class="number"><?= $users ?></div>
          <div class="label">Users</div>
        </div>
        <div class="card">
          <div class="number"><?= $inquiries ?></div>
          <div class="label">Inquiries</div>
        </div>
      </div>

      <!-- Schools Table -->
      <h3>Schools</h3>
      <table>
        <thead>
          <tr>
            <th>Name</th>
            <th>Location</th>
            <th>Students</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($schools as $s): ?>
          <tr>
            <td><?= $s["name"] ?></td>
            <td><?= $s["location"] ?></td>
            <td><?= $s["students"] ?></td>
            <td>
              <a href="edit_school.php?name=<?= urlencode($s['name']) ?>" class="edit">Edit</a>
              <a href="delete_school.php?name=<?= urlencode($s['name']) ?>" class="delete">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
