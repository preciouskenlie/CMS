<?php
session_start();
require_once('config.php');

// Security check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role']; // 'student' or 'admin'
$error = "";

// Handle form submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Basic validation
    if (strlen($new_password) < 8) {
        $error = "Password must be at least 8 characters.";
    } elseif (!preg_match('/[0-9]/', $new_password) || !preg_match('/[A-Za-z]/', $new_password)) {
        $error = "Password must contain letters and numbers.";
    } elseif ($new_password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Hash the new password
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);

        // Update DB
        $stmt = $conn->prepare("UPDATE tbl_users SET user_password = ?, is_first_login = 0 WHERE user_id = ?");
        $stmt->bind_param("si", $hashed, $user_id);
        if ($stmt->execute()) {
    $_SESSION['is_first_login'] = 0; // IMPORTANT: Update the session flag to 0
    
    if ($role === 'admin') {
        header("Location: admin_dashboard.php");
    } else {
        header("Location: stud_dashboard.php");
    }
    exit();
}
 
            $error = "Failed to update password. Try again.";
        }
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Change Password - NU Fairview</title>
<style>
body { font-family: 'Segoe UI', sans-serif; background: #f4f4f9; display:flex; justify-content:center; align-items:center; height:100vh; margin:0;}
.card { background:white; padding:30px 40px; border-radius:12px; box-shadow:0 10px 25px rgba(0,0,0,0.1); width:100%; max-width:400px; text-align:center;}
h2 { color:#35408f; margin-bottom:20px;}
input { width:100%; padding:12px 10px; margin-bottom:15px; border-radius:6px; border:1px solid #ccc; box-sizing:border-box;}
button { width:100%; padding:12px; border:none; border-radius:6px; background:#35408f; color:white; font-weight:bold; cursor:pointer; }
button:hover { background:#3f4e9d; }
.error { background:#f8d7da; color:#721c24; padding:10px; border-radius:6px; margin-bottom:15px; font-size:13px;}
</style>
</head>
<body>
<div class="card">
    <h2>Change Password</h2>
    <p>Please set a new password for your account.</p>

    <?php if($error): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="password" name="new_password" placeholder="New Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm Password" required>
        <button type="submit">Update Password</button>
    </form>
</div>
</body>
</html>
