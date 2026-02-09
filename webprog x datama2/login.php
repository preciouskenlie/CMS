<?php
session_start();
require_once('config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id_input = mysqli_real_escape_string($conn, $_POST['user_id']);
    $password = $_POST['password'];

    // --- EMERGENCY BYPASS FOR ADMIN ---
    if ($user_id_input === 'admin' && $password === 'admin123') {
        $_SESSION['user_id'] = 0; 
        $_SESSION['role'] = 'admin';
        $_SESSION['fname'] = 'Head Admin';
        $_SESSION['is_first_login'] = 0; 
        header("Location: admin_dashboard.php");
        exit();
    }

    // --- STANDARD LOGIN LOGIC ---
    $sql = "SELECT * FROM tbl_users WHERE user_student_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $user_id_input);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user['user_password'])) {
    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['role'] = $user['user_role'];
    $_SESSION['fname'] = $user['user_fname'];
    $_SESSION['student_id'] = $user['user_student_id'];
    $_SESSION['is_first_login'] = $user['is_first_login'];
if ($_SESSION['is_first_login'] == 1) {
        header("Location: change_password.php");
    } else {
        // Normal Redirect
        if ($user['user_role'] === 'admin') {
            header("Location: admin_dashboard.php");
        } else {
            header("Location: stud_dashboard.php");
        }
    }
    exit();
            if ($user['user_role'] === 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: stud_dashboard.php");
            }
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "User ID not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinic Login - NU Fairview</title>
    <style>
        body { 
            font-family: 'Segoe UI', sans-serif; 
            background: #f4f4f9; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0;
        }
        .login-card { 
            background: white; 
            padding: 40px; 
            border-radius: 15px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.1); 
            width: 100%; 
            max-width: 400px; 
            text-align: center;
        }
        h2 { color: #35408f; margin-bottom: 10px; }
        .form-group { text-align: left; margin-bottom: 20px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 8px; color: #333; }
        input { 
            width: 100%; 
            padding: 12px; 
            border: 1px solid #ddd; 
            border-radius: 8px; 
            box-sizing: border-box;
        }
        .btn-sign-in { 
            width: 100%; 
            padding: 14px; 
            background: #35408f; 
            color: white; 
            border: none; 
            border-radius: 8px; 
            font-weight: bold; 
            cursor: pointer; 
            transition: 0.3s;
        }
        .btn-sign-in:hover { background: #28316d; }
        .error-message { 
            background: #f8d7da; 
            color: #721c24; 
            padding: 10px; 
            border-radius: 5px; 
            margin-bottom: 15px; 
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="login-card">
    <h2>Clinic Login</h2>
    <p style="color: #666; margin-bottom: 25px;">Health Services Office</p>

    <?php if (isset($error)): ?>
        <div class="error-message"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>User ID</label>
            <input type="text" name="user_id" placeholder="Enter your ID" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter Password" required>
        </div>
        <button type="submit" class="btn-sign-in">Sign In</button>
    </form>
</div>

</body>
</html>