<?php
session_start();
require_once '../db.php';

$msg = "";

if (isset($_POST['send_link'])) {
    $email = $_POST['email'];
    
    // ตรวจสอบว่ามีอีเมลนี้ในระบบไหม
    $stmt = $conn->prepare("SELECT * FROM admins WHERE admin_email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        // สร้าง Token สุ่ม
        $token = bin2hex(random_bytes(32));
        // ตั้งเวลาหมดอายุ 1 ชั่วโมง
        $expiry = date("Y-m-d H:i:s", strtotime('+1 hour'));

        // อัปเดต Token ลง Database
        $update = $conn->prepare("UPDATE admins SET reset_token=?, reset_exp=? WHERE admin_email=?");
        $update->bind_param("sss", $token, $expiry, $email);
        
        if ($update->execute()) {
            // *** จำลองการส่งอีเมล (เพราะ Localhost ส่งเมลยาก) ***
            // ของจริงให้ใช้ mail() หรือ PHPMailer
            $resetLink = "http://localhost/riverkwai_hotel/admin/reset_password.php?token=" . $token . "&email=" . $email;
            
            $msg = "<div class='alert alert-success'>
                        <b>Simulation Mode:</b><br>
                        ระบบได้ส่งลิงค์กู้รหัสไปที่อีเมลแล้ว (จำลอง)<br>
                        <a href='$resetLink' class='btn btn-sm btn-success mt-2'>คลิกที่นี่เพื่อรีเซ็ตรหัสผ่าน</a>
                    </div>";
        }
    } else {
        $msg = "<div class='alert alert-danger'>ไม่พบอีเมลนี้ในระบบ</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ลืมรหัสผ่าน</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="height: 100vh;">

    <div class="card shadow p-4" style="width: 400px;">
        <h4 class="text-center mb-3">กู้คืนรหัสผ่าน</h4>
        <p class="text-muted small text-center">กรุณากรอกอีเมลที่ใช้สมัคร Admin</p>
        
        <?php echo $msg; ?>

        <form action="" method="post">
            <div class="mb-3">
                <label>อีเมล</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <button type="submit" name="send_link" class="btn btn-warning w-100">ส่งลิงค์กู้รหัส</button>
            <div class="text-center mt-3">
                <a href="login.php" class="text-decoration-none">กลับหน้าเข้าสู่ระบบ</a>
            </div>
        </form>
    </div>

</body>
</html>