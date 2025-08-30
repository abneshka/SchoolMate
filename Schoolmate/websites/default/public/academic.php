<?php
// academic.php — single file with PHP + CSS matching dashboard.php layout
$schoolName = "XYZ School";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Academic Details - SchoolMate</title>

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

    <style>
        /* ===== Reset ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #fff;
        }

        /* ===== Top bar ===== */
        .top-bar {
            background: #fff;
            color: #000;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
            border-bottom: 1px solid #ddd;
        }
        .top-bar .contact-info span {
            margin-right: 20px;
            color: #000;
        }
        .top-bar i {
            color: #000;
        }
        .logo {
            font-size: 18px;
            font-weight: bold;
            color: #000;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* ===== Layout ===== */
        .container {
            display: flex;
        }

        /* ===== Sidebar ===== */
        .sidebar {
            width: 250px;
            background: #2E2B5F;
            color: #fff;
            height: calc(100vh - 40px);
            padding-top: 20px;
        }
        .sidebar h2 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 18px;
        }
        .sidebar ul {
            list-style: none;
            padding: 0;
        }
        .sidebar ul li {
            padding: 15px 20px;
            cursor: pointer;
            display: flex;
            align-items: center;
            font-size: 14px;
        }
        .sidebar ul li i {
            margin-right: 10px;
        }
        .sidebar ul li.active,
        .sidebar ul li:hover {
            background: #4F46A5;
            border-radius: 4px;
        }

        /* ===== Main content ===== */
        .main-content {
            flex: 1;
            padding: 20px;
        }
        .main-content h1 {
            color: #4F46A5;
            font-weight: bold;
            margin-bottom: 20px;
        }

        /* ===== Cards ===== */
        .card-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }
        .card {
            background: #f2f2f2;
            padding: 20px;
            border-radius: 6px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            font-size: 14px;
            min-height: 120px;
            font-weight: 600;
        }
        .card .add {
            font-weight: bold;
            font-size: 18px;
            cursor: pointer;
        }
        .card-wide {
            background: #f2f2f2;
            padding: 20px;
            border-radius: 6px;
            min-height: 150px;
        }
        a.link {
            color: #2E2B5F;
            font-weight: bold;
            text-decoration: underline;
        }
    </style>
</head>
<body>

<!-- Top bar -->
<div class="top-bar">
    <div class="contact-info">
        <span>+977 9802585485</span>
        <span><i class="fa-solid fa-envelope"></i> schoolmate1@gmail.com</span>
    </div>
    <div class="logo">
        <i class="fa-solid fa-graduation-cap"></i> 
        SchoolMate
    </div>
</div>

<div class="container">
    <!-- Sidebar -->
    <div class="sidebar">
        <h2><?php echo $schoolName; ?></h2>
        <ul>
            <li><i class="fa-solid fa-house"></i> Dashboard</li>
            <li><i class="fa-solid fa-user"></i> Profile Management</li>
            <li class="active"><i class="fa-solid fa-book"></i> Academic Details</li>
            <li><i class="fa-solid fa-cogs"></i> Facilities & Services</li>
            <li><i class="fa-solid fa-calendar"></i> Events & Announcements</li>
            <li><i class="fa-solid fa-envelope"></i> Messages & Inquiries</li>
            <li><i class="fa-solid fa-gear"></i> Account Settings</li>
        </ul>
    </div>

    <!-- Main content -->
    <div class="main-content">
        <h1>Academic Details</h1>

        <div class="card-grid">
            <div class="card">
                Programs/Classes
                <span class="add">+</span>
            </div>
            <div class="card">
                Subjects Offered
                <span class="add">+</span>
            </div>
            <div class="card">
                Admission Requirements
                <span class="add">+</span>
            </div>
        </div>

        <div class="card-wide">
            <a href="#" class="link">Tuition &amp; Fees</a>
            <span class="add" style="float:right;">+</span>
        </div>
    </div>
</div>

</body>
</html>
