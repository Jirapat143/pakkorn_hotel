<?php
require_once '../db.php';
$msg = "";
$showForm = false;

if (isset($_GET['token']) && isset($_GET['email'])) {
    $token = $_GET['token'];
    $email = $_GET['email'];
    $now = date("Y-m-d H:i:s");

    // ตรวจสอบ Token และวันหมดอายุ
    $stmt = $conn->prepare("SELECT * FROM admins WHERE admin_email=? AND reset_token=? AND reset_exp > ?");
    $stmt->bind_param("sss", $email, $token, $now);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        $showForm = true;
    } else {
        $msg = "<div class='alert alert-danger'>ลิงค์นี้หมดอายุหรือไม่ถูกต้อง</div>";
    }
} else {
    header("Location: login.php"); exit();
}

// บันทึกรหัสผ่านใหม่
if (isset($_POST['change_pass'])) {
    $new_pass = $_POST['new_password'];
    // Hash รหัสผ่านใหม่
    $hash_pass = password_hash($new_pass, PASSWORD_DEFAULT);
    
    // อัปเดตรหัส และเคลียร์ Token ทิ้ง
    $update = $conn->prepare("UPDATE admins SET admin_password=?, reset_token=NULL, reset_exp=NULL WHERE admin_email=?");
    $update->bind_param("ss", $hash_pass, $email);
    
    if ($update->execute()) {
        echo "<script>alert('✅ เปลี่ยนรหัสผ่านเรียบร้อย! กรุณาเข้าสู่ระบบใหม่'); window.location='login.php';</script>";
    } else {
        $msg = "<div class='alert alert-danger'>เกิดข้อผิดพลาด กรุณาลองใหม่</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ตั้งรหัสผ่านใหม่</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="height: 100vh;">

    <div class="card shadow p-4" style="width: 400px;">
        <h4 class="text-center mb-4">ตั้งรหัสผ่านใหม่</h4>
        <?php echo $msg; ?>

        <?php if($showForm): ?>
        <form action="" method="post">
            <div class="mb-3">
                <label>รหัสผ่านใหม่</label>
                <div class="input-group">
                    <input type="password" name="new_password" id="new_pass" class="form-control" required minlength="4">
                    <span class="input-group-text" onclick="togglePassword('new_pass', 'icon_new')" style="cursor: pointer;">
                        <i class="bi bi-eye-slash" id="icon_new"></i>
                    </span>
                </div>
            </div>
            <button type="submit" name="change_pass" class="btn btn-primary w-100">ยืนยันรหัสผ่านใหม่</button>
        </form>
        <?php else: ?>
            <div class="text-center">
                <a href="forgot_password.php" class="btn btn-secondary">ขอกู้รหัสใหม่</a>
            </div>
        <?php endif; ?>
    </div>

    <script>
    function togglePassword(inputId, iconId) {
        const passwordInput = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        
        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            icon.classList.remove("bi-eye-slash");
            icon.classList.add("bi-eye");
        } else {
            passwordInput.type = "password";
            icon.classList.remove("bi-eye");
            icon.classList.add("bi-eye-slash");
        }
    }
    </script>
</body>
</html>