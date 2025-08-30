<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $schoolName = htmlspecialchars($_POST['school_name']);
    $schoolType = htmlspecialchars($_POST['school_type']);
    $email = htmlspecialchars($_POST['email']);
    $address = htmlspecialchars($_POST['address']);

    // Example DB Save (Uncomment if you have DB connection ready)
    // $conn = new mysqli("localhost", "root", "", "schoolmate");
    // $conn->query("INSERT INTO schools (school_name, school_type, email, address) 
    //               VALUES ('$schoolName', '$schoolType', '$email', '$address')");
    // $conn->close();

    echo "<script>alert('School Registered Successfully!');</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Your School</title>
    <link rel="stylesheet" href="adminregister.css">
</head>
<body>
    <!-- Logo and Brand -->
    <div class="header">
        <img src="C:/Users/Dell/Desktop/Schoolmate/websites/default/public/image/icons8-graduation-cap-48.png" alt="Logo" class="logo">
        <span class="brand">SchoolMate</span>
    </div>

    <!-- Form -->
    <div class="form-container">
        <h2>Register Your School</h2>
        <p class="subtitle">Please complete the form to create your school account</p>

        <form method="POST" action="">
            <label>School Name</label>
            <input type="text" name="school_name" placeholder="Enter Your School Name" required>

            <label>School Type</label>
            <input type="text" name="school_type" placeholder="Enter Your School Type" required>

            <label>Email</label>
            <input type="email" name="email" placeholder="Enter Your Email" required>

            <label>Address</label>
            <input type="text" name="address" placeholder="Enter Your Address" required>

            <button type="submit" class="btn">Next</button>
        </form>
    </div>
</body>
</html>
