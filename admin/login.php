<?php
session_start();
require_once '../db.php';

// เปิดแสดง Error ทั้งหมด
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    echo "กำลังตรวจสอบ User: " . $username . "<br>"; // DEBUG

    $stmt = $conn->prepare("SELECT * FROM admins WHERE ad_username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // DEBUG: ดูชื่อคอลัมน์ทั้งหมดที่ดึงมาได้
        echo "<pre>ข้อมูลจาก DB: ";
        print_r($row);
        echo "</pre>";

        // เช็ค Password
        if (password_verify($password, $row['ad_password'])) {
            echo "รหัสผ่านถูกต้อง! กำลังสร้าง Session...<br>"; // DEBUG
            
            // *** จุดที่ต้องระวังเรื่องชื่อคอลัมน์ ***
            // ถ้าชื่อคอลัมน์ผิด มันจะ Error ตรงนี้
            $_SESSION['admin_id'] = $row['ad_id']; // <--- เช็คชื่อนี้ดีๆ
            $_SESSION['admin_name'] = $row['ad_fullname']; // <--- เช็คชื่อนี้ดีๆ
            
            echo "Redirecting...";
            header("Location: index.php");
            exit;
        } else {
            // DEBUG: เช็คว่ารหัสที่ส่งมา กับ ใน DB คืออะไร
            echo "รหัสผ่านไม่ถูกต้อง (Verify Failed)<br>";
            echo "Input: $password <br>";
            echo "DB Hash: " . $row['ad_password'] . "<br>";
            $error = "รหัสผ่านไม่ถูกต้อง";
        }
    } else {
        echo "ไม่พบ Username นี้ในระบบ<br>"; // DEBUG
        $error = "ไม่พบชื่อผู้ใช้นี้";
    }
}
?>


<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="height: 100vh;">

    <div class="card shadow p-4" style="width: 400px;">
        <h3 class="text-center mb-4">Admin Login</h3>
        
        <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

        <form action="" method="post">
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label>Password</label>
                <div class="input-group">
                    <input type="password" name="password" id="id_password" class="form-control" required>
                    <span class="input-group-text cursor-pointer" onclick="togglePassword('id_password', 'toggleIcon')" style="cursor: pointer;">
                        <i class="bi bi-eye-slash" id="toggleIcon"></i>
                    </span>
                </div>
            </div>

            <button type="submit" name="login" class="btn btn-primary w-100 mb-2">เข้าสู่ระบบ</button>
            
            <div class="text-center">
                <a href="forgot_password.php" class="text-decoration-none small">ลืมรหัสผ่าน?</a>
            </div>
        </form>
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