<?php
// academic.php
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Academic Details - SchoolMate</title>
  <style>
    /* ===== Reset ===== */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
      display: flex;
      min-height: 100vh;
      background-color: #f8f8f8;
    }

    /* ===== Sidebar ===== */
    .sidebar {
      width: 230px;
      background-color: #2E2B5F;
      color: #fff;
      display: flex;
      flex-direction: column;
      padding-top: 20px;
    }

    .sidebar h2 {
      text-align: center;
      margin-bottom: 30px;
    }

    .sidebar a {
      display: block;
      padding: 12px 20px;
      color: #fff;
      text-decoration: none;
      transition: 0.3s;
    }

    .sidebar a:hover, .sidebar a.active {
      background-color: #5a4fcf;
      border-left: 4px solid #fff;
    }

    /* ===== Main Content ===== */
    .main-content {
      flex-grow: 1;
      display: flex;
      flex-direction: column;
    }

    /* ===== Header ===== */
    .header {
      background-color: #fff;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 8px 20px;
      border-bottom: 1px solid #ddd;
    }

    .header-left {
      font-size: 14px;
    }

    .header-right {
      font-size: 16px;
      font-weight: bold;
      display: flex;
      align-items: center;
    }

    .header-right i {
      margin-right: 5px;
    }

    /* ===== Academic Content ===== */
    .content {
      padding: 20px;
    }

    .content h1 {
      font-size: 24px;
      color: #2E2B5F;
      margin-bottom: 20px;
    }

    .card {
      background: #fff;
      padding: 20px;
      margin-bottom: 15px;
      border-radius: 6px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .card h2 {
      font-size: 18px;
      margin-bottom: 10px;
    }

    .card p {
      font-size: 14px;
      color: #333;
    }
  </style>
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <h2>XYZ School</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="profile.php">Profile Management</a>
    <a href="academic.php" class="active">Academic Details</a>
    <a href="#">Facilities & Services</a>
    <a href="#">Events & Announcements</a>
    <a href="#">Messages & Inquiries</a>
    <a href="#">Account Settings</a>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <!-- Header -->
    <div class="header">
      <div class="header-left">
        +977 9802585485 | schoolmate1@gmail.com
      </div>
      <div class="header-right">
        <i>🎓</i> SchoolMate
      </div>
    </div>

    <!-- Academic Page Content -->
    <div class="content">
      <h1>Academic Details</h1>

      <div class="card">
        <h2>Courses Offered</h2>
        <p>List of courses/programs offered by the institution.</p>
      </div>

      <div class="card">
        <h2>Faculty Information</h2>
        <p>Details about teaching staff and their qualifications.</p>
      </div>

      <div class="card">
        <h2>Class Schedule</h2>
        <p>Information about academic calendar and class timings.</p>
      </div>
    </div>
  </div>
</body>
</html>
