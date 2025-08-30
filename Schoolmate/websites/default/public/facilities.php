<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Facilities & Events - SchoolMate</title>
    <link rel="stylesheet" href="facilities.css">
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
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            display: flex;
            flex-direction: column;
        }

        .sidebar .school-name {
            font-size: 20px;
            font-weight: bold;
            background-color: #4F46A5;
            padding: 18px;
            text-align: center;
        }

        .sidebar nav {
            display: flex;
            flex-direction: column;
            margin-top: 10px;
        }

        .sidebar nav a {
            padding: 14px 20px;
            color: #fff;
            text-decoration: none;
            font-size: 15px;
            display: flex;
            align-items: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar nav a:hover,
        .sidebar nav a.active {
            background-color: #4F46A5;
        }

        /* ===== Main ===== */
        .main {
            margin-left: 230px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ===== Header ===== */
        .header {
            background-color: #2E2B5F;
            color: #fff;
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header .contact-info {
            font-size: 13px;
        }

        .header .logo {
            font-size: 20px;
            font-weight: bold;
        }

        /* ===== Content ===== */
        .content {
            padding: 20px;
            background: #fff;
            flex: 1;
        }

        .content h2 {
            margin-bottom: 15px;
            font-size: 20px;
            color: #4F46A5;
        }

        /* ===== Facilities Section ===== */
        .facilities h3 {
            font-size: 18px;
            margin-bottom: 10px;
            color: #000;
        }

        .facility-box {
            background-color: #d9d9d9;
            padding: 15px;
            border-radius: 6px;
            position: relative;
        }

        .facility-box ul {
            margin-top: 10px;
            list-style: none;
        }

        .facility-box ul li {
            margin: 5px 0;
        }

        .facility-box .add {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
        }

        /* ===== Events Section ===== */
        .events h3 {
            font-size: 18px;
            margin: 20px 0 10px;
            color: #000;
        }

        .event-box {
            background-color: #d9d9d9;
            padding: 15px;
            border-radius: 6px;
            position: relative;
        }

        .event-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .event-header input {
            flex: 1;
            padding: 6px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .event-header button {
            padding: 6px 12px;
            background: #4F46A5;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .event-header button:hover {
            background: #2E2B5F;
        }

        .event-grid {
            display: flex;
            gap: 40px;
        }

        .event-item img {
            width: 90px;
            height: 90px;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .event-item img:hover {
            transform: scale(1.05);
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="school-name">XYZ School</div>
        <nav class="menu">
            <a href="dashboard.php">Dashboard</a>
            <a href="dashboard.php">Profile Management</a>
            <a href="academic.php">Academic Details</a>
            <a href="facilities.php" class="active">Facilities & Services</a>
            <a href="events.php">Events & Announcements</a>
            <a href="messages.php">Messages & Inquiries</a>
            <a href="settings.php">Account Settings</a>
        </nav>
    </div>

    <!-- Main -->
    <div class="main">
        <!-- Header -->
        <div class="header">
            <div class="contact-info">
                +977 9802585485 &nbsp;&nbsp; | &nbsp;&nbsp; schoolmate1@gmail.com
            </div>
            <div class="logo">SchoolMate</div>
        </div>

        <!-- Content -->
        <div class="content">
            <h2>Welcome, XYZ School</h2>

            <!-- Facilities Section -->
            <section class="facilities">
                <h3>Facilities & Services</h3>
                <div class="facility-box">
                    <p><b>Available facilities :</b></p>
                    <ul>
                        <li><input type="checkbox" checked> Playground</li>
                        <li><input type="checkbox" checked> Library</li>
                        <li><input type="checkbox" checked> Transportation</li>
                        <li><input type="checkbox" checked> Sports</li>
                    </ul>
                    <span class="add">+</span>
                </div>
            </section>

            <!-- Events Section -->
            <section class="events">
                <h3>Events & Announcements</h3>
                <div class="event-box">
                    <div class="event-header">
                        <span>Upcoming Events</span>
                        <input type="text" placeholder="Search For Events">
                        <button>Search</button>
                    </div>
                    <div class="event-grid">
                        <div class="event-item"><img src="image/events.png" alt="Upcoming Event"></div>
                        <div class="event-item"><img src="image/events.png" alt="Upcoming Event"></div>
                        <div class="event-item"><img src="image/events.png" alt="Upcoming Event"></div>
                    </div>
                </div>
            </section>
        </div>
    </div>

</body>
</html>
