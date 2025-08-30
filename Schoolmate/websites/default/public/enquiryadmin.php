<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - Inquiries</title>
  <link rel="stylesheet" href="admindashboard.css">
  <!-- Boxicons -->
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
  <!-- Topbar -->
  <div class="topbar">
    <div class="contact-info">
      <span>+977 9802585485</span>
      <span><i class='bx bx-envelope'></i> schoolmate1@gmail.com</span>
    </div>
    <div class="logo">
      <img src="logo.png" alt="SchoolMate Logo">
      <span>SchoolMate</span>
    </div>
  </div>

  <!-- Layout -->
  <div class="container">
    <!-- Sidebar -->
    <aside class="sidebar">
      <h2>Profile</h2>
      <ul>
        <li><a href="admindashboard.php"><i class="bx bx-grid-alt"></i> Dashboard</a></li>
        <li><a href="#"><i class="bx bxs-school"></i> Schools</a></li>
        <li><a href="#"><i class="bx bx-clipboard"></i> Registrations</a></li>
        <li><a href="enquiryadmin.php" class="active"><i class="bx bx-message"></i> Inquiries</a></li>
        <li><a href="#"><i class="bx bx-cog"></i> Settings</a></li>
        <li><a href="#"><i class="bx bx-log-out"></i> Logout</a></li>
      </ul>
    </aside>

    <!-- Main Content -->
    <main class="content">
      <h1>Inquiries</h1>
      <section class="inquiries">
        <table>
          <thead>
            <tr>
              <th>School Name</th>
              <th>Type of Request</th>
              <th>Status</th>
              <th>Assigned Staff</th>
              <th>Date Received</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Euro Kids</td>
              <td>Add new feature</td>
              <td class="status inprogress">In-Progress</td>
              <td>Manish</td>
              <td>2025-05-10</td>
              <td><a href="#">View details</a></td>
            </tr>
            <tr>
              <td>Montessori Kinderworld</td>
              <td>Upgrade</td>
              <td class="status completed">Completed</td>
              <td>Abneska</td>
              <td>2025-03-08</td>
              <td><a href="#">View details</a></td>
            </tr>
          </tbody>
        </table>
      </section>

      <!-- Settings Section -->
      <section class="settings">
        <h2>Settings</h2>
        <div class="settings-actions">
          <button>Change Password</button>
          <button>Update Contact</button>
        </div>
      </section>
    </main>
  </div>
</body>
</html>
