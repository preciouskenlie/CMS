<?php
session_start();
require_once('config.php');

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$user_id = $_SESSION['user_id'];

$error_log = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $course = mysqli_real_escape_string($conn, $_POST['course']);
    $birthday = $_POST['birthday'];
    
    $update_pic_sql = "";
    
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] != 4) {
        if ($_FILES['profile_pic']['error'] != 0) {
            $error_log = "PHP Upload Error Code: " . $_FILES['profile_pic']['error'];
        } else {
            $target_dir = "uploads/profile_pics/";
            
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            
            $file_ext = strtolower(pathinfo($_FILES["profile_pic"]["name"], PATHINFO_EXTENSION));
            $file_name = "user_" . $user_id . "_" . time() . "." . $file_ext;
            $target_file = $target_dir . $file_name;

            if (move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file)) {
                $update_pic_sql = ", profile_pic = '$file_name'";
            } else {
                $error_log = "Failed to move file. Check folder permissions.";
            }
        }
    }

    $sql = "UPDATE tbl_users SET course = ?, birthday = ? $update_pic_sql WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $course, $birthday, $user_id);
    
    if ($stmt->execute()) {
        if ($error_log != "") {
            echo "<script>alert('Saved but PHOTO FAILED: $error_log');</script>";
        } else {
            echo "<script>alert('Profile Updated Successfully!'); window.location.href='stud_dashboard.php';</script>";
        }
    }
}

$res = $conn->query("SELECT * FROM tbl_users WHERE user_id = $user_id");
$user = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Profile - NU Fairview</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f4f9;
            display: flex;
            justify-content: center;
            padding: 40px;
        }
        .profile-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 450px;
            text-align: center;
        }
        .avatar-lg {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #35408f;
            margin-bottom: 15px;
            background: #eee;
        }
        .form-group {
            text-align: left;
            margin-bottom: 15px;
        }
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: #555;
        }
        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }
        .btn-save {
            width: 100%;
            padding: 12px;
            background: #35408f;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }
        .btn-cancel {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            background: #ccc;
            color: #333;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }
    </style>
</head>
<body>
<div class="profile-card">
    <img src="uploads/profile_pics/<?php echo !empty($user['profile_pic']) ? $user['profile_pic'] : 'default_avatar.png'; ?>?v=<?php echo time(); ?>" class="avatar-lg" id="preview">

    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Profile Photo</label>
            <input type="file" name="profile_pic" accept="image/*" onchange="previewImage(this)">
        </div>

        <div class="form-group">
            <label>Course</label>
            <input type="text" name="course" value="<?php echo htmlspecialchars($user['course'] ?? ''); ?>" required>
        </div>

        <div class="form-group">
            <label>Birthday</label>
            <input type="date" name="birthday" value="<?php echo $user['birthday']; ?>" required>
        </div>

        <button type="submit" class="btn-save">Update Profile</button>
        <button type="button" class="btn-cancel" onclick="window.location.href='stud_dashboard.php'">
            Cancel
        </button>
    </form>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => document.getElementById('preview').src = e.target.result;
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
</body>
</html>
