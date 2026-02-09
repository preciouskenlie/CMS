<?php
session_start();
require_once('config.php');

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// 1. Mark all as read when they open this page
$update_sql = "UPDATE tbl_notifications SET notif_status = 'read' WHERE notif_user_id = ?";
$stmt_u = $conn->prepare($update_sql);
$stmt_u->bind_param("i", $user_id);
$stmt_u->execute();

// 2. Fetch all notifications
$sql = "SELECT * FROM tbl_notifications WHERE notif_user_id = ? ORDER BY notif_created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications - NU Fairview Clinic</title>
    <style>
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
            max-width: 800px;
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

        .notif-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            margin-bottom: 15px;
            border-left: 5px solid #35408f;
        }

        .notif-time {
            font-size: 12px;
            color: #888;
            margin-bottom: 5px;
        }

        .notif-message {
            font-size: 15px;
            line-height: 1.5;
        }

        .empty-state {
            text-align: center;
            color: #777;
            margin-top: 50px;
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
    <h1>Notifications</h1>

    <?php if ($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
            <div class="notif-card">
                <div class="notif-time"><?php echo date("F j, Y | g:i A", strtotime($row['notif_created_at'])); ?></div>
                <div class="notif-message"><?php echo htmlspecialchars($row['notif_message']); ?></div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="empty-state">
            <p>You have no notifications yet.</p>
        </div>
    <?php endif; ?>
</div>

</body>
</html>