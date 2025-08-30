<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="admindashboard.css">
  <!-- Boxicons for email icon -->
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
  <div class="topbar">
    <div class="contact-info">
      <span>+977 9802585485</span>
      <span><i class='bx bx-envelope'></i> schoolmate1@gmail.com</span>
    </div>
    <div class="logo">
      <img src="logo.png" alt="SchoolMate Logo"> <!-- replace with your logo -->
      <span>SchoolMate</span>
    </div>
  </div>

  <div class="container">
    <!-- Sidebar -->
    <aside class="sidebar">
      <h2>Profile</h2>
      <ul>
        <li><a href="#">Dashboard</a></li>
        <li><a href="#">Schools</a></li>
        <li><a href="#">Registrations</a></li>
        <li><a href="#">Users</a></li>
        <li><a href="#">Inquiries</a></li>
        <li><a href="#">Settings</a></li>
        <li><a href="#">Logout</a></li>
      </ul>
    </aside>

    <!-- Main Content -->
    <main class="content">
      <h1>Welcome, Admin</h1>

      <!-- Registrations -->
      <section class="registrations">
        <h2>Registrations</h2>
        <table>
          <thead>
            <tr>
              <th>Name</th>
              <th>Email</th>
              <th>School</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Bhuwnalal Shrestha</td>
              <td>bhuwan11@gmail.com</td>
              <td>Kid’s Montessori</td>
              <td class="pending">Pending</td>
            </tr>
            <tr>
              <td>Richa Mainali</td>
              <td>richa23@gmail.com</td>
              <td>Euro Kids</td>
              <td class="approved">Approved</td>
            </tr>
          </tbody>
        </table>
      </section>

      <!-- Users -->
      <section class="users">
        <h2>Users</h2>
        <table>
          <thead>
            <tr>
              <th>User ID</th>
              <th>Name</th>
              <th>Email</th>
              <th>Role</th>
              <th>Status</th>
              <th>Registered On</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>1.</td>
              <td>Abneska Dulal</td>
              <td>Abneska1@gmail.com</td>
              <td>Admin</td>
              <td class="active">Active</td>
              <td>2025-3-10</td>
              <td>
                <a class="edit">Edit</a> 
                <a class="delete">Delete</a>
              </td>
            </tr>
            <tr>
              <td>2.</td>
              <td>Archana Karki</td>
              <td>archana22@gmail.com</td>
              <td>User</td>
              <td class="active">Active</td>
              <td>2025-5-04</td>
              <td>
                <a class="promote">Promote</a> 
                <a class="ban">Ban</a>
              </td>
            </tr>
            <tr>
              <td>3.</td>
              <td>Bhuwnalal Shrestha</td>
              <td>bhuwanlal15@gmail.com</td>
              <td>Client</td>
              <td class="pending">Pending</td>
              <td>2025-4-04</td>
              <td>
                <a class="approve">Approve</a> 
                <a class="ban">Ban</a>
              </td>
            </tr>
          </tbody>
        </table>
      </section>
    </main>
  </div>
</body>
</html>
