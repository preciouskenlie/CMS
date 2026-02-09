<?php
session_start();
require_once('config.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// 🔒 FORCE PASSWORD CHANGE IF FIRST LOGIN
if (isset($_SESSION['is_first_login']) && $_SESSION['is_first_login'] == 1) {
    header("Location: change_password.php");
    exit();
}

// Handle Approve/Reject Logic
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {
    $id = intval($_POST['appt_id']);
    $status = $_POST['action']; 
    $rem = mysqli_real_escape_string($conn, $_POST['remarks']);
    
    $fetch = $conn->query("SELECT appt_user_id, appt_name FROM tbl_appointments WHERE appt_id = $id");
    $data = $fetch->fetch_assoc();
    $stud_user_id = $data['appt_user_id'];
    $appt_name = $data['appt_name'];

    mysqli_begin_transaction($conn);
    try {
        $stmt = $conn->prepare("UPDATE tbl_appointments SET appt_status = ?, appt_remarks = ? WHERE appt_id = ?");
        $stmt->bind_param("ssi", $status, $rem, $id);
        $stmt->execute();

        $msg = "Your appointment for '$appt_name' has been " . strtoupper($status) . ".";
        $stmt_n = $conn->prepare("INSERT INTO tbl_notifications (notif_user_id, notif_message) VALUES (?, ?)");
        $stmt_n->bind_param("is", $stud_user_id, $msg);
        $stmt_n->execute();

        mysqli_commit($conn);
        header("Location: admin_dashboard.php");
    } catch (Exception $e) {
        mysqli_rollback($conn);
        echo "<script>alert('Error: " . addslashes($e->getMessage()) . "');</script>";
    }
}

$result = $conn->query("SELECT a.*, u.user_fname, u.user_lname, u.user_student_id FROM tbl_appointments a JOIN tbl_users u ON a.appt_user_id = u.user_id WHERE a.appt_status = 'pending'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - NU Fairview</title>
    <style>
        /* Shared Standard CSS - Matches Add Student Page exactly */
        body { font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; background: #f4f4f9; }
        
        .sidebar { width: 240px; background: #35408f; color: white; height: 100vh; position: fixed; padding-top: 40px; z-index: 100; }
        
        .sidebar h2 { text-align: center; margin-bottom: 40px; font-size: 22px; font-weight: bold; }
        
        .sidebar a { 
            display: block; 
            color: white; 
            text-decoration: none; 
            padding: 15px 30px; 
            font-size: 16px; 
            transition: 0.3s; 
            border-left: 5px solid transparent; /* Prevents text shifting */
            cursor: pointer; 
        }
        
        .sidebar a:hover { background: rgba(255,255,255,0.1); }
        
        .sidebar a.active { 
            background: rgba(255,255,255,0.1); 
            border-left: 5px solid #fff; 
            font-weight: bold; 
        }

        .main-content { 
            margin-left: 240px; 
            width: calc(100% - 240px); 
            padding: 40px; 
            box-sizing: border-box; 
        }

        /* Dashboard Specific Styling */
        h1 { font-size: 32px; color: #333; margin-top: 0; margin-bottom: 20px; }
        
        .table-card { 
            background: white; 
            border-radius: 20px; 
            box-shadow: 0 4px 25px rgba(0,0,0,0.05); 
            padding: 30px; 
        }
        
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; color: #888; padding: 15px; border-bottom: 1px solid #eee; font-size: 14px; }
        td { padding: 20px 15px; border-bottom: 1px solid #f9f9f9; font-size: 15px; }
        
        .btn { 
            padding: 8px 18px; 
            border-radius: 8px; 
            border: none; 
            cursor: pointer; 
            color: white; 
            font-weight: bold; 
            margin-right: 5px; 
            transition: 0.3s;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Admin Portal</h2>
        <a href="admin_dashboard.php" class="active">Appointments</a>
        <a href="admin_medical_records.php">Medical Records</a>
        <a href="admin_create_student.php">Add Student</a>
        <a href="#" onclick="confirmLogout(event)">Logout</a>
    </div>

    <div class="main-content">
        <h1>Pending Requests</h1>
        <div class="table-card">
            <table>
                <tr>
                    <th>Student</th>
                    <th>ID Number</th>
                    <th>Type</th>
                    <th>Action</th>
                </tr>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['user_fname'] . " " . $row['user_lname']; ?></td>
                    <td><?php echo $row['user_student_id']; ?></td>
                    <td><strong><?php echo $row['appt_name']; ?></strong></td>
                    <td>
                        <button class="btn" style="background:#35408f" onclick="handle(<?php echo $row['appt_id']; ?>, 'approved')">Approve</button>
                        <button class="btn" style="background:#dc3545" onclick="handle(<?php echo $row['appt_id']; ?>, 'rejected')">Reject</button>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>

    <form id="actionForm" method="POST">
        <input type="hidden" name="appt_id" id="f_id">
        <input type="hidden" name="action" id="f_action">
        <input type="hidden" name="remarks" id="f_remarks">
    </form>

    <?php include('logout_modal.php'); ?>

    <script>
        function handle(id, action) {
            let rem = prompt("Enter remarks for student:");
            if (rem !== null) {
                document.getElementById('f_id').value = id;
                document.getElementById('f_action').value = action;
                document.getElementById('f_remarks').value = rem;
                document.getElementById('actionForm').submit();
            }
        }
        function confirmLogout(e) {
            e.preventDefault();
            document.getElementById('logoutModal').style.display = "block";
        }
    </script>
</body>
</html>