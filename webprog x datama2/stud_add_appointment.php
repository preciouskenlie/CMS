<?php
session_start();
require_once('config.php');

// 1. Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit();
}

// 2. Handle Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $appt_name = mysqli_real_escape_string($conn, $_POST['appt_name']);
    $raw_datetime = $_POST['appt_datetime']; 
    $reason = mysqli_real_escape_string($conn, $_POST['reason']);
    $status = 'PENDING';

    // Split the datetime (YYYY-MM-DDTHH:MM)
    $parts = explode('T', $raw_datetime);
    $appt_date = $parts[0];
    $appt_time = $parts[1] . ":00"; 

    // 3. Prepare SQL - Ensure these 6 column names match your DB exactly
    $sql = "INSERT INTO tbl_appointments (appt_user_id, appt_name, appt_date, appt_time, appt_reason, appt_status) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        // "isssss" = 1 Integer (ID) and 5 Strings (Name, Date, Time, Reason, Status)
        $stmt->bind_param("isssss", $user_id, $appt_name, $appt_date, $appt_time, $reason, $status);
        
        if ($stmt->execute()) {
            echo "<script>alert('Appointment requested successfully!'); window.location.href='stud_dashboard.php';</script>";
        } else {
            echo "Execute failed: (" . $stmt->errno . ") " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Prepare failed: (" . $conn->errno . ") " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Appointment - NU Fairview</title>
     <style>
        body { font-family: 'Segoe UI', sans-serif; background: #35408f; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .form-card { background: white; padding: 40px; border-radius: 20px; width: 100%; max-width: 400px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); }
        h2 { color: #35408f; text-align: center; margin-top: 0; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #444; }
        input, textarea { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 8px; box-sizing: border-box; }
        .btn-submit { width: 100%; padding: 14px; background: #35408f; color: white; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; margin-top: 10px; }
        .btn-submit:hover { background: #ffd400; color: #35408f; }
        .back-link { display: block; text-align: center; margin-top: 15px; color: #666; text-decoration: none; font-size: 13px; }
    </style>

   
</head>
<body>
    <div class="form-card">
        <h2>Book Appointment</h2>
        <form method="POST" onsubmit="return validateAppt()">
            <div class="form-group">
                <label>Appointment Type</label>
                <input type="text" name="appt_name" placeholder="e.g. Dental Checkup" required>
            </div>
            <div class="form-group">
                <label>Date & Time</label>
                <input type="datetime-local" name="appt_datetime" id="appt_datetime" required>
            </div>
            <div class="form-group">
                <label>Reason</label>
                <textarea name="reason" required></textarea>
            </div>
            <button type="submit" class="btn-submit">Submit Request</button>
            <a href="stud_dashboard.php" class="back-link">Cancel</a>
        </form>
    </div>

    <script>
    function validateAppt() {
        const dtInput = document.getElementById('appt_datetime').value;
        const selectedDate = new Date(dtInput);
        const day = selectedDate.getDay(); 
        const hours = selectedDate.getHours();

        if (day === 0 || day === 6) {
            alert("Weekdays only (Mon-Fri).");
            return false;
        }
        if (hours < 8 || hours >= 17) {
            alert("Clinic hours are 8:30 AM - 4:30 PM.");
            return false;
        }
        return true;
    }
    </script>
</body>
</html>