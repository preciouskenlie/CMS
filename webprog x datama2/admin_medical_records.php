<?php
session_start();
require_once('config.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Handle Record Submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['record_appt_id'])) {
    $appt_id = intval($_POST['record_appt_id']);
    $stud_user_id = intval($_POST['stud_user_id']);
    $stud_num = mysqli_real_escape_string($conn, $_POST['student_id']);
    $diag = mysqli_real_escape_string($conn, $_POST['diagnosis']);
    $treat = mysqli_real_escape_string($conn, $_POST['treatment']);
    $notes = mysqli_real_escape_string($conn, $_POST['notes']);
    
    mysqli_begin_transaction($conn);
    try {
        // 1. Insert into Medical Records
        $stmt1 = $conn->prepare("INSERT INTO tbl_medicalRecords (medRec_appt_id, medRec_student_id, medRec_diagnosis, medRec_treatment, medRec_notes) VALUES (?, ?, ?, ?, ?)");
        $stmt1->bind_param("issss", $appt_id, $stud_num, $diag, $treat, $notes);
        $stmt1->execute();

        // 2. Update status to 'recorded'
        $stmt2 = $conn->prepare("UPDATE tbl_appointments SET appt_status = 'recorded' WHERE appt_id = ?");
        $stmt2->bind_param("i", $appt_id);
        $stmt2->execute();

        // 3. Notify Student
        $msg = "A clinical record has been added for your visit ($diag).";
        $stmt3 = $conn->prepare("INSERT INTO tbl_notifications (notif_user_id, notif_message) VALUES (?, ?)");
        $stmt3->bind_param("is", $stud_user_id, $msg);
        $stmt3->execute();

        mysqli_commit($conn);
        echo "<script>alert('Record saved!'); window.location='admin_medical_records.php';</script>";
    } catch (Exception $e) {
        mysqli_rollback($conn);
        echo "<script>alert('Error: " . addslashes($e->getMessage()) . "');</script>";
    }
}

$sql = "SELECT a.*, u.user_id, u.user_fname, u.user_lname, u.user_student_id FROM tbl_appointments a JOIN tbl_users u ON a.appt_user_id = u.user_id WHERE a.appt_status = 'approved'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Medical Records - NU Fairview</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; background: #f4f4f9; }
    .sidebar { width: 240px; background: #35408f; color: white; height: 100vh; position: fixed; padding-top: 40px; z-index: 100; }
    .sidebar h2 { text-align: center; margin-bottom: 40px; font-size: 22px; font-weight: bold; }
    .sidebar a { display: block; color: white; text-decoration: none; padding: 15px 30px; font-size: 16px; transition: 0.3s; border-left: 5px solid transparent; cursor: pointer; }
    .sidebar a:hover { background: rgba(255,255,255,0.1); }
    .sidebar a.active { background: rgba(255,255,255,0.1); border-left: 5px solid #fff; font-weight: bold; }
    .main-content { margin-left: 240px; width: calc(100% - 240px); padding: 40px; box-sizing: border-box; }
        .table-card { 
            background: white; 
            border-radius: 20px; 
            box-shadow: 0 4px 20px rgba(0,0,0,0.05); 
            padding: ;adding: 30px; }
        table { 
            width: 100%; 
            border-collapse: collapse; }
        th { 
            text-align: left; 
        color: #888; 
        padding: 15px; 
        border-bottom: 1px solid #eee; }
        td { 
            padding: 20px 15px; 
            border-bottom: 1px solid #f9f9f9; }
        .btn-add { 
            background: #35408f; 
        color: white; 
        padding: 8px 18px; 
        border-radius: 8px; 
        border: none; 
        cursor: pointer; 
        font-weight: bold; }

        /* CENTERED MODAL STYLE */
        #recordModal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.4); }
        .modal-content { background: white; width: 480px; margin: 80px auto; padding: 35px; border-radius: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .modal-content h3 { color: #35408f; margin-top: 0; margin-bottom: 20px; }
        textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 10px; margin-bottom: 15px; resize: none; height: 80px; box-sizing: border-box; font-family: inherit; }
        .btn-save { background: #35408f; color: white; width: 100%; padding: 12px; border-radius: 10px; border: none; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Admin Portal</h2>
        <a href="admin_dashboard.php">Appointments</a>
        <a href="admin_medical_records.php" class="active">Medical Records</a>
        <a href="admin_create_student.php">Add Student</a>
        <a onclick="confirmLogout(event)">Logout</a>
    </div>

    <div class="main-content">
        <h1>Pending Medical Records</h1>
        <div class="table-card">
            <table>
                <tr><th>Student ID</th><th>Name</th><th>Type</th><th>Action</th></tr>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['user_student_id']; ?></td>
                    <td><?php echo $row['user_fname'] . " " . $row['user_lname']; ?></td>
                    <td><strong><?php echo $row['appt_name']; ?></strong></td>
                    <td><button class="btn-add" onclick="openM('<?php echo $row['appt_id']; ?>', '<?php echo $row['user_id']; ?>', '<?php echo $row['user_student_id']; ?>', '<?php echo $row['user_fname']; ?>')">Add Record</button></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>

    <div id="recordModal">
        <div class="modal-content">
            <h3 id="mTitle">Clinic Record</h3>
            <form method="POST">
                <input type="hidden" name="record_appt_id" id="mApptId">
                <input type="hidden" name="stud_user_id" id="mUserId">
                <input type="hidden" name="student_id" id="mStudNum">
                <label>Diagnosis</label><textarea name="diagnosis" required></textarea>
                <label>Treatment</label><textarea name="treatment" required></textarea>
                <label>Notes</label><textarea name="notes"></textarea>
                <button type="submit" class="btn-save">Save Record & Notify Student</button>
                <p onclick="document.getElementById('recordModal').style.display='none'" style="text-align:center; color:gray; cursor:pointer; margin-top:10px;">Cancel</p>
            </form>
        </div>
    </div>

    <?php include('logout_modal.php'); ?>

    <script>
        // Function for Medical Record Modal
        function openM(a, u, s, n) {
            document.getElementById('mApptId').value = a;
            document.getElementById('mUserId').value = u;
            document.getElementById('mStudNum').value = s;
            document.getElementById('mTitle').innerText = "Record for " + n;
            document.getElementById('recordModal').style.display = "block";
        }

        // Function for Logout Confirmation
        function confirmLogout(e) {
            e.preventDefault();
            const logModal = document.getElementById('logoutModal');
            if(logModal) {
                logModal.style.display = "block";
            } else {
                window.location.href = "logout.php";
            }
        }

        // Close modals when clicking outside
        window.onclick = function(event) {
            const recordModal = document.getElementById('recordModal');
            const logoutModal = document.getElementById('logoutModal');
            if (event.target == recordModal) {
                recordModal.style.display = "none";
            }
            if (event.target == logoutModal) {
                logoutModal.style.display = "none";
            }
        }
    </script>
</body>
</html>