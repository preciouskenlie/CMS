<?php
session_start();
require_once('config.php');

// 1. Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// 2. Process Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = mysqli_real_escape_string($conn, $_POST['student_id']);
    $fname = mysqli_real_escape_string($conn, $_POST['fname']);
    $mname = mysqli_real_escape_string($conn, $_POST['mname']);
    $lname = mysqli_real_escape_string($conn, $_POST['lname']);
    
    // Default password is the Student ID, hashed for security
    $hashed_pass = password_hash($student_id, PASSWORD_DEFAULT);
    $role = 'student'; // Matches the ENUM in your SQL
    $default_pic = 'default_avatar.png';

    // Duplicate Check
    $check = $conn->query("SELECT * FROM tbl_users WHERE user_student_id = '$student_id'");
    
    if ($check && $check->num_rows > 0) {
        echo "<script>alert('Error: Student ID already exists!');</script>";
    } else {
        // FIXED: Changed 'role' to 'user_role' to match your SQL file
        $sql = "INSERT INTO tbl_users (user_fname, user_mname, user_lname, user_student_id, user_password, user_role, profile_pic, is_first_login) 
                VALUES ('$fname', '$mname', '$lname', '$student_id', '$hashed_pass', '$role', '$default_pic', 1)";
        
        if ($conn->query($sql)) {
            echo "<script>alert('Student account created successfully! Default password is the Student ID.'); window.location.href='admin_create_student.php';</script>";
        } else {
            echo "<script>alert('Database Error: " . addslashes($conn->error) . "');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Student - NU Fairview Clinic</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; background: #f4f4f9; }
        .sidebar { width: 240px; background: #35408f; color: white; height: 100vh; position: fixed; padding-top: 40px; z-index: 100; }
        .sidebar h2 { text-align: center; margin-bottom: 40px; font-size: 22px; font-weight: bold; }
        .sidebar a { display: block; color: white; text-decoration: none; padding: 15px 30px; font-size: 16px; transition: 0.3s; border-left: 5px solid transparent; cursor: pointer; }
        .sidebar a:hover { background: rgba(255,255,255,0.1); }
        .sidebar a.active { background: rgba(255,255,255,0.1); border-left: 5px solid #fff; font-weight: bold; }
        .main-content { margin-left: 240px; width: calc(100% - 240px); padding: 40px; box-sizing: border-box; }
        
        .form-container { 
            background: white; 
            padding: 40px; 
            border-radius: 20px; 
            box-shadow: 0 4px 25px rgba(0,0,0,0.05); 
            max-width: 500px; 
            margin-top: 20px;
        }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 8px; color: #333; }
        .form-group input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 10px; box-sizing: border-box; }
        .btn-submit { 
            width: 100%; background: #35408f; color: white; padding: 15px; border: none; border-radius: 10px; 
            font-weight: bold; cursor: pointer; font-size: 16px; transition: 0.3s; 
        }
        .btn-submit:hover { background: #28316d; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Admin Portal</h2>
        <a href="admin_dashboard.php">Appointments</a>
        <a href="admin_medical_records.php">Medical Records</a>
        <a href="admin_create_student.php" class="active">Add Student</a>
        <a href="#" onclick="confirmLogout(event)">Logout</a>
    </div>

    <div class="main-content">
        <h1>Add New Student</h1>
        <div class="form-container">
            <form action="" method="POST">
                <div class="form-group">
                    <label>Student ID:</label>
                    <input type="text" name="student_id" placeholder="2024-XXXXXX" required>
                </div>
                <div class="form-group">
                    <label>First Name:</label>
                    <input type="text" name="fname" required>
                </div>
                <div class="form-group">
                    <label>Middle Name:</label>
                    <input type="text" name="mname">
                </div>
                <div class="form-group">
                    <label>Last Name:</label>
                    <input type="text" name="lname" required>
                </div>
                <button type="submit" class="btn-submit">Create Account</button>
            </form>
        </div>
    </div>
    
    <?php include('logout_modal.php'); ?>

    <script>
        function confirmLogout(e) {
            e.preventDefault();
            document.getElementById('logoutModal').style.display = "block";
        }
    </script>
</body>
</html>