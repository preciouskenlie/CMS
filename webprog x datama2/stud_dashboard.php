<?php
session_start();
require_once('config.php');

// 1. Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit();
}

// 🔒 FORCE PASSWORD CHANGE IF FIRST LOGIN
if (isset($_SESSION['is_first_login']) && $_SESSION['is_first_login'] == 1) {
    header("Location: change_password.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// --- NEW: DELETE LOGIC FOR PENDING APPOINTMENTS ---
if (isset($_GET['cancel_appt_id'])) {
    $appt_id = intval($_GET['cancel_appt_id']);
    
    // Security: Only allow deleting if it belongs to this student AND is still PENDING
    $cancel_sql = "DELETE FROM tbl_appointments WHERE appt_id = ? AND appt_user_id = ? AND appt_status = 'pending'";
    $stmt = $conn->prepare($cancel_sql);
    $stmt->bind_param("ii", $appt_id, $user_id);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo "<script>alert('Appointment cancelled successfully.'); window.location.href='stud_dashboard.php';</script>";
        } else {
            // This triggers if the status changed to 'approved' or 'recorded' while they were viewing the page
            echo "<script>alert('Error: You can only cancel appointments that are still pending.'); window.location.href='stud_dashboard.php';</script>";
        }
    }
    $stmt->close();
}

// 2. Fetch User Profile Details
$user_query = $conn->query("SELECT * FROM tbl_users WHERE user_id = $user_id");
$user_data = $user_query->fetch_assoc();

$user_name = $user_data['user_fname'] ?? $_SESSION['user_fname'] ?? 'Student';
$user_stud_id = $user_data['user_student_id'] ?? $_SESSION['user_student_id'] ?? '2024-XXXXXX';
$profile_pic = !empty($user_data['profile_pic']) ? $user_data['profile_pic'] : 'default_avatar.png';

// 3. Fetch unread notifications count
$unread_count = 0;
$notif_check = $conn->query("SELECT COUNT(*) as unread FROM tbl_notifications WHERE notif_user_id = $user_id AND notif_status = 'unread'");
if($notif_check) {
    $notif_res = $notif_check->fetch_assoc();
    $unread_count = $notif_res['unread'];
}

// 4. Get the latest appointment
$sql = "SELECT * FROM tbl_appointments WHERE appt_user_id = $user_id ORDER BY appt_id DESC LIMIT 1";
$res = $conn->query($sql);
$appt = $res->fetch_assoc();

