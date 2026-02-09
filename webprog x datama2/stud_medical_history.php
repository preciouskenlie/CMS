<?php
session_start();
require_once('config.php');

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$student_id = $_SESSION['student_id'];

// Fetch all medical records for this student by joining with the appointment table
$sql = "SELECT mr.*, a.appt_name, a.appt_date 
        FROM tbl_medicalRecords mr
        JOIN tbl_appointments a ON mr.medRec_appt_id = a.appt_id
        WHERE mr.medRec_student_id = ? 
        ORDER BY a.appt_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $student_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Medical History - NU Fairview Clinic</title>
    <style>
        /* RETAINING THE OLD STYLE */
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            color: #333;
        }

        .navbar {
            background-color: #35408f;
            color: white;
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .container {
            max-width: 900px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #35408f;
            text-decoration: none;
            font-weight: bold;
        }

        .history-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
            border-left: 6px solid #35408f; /* Matching your status card style */
        }

        .history-header {
            display: flex;
            justify-content: space-between;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .appt-type {
            font-weight: bold;
            color: #35408f;
            font-size: 18px;
        }

        .appt-date {
            color: #888;
            font-size: 14px;
        }

        .record-section {
            margin-bottom: 15px;
        }

        .record-label {
            font-weight: bold;
            font-size: 13px;
            color: #555;
            text-transform: uppercase;
            display: block;
            margin-bottom: 4px;
        }

        .record-text {
            font-size: 15px;
            line-height: 1.6;
            background: #fcfcff;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #f0f0f5;
        }

        .empty-state {
            text-align: center;
            padding: 50px;
            background: white;
            border-radius: 10px;
            color: #888;
        }
    </style>
</head>
<body>

<div class="navbar">
    <div style="font-weight: bold;">NU Fairview Clinic</div>
    <a href="logout.php">Logout</a>
</div>

<div class="container">
    <a href="stud_dashboard.php" class="back-link">← Back to Dashboard</a>
    <h1>My Medical History</h1>

    <?php if ($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
            <div class="history-card">
                <div class="history-header">
                    <div class="appt-type"><?php echo htmlspecialchars($row['appt_name']); ?></div>
                    <div class="appt-date"><?php echo date("F j, Y", strtotime($row['appt_date'])); ?></div>
                </div>

                <div class="record-section">
                    <span class="record-label">Diagnosis</span>
                    <div class="record-text"><?php echo nl2br(htmlspecialchars($row['medRec_diagnosis'])); ?></div>
                </div>

                <div class="record-section">
                    <span class="record-label">Treatment / Medicine</span>
                    <div class="record-text"><?php echo nl2br(htmlspecialchars($row['medRec_treatment'])); ?></div>
                </div>

                <?php if(!empty($row['medRec_notes'])): ?>
                <div class="record-section">
                    <span class="record-label">Additional Notes</span>
                    <div class="record-text"><?php echo nl2br(htmlspecialchars($row['medRec_notes'])); ?></div>
                </div>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="empty-state">
            <p>No medical records found. Your history will appear here after a clinic visit is recorded.</p>
        </div>
    <?php endif; ?>
</div>

</body>
</html>