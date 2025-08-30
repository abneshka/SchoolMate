<?php
// Placeholder variables
$schoolName = "XYZ School";
$totalViews = 150;
$totalMessages = 12;
$profileCompletion = 25;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SchoolMate Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<!-- Top bar -->
<div class="top-bar">
    <div class="contact-info">
        <span>+977 9802585485</span>
        <span><i class="fa-solid fa-envelope"></i> schoolmate1@gmail.com</span>
    </div>
    <div class="logo">
        <i class="fa-solid fa-graduation-cap"></i> SchoolMate
    </div>
</div>

<div class="container">
    <!-- Sidebar -->
    <div class="sidebar">
        <h2><?php echo $schoolName; ?></h2>
        <ul>
            <li class="active"><i class="fa-solid fa-house"></i> Dashboard</li>
            <li><i class="fa-solid fa-user"></i> Profile Management</li>
            <li><i class="fa-solid fa-book"></i> Academic Details</li>
            <li><i class="fa-solid fa-cogs"></i> Facilities & Services</li>
            <li><i class="fa-solid fa-calendar"></i> Events & Announcements</li>
            <li><i class="fa-solid fa-envelope"></i> Messages & Inquiries</li>
            <li><i class="fa-solid fa-gear"></i> Account Settings</li>
        </ul>
    </div>

    <!-- Main content -->
    <div class="main-content">
        <h1>Welcome, <?php echo $schoolName; ?></h1>
        <h2>Dashboard</h2>

        <div class="stats">
            <div class="profile-completion">
                <p>Profile Completion</p>
                <div class="progress-bar">
                    <div class="progress" style="width: <?php echo $profileCompletion; ?>%;"></div>
                </div>
                <span><?php echo $profileCompletion; ?>%</span>
            </div>
            <div class="views-messages">
                <p>Total Views<br><strong><?php echo $totalViews; ?></strong></p>
                <p>Messages<br><strong><?php echo $totalMessages; ?></strong></p>
            </div>
            <div class="toggle-feature">
                <p>Featured Listing</p>
                <label class="switch">
                    <input type="checkbox">
                    <span class="slider"></span>
                </label>
            </div>
        </div>

        <h3>Profile Management</h3>
        <div class="profile-management">
            <div class="box"><p>Edit Basic Info</p><button>Edit</button></div>
            <div class="box"><p>Edit Contact Info</p><button>Edit</button></div>
            <div class="box"><p>Edit About Us</p><button>Edit</button></div>
            <div class="box"><p>Upload Logo & Cover Photo</p><button>Upload</button></div>
            <div class="box"><p>Edit Photo Gallery</p><button>Edit</button></div>
            <div class="box"><p>Edit Video Links</p><button>Edit</button></div>
        </div>
    </div>
</div>

</body>
</html>