// 5. Greeting Logic
date_default_timezone_set('Asia/Manila');
$hour = date('H');
$greeting = ($hour < 12) ? "Good Morning" : (($hour < 18) ? "Good Afternoon" : "Good Evening");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - NU Fairview</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background: #f4f4f9; padding-bottom: 50px; }
        .navbar { background: #35408f; color: white; padding: 12px 40px; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 1000; }
        .nav-right { display: flex; align-items: center; gap: 20px; }
        .nav-profile { display: flex; align-items: center; gap: 10px; text-decoration: none; color: white; padding: 5px 12px; border-radius: 20px; transition: 0.3s; }
        .nav-profile:hover { background: rgba(255,255,255,0.1); }
        .nav-avatar { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 2px solid #ffd400; }
        .notif-bell { position: relative; color: #ffc107; font-size: 20px; text-decoration: none; }
        .badge-count { position: absolute; top: -8px; right: -10px; background: #ff4d4d; color: white; border-radius: 50%; padding: 2px 6px; font-size: 10px; font-weight: bold; border: 2px solid #35408f; }

        .container { max-width: 850px; margin: 40px auto; padding: 0 20px; }
        .card { background: white; padding: 35px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 30px; }
        .welcome-card h1 { margin: 0; font-size: 28px; color: #333; }
        .clinic-hours { color: #35408f; font-weight: bold; font-size: 13px; margin: 10px 0; }
        
        .status-card { border-left: 5px solid #35408f; position: relative; }
        .status-header { border-bottom: 1px solid #eee; padding-bottom: 15px; margin-bottom: 20px; font-weight: bold; font-size: 18px; display: flex; justify-content: space-between; align-items: center; }
        
        /* Cancel Button Styling */
        .btn-cancel { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 6px 12px; border-radius: 6px; font-size: 12px; text-decoration: none; font-weight: bold; transition: 0.3s; }
        .btn-cancel:hover { background: #721c24; color: white; }

        .row { display: flex; margin-bottom: 12px; font-size: 15px; }
        .label { width: 110px; font-weight: bold; color: #555; }
        .status-pill { padding: 4px 12px; border-radius: 5px; font-weight: bold; text-transform: uppercase; font-size: 12px; }
        .RECORDED, .recorded, .PENDING, .pending { background: #fff3cd; color: #856404; }
        .APPROVED, .approved { background: #d4edda; color: #155724; }
        .REJECTED, .rejected { background: #f8d7da; color: #721c24; }
        
        .remarks-box { background: #f8f9fa; padding: 15px; border-radius: 8px; margin-top: 20px; border: 1px solid #eee; }
        .remarks-title { font-weight: bold; font-size: 12px; color: #888; margin-bottom: 5px; }
        .btn-book { display: inline-block; background: #35408f; color: white; padding: 12px 25px; border-radius: 8px; text-decoration: none; font-weight: bold; margin-top: 15px; font-size: 14px; transition: 0.3s; }
        .btn-book:hover { background: #ffd400; color: #35408f; }
    </style>
</head>
<body>

    <div class="navbar">
        <div style="font-weight: bold; font-size: 18px;">NU Fairview Health Services Office</div>
        <div class="nav-right">
            <a href="stud_profile.php" class="nav-profile">
                <img src="uploads/profile_pics/<?php echo $profile_pic; ?>" class="nav-avatar" onerror="this.src='assets/default_avatar.png'">
                <span style="font-size: 14px; font-weight: 500;">Profile</span>
            </a>
            <a href="stud_notifications.php" class="notif-bell">
                <i class="fa-solid fa-bell"></i>
                <?php if($unread_count > 0): ?>
                    <span class="badge-count"><?php echo $unread_count; ?></span>
                <?php endif; ?>
            </a>
            <a href="#" onclick="confirmLogout(event)" style="color: white; text-decoration: none; font-size: 14px; font-weight: 500;">Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="card welcome-card">
            <h1><?php echo $greeting; ?>, <?php echo htmlspecialchars($user_name); ?>!</h1>
            <p style="color: #666; margin: 5px 0;">Student ID: <?php echo htmlspecialchars($user_stud_id); ?></p>
            <div class="clinic-hours"><i class="fa-regular fa-clock"></i> Mon-Fri | 8:30 AM - 4:30 PM</div>
            
            <?php 
            $current_status = $appt ? strtolower($appt['appt_status']) : '';
            if (!$appt || $current_status == 'recorded' || $current_status == 'rejected'): 
            ?>
                <a href="stud_add_appointment.php" class="btn-book">Book Appointment</a>
            <?php else: ?>
                <p style="font-style: italic; font-size: 13px; color: #888; margin-top: 15px;">
                    <?php 
                    echo ($current_status == 'approved') 
                        ? "Your appointment is APPROVED. Please proceed to the clinic." 
                        : "Your request is being reviewed. Check your status below."; 
                    ?>
                </p>
            <?php endif; ?>

            <div style="margin-top: 15px;">
                <a href="stud_medical_history.php" style="color: #35408f; text-decoration: none; font-size: 13px; font-weight: bold;">View My Medical History →</a>
            </div>
        </div>

        <?php if($appt): ?>
        <div class="card status-card">
            <div class="status-header">
                Your Latest Appointment Status
                <?php if(strtolower($appt['appt_status']) == 'pending'): ?>
                    <a href="stud_dashboard.php?cancel_appt_id=<?php echo $appt['appt_id']; ?>" 
                       class="btn-cancel" 
                       onclick="return confirm('Are you sure you want to cancel this appointment?');">
                       Delete
                        Request
                    </a>
                <?php endif; ?>
            </div>
            
            <div class="row"><div class="label">Type:</div><div><?php echo htmlspecialchars($appt['appt_name']); ?></div></div>
            <div class="row"><div class="label">Date:</div><div><?php echo htmlspecialchars($appt['appt_date']); ?></div></div>
            <div class="row">
                <div class="label">Time:</div>
                <div>
                    <?php 
                        $full_time = $appt['appt_date'] . ' ' . $appt['appt_time'];
                        echo date("h:i A", strtotime($full_time)); 
                    ?>
                </div>
            </div>
            <div class="row"><div class="label">Reason:</div><div><?php echo htmlspecialchars($appt['appt_reason']); ?></div></div>
            <div class="row">
                <div class="label">Status:</div>
                <div><span class="status-pill <?php echo strtoupper($appt['appt_status']); ?>"><?php echo htmlspecialchars($appt['appt_status']); ?></span></div>
            </div>

            <div class="remarks-box">
                <div class="remarks-title">Admin Remarks:</div>
                <div style="font-size: 14px; color: #444;">
                    <?php echo !empty($appt['appt_remarks']) ? htmlspecialchars($appt['appt_remarks']) : "Wait for admin review."; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <?php include('logout_modal.php'); ?>

    <script>
        function confirmLogout(e) {
            e.preventDefault();
            const modal = document.getElementById('logoutModal');
            if(modal) {
                modal.style.display = 'block';
            } else {
                window.location.href = 'logout.php';
            }
        }
    </script>
</body>
</html>ƒ
 
